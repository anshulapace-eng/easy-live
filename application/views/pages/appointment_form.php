<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment & Contact Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- International Telephone Input CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/styles.css'); ?>">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        body { background: #f8fafc; min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; margin: 0; }
        .login-split-card { background: #ffffff; border-radius: 20px; box-shadow: 0 20px 40px -15px rgba(0, 82, 204, 0.07), 0 10px 20px -10px rgba(0, 0, 0, 0.04); overflow: hidden; width: 100%; max-width: 960px; display: flex; flex-direction: row; border: 1px solid rgba(226, 232, 240, 0.8); }
        .login-illustration-side { flex: 1; background: linear-gradient(135deg, #065cdb 0%, #06ff8a80 100%); position: relative; display: flex; align-items: center; justify-content: center; overflow: hidden; padding: 50px; color: #ffffff; }
        .login-illustration-side::before, .login-illustration-side::after { content: '+'; position: absolute; color: rgba(255, 255, 255, 0.06); font-weight: 800; font-size: 160px; line-height: 1; z-index: 1; user-select: none; }
        .login-illustration-side::before { top: -10px; left: 20px; transform: rotate(12deg); }
        .login-illustration-side::after { bottom: -30px; right: 30px; transform: rotate(-15deg); font-size: 220px; }
        .illustration-content { text-align: center; z-index: 2; max-width: 320px; }
        .illustration-content i { background: rgba(255, 255, 255, 0.1); width: 80px; height: 80px; line-height: 80px; border-radius: 50%; margin-bottom: 24px; box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1); display: inline-block; }
        .illustration-content h3 { font-weight: 700; font-size: 32px; margin-bottom: 16px; letter-spacing: -0.5px; }
        .illustration-content p { font-size: 15px; opacity: 0.88; line-height: 1.6; font-weight: 400; margin: 0; }
        .login-form-side { flex: 1.25; padding: 35px 45px; display: flex; flex-direction: column; background-color: #ffffff; max-height: 92vh; overflow-y: auto; }
        .form-header { margin-bottom: 20px; position: relative; }
        .form-header .badge-tag { display: inline-flex; align-items: center; gap: 6px; background: #e0f2fe; color: #0284c7; font-size: 12px; font-weight: 700; padding: 5px 12px; border-radius: 50px; margin-bottom: 10px; letter-spacing: 0.3px; text-transform: uppercase; }
        .form-header h3 { font-weight: 800; color: #0f172a; font-size: 24px; letter-spacing: -0.8px; margin-bottom: 4px; }
        .form-control, .form-select { padding: 11px 16px 11px 42px; font-size: 0.9rem; border-radius: 10px; border: 1.5px solid #cbd5e1; background-color: #f8fafc; }
        .form-control:focus, .form-select:focus { border-color: #0052cc; background-color: #ffffff; box-shadow: 0 0 0 4px rgba(0, 82, 204, 0.1); }
        .input-group { position: relative; }
        .input-group>.input-group-text { position: absolute; left: 0; top: 0; bottom: 0; z-index: 10; background: transparent !important; border: none; padding-left: 16px; color: #94a3b8; }
        .input-group:focus-within .input-group-text { color: #0052cc; }
        .btn-submit { background-color: #0052cc; border: none; padding: 12px; font-size: 1rem; font-weight: 700; border-radius: 10px; box-shadow: 0 4px 14px rgba(0, 82, 204, 0.28); transition: all 0.2s; color: #ffffff; width: 100%; }
        .btn-submit:hover { background-color: #0043a8; box-shadow: 0 6px 20px rgba(0, 82, 204, 0.38); transform: translateY(-1px); }
        .btn-pdf { background-color: #16a34a; border: none; padding: 12px; font-size: 1rem; font-weight: 700; border-radius: 10px; box-shadow: 0 4px 14px rgba(22, 163, 74, 0.28); transition: all 0.2s; color: #ffffff; width: 100%; }
        .btn-pdf:hover { background-color: #15803d; box-shadow: 0 6px 20px rgba(22, 163, 74, 0.38); transform: translateY(-1px); }
        #customer_search_results { position: absolute; width: 100%; max-height: 180px; overflow-y: auto; z-index: 1000; background: #fff; border: 1px solid #cbd5e1; border-radius: 10px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); display: none; top: 100%; left: 0; }
        .customer-item { padding: 10px 15px; cursor: pointer; border-bottom: 1px solid #f1f5f9; font-size: 13.5px; }
        .customer-item:hover { background-color: #f8fafc; }

        /* International Phone Input Custom Styling */
        .iti { width: 100%; display: block; }
        .iti__tel-input { width: 100%; padding-top: 11px !important; padding-bottom: 11px !important; padding-right: 16px !important; font-size: 0.9rem; border-radius: 10px !important; border: 1.5px solid #cbd5e1; background-color: #f8fafc; }
        .iti__tel-input:focus { border-color: #0052cc; background-color: #ffffff; box-shadow: 0 0 0 4px rgba(0, 82, 204, 0.1); outline: none; }
        .iti__country-container { padding: 2px; }
        .iti__selected-country { border-radius: 8px 0 0 8px; }
        .iti__dropdown-content { border-radius: 10px; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12); border: 1px solid #e2e8f0; z-index: 1050; }
        .iti__search-input { padding: 8px 12px; font-size: 0.85rem; border-bottom: 1px solid #e2e8f0; }

        .radio-options-wrapper { display: flex; gap: 10px; }
        .custom-radio-card { flex: 1; border: 1.5px solid #cbd5e1; border-radius: 8px; padding: 6px 12px; cursor: pointer; transition: all 0.2s; background: #f8fafc; text-align: center; }
        .custom-radio-card:hover { border-color: #94a3b8; }
        .form-check-input:checked + .custom-radio-card { border-color: #0052cc; background: #eff6ff; box-shadow: 0 0 0 3px rgba(0, 82, 204, 0.1); }
        .custom-radio-card i { font-size: 1rem !important; margin-bottom: 2px !important; }
        .custom-radio-card span { font-size: 0.8rem !important; }

        /* Urgent Contact Links (WhatsApp + Call) */
        .urgent-note { font-size: 12.5px; color: #64748b; line-height: 1.6; margin-top: 8px; }
        .contact-action-group { display: inline-flex; align-items: center; flex-wrap: wrap; justify-content: center; gap: 6px; margin-top: 4px; }
        .contact-pill { display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 50px; font-size: 12px; font-weight: 700; text-decoration: none; transition: all 0.2s; white-space: nowrap; }
        .contact-pill-whatsapp { background-color: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .contact-pill-whatsapp:hover { background-color: #bbf7d0; color: #166534; }
        .contact-pill-call { background-color: #eff6ff; color: #0052cc; border: 1px solid #bfdbfe; }
        .contact-pill-call:hover { background-color: #dbeafe; color: #003d99; }

        /* Top Bar for "Booking for another patient?" */
        .another-patient-bar {
            background-color: #f4f7fb;
            border-radius: 10px;
            padding: 8px 14px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            transition: background-color 0.2s ease;
        }
        .another-patient-bar:has(input:checked) {
            background-color: #eff6ff;
        }
        .another-patient-bar-label {
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            cursor: pointer;
            user-select: none;
        }
        .another-patient-info-icon {
            color: #64748b;
            font-size: 15px;
            cursor: pointer;
            transition: color 0.15s ease;
            display: inline-flex;
            align-items: center;
        }
        .another-patient-info-icon:hover {
            color: #0052cc;
        }
        .another-patient-bar .form-switch {
            padding-left: 0;
            margin: 0;
            display: inline-flex;
            align-items: center;
        }
        .another-patient-bar .form-check-input {
            width: 2.5em;
            height: 1.3em;
            margin: 0;
            cursor: pointer;
            background-color: #b4c0d0;
            border-color: #b4c0d0;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='-4 -4 8 8'%3e%3ccircle r='3' fill='%23fff'/%3e%3c/svg%3e");
        }
        .another-patient-bar .form-check-input:checked {
            background-color: #0052cc;
            border-color: #0052cc;
        }
        .another-patient-bar .form-check-input:focus {
            box-shadow: 0 0 0 3px rgba(0, 82, 204, 0.15);
            border-color: #0052cc;
        }

        .phone-verify-note { font-size: 12px; color: #b45309; background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 7px 12px; margin-top: 8px; line-height: 1.4; }

        /* Responsive PDF / Receipt Styling */
        .receipt-row { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; padding: 9px 0; border-bottom: 1px solid #e2e8f0; font-size: 13.5px; }
        .receipt-row:last-child { border-bottom: none; }
        .receipt-label { color: #64748b; font-weight: 600; white-space: nowrap; }
        .receipt-value { color: #0f172a; font-weight: 700; text-align: right; word-break: break-word; }

        @media (max-width: 768px) {
            .login-split-card { flex-direction: column; max-width: 460px; margin: 20px; }
            .login-illustration-side { display: none; }
            .login-form-side { padding: 26px 18px; max-height: none; }
        }
    </style>
    <style>
        body.appointment-request-page {
            align-items: stretch;
            justify-content: flex-start;
            flex-direction: column;
            background: var(--bg-page);
            color: var(--text-body);
        }

        .appointment-page-main {
            flex: 1;
            width: 100%;
            padding: 24px;
        }

        .appointment-request-page .login-split-card {
            max-width: var(--container-max);
            margin: 12px auto;
            border-color: var(--border-card);
            box-shadow: var(--shadow-md);
        }

        .appointment-request-page .login-illustration-side {
            background: linear-gradient(135deg, var(--green-900), var(--green-700));
        }

        .appointment-request-page .login-form-side {
            max-height: none;
            overflow: visible;
        }

        .appointment-request-page .form-header h4 {
            color: var(--green-900);
            font-family: var(--font-serif);
            font-size: 1.45rem;
            font-weight: 700;
        }

        .appointment-request-page .form-header .badge-tag {
            background: var(--green-100);
            color: var(--green-900);
        }

        .appointment-request-page .form-control:focus,
        .appointment-request-page .form-select:focus,
        .appointment-request-page .iti__tel-input:focus {
            border-color: var(--green-700);
            box-shadow: 0 0 0 4px rgba(28, 98, 64, 0.12);
        }

        .appointment-request-page .input-group:focus-within .input-group-text,
        .appointment-request-page .text-primary {
            color: var(--green-800) !important;
        }

        .appointment-request-page .btn-submit {
            background: var(--green-900);
            box-shadow: 0 4px 14px rgba(6, 53, 31, 0.24);
        }

        .appointment-request-page .btn-submit:hover {
            background: var(--green-800);
            box-shadow: 0 6px 20px rgba(6, 53, 31, 0.3);
        }

        .appointment-request-page .contact-pill-call {
            background: var(--green-50);
            color: var(--green-900);
            border-color: var(--green-100);
        }

        .appointment-request-page .another-patient-bar {
            background: var(--bg-soft);
        }

        .appointment-request-page .another-patient-bar:has(input:checked) {
            background: var(--green-100);
        }

        .appointment-request-page .form-check-input:checked,
        .appointment-request-page .form-check-input:checked + .custom-radio-card {
            background-color: var(--green-800);
            border-color: var(--green-800);
        }

        .appointment-request-page .form-check-input:checked + .custom-radio-card {
            background: var(--green-50);
            box-shadow: 0 0 0 3px rgba(28, 98, 64, 0.1);
        }

        @media (max-width: 768px) {
            .appointment-page-main {
                padding: 14px;
            }

            .appointment-request-page .login-split-card {
                margin: 8px auto;
            }
        }
    </style>
</head>

<body class="appointment-request-page">
    <?php $this->load->view('pages/frontend/partials/appointment_header'); ?>

    <main class="appointment-page-main">
    <div class="login-split-card mx-auto">
        <!-- Left Side: Illustration Panel -->
        <div class="login-illustration-side" style="padding: 36px 28px;">
            <div class="illustration-content" style="max-width: 360px; width: 100%;">
                <i class="fas fa-calendar-check fa-2x" style="width: 72px; height: 72px; line-height: 72px; margin-bottom: 18px;"></i>
                <h3 style="margin-bottom: 14px; font-size: clamp(22px, 2.6vw, 30px); white-space: nowrap;">Dr. Sahu Clinic</h3>

                <!-- Before Booking Message -->
                <div id="left_before_booking">
                    <p style="font-size: 15.5px; font-weight: 600; opacity: 1; margin-bottom: 8px;">
                        Request your medical appointment online.
                    </p>
                    <p style="font-size: 14px; opacity: 0.92; margin: 0;">
                        Select your preferred date and time, and let our office coordinate and confirm your visit.
                    </p>
                </div>

                <!-- After Booking Message (Shown after successful booking) -->
                <div id="left_after_booking" style="display: none; background: rgba(5, 40, 23, 0.28); backdrop-filter: blur(6px); border: 1px solid rgba(255, 255, 255, 0.25); border-radius: 14px; padding: 18px 16px; text-align: left; font-size: 13px; line-height: 1.55; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);">
                    <div style="font-weight: 700; font-size: 14.5px; margin-bottom: 8px; text-align: center;">
                        Dr. Sahu Clinic – Appointment Request Received!
                    </div>
                    <p style="font-size: 13px; opacity: 0.95; margin-bottom: 8px; text-align: left;">
                        Our office will contact you at your registered phone number for confirmation and pre-visit coordination.
                    </p>
                    <p style="font-size: 13px; font-weight: 600; opacity: 1; margin-bottom: 10px; text-align: left;">
                        Your appointment is confirmed only after approval from our office.
                    </p>
                    <div style="border-top: 1px dashed rgba(255, 255, 255, 0.4); padding-top: 10px; font-size: 12.5px;">
                        <div style="margin-bottom: 6px;">
                            <strong>For assistance:</strong><br>
                            <a href="https://wa.me/919718438375" target="_blank" rel="noopener noreferrer" style="color: #ffffff; text-decoration: underline; font-weight: 600;">WhatsApp</a>
                            /
                            <a href="tel:+919718438375" style="color: #ffffff; text-decoration: underline; font-weight: 600;">Call: +91 97184 38375</a>
                        </div>
                        <div style="opacity: 0.95; margin-bottom: 8px;">
                            If we miss your call, please leave us a WhatsApp message.
                        </div>
                        <div style="font-weight: 700; text-align: right; opacity: 1;">
                            Office of Dr. Sahu
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Form Panel -->
        <div class="login-form-side">
            <!-- Form Header -->
            <div class="form-header text-center" id="form_header_section">
                <h4>Appointment Request Page</h4>
                <div class="badge-tag">
                    <i class="fa-solid fa-calendar-plus"></i> Online Booking
                </div>
                <div class="urgent-note mb-0">
                    For appointments beyond two weeks or urgent visits, contact office at
                    <strong class="text-dark">+91-9718-438-375</strong>
                    <div class="contact-action-group">
                        <a href="https://wa.me/919718438375?text=Hello%2C%20I%20would%20like%20to%20inquire%20about%20an%20appointment."
                           target="_blank"
                           rel="noopener noreferrer"
                           class="contact-pill contact-pill-whatsapp">
                            <i class="fa-brands fa-whatsapp"></i> WhatsApp
                        </a>
                        <a href="tel:+919718438375" class="contact-pill contact-pill-call">
                            <i class="fa-solid fa-phone fa-xs"></i> Call
                        </a>
                    </div>
                </div>
            </div>

            <!-- Error Alert -->
            <div id="form_error_alert" class="alert alert-danger alert-dismissible fade show shadow-sm mb-3 py-2 small" role="alert" style="display: none;">
                <i class="fa-solid fa-triangle-exclamation me-2"></i>
                <span id="error_message_text"></span>
            </div>

            <!-- Success Summary Card -->
            <div id="appointment_success_summary" style="display: none;">
                <div id="pdf_printable_area" style="background: #ffffff; padding: 12px; border-radius: 12px;">
                    <div class="text-center mb-3">
                        <div style="width: 50px; height: 50px; background-color: #dcfce7; color: #16a34a; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px auto; font-size: 22px;">
                            <i class="fa-solid fa-check"></i>
                        </div>

                        <h4 style="font-weight: 700; color: #0f172a; font-size: 19px; margin-bottom: 4px;">Dr. Sahu Clinic - Appointment Request Receipt</h4>

                        <!-- Professional Info Alert Box -->
                        <div style="background-color: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; padding: 12px 14px; border-radius: 12px; font-size: 13px; line-height: 1.55; text-align: left; margin-top: 12px; margin-bottom: 16px; display: flex; gap: 10px; align-items: flex-start;">
                            <i class="fa-solid fa-circle-info mt-1" style="font-size: 15px; flex-shrink: 0;"></i>
                            <div>
                                <div class="mb-2">
                                    Your appointment request has been received! Our office will connect at your given number (<strong id="receipt_phone_display"></strong>). You will receive a confirmation update via WhatsApp.
                                </div>
                                <div style="font-size: 12px; color: #1e3a8a; border-top: 1px dashed #bfdbfe; padding-top: 6px;">
                                    If any error in filling your number - contact at
                                    <a href="https://wa.me/919718438375?text=Hello%2C%20I%20made%20an%20error%20while%20filling%20my%20phone%20number%20in%20the%20appointment%20request."
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       style="color: #15803d; font-weight: 700; text-decoration: none; white-space: nowrap;">
                                        <i class="fa-brands fa-whatsapp me-1"></i>WhatsApp
                                    </a>
                                    or
                                    <a href="tel:+919718438375"
                                       style="color: #0052cc; font-weight: 700; text-decoration: none; white-space: nowrap;">
                                        <i class="fa-solid fa-phone fa-xs me-1"></i>+91-9718-438-375
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm bg-light p-3 rounded-4 mb-3">
                        <div class="receipt-row">
                            <span class="receipt-label"><i class="fa-solid fa-user-doctor me-2 text-primary"></i>Doctor:</span>
                            <span id="summary_provider" class="receipt-value"></span>
                        </div>
                        <div class="receipt-row">
                            <span class="receipt-label"><i class="fa-solid fa-user me-2 text-primary"></i>Patient Name:</span>
                            <span id="summary_patient" class="receipt-value"></span>
                        </div>
                        <div class="receipt-row">
                            <span class="receipt-label"><i class="fa-solid fa-user-pen me-2 text-primary"></i>Contact Name:</span>
                            <span id="summary_contact" class="receipt-value"></span>
                        </div>
                        <div class="receipt-row">
                            <span class="receipt-label"><i class="fa-solid fa-phone me-2 text-primary"></i>Phone:</span>
                            <span id="summary_phone" class="receipt-value"></span>
                        </div>
                        <div class="receipt-row">
                            <span class="receipt-label"><i class="fa-solid fa-calendar-days me-2 text-primary"></i>Date & Time:</span>
                            <span id="summary_datetime" class="receipt-value"></span>
                        </div>
                        <div class="receipt-row">
                            <span class="receipt-label"><i class="fa-solid fa-stethoscope me-2 text-primary"></i>Mode:</span>
                            <span id="summary_mode" class="receipt-value"></span>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="button" id="download_pdf_btn" class="btn-pdf flex-fill">
                        <i class="fa-solid fa-file-pdf me-2"></i> Download PDF
                    </button>
                    <button type="button" class="btn-submit flex-fill" onclick="location.reload();">
                        <i class="fa-solid fa-plus me-2"></i> New Booking
                    </button>
                </div>
            </div>

            <!-- Form Start -->
            <form id="appointment_main_form" action="<?= base_url('home/submit_appointment'); ?>" method="POST">
                <input type="hidden" name="csrf_token" value="<?= vars('csrf_token'); ?>">
                <input type="hidden" name="customer_type" id="customer_type" value="new">
                <input type="hidden" name="phone" id="full_international_phone">

                <div class="row g-3">
                    <!-- Top Tabs & Existing Customer Search Pane Hidden -->
                    <!--
                    <div class="col-12">
                        <ul class="nav nav-pills nav-fill p-1 bg-light rounded-3" id="bookingTypeTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active fw-bold py-2 small rounded-2" id="new-tab" data-bs-toggle="tab" data-bs-target="#new-customer-pane" type="button" role="tab">
                                    <i class="fa-solid fa-user-plus me-1"></i> New Customer
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-bold py-2 small rounded-2" id="existing-tab" data-bs-toggle="tab" data-bs-target="#existing-customer-pane" type="button" role="tab">
                                    <i class="fa-solid fa-user-check me-1"></i> Existing Customer
                                </button>
                            </li>
                        </ul>
                    </div>

                    <div class="col-12 tab-content p-0" id="customerSearchContainer">
                        <div class="tab-pane fade" id="existing-customer-pane" role="tabpanel">
                            <div class="position-relative">
                                <label class="form-label small fw-bold text-secondary mb-1">Search by Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
                                    <input type="text" id="customer_phone_search" class="form-control" placeholder="Enter phone number to search...">
                                </div>
                                <div id="customer_search_results"></div>
                            </div>

                            <div id="selected_customer_info" class="mt-2" style="display: none;">
                                <div class="alert alert-success p-2 small mb-0">
                                    <strong>Selected:</strong> <span id="disp_cust_name"></span> (<span id="disp_cust_phone"></span>)
                                    <input type="hidden" name="existing_customer_id" id="existing_customer_id">
                                </div>
                            </div>
                        </div>
                    </div>
                    -->

                    <div class="col-md-12 d-none">
                        <select name="id_users_provider" id="id_users_provider" class="form-select" required>
                            <?php if (!empty($available_providers)): ?>
                                <?php foreach ($available_providers as $provider): ?>
                                    <option value="<?= $provider['id']; ?>" <?= ($provider['id'] === 19) ? 'selected' : ''; ?>>
                                        <?= trim(($provider['first_name'] ?? '') . ' ' . ($provider['last_name'] ?? '')); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <!-- Patient Details -->
                    <div id="existing_customer_fields_wrapper" class="row g-3 mt-1">
                        <!-- Top Right-Aligned Toggle Bar above Patient Name & Phone Number -->
                        <div class="col-12">
                            <div class="another-patient-bar">
                                <label class="another-patient-bar-label" for="booking_for_another_patient">
                                    Booking for another patient?
                                </label>
                                <span class="another-patient-info-icon"
                                      data-bs-toggle="tooltip"
                                      data-bs-placement="top"
                                      data-bs-trigger="hover focus click"
                                      title="only one appointment per patient is allowed in two weeks. Turn this ON if booking for another family member from same number.">
                                    <i class="fa-solid fa-circle-info"></i>
                                </span>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" name="booking_for_another_patient" value="1" id="booking_for_another_patient">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary mb-1">Patient Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                <input type="text" name="first_name" id="new_first_name" class="form-control" placeholder="Enter patient name">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-secondary mb-1">Phone Number <span class="text-danger">*</span></label>
                            <input type="tel" id="form_phone" class="form-control" placeholder="Enter phone number" autocomplete="tel">
                            <div id="phone_error_msg" class="text-danger small mt-1 fw-semibold" style="display: none; font-size: 11.5px;">
                                <i class="fa-solid fa-circle-exclamation me-1"></i> Please enter a valid phone number for the selected country.
                            </div>
                        </div>

                        <!-- Checkbox 1: Main Contact Person (Shows on Patient Name blur, same as original) -->
                        <div class="col-12 mt-2" id="contact_checkbox_wrapper" style="display: none;">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="show_last_name_check">
                                <label class="form-check-label small text-secondary fw-semibold" for="show_last_name_check">
                                    Contact name is different from patient name
                                </label>
                            </div>
                        </div>

                        <div class="col-12" id="last_name_wrapper" style="display: none;">
                            <label class="form-label small fw-bold text-secondary mb-1">Contact Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-user-pen"></i></span>
                                <input type="text" name="last_name" id="last_name_input" class="form-control" placeholder="Enter contact name">
                            </div>
                        </div>
                    </div>

                    <!-- Appointment Type Selection -->
                    <div class="col-12 mt-3">
                        <label class="form-label small fw-bold text-secondary mb-1">Consultation Mode <span class="text-danger">*</span></label>
                        <div class="radio-options-wrapper">
                            <label class="form-check m-0 p-0 flex-fill d-flex">
                                <input class="form-check-input d-none" type="radio" name="appointment_type" value="in-clinic" checked>
                                <div class="custom-radio-card">
                                    <i class="fa-solid fa-house-medical text-primary d-block mb-1 fs-5"></i>
                                    <span class="fw-bold small d-block">In-Clinic</span>
                                </div>
                            </label>
                            <label class="form-check m-0 p-0 flex-fill d-flex">
                                <input class="form-check-input d-none" type="radio" name="appointment_type" value="video">
                                <div class="custom-radio-card">
                                    <i class="fa-solid fa-video text-primary d-block mb-1 fs-5"></i>
                                    <span class="fw-bold small d-block">Video Call</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Calendar Date Picker: Tomorrow onwards till 2 weeks -->
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary mb-1">Select Date <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-calendar-days"></i></span>
                            <input type="date" name="appointment_date" id="appointment_date" class="form-control" required
                                min="<?= date('Y-m-d', strtotime('+1 day')); ?>"
                                max="<?= date('Y-m-d', strtotime('+14 days')); ?>">
                        </div>
                    </div>

                    <!-- Time Select -->
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-secondary mb-1">Select Time Slot <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-clock"></i></span>
                            <select name="appointment_time" id="appointment_time" class="form-select" required>
                                <option value="" selected disabled>Choose date first...</option>
                            </select>
                        </div>
                    </div>

                    <!-- Additional Notes (Strict Max 15 words / 120 chars) -->
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label small fw-bold text-secondary mb-0" for="appointment_note">Additional Notes:</label>
                            <small id="note_word_count" class="text-muted" style="font-size: 11.5px;">0 / 15 words</small>
                        </div>
                        <textarea name="note" id="appointment_note" class="form-control" maxlength="120" style="padding-left: 16px !important;" rows="2" placeholder="Can write any specific notes, if any (Max 15 words)"></textarea>
                        <div id="note_limit_error" class="text-danger small fw-semibold mt-1" style="display: none; font-size: 12px;">
                            <i class="fa-solid fa-circle-exclamation me-1"></i>
                            <span>You have exceeded the 15-word limit. Please keep your note within 15 words.</span>
                        </div>
                        <div class="phone-verify-note">
                            <i class="fa-solid fa-circle-exclamation me-1"></i>
                            <strong>*</strong> Make sure you have entered your correct phone number with country code. Office will coordinate with that number.
                        </div>
                    </div>

                    <div class="col-12 mt-2">
                        <button type="submit" class="btn-submit">
                            <i class="fa-solid fa-check-circle me-2"></i> Submit Request for Appointment
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>
    </main>

    <?php $this->load->view('pages/frontend/partials/appointment_footer'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- International Telephone Input JS (Bundled with Utils for reliable validation) -->
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInputWithUtils.min.js"></script>

    <script>
        let currentDaySlots = [];
        let iti = null;
        const MAX_NOTE_WORDS = 15;
        const MAX_NOTE_CHARS = 120;

        function renderTimeSlots() {
            let selectedType = $('input[name="appointment_type"]:checked').val();
            let timeslot = $("#appointment_time");

            timeslot.empty();
            timeslot.append('<option value="" selected disabled>Choose time...</option>');

            if (currentDaySlots.length === 0) {
                timeslot.append('<option value="" disabled>No slots available for this date</option>');
                return;
            }

            let filteredSlots = currentDaySlots.filter(s => {
                if (s.status === 'break') {
                    let breakType = (s.start < '10:00') ? 'video' : 'in-clinic';
                    return breakType === selectedType;
                }
                return s.type === selectedType;
            });

            if (filteredSlots.length > 0) {
                filteredSlots.forEach(function(slot) {
                    let disabledAttr = slot.available ? '' : 'disabled class="text-muted bg-light"';
                    let displayLabel = slot.status === 'break' ? `${slot.label}` : slot.label;
                    timeslot.append(`
                        <option value="${slot.start}" ${disabledAttr}>
                            ${displayLabel}
                        </option>
                    `);
                });
            } else {
                timeslot.append('<option value="" disabled>No slots available for this mode</option>');
            }
        }

        function showNoteLimitError(msg) {
            $('#note_limit_error span').text(msg);
            $('#note_limit_error').show();
            $('#appointment_note').addClass('border-danger');
        }

        function hideNoteLimitError() {
            $('#note_limit_error').hide();
            $('#appointment_note').removeClass('border-danger');
        }

        function isPhoneNumberValid() {
            const rawDigits = $('#form_phone').val().replace(/\D/g, '');
            if (rawDigits.length < 6) {
                return false;
            }
            if (!iti) {
                return true;
            }
            try {
                if (typeof iti.isValidNumber === 'function') {
                    const valid = iti.isValidNumber();
                    if (valid === true) {
                        return true;
                    }
                    if (typeof iti.getValidationError === 'function') {
                        const errCode = iti.getValidationError();
                        if (errCode === 0) {
                            return true;
                        }
                    }
                    return rawDigits.length >= 7 && rawDigits.length <= 15;
                }
            } catch (err) {
                return rawDigits.length >= 7 && rawDigits.length <= 15;
            }
            return rawDigits.length >= 7 && rawDigits.length <= 15;
        }

        function getFormattedInternationalPhone() {
            const rawPhone = $('#form_phone').val().trim();
            if (!iti) {
                return rawPhone;
            }
            let fullNumber = iti.getNumber();
            if (fullNumber && fullNumber.startsWith('+')) {
                return fullNumber;
            }
            const countryData = iti.getSelectedCountryData();
            const dialCode = countryData && countryData.dialCode ? countryData.dialCode : '91';
            const cleanDigits = rawPhone.replace(/\D/g, '');
            return '+' + dialCode + cleanDigits;
        }

        $(document).ready(function() {
            // Initialize Bootstrap Tooltips (for info icon hover/tap)
            document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(el) {
                new bootstrap.Tooltip(el);
            });

            const phoneInput = document.querySelector("#form_phone");
            iti = window.intlTelInput(phoneInput, {
                initialCountry: "in",
                separateDialCode: true,
                countrySearch: true,
                autoPlaceholder: "polite",
            });

            $('#form_phone').on('input countrychange', function() {
                $('#phone_error_msg').hide();
                $(this).removeClass('border-danger');
            });

            $('#appointment_note').on('keydown', function(e) {
                const allowedKeys = ['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Tab', 'Home', 'End'];
                if (allowedKeys.includes(e.key) || e.ctrlKey || e.metaKey) {
                    return;
                }

                if (this.selectionStart !== this.selectionEnd) {
                    return;
                }

                const text = $(this).val();
                const words = text.trim().split(/\s+/).filter(Boolean);

                if (text.length >= MAX_NOTE_CHARS) {
                    e.preventDefault();
                    showNoteLimitError('Character limit reached (Max 15 words / 120 characters allowed).');
                    return;
                }

                if (words.length >= MAX_NOTE_WORDS) {
                    if (e.key === ' ' || e.key === 'Enter' || /\s$/.test(text)) {
                        e.preventDefault();
                        showNoteLimitError('You have exceeded the 15-word limit. Please keep your note within 15 words.');
                    }
                }
            });

            $('#appointment_note').on('input', function() {
                let text = $(this).val();
                let exceeded = false;

                if (text.length > MAX_NOTE_CHARS) {
                    text = text.substring(0, MAX_NOTE_CHARS);
                    $(this).val(text);
                    exceeded = true;
                }

                let words = text.trim().split(/\s+/).filter(Boolean);

                if (words.length > MAX_NOTE_WORDS) {
                    $(this).val(words.slice(0, MAX_NOTE_WORDS).join(' '));
                    words = words.slice(0, MAX_NOTE_WORDS);
                    exceeded = true;
                }

                $('#note_word_count')
                    .text(words.length + ' / ' + MAX_NOTE_WORDS + ' words')
                    .toggleClass('text-danger fw-semibold', words.length >= MAX_NOTE_WORDS)
                    .toggleClass('text-muted', words.length < MAX_NOTE_WORDS);

                if (exceeded) {
                    showNoteLimitError('You have exceeded the 15-word limit. Please keep your note within 15 words.');
                } else if (words.length < MAX_NOTE_WORDS && text.length < MAX_NOTE_CHARS) {
                    hideNoteLimitError();
                }
            });

            // Original behavior for "Contact name is different from patient name"
            $('#new_first_name').on('blur', function() {
                let patientName = $(this).val().trim();
                if (patientName.length > 0) {
                    $('#contact_checkbox_wrapper').slideDown(200);
                } else {
                    $('#contact_checkbox_wrapper').slideUp(200);
                    $('#show_last_name_check').prop('checked', false).trigger('change');
                }
            });

            $('#show_last_name_check').on('change', function() {
                if ($(this).is(':checked')) {
                    $('#last_name_wrapper').slideDown(200);
                    $('#last_name_input').attr('required', 'required');
                } else {
                    $('#last_name_wrapper').slideUp(200);
                    $('#last_name_input').removeAttr('required');
                    $('#last_name_input').val('');
                }
            });

            // --- Existing / New Customer Tab & Search JS (Ready when HTML is uncommented) ---
            $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
                if ($(e.target).attr('id') === 'existing-tab') {
                    $('#customer_type').val('existing');
                    $('#new_first_name').removeAttr('required');
                    $('#form_phone').attr('readonly', true);
                    $('#contact_checkbox_wrapper').show();
                    $('#existing_customer_fields_wrapper').hide();
                } else {
                    $('#customer_type').val('new');
                    $('#new_first_name').attr('required', 'required');
                    $('#form_phone').removeAttr('readonly');
                    $('#selected_customer_info').hide();
                    $('#existing_customer_id').val('');
                    $('#existing_customer_fields_wrapper').show();
                }
            });

            let fetchedCustomers = [];
            $('#customer_phone_search').on('keyup', function() {
                let query = $(this).val().trim();
                if (query.length > 1 && query.length <= 15) {
                    $.ajax({
                        url: '<?= base_url("home/search_customer_ajax"); ?>',
                        type: 'GET',
                        data: { phone: query },
                        dataType: 'json',
                        success: function(response) {
                            fetchedCustomers = response;
                            let resultsBox = $('#customer_search_results');
                            resultsBox.empty().show();
                            if (response.length > 0) {
                                response.forEach(function(cust) {
                                    let fullName = (cust.first_name || '') + ' ' + (cust.last_name || '');
                                    resultsBox.append(`
                                    <div class="customer-item" data-id="${cust.id}">
                                        <strong>${fullName}</strong><br>
                                        <small class="text-muted"><i class="fa-solid fa-phone me-1"></i>${cust.phone_number}</small>
                                    </div>
                                `);
                                });
                            } else {
                                resultsBox.append('<div class="p-2 text-muted small text-center">No customer found</div>');
                            }
                        }
                    });
                } else {
                    $('#customer_search_results').hide();
                }
            });

            $(document).on('click', '.customer-item', function() {
                let customerId = $(this).data('id');
                let cust = fetchedCustomers.find(c => c.id == customerId);
                if (cust) {
                    let firstName = cust.first_name || '';
                    let lastName = cust.last_name || '';
                    let fullName = firstName + ' ' + lastName;
                    let phone = cust.phone_number || '';

                    $('#existing_customer_id').val(cust.id);
                    $('#new_first_name').val(firstName).trigger('blur');

                    if (iti && phone) {
                        iti.setNumber(phone);
                    } else {
                        $('#form_phone').val(phone);
                    }

                    $('#existing_customer_fields_wrapper').slideDown(200);
                    $('#contact_checkbox_wrapper').show();

                    if (lastName && lastName.trim() !== "") {
                        $('#show_last_name_check').prop('checked', true).trigger('change');
                        $('#last_name_input').val(lastName);
                    } else {
                        $('#show_last_name_check').prop('checked', false).trigger('change');
                        $('#last_name_input').val('');
                    }

                    $('#disp_cust_name').text(fullName);
                    $('#disp_cust_phone').text(phone);
                    $('#selected_customer_info').show();
                    $('#customer_search_results').hide();
                    $('#customer_phone_search').val('');
                }
            });

            $(document).click(function(e) {
                if (!$(e.target).closest('#customer_phone_search, #customer_search_results').length) {
                    $('#customer_search_results').hide();
                }
            });
            // --- End Existing Customer JS ---

            $('input[name="appointment_type"]').on('change', function() {
                if (currentDaySlots.length > 0) {
                    renderTimeSlots();
                }
            });

            $("#appointment_date").on('change', function() {
                let selectdate = $(this).val();
                let timeslot = $("#appointment_time");

                if (!selectdate) return;
                timeslot.html('<option value="" disabled selected>Loading slots...</option>');

                $.ajax({
                    url: "<?= base_url('home') ?>",
                    type: "GET",
                    data: { date: selectdate },
                    dataType: 'json',
                    success: function(slots) {
                        currentDaySlots = slots;
                        renderTimeSlots();
                    },
                    error: function() {
                        timeslot.html('<option value="" disabled>Failed to load slots</option>');
                    }
                });
            });

            $('#appointment_main_form').on('submit', function(e) {
                e.preventDefault();

                let patientName = $('#new_first_name').val().trim();
                let rawPhone = $('#form_phone').val().trim();
                let isDifferentContact = $('#show_last_name_check').is(':checked');
                let contactNameVal = $('#last_name_input').val().trim();
                let appointmentDate = $('#appointment_date').val().trim();
                let appointmentTime = $('#appointment_time').val().trim();
                let provider = $('#id_users_provider').val().trim();
                let appointmentType = $('input[name="appointment_type"]:checked').val();

                let errorMessage = "";

                if (!patientName) {
                    errorMessage = "Patient Name field is required.";
                    $('#new_first_name').focus();
                } else if (!rawPhone) {
                    errorMessage = "Phone Number field is required.";
                    $('#form_phone').focus();
                } else if (!isPhoneNumberValid()) {
                    errorMessage = "Please enter a valid phone number for the selected country.";
                    $('#phone_error_msg').show();
                    $('#form_phone').addClass('border-danger').focus();
                } else if (isDifferentContact && !contactNameVal) {
                    errorMessage = "Please enter the Contact Name.";
                    $('#last_name_input').focus();
                } else if (!appointmentDate) {
                    errorMessage = "Appointment Date field is required.";
                    $('#appointment_date').focus();
                } else if (!appointmentTime || appointmentTime === "") {
                    errorMessage = "Please select a valid Time Slot.";
                    $('#appointment_time').focus();
                } else if (!provider || provider === "") {
                    errorMessage = "Please select a provider.";
                    $('#id_users_provider').focus();
                }

                if (errorMessage !== "") {
                    $('#error_message_text').text(errorMessage);
                    $('#form_error_alert').fadeIn(200);
                    setTimeout(function() {
                        $('#form_error_alert').fadeOut(200);
                    }, 5000);
                    return;
                }

                let fullInternationalPhone = getFormattedInternationalPhone();
                $('#full_international_phone').val(fullInternationalPhone);

                let formData = $(this).serialize();

                $.ajax({
                    url: $(this).attr('action'),
                    type: 'POST',
                    data: formData,
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            $('#appointment_main_form').hide();
                            $('#form_header_section').hide();
                            $('#form_error_alert').hide();

                            $('#left_before_booking').hide();
                            $('#left_after_booking').fadeIn(300);

                            let providerName = $('#id_users_provider option:selected').text().trim();
                            let contactName = isDifferentContact ? contactNameVal : patientName;
                            let modeText = (appointmentType === 'video') ? 'Online (Video Call)' : 'In-Person (Clinic Visit)';

                            $('#receipt_phone_display').text(fullInternationalPhone);
                            $('#summary_provider').text(providerName);
                            $('#summary_patient').text(patientName);
                            $('#summary_contact').text(contactName);
                            $('#summary_phone').text(fullInternationalPhone);
                            $('#summary_datetime').text(appointmentDate + ' at ' + appointmentTime);
                            $('#summary_mode').text(modeText);

                            $('#appointment_success_summary').fadeIn(300);
                        } else {
                            $('#error_message_text').text(response.message || 'Failed to book appointment.');
                            $('#form_error_alert').fadeIn(200);
                            $('html, body, .login-form-side').animate({ scrollTop: 0 }, 200);
                            setTimeout(function() { $('#form_error_alert').fadeOut(200); }, 9000);
                        }
                    },
                    error: function() {
                        $('#error_message_text').text('Failed to book appointment. Please try again.');
                        $('#form_error_alert').fadeIn(200);
                    }
                });
            });

            // Clean A4 PDF Generator (100% Responsive & Consistent on Mobile, Tablet & Desktop)
$('#download_pdf_btn').on('click', function() {
    const provider = $('#summary_provider').text().trim();
    const patient  = $('#summary_patient').text().trim();
    const contact  = $('#summary_contact').text().trim();
    const phone    = $('#summary_phone').text().trim();
    const datetime = $('#summary_datetime').text().trim();
    const mode     = $('#summary_mode').text().trim();

    const receiptHTML = `
        <div style="width: 700px; max-width: 700px; margin: 0; padding: 28px 32px; background: #ffffff; font-family: Arial, Helvetica, sans-serif; color: #0f172a; box-sizing: border-box;">
            <div style="text-align: center; margin-bottom: 18px;">
                <div style="width: 52px; height: 52px; background-color: #dcfce7; color: #16a34a; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 24px; font-weight: bold; margin-bottom: 10px;">&#10003;</div>
                <h2 style="margin: 0 0 6px 0; font-size: 21px; font-weight: 700; color: #0f172a;">Dr. Sahu Clinic</h2>
                <div style="font-size: 14px; font-weight: 600; color: #0052cc;">Appointment Request Receipt</div>
            </div>

            <div style="background-color: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; padding: 14px 16px; border-radius: 10px; font-size: 13px; line-height: 1.55; margin-bottom: 20px;">
                <div style="margin-bottom: 8px;">
                    Your appointment request has been received! Our office will connect at your given number (<strong>${phone}</strong>). You will receive a confirmation update via WhatsApp.
                </div>
                <div style="font-size: 12px; color: #1e3a8a; border-top: 1px dashed #bfdbfe; padding-top: 8px;">
                    If any error in filling your number, contact us on WhatsApp or Call at <strong>+91-9718-438-375</strong>.
                </div>
            </div>

            <table style="width: 100%; border-collapse: collapse; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 13.5px;">
                <tr>
                    <td style="padding: 12px 16px; border-bottom: 1px solid #e2e8f0; color: #64748b; font-weight: 600; width: 40%;">Doctor</td>
                    <td style="padding: 12px 16px; border-bottom: 1px solid #e2e8f0; color: #0f172a; font-weight: 700; text-align: right;">${provider}</td>
                </tr>
                <tr>
                    <td style="padding: 12px 16px; border-bottom: 1px solid #e2e8f0; color: #64748b; font-weight: 600;">Patient Name</td>
                    <td style="padding: 12px 16px; border-bottom: 1px solid #e2e8f0; color: #0f172a; font-weight: 700; text-align: right;">${patient}</td>
                </tr>
                <tr>
                    <td style="padding: 12px 16px; border-bottom: 1px solid #e2e8f0; color: #64748b; font-weight: 600;">Contact Name</td>
                    <td style="padding: 12px 16px; border-bottom: 1px solid #e2e8f0; color: #0f172a; font-weight: 700; text-align: right;">${contact}</td>
                </tr>
                <tr>
                    <td style="padding: 12px 16px; border-bottom: 1px solid #e2e8f0; color: #64748b; font-weight: 600;">Phone</td>
                    <td style="padding: 12px 16px; border-bottom: 1px solid #e2e8f0; color: #0f172a; font-weight: 700; text-align: right;">${phone}</td>
                </tr>
                <tr>
                    <td style="padding: 12px 16px; border-bottom: 1px solid #e2e8f0; color: #64748b; font-weight: 600;">Date &amp; Time</td>
                    <td style="padding: 12px 16px; border-bottom: 1px solid #e2e8f0; color: #0f172a; font-weight: 700; text-align: right;">${datetime}</td>
                </tr>
                <tr>
                    <td style="padding: 12px 16px; color: #64748b; font-weight: 600;">Consultation Mode</td>
                    <td style="padding: 12px 16px; color: #0f172a; font-weight: 700; text-align: right;">${mode}</td>
                </tr>
            </table>
        </div>
    `;

    const opt = {
        margin: [10, 10, 10, 10],
        filename: 'Appointment_Receipt.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: {
            scale: 2,
            useCORS: true,
            scrollX: 0,
            scrollY: 0,
            x: 0,
            y: 0,
            width: 700,
            windowWidth: 700
        },
        jsPDF: {
            unit: 'mm',
            format: 'a4',
            orientation: 'portrait'
        }
    };

    html2pdf().set(opt).from(receiptHTML).save();
});

        });
    </script>

    <script src="<?= base_url('assets/js/main.js'); ?>"></script>
</body>
</html>
