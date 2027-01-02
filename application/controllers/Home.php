<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends EA_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('providers_model');
    }

    public function index()
    {
        $min_date = date('Y-m-d', strtotime('+1 day'));
        $max_date = date('Y-m-d', strtotime('+14 days'));

        $input_date  = $this->input->get('date');
        $target_date = !empty($input_date) ? $input_date : $min_date;
        $current_day = strtolower(date('l', strtotime($target_date)));

        // Fetch Patient Working Plan dynamically from ea_settings (fallback to company_working_plan)
        $company_plan_json = setting('company_working_plan');
        $company_plan      = !empty($company_plan_json) ? json_decode($company_plan_json, true) : [];

        $patient_plan_json = setting('patient_working_plan');
        $patient_schedule  = !empty($patient_plan_json) ? json_decode($patient_plan_json, true) : $company_plan;

        $time_slots = [];

        // Block today, past dates, and dates beyond 2 weeks
        $is_valid_date_range = ($target_date >= $min_date && $target_date <= $max_date);

        if (
            $is_valid_date_range &&
            isset($patient_schedule[$current_day]) &&
            is_array($patient_schedule[$current_day]) &&
            !empty($patient_schedule[$current_day]['start']) &&
            !empty($patient_schedule[$current_day]['end'])
        ) {
            $this->db->where('DATE(start_datetime)', $target_date);
            $this->db->where_not_in('status', ['Canceled', 'canceled', 'CANCELED']);
            $existing_appointments = $this->db->get('ea_appointments')->result_array();

            $start_time = $patient_schedule[$current_day]['start'];
            $end_time   = $patient_schedule[$current_day]['end'];
            $breaks     = !empty($patient_schedule[$current_day]['breaks'])
                ? $patient_schedule[$current_day]['breaks']
                : ($company_plan[$current_day]['breaks'] ?? []);

            $current_time = strtotime($start_time);
            $last_time    = strtotime($end_time);

            while ($current_time < $last_time) {
                if ($current_time >= strtotime('10:00') && $current_time < strtotime('10:30')) {
                    $current_time = strtotime('10:30');
                    if ($current_time >= $last_time) {
                        break;
                    }
                    continue;
                }

                $active_break = null;
                foreach ($breaks as $break) {
                    $break_start = strtotime($break['start']);
                    $break_end   = strtotime($break['end']);

                    if ($current_time >= $break_start && $current_time < $break_end) {
                        $active_break = $break;
                        break;
                    }
                }

                if ($active_break) {
                    $next_time  = strtotime($active_break['end']);
                    $slot_start = date('H:i', strtotime($active_break['start']));
                    $slot_end   = date('H:i', strtotime($active_break['end']));

                    $time_slots[] = [
                        'start'     => $slot_start,
                        'end'       => $slot_end,
                        'label'     => $slot_start . ' - ' . $slot_end,
                        'available' => false,
                        'status'    => 'break',
                        'type'      => 'none',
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
                    $slot_end   = date('H:i', $next_time);

                    if ($slot_start === $slot_end) {
                        $current_time = $next_time;
                        continue;
                    }

                    $slot_start_dt = $target_date . ' ' . $slot_start . ':00';
                    $slot_end_dt   = $target_date . ' ' . $slot_end . ':00';
                    $is_booked     = false;

                    foreach ($existing_appointments as $appt) {
                        if ($slot_start_dt < $appt['end_datetime'] && $slot_end_dt > $appt['start_datetime']) {
                            $is_booked = true;
                            break;
                        }
                    }

                    $is_available = !$is_booked;
                    $status       = $is_booked ? 'booked' : 'available';

                    // Define Slot Type ('video' or 'in-clinic')
                    $slot_type = ($current_time < strtotime('10:00')) ? 'video' : 'in-clinic';

                    $time_slots[] = [
                        'start'     => $slot_start,
                        'end'       => $slot_end,
                        'label'     => $slot_start . ' - ' . $slot_end,
                        'available' => $is_available,
                        'status'    => $status,
                        'type'      => $slot_type,
                    ];
                }

                $current_time = $next_time;
            }
        }

        if (!empty($input_date)) {
            echo json_encode($time_slots);
            exit;
        }

        $data['time_slots']          = $time_slots;
        $data['available_providers'] = $this->providers_model->get_available_providers();

        $this->load->view('pages/appointment_form', $data);
    }

    public function frontend($path = 'index.html', ...$subpath)
    {
        if (!empty($subpath)) {
            $path = implode('/', array_merge([$path], $subpath));
        }

        if (!preg_match('/\A(?:[a-z0-9-]+\.html|assets\/(?:css\/styles\.css|js\/main\.js))\z/', $path)) {
            show_404();
            return;
        }

        $content_types = [
            'html' => 'text/html',
            'css' => 'text/css',
            'js' => 'application/javascript',
        ];

        $extension = pathinfo($path, PATHINFO_EXTENSION);
        $file_path = FCPATH . 'frontend/' . $path;

        if (!is_file($file_path)) {
            show_404();
            return;
        }

        $content = file_get_contents($file_path);

        if ($content === false) {
            show_error('Unable to load the frontend page.', 500);
            return;
        }

        $this->output->set_content_type($content_types[$extension], 'utf-8')->set_output($content);
    }

    public function appointment_request()
    {
        redirect(base_url('appointment-request'));
    }

    public function redirect_frontend($path = 'index.html', ...$subpath)
    {
        if (!empty($subpath)) {
            $path = implode('/', array_merge([$path], $subpath));
        }

        $redirects = [
            'index.html' => '',
            'appointments.html' => 'appointment-request',
            'appointment-confirmation.html' => 'appointment-confirmation',
            'about.html' => 'about',
            'about-drsahu.html' => 'about-drsahu',
            'locations.html' => 'locations',
            'location-gk1.html' => 'location-gk1',
            'online-consultation.html' => 'online-consultation',
            'online-consultation-manual.html' => 'online-consultation-manual',
            'enquiries.html' => 'enquiries',
            'disclaimer.html' => 'disclaimer',
            'assets/css/styles.css' => 'assets/css/styles.css',
            'assets/js/main.js' => 'assets/js/main.js',
        ];

        if (!isset($redirects[$path])) {
            show_404();
            return;
        }

        if ($path === 'index.html') {
            redirect(base_url());
            return;
        }

        redirect(base_url($redirects[$path]));
    }

    public function search_customer_ajax()
    {
        $phone = $this->input->get('phone');
        if (!empty($phone)) {
            $this->db->like('phone_number', $phone);
            $customers = $this->db->get('users')->result_array();
            echo json_encode($customers);
        } else {
            echo json_encode([]);
        }
    }

    public function submit_appointment()
    {
        $customer_type               = request('customer_type');
        $existing_customer_id        = request('existing_customer_id');
        $patient_name                = trim((string) request('first_name'));
        $contact_name                = trim((string) request('last_name'));
        $booking_for_another_patient = (string) request('booking_for_another_patient') === '1';
        $email                       = request('email');
        $phone                       = trim((string) request('phone'));
        $provider_id                 = request('id_users_provider');
        $appointment_date            = request('appointment_date');
        $appointment_time            = request('appointment_time');
        $appointment_type            = request('appointment_type');
        $note                        = request('note');

        if (empty($provider_id) || empty($appointment_date) || empty($appointment_time) || empty($phone) || empty($appointment_type)) {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Please fill in all required fields.',
                ]));
        }

        // Enforce Tomorrow onwards till 2 weeks on backend as well
        $min_date = date('Y-m-d', strtotime('+1 day'));
        $max_date = date('Y-m-d', strtotime('+14 days'));

        if ($appointment_date < $min_date || $appointment_date > $max_date) {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Appointments can only be booked from tomorrow up to 2 weeks in advance.',
                ]));
        }

        // 2-Week Window Booking Limit Check
        $window_start = date('Y-m-d') . ' 00:00:00';
        $window_end   = date('Y-m-d', strtotime('+14 days')) . ' 23:59:59';

        $this->load->database();

        $this->db->from('ea_appointments');
        $this->db->join('ea_users', 'ea_users.id = ea_appointments.id_users_customer');
        $this->db->where('ea_users.phone_number', $phone);
        $this->db->where('ea_appointments.start_datetime >=', $window_start);
        $this->db->where('ea_appointments.start_datetime <=', $window_end);
        $this->db->where_not_in('ea_appointments.status', ['Canceled', 'canceled', 'CANCELED']);

        $existing_bookings_count = $this->db->count_all_results();

        // Hard limit: Never more than 2 appointments in 2 weeks for the same phone number
        if ($existing_bookings_count >= 2) {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Maximum 2 appointments are allowed within a 2-week window for this phone number.',
                ]));
        }

        // Normal limit: Only 1 appointment in 2 weeks unless "Booking for another patient / contact" is checked
        if ($existing_bookings_count >= 1 && !$booking_for_another_patient) {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Only 1 appointment is allowed per phone number in a 2-week window. To book for another patient, please tick "Booking for another patient / contact".',
                ]));
        }

        $this->load->model('customers_model');
        $this->load->model('appointments_model');
        $this->load->model('services_model');

        $services   = $this->services_model->get_available_services();
        $service_id = !empty($services) ? $services[0]['id'] : 5;

        $customer_data = [
            'first_name'   => $patient_name,
            'last_name'    => !empty($contact_name) ? $contact_name : $patient_name,
            'email'        => $email,
            'phone_number' => $phone,
            'notes'        => $note,
        ];

        $customer_id = $this->customers_model->save($customer_data);

        if (empty($customer_id)) {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Could not process customer data.',
                ]));
        }

        if ($customer_id) {
            $this->db->where('id', $customer_id)->update('ea_users', ['created_by' => $customer_id]);
        }

        $start_datetime = $appointment_date . ' ' . $appointment_time . ':00';
        $end_datetime   = date('Y-m-d H:i:s', strtotime('+15 minutes', strtotime($start_datetime)));

        $has_conflict = $this->appointments_model->has_provider_conflict(
            (int) $provider_id,
            $start_datetime,
            $end_datetime
        );

        if ($has_conflict) {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'The selected time slot is already booked. Please choose another slot.',
                ]));
        }

        $appointment_data = [
            'start_datetime'    => $start_datetime,
            'end_datetime'      => $end_datetime,
            'is_unavailability' => 0,
            'id_users_provider' => $provider_id,
            'id_users_customer' => $customer_id,
            'id_services'       => $service_id,
            'notes'             => $note,
            'status'            => 'Booked',
            'appointment_type'  => $appointment_type,
            'created_by'        => $customer_id,
        ];

        $appointment_id = $this->appointments_model->save($appointment_data);

        if (!empty($appointment_id)) {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => true,
                    'message' => 'Your appointment has been successfully booked!',
                ]));
        } else {
            return $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Failed to save the appointment.',
                ]));
        }
    }
}
