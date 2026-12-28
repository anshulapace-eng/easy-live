<?php defined('BASEPATH') or exit('No direct script access allowed');

/* ----------------------------------------------------------------------------
 * Easy!Appointments - Online Appointment Scheduler
 *
 * @package     EasyAppointments
 * @author      A.Tselegidis <alextselegidis@gmail.com>
 * @copyright   Copyright (c) Alex Tselegidis
 * @license     https://opensource.org/licenses/GPL-3.0 - GPLv3
 * @link        https://easyappointments.org
 * @since       v1.0.0
 * ---------------------------------------------------------------------------- */

/**
 * Customers controller.
 *
 * Handles the customers related operations.
 *
 * @package Controllers
 */
class Customers extends EA_Controller
{
    public array $allowed_customer_fields = [
        'id',
        'first_name',
        'last_name',
        'email',
        'phone_number',
        'address',
        'city',
        'state',
        'zip_code',
        'notes',
        'timezone',
        'language',
        'custom_field_1',
        'custom_field_2',
        'custom_field_3',
        'custom_field_4',
        'custom_field_5',
        'ldap_dn',
        'created_by',
        'updated_by'
    ];

    public array $optional_customer_fields = [
        //
    ];

    /**
     * Customers constructor.
     */
    public function __construct()
    {
        parent::__construct();

        $this->load->model('appointments_model');
        $this->load->model('customers_model');
        $this->load->model('secretaries_model');
        $this->load->model('roles_model');

        $this->load->library('accounts');
        $this->load->library('permissions');
        $this->load->library('timezones');
        $this->load->library('webhooks_client');
    }

    /**
     * Render the backend customers page.
     */
    public function index(): void
    {
        method('get');

        // Handle AJAX request for dynamic time slots based on the selected date
        $input_date = $this->input->get('date');
        if (!empty($input_date)) {
            $target_date = $input_date;
            $current_day = strtolower(date('l', strtotime($target_date)));

            $working_plan_json = setting('company_working_plan');
            $working_plan = json_decode($working_plan_json, true);

            $time_slots = [];

            $this->db->where('DATE(start_datetime)', $target_date);
            $this->db->where_not_in('status', ['Canceled', 'canceled', 'CANCELED']);
            $existing_appointments = $this->db->get('ea_appointments')->result_array();

            $is_today = ($target_date === date('Y-m-d'));
            $current_time_hhmm = date('H:i');

            if (isset($working_plan[$current_day]) && is_array($working_plan[$current_day])) {
                $start_time = '09:00';
                $end_time = $working_plan[$current_day]['end'];
                $breaks = $working_plan[$current_day]['breaks'] ?? [];

                $current_time = strtotime($start_time);
                $last_time = strtotime($end_time);

                while ($current_time < $last_time) {
                    if ($current_time >= strtotime('10:00') && $current_time < strtotime('10:30')) {
                        $current_time = strtotime('10:30');
                        if ($current_time >= $last_time) break;
                        continue;
                    }

                    $active_break = null;
                    foreach ($breaks as $break) {
                        $break_start = strtotime($break['start']);
                        $break_end = strtotime($break['end']);

                        if ($current_time >= $break_start && $current_time < $break_end) {
                            $active_break = $break;
                            break;
                        }
                    }

                    if ($active_break) {
                        $next_time = strtotime($active_break['end']);
                        $slot_start = date('H:i', strtotime($active_break['start']));
                        $slot_end = date('H:i', strtotime($active_break['end']));

                        $time_slots[] = [
                            'start'     => $slot_start,
                            'end'       => $slot_end,
                            'label'     => $slot_start . ' - ' . $slot_end,
                            'available' => false,
                            'status'    => 'break',
                            'type'      => 'none'
                        ];
                    } else {
                        $next_time = strtotime('+15 minutes', $current_time);

                        if ($next_time > $last_time) {
                            $next_time = $last_time;
                        }

                        foreach ($breaks as $break) {
                            $break_start = strtotime($break['start']);
                            if ($current_time < $break_start && $next_time > $break_start) {
                                $next_time = $break_start;
                                break;
                            }
                        }

                        $slot_start = date('H:i', $current_time);
                        $slot_end = date('H:i', $next_time);

                        if ($slot_start === $slot_end) {
                            $current_time = $next_time;
                            continue;
                        }

                        $is_past = false;
                        if ($is_today && $slot_start <= $current_time_hhmm) {
                            $is_past = true;
                        }

                        $slot_start_dt = $target_date . ' ' . $slot_start . ':00';
                        $slot_end_dt   = $target_date . ' ' . $slot_end . ':00';
                        $is_booked = false;

                        foreach ($existing_appointments as $appt) {
                            if ($slot_start_dt < $appt['end_datetime'] && $slot_end_dt > $appt['start_datetime']) {
                                $is_booked = true;
                                break;
                            }
                        }

                        $is_available = (!$is_booked && !$is_past);
                        $status = 'available';

                        if ($is_past) {
                            $status = 'past';
                        } elseif ($is_booked) {
                            $status = 'booked';
                        }

                        $slot_type = ($current_time < strtotime('10:00')) ? 'video' : 'in-clinic';

                        $time_slots[] = [
                            'start'     => $slot_start,
                            'end'       => $slot_end,
                            'label'     => $slot_start . ' - ' . $slot_end,
                            'available' => $is_available,
                            'status'    => $status,
                            'type'      => $slot_type
                        ];
                    }

                    $current_time = $next_time;
                }
            }

            echo json_encode($time_slots);
            exit;
        }

        session(['dest_url' => site_url('customers')]);

        $user_id = session('user_id');

        if (cannot('view', PRIV_CUSTOMERS)) {
            if ($user_id) {
                abort(403, 'Forbidden');
            }
            redirect('login');
            return;
        }

        $is_ajax     = $this->input->is_ajax_request();
        $role_slug   = session('role_slug');
        $date_format = setting('date_format');
        $time_format = setting('time_format');

        $secretary_providers = [];
        if ($role_slug === DB_SLUG_SECRETARY) {
            $secretary = $this->secretaries_model->find($user_id);
            $secretary_providers = $secretary['providers'] ?? [];
        }

        // Pagination, Search, Sort & Filter params
        $per_page = in_array((int) $this->input->get('per_page'), [10, 25, 50, 100], true)
            ? (int) $this->input->get('per_page') : 10;
        $page     = max(1, (int) $this->input->get('page'));
        $search   = trim((string) $this->input->get('search'));
        $sort_dir = strtoupper((string) $this->input->get('sort_dir')) === 'ASC' ? 'ASC' : 'DESC';

        $filter_provider   = trim((string) $this->input->get('provider_id'));
        $filter_status     = trim((string) $this->input->get('appt_status'));
        $filter_created_by = trim((string) $this->input->get('created_by'));
        $from_date         = trim((string) $this->input->get('from_date'));
        $to_date           = trim((string) $this->input->get('to_date'));
        $created_from_date = trim((string) $this->input->get('created_from_date'));
        $created_to_date   = trim((string) $this->input->get('created_to_date'));

        if ($from_date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $from_date)) {
            $from_date = '';
        }
        if ($to_date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $to_date)) {
            $to_date = '';
        }
        if ($created_from_date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $created_from_date)) {
            $created_from_date = '';
        }
        if ($created_to_date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $created_to_date)) {
            $created_to_date = '';
        }

        $sort_map = [
            'patient'  => 'ea_users.first_name',
            'contact'  => 'ea_users.last_name',
            'phone'    => 'ea_users.phone_number',
            'provider' => 'provider.first_name',
            'appt'     => 'ea_appointments.start_datetime',
            'created'  => 'ea_users.create_datetime',
        ];
        $sort_by   = array_key_exists((string) $this->input->get('sort_by'), $sort_map)
            ? (string) $this->input->get('sort_by') : '';
        $order_col = $sort_by ? $sort_map[$sort_by] : 'ea_users.id';

        // Filter dropdown lists (sirf initial page load par fetch karein)
        $filter_providers = [];
        $filter_creators  = [];

        if (!$is_ajax) {
            $this->db->select('id, first_name, last_name')
                ->from('ea_users')
                ->where('id_roles', 2);

            if ($role_slug === DB_SLUG_PROVIDER) {
                $this->db->where('id', $user_id);
            } elseif ($role_slug === DB_SLUG_SECRETARY) {
                if (!empty($secretary_providers)) {
                    $this->db->where_in('id', $secretary_providers);
                } else {
                    $this->db->where('1 = 0', null, false);
                }
            }

            $filter_providers = $this->db->order_by('first_name', 'ASC')->get()->result_array();

            $filter_creators = $this->db
                ->select('ea_users.id, ea_users.first_name, ea_users.last_name, ea_roles.name as role_name')
                ->from('ea_users')
                ->join('ea_roles', 'ea_roles.id = ea_users.id_roles', 'inner')
                ->where_in('ea_roles.slug', [DB_SLUG_ADMIN, DB_SLUG_PROVIDER, DB_SLUG_SECRETARY])
                ->order_by('ea_users.first_name', 'ASC')
                ->get()
                ->result_array();
        }

        // Main query
        $this->db->select('
            ea_users.*,
            ea_appointments.id as appointment_id,
            ea_appointments.start_datetime,
            ea_appointments.end_datetime,
            ea_appointments.id_users_provider,
            ea_appointments.status as appointment_status,
            ea_appointments.update_datetime as appointment_update_datetime,
            provider.first_name as provider_first_name,
            provider.last_name as provider_last_name,
            ea_services.name as service_name,
            creator.first_name as creator_first_name,
            creator.last_name as creator_last_name,
            updater.first_name as updater_first_name,
            updater.last_name as updater_last_name
        ');
        $this->db->from('ea_users');
        $this->db->join('ea_appointments', 'ea_appointments.id_users_customer = ea_users.id', 'left');
        $this->db->join('ea_users as provider', 'provider.id = ea_appointments.id_users_provider', 'left');
        $this->db->join('ea_services', 'ea_services.id = ea_appointments.id_services', 'left');
        $this->db->join('ea_users as creator', 'creator.id = ea_users.created_by', 'left');
        $this->db->join('ea_users as updater', 'updater.id = ea_appointments.updated_by', 'left');

        $this->db->where('ea_users.id_roles', 3);

        // Role visibility restrictions
        if ($role_slug === DB_SLUG_PROVIDER) {
            $this->db->group_start()
                ->where('ea_users.created_by', $user_id)
                ->or_where('ea_appointments.id_users_provider', $user_id)
                ->group_end();
        } elseif ($role_slug === DB_SLUG_SECRETARY) {
            if (!empty($secretary_providers)) {
                $this->db->group_start()
                    ->where_in('ea_users.created_by', $secretary_providers)
                    ->or_where_in('ea_appointments.id_users_provider', $secretary_providers)
                    ->group_end();
            } else {
                $this->db->where('1 = 0', null, false);
            }
        }

        // Top Filter Section conditions
        if ($filter_provider !== '' && ctype_digit($filter_provider)) {
            $this->db->where('ea_appointments.id_users_provider', (int) $filter_provider);
        }

        if ($filter_status === 'no_appointment') {
            $this->db->where('ea_appointments.id IS NULL', null, false);
        } elseif ($filter_status === 'Cancelled') {
            $this->db->where_in('ea_appointments.status', ['Cancelled', 'Canceled', 'cancelled', 'canceled']);
        } elseif ($filter_status !== '') {
            $this->db->where('ea_appointments.status', $filter_status);
        }

        if ($filter_created_by === 'online') {
            $this->db->where('ea_users.created_by = ea_users.id', null, false);
        } elseif ($filter_created_by !== '' && ctype_digit($filter_created_by)) {
            $this->db->where('ea_users.created_by', (int) $filter_created_by);
            $this->db->where('ea_users.created_by != ea_users.id', null, false);
        }

        // Appointment Date Range Filter
        if ($from_date !== '') {
            $this->db->where('ea_appointments.start_datetime >=', $from_date . ' 00:00:00');
        }
        if ($to_date !== '') {
            $this->db->where('ea_appointments.start_datetime <=', $to_date . ' 23:59:59');
        }

        // Created Date Range Filter
        if ($created_from_date !== '') {
            $this->db->where('ea_users.create_datetime >=', $created_from_date . ' 00:00:00');
        }
        if ($created_to_date !== '') {
            $this->db->where('ea_users.create_datetime <=', $created_to_date . ' 23:59:59');
        }

        // Table search condition
        if ($search !== '') {
            $this->db->group_start()
                ->like('ea_users.first_name', $search)
                ->or_like('ea_users.last_name', $search)
                ->or_like('ea_users.phone_number', $search)
                ->or_like('ea_users.email', $search)
                ->or_like('provider.first_name', $search)
                ->or_like('ea_appointments.status', $search)
                ->group_end();
        }

        // Single query se count + paginated data
        $total_rows  = $this->db->count_all_results('', false);
        $total_pages = max(1, (int) ceil($total_rows / $per_page));
        $page        = min($page, $total_pages);
        $offset      = ($page - 1) * $per_page;

        $raw_results = $this->db->order_by($order_col, $sort_dir)
            ->limit($per_page, $offset)
            ->get()
            ->result_array();

        html_vars([
            'page_title'        => lang('customers'),
            'active_menu'       => PRIV_CUSTOMERS,
            'user_display_name' => $is_ajax ? '' : $this->accounts->get_user_display_name($user_id),
        ]);

        $this->load->view('pages/customers', [
            'customers'        => $raw_results,
            'date_format'      => $date_format,
            'time_format'      => $time_format,
            'filter_providers' => $filter_providers,
            'filter_creators'  => $filter_creators,
            'filters'          => [
                'provider_id'       => $filter_provider,
                'appt_status'       => $filter_status,
                'created_by'        => $filter_created_by,
                'from_date'         => $from_date,
                'to_date'           => $to_date,
                'created_from_date' => $created_from_date,
                'created_to_date'   => $created_to_date,
                'search'            => $search,
            ],
            'p'                => [
                'page'        => $page,
                'per_page'    => $per_page,
                'total_rows'  => $total_rows,
                'total_pages' => $total_pages,
                'offset'      => $offset,
                'from'        => $total_rows > 0 ? $offset + 1 : 0,
                'to'          => min($offset + count($raw_results), $total_rows),
                'sort_by'     => $sort_by,
                'sort_dir'    => $sort_dir,
            ],
        ]);
    }

    /**
     * Paginated customer list for Edit Modal dropdown (AJAX JSON).
     */
    public function picker_customers(): void
    {
        method('get');

        if (cannot('view', PRIV_CUSTOMERS)) {
            $this->output
                ->set_status_header(403)
                ->set_content_type('application/json', 'utf-8')
                ->set_output(json_encode(['error' => 'Forbidden']));
            return;
        }

        $per_page = in_array((int) $this->input->get('per_page'), [10, 25, 50, 100], true)
            ? (int) $this->input->get('per_page') : 10;
        $page   = max(1, (int) $this->input->get('page'));
        $search = mb_substr(trim((string) $this->input->get('search')), 0, 10);

        $this->db->select('id, first_name, last_name, phone_number')
            ->from('ea_users')
            ->where('id_roles', 3);

        if ($search !== '') {
            $this->db->group_start()
                ->like('first_name', $search)
                ->or_like('last_name', $search)
                ->or_like('phone_number', $search)
                ->group_end();
        }

        $total_rows  = $this->db->count_all_results('', false);
        $total_pages = max(1, (int) ceil($total_rows / $per_page));
        $page        = min($page, $total_pages);
        $offset      = ($page - 1) * $per_page;

        $rows = $this->db->order_by('id', 'DESC')
            ->limit($per_page, $offset)
            ->get()
            ->result_array();

        $this->output
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode([
                'data'        => $rows,
                'page'        => $page,
                'per_page'    => $per_page,
                'total_rows'  => $total_rows,
                'total_pages' => $total_pages,
                'from'        => $total_rows > 0 ? $offset + 1 : 0,
                'to'          => min($offset + count($rows), $total_rows),
            ]));
    }

    /**
     * Find a customer.
     */
    public function find(): void
    {
        try {
            method('get');

            if (cannot('view', PRIV_CUSTOMERS)) {
                abort(403, 'Forbidden');
            }

            $user_id = session('user_id');

            check('customer_id', 'numeric');

            $customer_id = request('customer_id');

            if (empty($customer_id) || !filter_var($customer_id, FILTER_VALIDATE_INT) || $customer_id <= 0) {
                throw new InvalidArgumentException('Invalid customer ID provided.');
            }

            if (!$this->permissions->has_customer_access($user_id, $customer_id)) {
                abort(403, 'Forbidden');
            }

            $customer = $this->customers_model->find($customer_id);

            json_response($customer);
        } catch (Throwable $e) {
            json_exception($e);
        }
    }

    /**
     * Filter customers by the provided keyword.
     */
    public function search(): void
    {
        try {
            method('post');

            if (cannot('view', PRIV_CUSTOMERS)) {
                abort(403, 'Forbidden');
            }

            check('keyword', 'string|null');
            check('order_by', 'string|null');
            check('limit', 'numeric|null');
            check('offset', 'numeric|null');

            $keyword = request('keyword', '');
            $order_by = request('order_by', 'update_datetime DESC');
            $limit = request('limit', 1000);
            $offset = (int) request('offset', '0');

            $customers = $this->customers_model->search($keyword, $limit, $offset, $order_by);

            $user_id = session('user_id');
            $role_slug = session('role_slug');

            $secretary_provider_ids = [];
            if ($role_slug === DB_SLUG_SECRETARY) {
                $secretary_provider_ids = $this->secretaries_model->find($user_id)['providers'];
            }

            foreach ($customers as $index => &$customer) {
                if (!$this->permissions->has_customer_access($user_id, $customer['id'])) {
                    unset($customers[$index]);
                    continue;
                }

                $appointments = $this->appointments_model->get(['id_users_customer' => $customer['id']]);

                if ($role_slug === DB_SLUG_PROVIDER) {
                    $appointments = array_values(array_filter($appointments, function ($appointment) use ($user_id) {
                        return (int) $appointment['id_users_provider'] === (int) $user_id;
                    }));
                }

                if ($role_slug === DB_SLUG_SECRETARY) {
                    $appointments = array_values(array_filter($appointments, function ($appointment) use ($secretary_provider_ids) {
                        return in_array((int) $appointment['id_users_provider'], $secretary_provider_ids);
                    }));
                }

                foreach ($appointments as &$appointment) {
                    $this->appointments_model->load($appointment, ['service', 'provider']);
                }

                $customer['appointments'] = $appointments;
            }

            json_response(array_values($customers));
        } catch (Throwable $e) {
            json_exception($e);
        }
    }

    /**
     * Store a new customer.
     */
    public function store(): void
    {
        try {
            method('post');

            if (cannot('add', PRIV_CUSTOMERS)) {
                abort(403, 'Forbidden');
            }

            if (session('role_slug') !== DB_SLUG_ADMIN && setting('limit_customer_visibility')) {
                abort(403);
            }

            check('customer', 'array');

            $customer = request('customer');
            $customer['created_by'] = session('user_id');

            $this->customers_model->only($customer, $this->allowed_customer_fields);
            $this->customers_model->optional($customer, $this->optional_customer_fields);

            $customer_id = $this->customers_model->save($customer);
            $customer = $this->customers_model->find($customer_id);

            $this->webhooks_client->trigger(WEBHOOK_CUSTOMER_SAVE, $customer);

            if ($this->input->is_ajax_request()) {
                $this->session->set_flashdata('success', 'Customer added successfully.');
                echo json_encode(['success' => true, 'id' => $customer_id]);
                return;
            }

            $this->session->set_flashdata('success', 'Customer added successfully.');
            redirect('customers');
        } catch (Throwable $e) {
            if ($this->input->is_ajax_request()) {
                echo json_encode(['success' => false, 'message' => $e->getMessage()]);
                return;
            }
            json_exception($e);
        }
    }

    /**
     * Get the dynamic edit form HTML for a specific customer via AJAX.
     */
    public function get_edit_form(): void
    {
        try {
            method('get');

            if (cannot('view', PRIV_CUSTOMERS)) {
                abort(403, 'Forbidden');
            }

            $customer_id = $this->input->get('customer_id');

            if (empty($customer_id) || !filter_var($customer_id, FILTER_VALIDATE_INT)) {
                throw new InvalidArgumentException('Invalid customer ID provided.');
            }

            $this->db->select('
                ea_users.*,
                ea_appointments.id as appointment_id,
                ea_appointments.start_datetime,
                ea_appointments.end_datetime,
                ea_appointments.id_users_provider,
                ea_appointments.status as appointment_status,
                ea_appointments.appointment_type,
                provider.first_name as provider_first_name,
                provider.last_name as provider_last_name,
                ea_services.name as service_name
            ');
            $this->db->from('ea_users');
            $this->db->join('ea_appointments', 'ea_appointments.id_users_customer = ea_users.id', 'left');
            $this->db->join('ea_users as provider', 'provider.id = ea_appointments.id_users_provider', 'left');
            $this->db->join('ea_services', 'ea_services.id = ea_appointments.id_services', 'left');
            $this->db->where('ea_users.id', $customer_id);

            $data = $this->db->get()->row_array();

            if (!$data) {
                echo '<div class="alert alert-danger text-center mb-0">Customer not found.</div>';
                return;
            }

            $providers = $this->db->where('id_roles', 2)->get('ea_users')->result_array();
            ?>
            <!-- Appointment Details Section -->
            <?php if (!empty($data['appointment_id'])): ?>
                <div class="bg-white p-3 rounded-3 border mb-3 shadow-sm">
                    <h6 class="fw-bold text-dark mb-3" style="font-size: 14px;">Appointment Details</h6>
                    <input type="hidden" value="<?= $data['appointment_id']; ?>" name="appointment_id" id="appointment_id">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label form-label-custom">Provider <span class="text-danger">*</span></label>
                            <select name="provider_id" id="provider_id" class="form-select form-select-custom select2-enable" required>
                                <option value="">Select Provider</option>
                                <?php if (!empty($providers)): ?>
                                    <?php foreach ($providers as $prov): ?>
                                        <?php
                                        $prov_id = $prov['id'];
                                        $prov_name = trim(($prov['first_name'] ?? '') . ' ' . ($prov['last_name'] ?? ''));
                                        $is_selected = (isset($data['id_users_provider']) && (int) $data['id_users_provider'] === (int) $prov_id) ? 'selected' : '';
                                        ?>
                                        <option value="<?= $prov_id; ?>" <?= $is_selected; ?>>
                                            <?= html_escape($prov_name ?: 'Provider #' . $prov_id); ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label form-label-custom">Select Date <span class="text-danger">*</span></label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text"><i class="fa-regular fa-calendar"></i></span>
                                <input type="date" name="start_date" id="start_date" class="form-control appointment-date" value="<?= !empty($data['start_datetime']) ? date('Y-m-d', strtotime($data['start_datetime'])) : ''; ?>" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label form-label-custom">Select Time Slot <span class="text-danger">*</span></label>
                            <div class="input-group input-group-custom">
                                <span class="input-group-text"><i class="fa-regular fa-clock"></i></span>
                                <select name="start_time" id="start_time" class="form-select appointment-time" required>
                                    <?php if (!empty($data['start_datetime'])): ?>
                                        <?php
                                        $start_time_val = date('H:i', strtotime($data['start_datetime']));
                                        $start_label = date('H:i', strtotime($data['start_datetime']));
                                        $end_label = !empty($data['end_datetime']) ? date('H:i', strtotime($data['end_datetime'])) : '';
                                        $display_label = $end_label ? $start_label . ' - ' . $end_label : $start_label;
                                        ?>
                                        <option value="<?= $start_time_val; ?>" selected><?= $display_label; ?></option>
                                    <?php else: ?>
                                        <option value="">Choose date first...</option>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label form-label-custom">Status</label>
                            <select name="status" id="status" class="form-select form-select-custom">
                                <option value="Booked" <?= (isset($data['appointment_status']) && $data['appointment_status'] == 'Booked') ? 'selected' : ''; ?>>Booked</option>
                                <option value="Confirmed" <?= (isset($data['appointment_status']) && $data['appointment_status'] == 'Confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                                <option value="Rescheduled" <?= (isset($data['appointment_status']) && $data['appointment_status'] == 'Rescheduled') ? 'selected' : ''; ?>>Rescheduled</option>
                                <option value="Cancelled" <?= (isset($data['appointment_status']) && ($data['appointment_status'] == 'Cancelled' || $data['appointment_status'] == 'Canceled')) ? 'selected' : ''; ?>>Cancelled</option>
                                <option value="Draft" <?= (isset($data['appointment_status']) && $data['appointment_status'] == 'Draft') ? 'selected' : ''; ?>>Draft</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label form-label-custom">Appointment Types <span class="text-danger">*</span></label>
                            <select name="appointment_type" id="appointment_type" class="form-select form-select-custom" required>
                                <option value="in-clinic" <?= (isset($data['appointment_type']) && $data['appointment_type'] == 'in-clinic') ? 'selected' : ''; ?>>In Clinic (Face to face)</option>
                                <option value="video" <?= (isset($data['appointment_type']) && $data['appointment_type'] == 'video') ? 'selected' : ''; ?>>Video Call</option>
                            </select>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Customer Details Section -->
            <div class="bg-white p-3 rounded-3 border shadow-sm">
                <input type="hidden" value="<?= $data['id']; ?>" name="customer_id" id="customer_id">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-dark mb-0" style="font-size: 14px;">Customer Details</h6>
                    <div class="btn-group btn-group-sm customer-mode-toggle" role="group">
                        <button type="button" class="btn btn-outline-secondary active btn-new-mode" data-mode="new">
                            <i class="fa-solid fa-user-plus me-1"></i> New
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-select-mode" data-mode="select">
                            <i class="fa-solid fa-hand-pointer me-1"></i> Select
                        </button>
                    </div>
                </div>

                <!-- Dropdown Input -->
                <div class="row g-3 mb-3 select-search-container d-none">
                    <div class="col-12">
                        <label class="form-label form-label-custom text-primary fw-bold">Search &amp; Select Customer</label>
                        <div class="custom-picker-dropdown">
                            <button type="button" class="form-control form-control-custom picker-trigger d-flex justify-content-between align-items-center text-start w-100">
                                <span class="picker-trigger-label text-muted text-truncate pe-2">Select customer from list...</span>
                                <span class="picker-icon-slot flex-shrink-0">
                                    <i class="fa-solid fa-chevron-down picker-chevron"></i>
                                    <span class="dotted-spinner picker-trigger-spinner d-none" aria-hidden="true"></span>
                                </span>
                            </button>

                            <div class="picker-dropdown-menu d-none">
                                <div class="picker-toolbar">
                                    <div class="picker-entries">
                                        <span>Show</span>
                                        <select class="form-select picker-per-page">
                                            <option value="10" selected>10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                        </select>
                                        <span>entries</span>
                                    </div>

                                    <div class="picker-search-box">
                                        <i class="fa-solid fa-magnifying-glass picker-search-icon"></i>
                                        <input type="text"
                                               class="picker-search-input"
                                               maxlength="10"
                                               autocomplete="off"
                                               placeholder="Search (max 10)...">
                                    </div>
                                </div>

                                <div class="picker-table-wrap">
                                    <table class="table table-sm table-hover mb-0 picker-table">
                                        <thead>
                                            <tr>
                                                <th>Patient Name</th>
                                                <th>Contact Name</th>
                                                <th>Phone</th>
                                            </tr>
                                        </thead>
                                        <tbody class="picker-tbody">
                                            <tr>
                                                <td colspan="3" class="text-center py-3">
                                                    <span class="dotted-spinner dotted-spinner-md"></span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <div class="picker-footer">
                                    <div class="text-muted picker-info">Showing 0 to 0 of 0</div>
                                    <ul class="pagination pagination-sm mb-0 picker-pagination"></ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="hidden" class="default-value-holder"
                            data-fname="<?= html_escape($data['first_name'] ?? ''); ?>"
                            data-lname="<?= html_escape($data['last_name'] ?? ''); ?>"
                            data-dphone="<?= html_escape($data['phone_number'] ?? ''); ?>">
                        <label class="form-label form-label-custom">Patient Name <span class="text-danger">*</span></label>
                        <input type="text" name="first-name" id="first-name" class="form-control form-control-custom patient-input" value="<?= html_escape($data['first_name'] ?? ''); ?>" required placeholder="Enter patient name">
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label form-label-custom mb-0">Contact Name</label>
                            <div class="form-check form-check-inline m-0">
                                <input class="form-check-input same-as-patient-checkbox" type="checkbox">
                                <label class="form-check-label text-muted" style="font-size: 11px;">Same as Patient</label>
                            </div>
                        </div>
                        <input type="text" name="last-name" id="last-name" class="form-control form-control-custom contact-input" value="<?= html_escape($data['last_name'] ?? ''); ?>" placeholder="Enter contact name">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label form-label-custom">Phone Number <span class="text-danger">*</span></label>
                        <input type="text" name="phone-number" id="phone-number" class="form-control form-control-custom phone-input" value="<?= html_escape($data['phone_number'] ?? ''); ?>" required placeholder="Enter phone number">
                    </div>
                </div>
            </div>
            <?php
        } catch (Throwable $e) {
            echo '<div class="alert alert-danger text-center mb-0">Error loading details: ' . $e->getMessage() . '</div>';
        }
    }

    /**
     * Update a customer and optional appointment.
     */
    public function update($customer_id = null): void
    {
        $post_customer_id = $this->input->post('customer_id');
        $appointment_id   = $this->input->post('appointment_id');

        $patient_name     = $this->input->post('first-name');
        $contact_name     = $this->input->post('last-name');
        $phone_number     = $this->input->post('phone-number');

        $target_customer_id = !empty($post_customer_id) ? $post_customer_id : $customer_id;

        $customer_data = [
            'id'           => $target_customer_id,
            'first_name'   => $patient_name,
            'last_name'    => $contact_name,
            'phone_number' => $phone_number,
            'updated_by'   => session('user_id')
        ];

        $this->customers_model->save($customer_data);

        if (!empty($appointment_id)) {
            $provider_id      = $this->input->post('provider_id');
            $start_date       = $this->input->post('start_date');
            $time_slot_input  = $this->input->post('start_time');
            $status           = $this->input->post('status');
            $appointment_type = $this->input->post('appointment_type');

            if (!empty($start_date) && !empty($time_slot_input)) {
                if (strpos($time_slot_input, '-') !== false) {
                    $times = explode('-', $time_slot_input);
                    $start_time_val = trim($times[0]);
                    $end_time_val   = trim($times[1]);

                    $start_datetime = $start_date . ' ' . $start_time_val . ':00';
                    $end_datetime   = $start_date . ' ' . $end_time_val . ':00';
                } else {
                    $start_time_val = trim($time_slot_input);
                    $start_datetime = $start_date . ' ' . $start_time_val . ':00';
                    $end_datetime   = date('Y-m-d H:i:s', strtotime($start_datetime . ' +30 minutes'));
                }

                $existing_appointment = $this->appointments_model->find($appointment_id);

                $appointment_data = array_merge($existing_appointment, [
                    'id'                => $appointment_id,
                    'id_users_provider' => $provider_id,
                    'start_datetime'    => $start_datetime,
                    'end_datetime'      => $end_datetime,
                    'status'            => $status,
                    'appointment_type'  => $appointment_type,
                    'updated_by'        => session('user_id'),
                    'is_unavailability' => 0
                ]);

                $this->appointments_model->save($appointment_data);
            }
        }

        if ($this->input->is_ajax_request()) {
            $this->session->set_flashdata('success', 'Details updated successfully.');
            echo json_encode(['success' => true]);
            return;
        }

        $this->session->set_flashdata('success', 'Details updated successfully.');
        redirect('customers');
    }

    /**
     * Remove a customer.
     */
    public function destroy(): void
    {
        try {
            method('post');

            if (cannot('delete', PRIV_CUSTOMERS) ||
                !in_array(session('role_slug'), [DB_SLUG_ADMIN, DB_SLUG_PROVIDER], true)
            ) {
                abort(403, 'Forbidden');
            }

            $user_id = session('user_id');

            check('customer_id', 'numeric');

            $customer_id = request('customer_id');

            if (empty($customer_id) || !filter_var($customer_id, FILTER_VALIDATE_INT) || $customer_id <= 0) {
                throw new InvalidArgumentException('Invalid customer ID provided.');
            }

            if (!$this->permissions->has_customer_access($user_id, $customer_id)) {
                abort(403, 'Forbidden');
            }

            $customer = $this->customers_model->find($customer_id);

            $this->customers_model->delete($customer_id);

            $this->webhooks_client->trigger(WEBHOOK_CUSTOMER_DELETE, $customer);

            json_response([
                'success' => true,
            ]);
        } catch (Throwable $e) {
            json_exception($e);
        }
    }
}
