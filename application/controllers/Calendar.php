<?php defined('BASEPATH') or exit('No direct script access allowed');

use GuzzleHttp\Client;
use Sabre\VObject\Component\VEvent;
use Sabre\VObject\Reader;

/* ----------------------------------------------------------------------------
 * Easy!Appointments - Online Appointment Scheduler
 *
 * @package    EasyAppointments
 * @author     A.Tselegidis <alextselegidis@gmail.com>
 * @copyright  Copyright (c) Alex Tselegidis
 * @license    https://opensource.org/licenses/GPL-3.0 - GPLv3
 * @link       https://easyappointments.org
 * @since      v1.5.0
 * ---------------------------------------------------------------------------- */

/**
 * Calendar controller.
 *
 * Handles calendar related operations.
 *
 * @package Controllers
 */
class Calendar extends EA_Controller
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
        'timezone',
        'language',
        'notes',
        'custom_field_1',
        'custom_field_2',
        'custom_field_3',
        'custom_field_4',
        'custom_field_5',
        'created_by',
    ];

    public array $optional_customer_fields = [
        //
    ];

     public array $allowed_appointment_fields = [
        'id',
        'start_datetime',
        'end_datetime',
        'location',
        'meeting_link',
        'notes',
        'color',
        'status',
        'appointment_type',
        'is_unavailability',
        'id_users_provider',
        'id_users_customer',
        'id_services',
        'patient_type',
        'created_by',
    ];

    public array $optional_appointment_fields = [
        //
    ];

    /**
     * Calendar constructor.
     */
    public function __construct()
    {
        parent::__construct();

        $this->load->model('appointments_model');
        $this->load->model('unavailabilities_model');
        $this->load->model('blocked_periods_model');
        $this->load->model('customers_model');
        $this->load->model('services_model');
        $this->load->model('providers_model');
        $this->load->model('roles_model');

        $this->load->library('accounts');
        $this->load->library('google_sync');
        $this->load->library('notifications');
        $this->load->library('synchronization');
        $this->load->library('timezones');
        $this->load->library('webhooks_client');
        $this->load->library('permissions');
        $this->load->library('jitsi_client');
        $this->load->library('whatsapp_lib');
    }

    /**
     * Render the calendar page and display the selected appointment.
     *
     * This method will call the "index" callback to handle the page rendering.
     *
     * @param string $appointment_hash Appointment hash.
     */
    public function reschedule(string $appointment_hash): void
    {
        $this->index($appointment_hash);
    }

    /**
     * Display the main backend page.
     *
     * This method displays the main backend page. All login permission can view this page which displays a calendar
     * with the events of the selected provider or service. If a user has more privileges he will see more menus at the
     * top of the page.
     *
     * @param string $appointment_hash Appointment hash.
     */
    public function index(string $appointment_hash = ''): void
    {
        method('get');

        session([
            'dest_url' => site_url('calendar/index' . (!empty($appointment_hash) ? '/' . $appointment_hash : '')),
        ]);

        $user_id = session('user_id');

        if (cannot('view', PRIV_APPOINTMENTS)) {
            if ($user_id) {
                abort(403, 'Forbidden');
            }

            redirect('login');

            return;
        }

        $role_slug = session('role_slug');

        $user = $this->users_model->find($user_id);

        $secretary_providers = [];

        if ($role_slug === DB_SLUG_SECRETARY) {
            $secretary = $this->secretaries_model->find(session('user_id'));

            $secretary_providers = $secretary['providers'];
        }

        $edit_appointment = null;

        if (!empty($appointment_hash)) {
            $occurrences = $this->appointments_model->get(['hash' => $appointment_hash]);

            if ($appointment_hash !== '' && !empty($occurrences)) {
                $edit_appointment = $occurrences[0];

                $this->appointments_model->load($edit_appointment, ['customer']);
            }
        }

        $privileges = $this->roles_model->get_permissions_by_slug($role_slug);

        $available_providers = $this->providers_model->get_available_providers();

        if ($role_slug === DB_SLUG_PROVIDER) {
            $available_providers = array_values(
                array_filter($available_providers, function ($available_provider) use ($user_id) {
                    return (int) $available_provider['id'] === (int) $user_id;
                }),
            );
        }

        if ($role_slug === DB_SLUG_SECRETARY) {
            $available_providers = array_values(
                array_filter($available_providers, function ($available_provider) use ($secretary_providers) {
                    return in_array($available_provider['id'], $secretary_providers);
                }),
            );
        }

        $available_services = $this->services_model->get_available_services();

        // Filter services to only include those that can be served by at least one available provider
        $provider_service_ids = [];
        foreach ($available_providers as $provider) {
            foreach ($provider['services'] as $service_id) {
                $provider_service_ids[$service_id] = true;
            }
        }

        $available_services = array_values(
            array_filter($available_services, function ($service) use ($provider_service_ids) {
                return isset($provider_service_ids[$service['id']]);
            }),
        );

        $calendar_view = request('view', $user['settings']['calendar_view']);

        $appointment_status_options = setting('appointment_status_options');

        $customers = $this->customers_model->get(null, 50, null, 'update_datetime DESC');

        if (setting('limit_customer_access') && $role_slug === DB_SLUG_PROVIDER) {
            // Only include the customers that the provider is supposed to see (they had past booking together)
            $CI = $this;

            $customers = array_values(
                array_filter($customers, function ($customer) use ($user_id, $CI) {
                    if (!$CI->permissions->has_customer_access($user_id, $customer['id'])) {
                        return false;
                    }

                    return true;
                }),
            );
        }
        

        script_vars([
            'user_id' => $user_id,
            'role_slug' => $role_slug,
            'date_format' => setting('date_format'),
            'time_format' => setting('time_format'),
            'first_weekday' => setting('first_weekday'),
            'company_working_plan' => setting('company_working_plan'),
            'timezones' => $this->timezones->to_array(),
            'privileges' => $privileges,
            'calendar_view' => $calendar_view,
            'available_providers' => filter_sensitive_users_data($available_providers),
            'available_services' => $available_services,
            'secretary_providers' => $secretary_providers,
            'edit_appointment' => $edit_appointment,
            'google_sync_feature' => filter_var(
                setting('google_sync_feature') ?: config('google_sync_feature'),
                FILTER_VALIDATE_BOOLEAN,
            ),
            'customers' => $customers,
            'default_language' => setting('default_language'),
            'default_timezone' => setting('default_timezone'),
        ]);

        html_vars([
            'page_title' => lang('calendar'),
            'active_menu' => PRIV_APPOINTMENTS,
            'user_display_name' => $this->accounts->get_user_display_name($user_id),
            'timezone' => session('timezone'),
            'timezones' => $this->timezones->to_array(),
            'grouped_timezones' => $this->timezones->to_grouped_array(),
            'privileges' => $privileges,
            'calendar_view' => $calendar_view,
            'available_providers' => filter_sensitive_users_data($available_providers),
            'available_services' => $available_services,
            'secretary_providers' => $secretary_providers,
            'appointment_status_options' => json_decode($appointment_status_options, true) ?? [],
            'require_first_name' => setting('require_first_name'),
            'require_last_name' => setting('require_last_name'),
            'require_email' => setting('require_email'),
            'require_phone_number' => setting('require_phone_number'),
            'require_address' => setting('require_address'),
            'require_city' => setting('require_city'),
            'require_zip_code' => setting('require_zip_code'),
            'require_notes' => setting('require_notes'),
        ]);

        $this->load->view('pages/calendar');
    }
    



    /**
     * Save appointment changes that are made from the backend calendar page.
     */
    public function save_appointment(): void
    {
        try {
            method('post');

            check('customer_data', 'array|null');
            check('appointment_data', 'array');
            check('notify_users', 'bool|null');
            check('force_save', 'bool|null');

            $customer_data = request('customer_data');

            $appointment_data = request('appointment_data');

            $notify_users = filter_var(request('notify_users', true), FILTER_VALIDATE_BOOLEAN);

            $force_save = filter_var(request('force_save', false), FILTER_VALIDATE_BOOLEAN);

            $this->check_event_permissions((int) $appointment_data['id_users_provider']);

            // Save customer changes to the database.
            if ($customer_data) {
                $customer = $customer_data;
                if (empty($customer['id'])) {
                    $customer['created_by'] = session('user_id');
                }

                $required_permissions = !empty($customer['id'])
                    ? can('add', PRIV_CUSTOMERS)
                    : can('edit', PRIV_CUSTOMERS);

                if (!$required_permissions) {
                    throw new RuntimeException('You do not have the required permissions for this task.');
                }

                $this->customers_model->only($customer, $this->allowed_customer_fields);

                $this->customers_model->optional($customer, $this->optional_customer_fields);

                // Reuse existing customers by email (same behavior as public booking).
                if (empty($customer['id']) && $this->customers_model->exists($customer)) {
                    $customer['id'] = $this->customers_model->find_record_id($customer);
                }

                $customer['id'] = $this->customers_model->save($customer);
            }

            // Save appointment changes to the database.
            $manage_mode = !empty($appointment_data['id']);

            if ($appointment_data) {
                $appointment = $appointment_data;
                if (empty($appointment['id'])) {
                        $appointment['created_by'] = session('user_id');
                    }

                $required_permissions = !empty($appointment['id'])
                    ? can('add', PRIV_APPOINTMENTS)
                    : can('edit', PRIV_APPOINTMENTS);

                if (!$required_permissions) {
                    throw new RuntimeException('You do not have the required permissions for this task.');
                }

                // If the appointment does not contain the customer record id, then it means that is going to be inserted.

                if (!isset($appointment['id_users_customer'])) {
                    $appointment['id_users_customer'] = $customer['id'] ?? $customer_data['id'];
                }

                // Ensure default appointment_type if not provided
                if (empty($appointment['appointment_type'])) {
                    $appointment['appointment_type'] = 'in-clinic';
                }
                
                if (empty($appointment['patient_type'])) {
                        $appointment['patient_type'] = 'Old';
                }

                // Check if the provider has a conflicting appointment at the selected time
                $exclude_appointment_id = !empty($appointment['id']) ? (int) $appointment['id'] : null;

                $has_conflict = $this->appointments_model->has_provider_conflict(
                    (int) $appointment['id_users_provider'],
                    $appointment['start_datetime'],
                    $appointment['end_datetime'],
                    $exclude_appointment_id,
                );

                if ($has_conflict && !$force_save) {
                    json_response([
                        'success' => false,
                        'conflict' => true,
                        'message' => lang('provider_has_conflicting_appointment'),
                    ]);
                    return;
                }

                if ($manage_mode && !empty($appointment['id'])) {
                    $this->synchronization->remove_appointment_on_provider_change($appointment['id']);
                }

                // Jitsi integration: if enabled and meeting_link is empty, generate a Jitsi meeting link
                if (setting('jitsi_enabled') === '1' && empty($appointment['meeting_link'])) {
                    $appointment['meeting_link'] = $this->jitsi_client->generate_link();
                }

                $this->appointments_model->only($appointment, $this->allowed_appointment_fields);

                $this->appointments_model->optional($appointment, $this->optional_appointment_fields);

                $appointment['id'] = $this->appointments_model->save($appointment);
            }

            if (empty($appointment['id'])) {
                throw new RuntimeException('The appointment ID is not available.');
            }

            // --- LOG APPOINTMENT SAVE ---
            // $action_label = $manage_mode ? 'Updated Appointment (Backend)' : 'Created Appointment (Backend)';
            // $this->log_appointment_action((int)$appointment['id'], $action_label);
            
            $start = $appointment['start_datetime'] ?? '';
            $end = $appointment['end_datetime'] ?? '';

            $action_label = $manage_mode 
                ? "Updated Appointment (Backend) for {$start} to {$end}" 
                : "Created Appointment (Backend) for {$start} to {$end}";

            $this->log_appointment_action((int)$appointment['id'], $action_label);

            $appointment = $this->appointments_model->find($appointment['id']);
            $provider = $this->providers_model->find($appointment['id_users_provider']);
            $customer = $this->customers_model->find($appointment['id_users_customer']);
            $service = $this->services_model->find($appointment['id_services']);

            $company_color = setting('company_color');

            $settings = [
                'company_name' => setting('company_name'),
                'company_link' => setting('company_link'),
                'company_email' => setting('company_email'),
                'company_color' =>
                !empty($company_color) && $company_color != DEFAULT_COMPANY_COLOR ? $company_color : null,
                'date_format' => setting('date_format'),
                'time_format' => setting('time_format'),
            ];

            $this->synchronization->sync_appointment_saved($appointment, $service, $provider, $customer, $settings);

            // if ($notify_users) {
            //     $this->notifications->notify_appointment_saved(
            //         $appointment,
            //         $service,
            //         $provider,
            //         $customer,
            //         $settings,
            //         $manage_mode,
            //     );
            // }

            $this->webhooks_client->trigger(WEBHOOK_APPOINTMENT_SAVE, $appointment);

            // Trigger Professional WhatsApp Library cleanly
            // try {
            //     if ($notify_users && !empty($customer['phone_number'])) {
            //         $this->whatsapp_lib->send_appointment_template($appointment, $customer, $provider, $service);
            //     }
            // } catch (Exception $e) {
            //     // Suppress exception
            // }

            json_response([
                'success' => true,
            ]);
        } catch (Throwable $e) {
            json_exception($e);
        }
    }

    private function check_event_permissions(int $provider_id): void
    {
        $user_id = (int) session('user_id');
        $role_slug = session('role_slug');

        if (
            $role_slug === DB_SLUG_SECRETARY &&
            !$this->secretaries_model->is_provider_supported($user_id, $provider_id)
        ) {
            abort(403);
        }

        if ($role_slug === DB_SLUG_PROVIDER && $user_id !== $provider_id) {
            abort(403);
        }
    }

    /**
     * Delete appointment from the database.
     *
     * This method deletes an existing appointment from the database. Once this action is finished it cannot be undone.
     * Notification emails are send to both provider and customer and the delete action is executed to the Google
     * Calendar account of the provider, if the "google_sync" setting is enabled.
     */
    public function delete_appointment(): void
    {
        try {
            method('post');

            if (cannot('delete', 'appointments')) {
                throw new RuntimeException('You do not have the required permissions for this task.');
            }

            check('appointment_id', 'numeric');
            check('cancellation_reason', 'string|null');
            check('notify_users', 'bool|null');

            $appointment_id = request('appointment_id');
            $cancellation_reason = (string) request('cancellation_reason');
            $notify_users = filter_var(request('notify_users', true), FILTER_VALIDATE_BOOLEAN);

            if (empty($appointment_id)) {
                throw new InvalidArgumentException('No appointment id provided.');
            }

            // Store appointment data for later use in this method.
            $appointment = $this->appointments_model->find($appointment_id);

            $this->check_event_permissions((int) $appointment['id_users_provider']);

            $provider = $this->providers_model->find($appointment['id_users_provider']);
            $customer = $this->customers_model->find($appointment['id_users_customer']);
            $service = $this->services_model->find($appointment['id_services']);

            $company_color = setting('company_color');

            $settings = [
                'company_name' => setting('company_name'),
                'company_email' => setting('company_email'),
                'company_link' => setting('company_link'),
                'company_color' =>
                !empty($company_color) && $company_color != DEFAULT_COMPANY_COLOR ? $company_color : null,
                'date_format' => setting('date_format'),
                'time_format' => setting('time_format'),
            ];

            // Delete appointment record from the database.
            $this->appointments_model->delete($appointment_id);

            // --- LOG APPOINTMENT DELETE ---
            $this->log_appointment_action((int)$appointment_id, 'Deleted Appointment', "Reason: " . ($cancellation_reason ?: 'None'));

            if ($notify_users) {
                $this->notifications->notify_appointment_deleted(
                    $appointment,
                    $service,
                    $provider,
                    $customer,
                    $settings,
                    $cancellation_reason,
                );
            }

            $this->synchronization->sync_appointment_deleted($appointment, $provider);

            $this->webhooks_client->trigger(WEBHOOK_APPOINTMENT_DELETE, $appointment);

            json_response([
                'success' => true,
            ]);
        } catch (Throwable $e) {
            json_exception($e);
        }
    }
    
    
    public function cancel_appointment(): void
    {
        try {
            $appointment_id = request('appointment_id');
            $start_datetime = request('start_datetime');
        $end_datetime = request('end_datetime');
            $cancellation_reason = (string) request('cancellation_reason');
            $notify_users = filter_var(request('notify_users', false), FILTER_VALIDATE_BOOLEAN);

            if (empty($appointment_id)) {
                throw new Exception('Appointment ID nahi mili.');
            }

            // 1. Appointment data fetch karein
            $appointment = $this->appointments_model->find($appointment_id);

            // 2. Status update karein
            $appointment['is_canceled'] = 1;
            $appointment['status'] = 'Canceled';

            // 3. Database me save kar dein
            $this->appointments_model->save($appointment);

            $start_val = $start_datetime ?: 'N/A';
        $end_val = $end_datetime ?: 'N/A';
        $reason_val = $cancellation_reason ?: 'None';

        $log_msg = "Canceled (Slot: {$start_val} to {$end_val}). Reason: {$reason_val}";

            $this->log_appointment_action((int)$appointment_id, $log_msg);

            // 4. Success response
            json_response([
                'success' => true,
            ]);
        } catch (Throwable $e) {
            json_exception($e);
        }
    }

    /**
     * Insert of update unavailability to database.
     */
    public function save_unavailability(): void
    {
        try {
            method('post');

            check('unavailability', 'array');

            // Check privileges
            $unavailability = request('unavailability');

            $required_permissions = !isset($unavailability['id'])
                ? can('add', PRIV_APPOINTMENTS)
                : can('edit', PRIV_APPOINTMENTS);

            if (!$required_permissions) {
                throw new RuntimeException('You do not have the required permissions for this task.');
            }

            $provider_id = (int) $unavailability['id_users_provider'];

            $this->check_event_permissions($provider_id);

            $provider = $this->providers_model->find($provider_id);

            $unavailability_id = $this->unavailabilities_model->save($unavailability);

            $unavailability = $this->unavailabilities_model->find($unavailability_id);

            $this->synchronization->sync_unavailability_saved($unavailability, $provider);

            $this->webhooks_client->trigger(WEBHOOK_UNAVAILABILITY_SAVE, $unavailability);

            json_response([
                'success' => true,
                'warnings' => $warnings ?? [],
            ]);
        } catch (Throwable $e) {
            json_exception($e);
        }
    }

    /**
     * Delete an unavailability from database.
     */
    public function delete_unavailability(): void
    {
        method('post');
        try {
            if (cannot('delete', PRIV_APPOINTMENTS)) {
                throw new RuntimeException('You do not have the required permissions for this task.');
            }

            check('unavailability_id', 'numeric');

            $unavailability_id = request('unavailability_id');

            $unavailability = $this->unavailabilities_model->find($unavailability_id);

            $this->check_event_permissions((int) $unavailability['id_users_provider']);

            $provider = $this->providers_model->find($unavailability['id_users_provider']);

            $this->unavailabilities_model->delete($unavailability_id);

            $this->synchronization->sync_unavailability_deleted($unavailability, $provider);

            $this->webhooks_client->trigger(WEBHOOK_UNAVAILABILITY_DELETE, $unavailability);

            json_response([
                'success' => true,
            ]);
        } catch (Throwable $e) {
            json_exception($e);
        }
    }

    /**
     * Insert or update working plan exceptions to database.
     */
    public function save_working_plan_exception(): void
    {
        try {
            method('post');

            if (cannot('edit', PRIV_USERS)) {
                throw new RuntimeException('You do not have the required permissions for this task.');
            }

            check('working_plan_exception', 'array');
            check('provider_id', 'numeric');

            $working_plan_exception = request('working_plan_exception');

            $provider_id = request('provider_id');

            $exception_id = $this->providers_model->save_working_plan_exception($provider_id, $working_plan_exception);

            json_response([
                'success' => true,
                'id' => $exception_id,
            ]);
        } catch (Throwable $e) {
            json_exception($e);
        }
    }

    /**
     * Delete a working plan exception from database.
     */
    public function delete_working_plan_exception(): void
    {
        try {
            method('post');

            if (cannot('edit', PRIV_USERS)) {
                throw new RuntimeException('You do not have the required permissions for this task.');
            }

            check('exception_id', 'numeric');
            check('provider_id', 'numeric');

            $exception_id = request('exception_id');

            $provider_id = request('provider_id');

            $this->load->model('working_plan_exceptions_model');
            $this->working_plan_exceptions_model->delete($exception_id);

            json_response([
                'success' => true,
            ]);
        } catch (Throwable $e) {
            json_exception($e);
        }
    }
    
     public function get_indian_festival_holidays(): void
    {
        method('get');

        if (!can('view', PRIV_APPOINTMENTS)) {
            abort(403, 'Forbidden');
        }

        try {
            $cache_directory = rtrim((string) $this->config->item('cache_path'), '/\\');
            $cache_file = $cache_directory . DIRECTORY_SEPARATOR . 'indian-festival-holidays.json';
            $holidays = null;

            if (is_file($cache_file) && filemtime($cache_file) >= time() - 86400) {
                $cached_holidays = json_decode((string) @file_get_contents($cache_file), true);

                if (is_array($cached_holidays) && !empty($cached_holidays)) {
                    $holidays = $cached_holidays;
                }
            }

            if ($holidays === null) {
                $client = new Client([
                    'connect_timeout' => 10,
                    'timeout' => 20,
                ]);

                $response = $client->get(
                    'https://calendar.google.com/calendar/ical/en.indian%23holiday%40group.v.calendar.google.com/public/basic.ics',
                );

                $calendar = Reader::read((string) $response->getBody());
                $holidays = [];

                foreach ($calendar->VEVENT as $event) {
                    /** @var VEvent $event */
                    $start_dates = $event->select('DTSTART');
                    $summaries = $event->select('SUMMARY');

                    if (empty($start_dates) || empty($summaries)) {
                        continue;
                    }

                    $name = trim($summaries[0]->getValue());

                    if ($name === '') {
                        continue;
                    }

                    $holidays[] = [
                        'date' => $start_dates[0]->getDateTime()->format('Y-m-d'),
                        'name' => $name,
                    ];
                }

                usort($holidays, static fn (array $first, array $second): int => strcmp($first['date'], $second['date']));

                if (!empty($holidays) && is_dir($cache_directory) && is_writable($cache_directory)) {
                    $encoded_holidays = json_encode($holidays, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

                    if ($encoded_holidays !== false) {
                        @file_put_contents($cache_file, $encoded_holidays, LOCK_EX);
                    }
                }
            }

            json_response($holidays);
        } catch (Throwable $e) {
            log_message('error', 'Failed to load the Indian festival calendar: ' . $e->getMessage());
            json_response([]);
        }
    }

    /**
     * Get Calendar Events
     *
     * This method will return all the calendar events within a specified period.
     */
        /**
     * Get Calendar Events (Optimized Batch Queries - Zero N+1 Lag)
     */
    public function get_calendar_appointments_for_table_view(): void
    {
        try {
            method('post');

            if (!can('view', PRIV_APPOINTMENTS)) {
                throw new RuntimeException('You do not have the required permissions for this task.');
            }

            check('start_date', 'date');
            check('end_date', 'date');

            $raw_start = request('start_date');$raw_end   = request('end_date');
            $start_date =$raw_start . ' 00:00:00';
            $end_date   =$raw_end . ' 23:59:59';

            $user_id   = (int) session('user_id');$role_slug = session('role_slug');

            $secretary_providers = [];
            if ($role_slug === DB_SLUG_SECRETARY) {$secretary = $this->secretaries_model->find($user_id);
                $secretary_providers = array_map('intval',$secretary['providers'] ?? []);
            }

            // 1. Fetch Appointments in Range
            $appointments =$this->appointments_model->get([
                'start_datetime >=' => $start_date,
                'start_datetime <=' => $end_date,
            ]);

            // 2. Fetch Unavailabilities overlapping Range
            $unavailabilities =$this->unavailabilities_model->get([
                'start_datetime <=' => $end_date,
                'end_datetime >='   => $start_date,
            ]);

            // Role-based filtering pehle hi kar dein taaki extra rows par lookup na ho
            if ($role_slug === DB_SLUG_PROVIDER) {
                $appointments = array_values(array_filter($appointments, static fn ($a) => (int)$a['id_users_provider'] === $user_id));$unavailabilities = array_values(array_filter($unavailabilities, static fn ($u) => (int) $u['id_users_provider'] ===$user_id));
            } elseif ($role_slug === DB_SLUG_SECRETARY) {
                $appointments = array_values(array_filter($appointments, static fn ($a) => in_array((int)$a['id_users_provider'], $secretary_providers, true)));$unavailabilities = array_values(array_filter($unavailabilities, static fn ($u) => in_array((int) $u['id_users_provider'],$secretary_providers, true)));
            }

            // 3. Batch IDs collect karein (N+1 queries khatam karne ke liye)
            $user_ids    = [];
            $service_ids = [];$creator_ids = [];

            foreach ($appointments as$apt) {
                if (!empty($apt['id_users_provider'])) {
                    $user_ids[] = (int)$apt['id_users_provider'];
                }
                if (!empty($apt['id_users_customer'])) {
                    $user_ids[] = (int)$apt['id_users_customer'];
                }
                if (!empty($apt['id_services'])) {
                    $service_ids[] = (int)$apt['id_services'];
                }
                if (!empty($apt['created_by']) && (int) $apt['created_by'] !== (int)$apt['id_users_customer']) {
                    $creator_ids[] = (int)$apt['created_by'];
                }
            }

            foreach ($unavailabilities as$unav) {
                if (!empty($unav['id_users_provider'])) {
                    $user_ids[] = (int)$unav['id_users_provider'];
                }
            }

            $user_ids    = array_values(array_unique($user_ids));
            $service_ids = array_values(array_unique($service_ids));
            $creator_ids = array_values(array_unique($creator_ids));

            // Single query for all Customers & Providers
            $users_map = [];
            if (!empty($user_ids)) {
                $user_rows =$this->db
                    ->select('id, first_name, last_name, email, phone_number, address, city, zip_code, timezone, language, notes')
                    ->from('ea_users')
                    ->where_in('id', $user_ids)
                    ->get()
                    ->result_array();

                foreach ($user_rows as $u) {$users_map[(int) $u['id']] =$u;
                }
            }

            // Single query for all Services
            $services_map = [];
            if (!empty($service_ids)) {
                $service_rows =$this->db
                    ->select('id, name, duration, price, currency, location')
                    ->from('ea_services')
                    ->where_in('id', $service_ids)
                    ->get()
                    ->result_array();

                foreach ($service_rows as $s) {$services_map[(int) $s['id']] =$s;
                }
            }

            // Single query for all Creators + Roles
            $creators_map = [];
            if (!empty($creator_ids)) {
                $creator_rows =$this->db
                    ->select('ea_users.id, ea_users.first_name, ea_users.last_name, ea_roles.name AS role_name')
                    ->from('ea_users')
                    ->join('ea_roles', 'ea_roles.id = ea_users.id_roles', 'left')
                    ->where_in('ea_users.id', $creator_ids)
                    ->get()
                    ->result_array();

                foreach ($creator_rows as $c) {$creators_map[(int) $c['id']] =$c;
                }
            }

            // Fast O(1) memory mapping
            foreach ($appointments as &$appointment) {
                $prov_id = (int) ($appointment['id_users_provider'] ?? 0);
                $cust_id = (int) ($appointment['id_users_customer'] ?? 0);
                $serv_id = (int) ($appointment['id_services'] ?? 0);

                $appointment['provider'] =$users_map[$prov_id] ?? ['id' =>$prov_id, 'first_name' => '', 'last_name' => ''];
                $appointment['customer'] =$users_map[$cust_id] ?? ['id' =>$cust_id, 'first_name' => '', 'last_name' => ''];
                $appointment['service']  =$services_map[$serv_id] ?? ['id' =>$serv_id, 'name' => ''];

                $appointment['patient_type'] = !empty($appointment['patient_type'])
                    ? ucfirst($appointment['patient_type'])
                    : '';

                if (!empty($appointment['created_by'])) {
                    if ((int) $appointment['created_by'] ===$cust_id) {
                        $appointment['creator_name'] = 'Customer';$appointment['creator_role'] = 'Self Booked';
                    } else {
                        $creator = $creators_map[(int)$appointment['created_by']] ?? null;
                        $appointment['creator_name'] = $creator ? trim($creator['first_name']) : 'Unknown';
                        $appointment['creator_role'] =$creator['role_name'] ?? 'Staff';
                    }
                } else {
                    $appointment['creator_name'] = trim($appointment['provider']['first_name'] ?? '');$appointment['creator_role'] = 'Provider';
                }
            }
            unset($appointment);

            foreach ($unavailabilities as &$unavailability) {
                $prov_id = (int) ($unavailability['id_users_provider'] ?? 0);
                $unavailability['provider'] =$users_map[$prov_id] ?? ['id' =>$prov_id, 'first_name' => '', 'last_name' => ''];
            }
            unset($unavailability);

            // 4. Working Plan Exceptions & Blocked Periods
            $working_plan_exceptions =$this->db
                ->select('*')
                ->from('ea_working_plan_exceptions')
                ->where('start_date <=', $raw_end)
                ->where('end_date >=', $raw_start)
                ->get()
                ->result_array();

            $blocked_periods =$this->blocked_periods_model->get_for_period($raw_start,$raw_end);

            json_response([
                'appointments'            => $appointments,
                'unavailabilities'        => $unavailabilities,
                'working_plan_exceptions' => $working_plan_exceptions,
                'blocked_periods'         => $blocked_periods,
            ]);
        } catch (Throwable $e) {
            json_exception($e);
        }
    }


    /**
     * Get the registered appointments for the given date period and record.
     *
     * This method returns the database appointments and unavailability periods for the user selected date period and
     * record type (provider or service).
     */
    public function get_calendar_appointments(): void
    {
        try {
            method('post');

            if (cannot('view', PRIV_APPOINTMENTS)) {
                throw new RuntimeException('You do not have the required permissions for this task.');
            }

            check('record_id', 'string|numeric|null');
            check('filter_type', 'string|null');
            check('start_date', 'date');
            check('end_date', 'date');

            $record_id = request('record_id');

            $is_all = request('record_id') === FILTER_TYPE_ALL;

            $filter_type = request('filter_type');

            if (!$filter_type && !$is_all) {
                json_response([
                    'appointments' => [],
                    'unavailabilities' => [],
                ]);

                return;
            }

            // Validate filter_type to prevent SQL injection via column name
            $allowed_filter_types = [FILTER_TYPE_PROVIDER, FILTER_TYPE_SERVICE, FILTER_TYPE_ALL];
            if ($filter_type && !in_array($filter_type, $allowed_filter_types, true)) {
                throw new InvalidArgumentException('Invalid filter type provided.');
            }

            // Determine which column to filter by
            if ($filter_type == FILTER_TYPE_PROVIDER) {
                $where_id = 'id_users_provider';
            } elseif ($filter_type === FILTER_TYPE_SERVICE) {
                $where_id = 'id_services';
            } else {
                $where_id = 'id_users_provider'; // Default for FILTER_TYPE_ALL
            }

            // Validate record_id is numeric when not "all"
            if (!$is_all && !is_numeric($record_id)) {
                throw new InvalidArgumentException('Invalid record ID provided.');
            }

            // Get appointments using query builder for safety
            $start_date = request('start_date');
            $end_date = date('Y-m-d', strtotime(request('end_date') . ' +1 day'));

            // Build query using CodeIgniter's query builder for SQL injection protection
            $this->db->select('*');
            $this->db->from('appointments');

            if (!$is_all) {
                $this->db->where($where_id, $record_id);
            }

            $this->db->group_start();
            $this->db->group_start();
            $this->db->where('start_datetime >', $start_date);
            $this->db->where('start_datetime <', $end_date);
            $this->db->group_end();
            $this->db->or_group_start();
            $this->db->where('end_datetime >', $start_date);
            $this->db->where('end_datetime <', $end_date);
            $this->db->group_end();
            $this->db->or_group_start();
            $this->db->where('start_datetime <=', $start_date);
            $this->db->where('end_datetime >=', $end_date);
            $this->db->group_end();
            $this->db->group_end();

            $this->db->where('is_unavailability', 0);

            $response['appointments'] = $this->db->get()->result_array();

            foreach ($response['appointments'] as &$appointment) {
                $appointment['provider'] = $this->providers_model->find($appointment['id_users_provider']);
                $appointment['service'] = $this->services_model->find($appointment['id_services']);
                $appointment['customer'] = $this->customers_model->find($appointment['id_users_customer']);
            }

            unset($appointment);

            // Get unavailability periods (only for provider).
            $response['unavailabilities'] = [];

            if ($filter_type == FILTER_TYPE_PROVIDER || $is_all) {
                // Build query using CodeIgniter's query builder for SQL injection protection
                $this->db->select('*');
                $this->db->from('appointments');

                if (!$is_all) {
                    $this->db->where($where_id, $record_id);
                }

                $this->db->group_start();
                $this->db->group_start();
                $this->db->where('start_datetime >', $start_date);
                $this->db->where('start_datetime <', $end_date);
                $this->db->group_end();
                $this->db->or_group_start();
                $this->db->where('end_datetime >', $start_date);
                $this->db->where('end_datetime <', $end_date);
                $this->db->group_end();
                $this->db->or_group_start();
                $this->db->where('start_datetime <=', $start_date);
                $this->db->where('end_datetime >=', $end_date);
                $this->db->group_end();
                $this->db->group_end();

                $this->db->where('is_unavailability', 1);

                $response['unavailabilities'] = $this->db->get()->result_array();
            }

            $user_id = session('user_id');

            $role_slug = session('role_slug');

            // If the current user is a provider he must only see his own appointments.
            if ($role_slug === DB_SLUG_PROVIDER) {
                foreach ($response['appointments'] as $index => $appointment) {
                    if ((int) $appointment['id_users_provider'] !== (int) $user_id) {
                        unset($response['appointments'][$index]);
                    }
                }

                $response['appointments'] = array_values($response['appointments']);

                foreach ($response['unavailabilities'] as $index => $unavailability) {
                    if ((int) $unavailability['id_users_provider'] !== (int) $user_id) {
                        unset($response['unavailabilities'][$index]);
                    }
                }

                unset($unavailability);

                $response['unavailabilities'] = array_values($response['unavailabilities']);
            }

            // If the current user is a secretary he must only see the appointments of his providers.
            if ($role_slug === DB_SLUG_SECRETARY) {
                $providers = $this->secretaries_model->find($user_id)['providers'];

                foreach ($response['appointments'] as $index => $appointment) {
                    if (!in_array((int) $appointment['id_users_provider'], $providers)) {
                        unset($response['appointments'][$index]);
                    }
                }

                $response['appointments'] = array_values($response['appointments']);

                foreach ($response['unavailabilities'] as $index => $unavailability) {
                    if (!in_array((int) $unavailability['id_users_provider'], $providers)) {
                        unset($response['unavailabilities'][$index]);
                    }
                }

                $response['unavailabilities'] = array_values($response['unavailabilities']);
            }

            foreach ($response['unavailabilities'] as &$unavailability) {
                $unavailability['provider'] = $this->providers_model->find($unavailability['id_users_provider']);
            }

            unset($unavailability);

            // Add blocked periods to the response.
            $start_date = request('start_date');
            $end_date = request('end_date');
            $response['blocked_periods'] = $this->blocked_periods_model->get_for_period($start_date, $end_date);

            json_response($response);
        } catch (Throwable $e) {
            json_exception($e);
        }
    }

    public function update_check_status(): void
    {
        try {
            method('post');

            if (cannot('edit', PRIV_APPOINTMENTS)) {
                throw new RuntimeException('You do not have the required permissions for this task.');
            }

            $appointment_id = request('appointment_id');
            $start_datetime = $this->input->post('start_datetime');
            $end_datetime = $this->input->post('end_datetime');
            $check_type = request('check_type');
            
           
            $bp = $this->input->post('bp');
            $weight = $this->input->post('weight');

            if (empty($appointment_id)) {
                throw new InvalidArgumentException('No appointment ID provided.');
            }

           
            $appointment = $this->appointments_model->find($appointment_id);

            if (!$appointment) {
                throw new RuntimeException('Appointment not found.');
            }

            $this->check_event_permissions((int) $appointment['id_users_provider']);
            
           
            $update_data = [
                'check_type' => (int) $check_type
            ];
            
            
            if ($bp !== null && $bp !== '') {
                $update_data['bp'] = $bp;
            }
            if ($weight !== null && $weight !== '') {
                $update_data['weight'] = $weight;
            }

           
            $this->db->where('id', $appointment_id);
            $this->db->update('appointments', $update_data);

            $action_name = ((int) $check_type === 1) ? 'Checked In' : 'Checked Out';
            $log_message = "{$action_name} for {$start_datetime} to {$end_datetime}";
            
          
            if (!empty($bp) || !empty($weight)) {
                $log_message .= " (Vitals: BP-{$bp}, Wt-{$weight})";
            }
            
            $this->log_appointment_action((int)$appointment_id, $log_message);

            // Default message
            $response_message = ((int) $check_type === 1) ? 'Checked in successfully.' : 'Checked out successfully.';
            
            if (!empty($bp) && !empty($weight)) {
                $response_message = 'Vitals (BP & Weight) saved and Automatically Checked In successfully.';
            } elseif (!empty($bp)) {
                $response_message = 'Blood Pressure saved and Automatically Checked In successfully.';
            } elseif (!empty($weight)) {
                $response_message = 'Weight saved and Automatically Checked In successfully.';
            }

            json_response([
                'success' => true,
                'message' => $response_message
            ]);
        } catch (Throwable $e) {
            json_exception($e);
        }
    }


    /**
     * Export booked appointments report as CSV/Excel with Date Filtering.
     */
    public function export_excel(): void
    {
        try {
            method('get');

            if (cannot('view', PRIV_APPOINTMENTS)) {
                throw new RuntimeException('You do not have the required permissions for this task.');
            }

            $range = request('range');
            $custom_start = request('start_date');
            $custom_end = request('end_date');

            $start_datetime = null;
            $end_datetime = null;

            // Date filtering logic (Today, Yesterday, Tomorrow, This Week, Custom)
            if ($range === 'today') {
                $start_datetime = date('Y-m-d 00:00:00');
                $end_datetime = date('Y-m-d 23:59:59');
            } elseif ($range === 'yesterday') {
                $start_datetime = date('Y-m-d 00:00:00', strtotime('-1 day'));
                $end_datetime = date('Y-m-d 23:59:59', strtotime('-1 day'));
            } elseif ($range === 'tomorrow') {
                $start_datetime = date('Y-m-d 00:00:00', strtotime('+1 day'));
                $end_datetime = date('Y-m-d 23:59:59', strtotime('+1 day'));
            } elseif ($range === 'week') {
                $monday = strtotime('monday this week');
                $sunday = strtotime('sunday this week');
                $start_datetime = date('Y-m-d 00:00:00', $monday);
                $end_datetime = date('Y-m-d 23:59:59', $sunday);
            } elseif (!empty($custom_start) && !empty($custom_end)) {
                $start_datetime = $custom_start . ' 00:00:00';
                $end_datetime = $custom_end . ' 23:59:59';
            }

            // Query Builder use karke database se appointments fetch karein
            $this->db->select('*');
            $this->db->from('appointments');
            $this->db->where('is_unavailability', 0);

            if ($start_datetime && $end_datetime) {
                $this->db->where('start_datetime >=', $start_datetime);
                $this->db->where('start_datetime <=', $end_datetime);
            }

            $appointments = $this->db->get()->result_array();

            $user_id = session('user_id');
            $role_slug = session('role_slug');

            // Role-based filtering (Provider / Secretary)
            if ($role_slug === DB_SLUG_PROVIDER) {
                foreach ($appointments as $index => $appointment) {
                    if ((int) $appointment['id_users_provider'] !== (int) $user_id) {
                        unset($appointments[$index]);
                    }
                }
                $appointments = array_values($appointments);
            }

            if ($role_slug === DB_SLUG_SECRETARY) {
                $providers = $this->secretaries_model->find($user_id)['providers'];
                foreach ($appointments as $index => $appointment) {
                    if (!in_array((int) $appointment['id_users_provider'], $providers)) {
                        unset($appointments[$index]);
                    }
                }
                $appointments = array_values($appointments);
            }

            // File name define karein
            $filename = 'Booked_Appointments_' . date('Y-m-d') . '.csv';

            // Headers set karein taaki browser file download kare
            header("Content-Description: File Transfer");
            header("Content-Disposition: attachment; filename=$filename");
            header("Content-Type: application/vnd.ms-excel; charset=UTF-8");

            $output = fopen('php://output', 'w');

            // Excel Column Headers
            fputcsv($output, array('ID', 'Customer Name', 'Phone Number', 'Email', 'Doctor Name','Appointment Type', 'Status', 'Start Date Time', 'Location'));

            // Data rows insert karein
            foreach ($appointments as $apt) {
                $customer = $this->customers_model->find($apt['id_users_customer']);
                $customerName = $customer ? trim(($customer['first_name'] ?? '') . ' ' . ($customer['last_name'] ?? '')) : 'N/A';
                $phone = $customer['phone_number'] ?? 'N/A';
                $email = $customer['email'] ?? 'N/A';

                $provider = $this->providers_model->find($apt['id_users_provider']);
                $doctorName = $provider ? trim(($provider['first_name'] ?? '') . ' ' . ($provider['last_name'] ?? '')) : 'N/A';

                fputcsv($output, array(
                    $apt['id'] ?? '',
                    $customerName,
                    $phone,
                    $email,
                    $doctorName,
                    $apt['appointment_type'],
                    $apt['status'] ?? 'N/A',
                    $apt['start_datetime'] ?? 'N/A',
                    $apt['location'] ?? 'N/A'
                ));
            }

            fclose($output);
            exit;
        } catch (Throwable $e) {
            show_error($e->getMessage());
        }
    }

   public function update_appointment_field(): void
{
    if (!$this->input->is_ajax_request()) {
        show_404();
    }

    $appointment_id = $this->input->post('appointment_id');
    if (empty($appointment_id)) {
        echo json_encode(['success' => false, 'message' => 'Appointment ID missing.']);
        return;
    }

    $post_data = $this->input->post();
    unset($post_data['appointment_id'], $post_data['csrf_token']);

    if (empty($post_data)) {
        echo json_encode(['success' => false, 'message' => 'No data to update.']);
        return;
    }

    if (isset($post_data['is_unavailability']) && $post_data['is_unavailability'] == '0') {
         $start_datetime = $this->input->post('start_datetime');
        $end_datetime = $this->input->post('end_datetime');
        $log_message = "Made Slot Available (Unavailability Removed for {$start_datetime} to {$end_datetime})";
        $this->log_appointment_action((int)$appointment_id, $log_message);
        $this->db->where('id', $appointment_id)->delete('appointments');
    } else {
        $this->db->where('id', $appointment_id)->update('appointments', $post_data);

        $action_name = 'Updated Appointment Field';
        if (isset($post_data['check_type'])) {
            // echo "ppp"; die;
            $action_name = ($post_data['check_type'] == 1) ? 'Checked In' : 'Checked Out';
        } elseif (isset($post_data['status'])) {
            $action_name = 'Status Changed to ' . ucfirst($post_data['status']);
        } elseif (isset($post_data['is_whatsapp_sent'])) {
            $action_name = ($post_data['is_whatsapp_sent'] == 1) ? 'WhatsApp Marked as Sent' : 'WhatsApp Marked as Not Sent';
        } elseif (isset($post_data['patient_type'])) {
            $action_name = 'Patient Type Changed to ' . ucfirst($post_data['patient_type']);
        } elseif (isset($post_data['appointment_type'])) {
            $action_name = 'Type Changed to ' . ucfirst($post_data['appointment_type']);
        }

        $this->log_appointment_action((int)$appointment_id, $action_name);
    }

    // Response always success return karega agar query error na aaye
    echo json_encode(['success' => true]);
}

    /**
     * Dedicated method for Drag & Drop Reschedule
     */
    public function reschedule_appointment_drag_drop(): void
    {
        // 1. AJAX Check
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        // 2. Frontend se data lein
        $appointment_id = $this->input->post('appointment_id');
        $start_datetime = $this->input->post('start_datetime');
        $end_datetime   = $this->input->post('end_datetime');

        // 3. Validation Check
        if (empty($appointment_id) || empty($start_datetime) || empty($end_datetime)) {
            echo json_encode(['success' => false, 'message' => 'Missing required data (ID, Start Time, or End Time).']);
            return;
        }

        // 4. Sirf Time update karne ka array banayein
        $update_data = [
            'start_datetime' => $start_datetime,
            'end_datetime'   => $end_datetime
        ];
        
        if ($this->input->post('status')) {
            $update_data['status'] = $this->input->post('status');
        }

        if ($this->input->post('is_whatsapp_sent') !== null) {
            $update_data['is_whatsapp_sent'] = $this->input->post('is_whatsapp_sent');
        }

        // 5. Database mein update karein
        $updated = $this->db->where('id', $appointment_id)->update('appointments', $update_data);

        // 6. Response bhejein
        if ($updated) {
            // --- LOG RESCHEDULE ---
            $this->log_appointment_action((int)$appointment_id, 'Rescheduled (Drag & Drop)', "New Time: $start_datetime to $end_datetime");

            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to reschedule the appointment in database.']);
        }
    }


   private function log_appointment_action(int $appointment_id, string $action, string $details = ''): void
    {
        $user_id = session('user_id');
        $user_name = $this->accounts->get_user_display_name($user_id) ?: 'System / Patient';

        $customer_id = null;
        $customer_name = 'N/A';

        $appointment = $this->appointments_model->find($appointment_id);
        if ($appointment && !empty($appointment['id_users_customer'])) {
            $customer_id = (int)$appointment['id_users_customer'];
            $customer = $this->customers_model->find($customer_id);
            if ($customer) {
                $customer_name = trim(($customer['first_name'] ?? ''));
            }
        }

        $log_data = [
            'appointment_id' => $appointment_id,
            'customer_id'    => $customer_id,
            'customer_name'  => $customer_name ?: 'N/A',
            'user_id'        => $user_id ? (int)$user_id : null,
            'user_name'      => $user_name,
            'action'         => $action,
            'details'        => $details,
            'created_at'     => date('Y-m-d H:i:s')
        ];

        $this->db->insert('ea_appointment_logs', $log_data);
    }


public function logs_view()
{
    method('get');
    $user_id = session('user_id');

    if (cannot('view', PRIV_SYSTEM_SETTINGS) && !(isset($user_id) && $user_id == 210)) {
        redirect('login');
        return;
    }

    // Inputs
    $allowed_per_page = [10, 15, 25, 50, 100];
    $per_page = (int) $this->input->get('per_page');
    if (!in_array($per_page, $allowed_per_page, true)) {
        $per_page = 10;
    }

    $page      = max(1, (int) $this->input->get('page'));
    $search    = trim((string) $this->input->get('search'));
    $staff     = trim((string) $this->input->get('staff'));
    $from_date = trim((string) $this->input->get('from_date'));
    $to_date   = trim((string) $this->input->get('to_date'));

    if ($from_date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $from_date)) {
        $from_date = '';
    }
    if ($to_date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $to_date)) {
        $to_date = '';
    }

    // Sorting whitelist
    $sort_map = [
        'user_name'      => 'ea_appointment_logs.user_name',
        'customer_name'  => 'ea_appointment_logs.customer_name',
        'customer_phone' => 'users.phone_number',
        'action'         => 'ea_appointment_logs.action',
        'details'        => 'ea_appointment_logs.details',
        'created_at'     => 'ea_appointment_logs.created_at',
    ];
    $sort_by  = (string) $this->input->get('sort_by');
    if (!array_key_exists($sort_by, $sort_map)) {
        $sort_by = 'created_at';
    }
    $sort_dir = strtoupper((string) $this->input->get('sort_dir')) === 'ASC' ? 'ASC' : 'DESC';

    // Staff list for dropdown
    $staff_rows = $this->db->distinct()
        ->select('user_name')
        ->where('user_name IS NOT NULL', null, false)
        ->where('user_name !=', '')
        ->order_by('user_name', 'ASC')
        ->get('ea_appointment_logs')
        ->result_array();

    // Main query (Count + Data ek hi query se)
    $this->db->select('ea_appointment_logs.*, appointments.start_datetime, users.phone_number as customer_phone, users.email as customer_email')
        ->from('ea_appointment_logs')
        ->join('appointments', 'ea_appointment_logs.appointment_id = appointments.id', 'left')
        ->join('ea_users as users', 'ea_appointment_logs.customer_id = users.id', 'left');

    if ($staff !== '') {
        $this->db->where('ea_appointment_logs.user_name', $staff);
    }
    if ($from_date !== '') {
        $this->db->where('ea_appointment_logs.created_at >=', $from_date . ' 00:00:00');
    }
    if ($to_date !== '') {
        $this->db->where('ea_appointment_logs.created_at <=', $to_date . ' 23:59:59');
    }
    if ($search !== '') {
        $this->db->group_start()
            ->like('ea_appointment_logs.user_name', $search)
            ->or_like('ea_appointment_logs.customer_name', $search)
            ->or_like('ea_appointment_logs.action', $search)
            ->or_like('ea_appointment_logs.details', $search)
            ->or_like('users.phone_number', $search)
            ->or_like('users.email', $search)
            ->group_end();
    }

    $total_rows  = $this->db->count_all_results('', false);
    $total_pages = max(1, (int) ceil($total_rows / $per_page));
    $page        = min($page, $total_pages);
    $offset      = ($page - 1) * $per_page;

    $logs = $this->db->order_by($sort_map[$sort_by], $sort_dir)
        ->limit($per_page, $offset)
        ->get()
        ->result_array();

    html_vars([
        'page_title'        => 'Appointment Audit Logs',
        'active_menu'       => PRIV_SYSTEM_SETTINGS,
        'user_display_name' => $this->accounts->get_user_display_name($user_id),
        'staff_list'        => array_column($staff_rows, 'user_name'),
        'logs'              => $logs,
        'pagination'        => [
            'current_page' => $page,
            'total_pages'  => $total_pages,
            'total_rows'   => $total_rows,
            'per_page'     => $per_page,
            'offset'       => $offset,
            'from'         => $total_rows > 0 ? $offset + 1 : 0,
            'to'           => min($offset + count($logs), $total_rows),
            'sort_by'      => $sort_by,
            'sort_dir'     => $sort_dir,
        ],
    ]);

    $this->load->view('pages/appointment_logs');
}





/**
     * Lightweight endpoint for multi-device auto-sync polling.
     */
    // public function check_updates(): void
    // {
    //     try {
    //         method('get');

    //         if (cannot('view', PRIV_APPOINTMENTS)) {
    //             abort(403, 'Forbidden');
    //         }

    //         $apt = $this->db
    //             ->select('COUNT(*) AS cnt, MAX(id) AS max_id, MAX(update_datetime) AS last_upd')
    //             ->get('appointments')
    //             ->row_array();

    //         $log = $this->db
    //             ->select('MAX(id) AS max_id')
    //             ->get('ea_appointment_logs')
    //             ->row_array();

    //         $blocked = $this->db
    //             ->select('COUNT(*) AS cnt, MAX(id) AS max_id')
    //             ->get('blocked_periods')
    //             ->row_array();

    //         $exc = $this->db
    //             ->select('COUNT(*) AS cnt, MAX(id) AS max_id')
    //             ->get('ea_working_plan_exceptions')
    //             ->row_array();

    //         $version = md5(implode('|', [
    //             $apt['cnt'] ?? 0,
    //             $apt['max_id'] ?? 0,
    //             $apt['last_upd'] ?? '',
    //             $log['max_id'] ?? 0,
    //             $blocked['cnt'] ?? 0,
    //             $blocked['max_id'] ?? 0,
    //             $exc['cnt'] ?? 0,
    //             $exc['max_id'] ?? 0,
    //         ]));

    //         json_response([
    //             'success' => true,
    //             'version' => $version,
    //         ]);
    //     } catch (Throwable $e) {
    //         json_exception($e);
    //     }
    // }

   
}