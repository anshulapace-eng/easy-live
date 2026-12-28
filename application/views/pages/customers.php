<?php extend('layouts/backend_layout'); ?>

<?php section('content'); ?>
<!-- FontAwesome & Google Fonts -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />

<!-- Litepicker CSS (Modern Dual Calendar with Independent Arrows) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/litepicker/dist/css/litepicker.css" />

<style>
    body {
        font-family: 'Inter', sans-serif;
        background-color: #f8fafc;
    }

    .filter-card,
    .customers-card {
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px -1px rgba(0, 0, 0, 0.05);
        background: #ffffff;
        padding: 14px 18px !important;
    }

    /* ================= TOP FILTER SECTION ================= */
    .filter-label {
        font-size: 10.5px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.35px;
        margin-bottom: 4px;
        display: block;
    }
    .filter-control {
        border-radius: 7px !important;
        border: 1px solid #cbd5e1 !important;
        font-size: 12px !important;
        color: #334155 !important;
        height: 32px !important;
        padding: 4px 10px !important;
        background-color: #ffffff !important;
    }
    .filter-control:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.14) !important;
    }

    /* Dual-Calendar Date Range Input */
    .daterange-wrap {
        position: relative;
    }
    .daterange-wrap .daterange-icon {
        position: absolute;
        left: 9px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 11.5px;
        color: #64748b;
        pointer-events: none;
    }
    .daterange-wrap .daterange-input {
        padding-left: 28px !important;
        cursor: pointer;
    }

    /* Litepicker Modern Styling */
    .litepicker {
        font-family: 'Inter', sans-serif !important;
        border-radius: 10px !important;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16) !important;
        border: 1px solid #cbd5e1 !important;
    }
    .litepicker .container__months .month-item-header {
        padding: 8px 6px !important;
    }
    .litepicker .container__months .month-item-header .button-previous-month,
    .litepicker .container__months .month-item-header .button-next-month {
        cursor: pointer;
        border-radius: 6px;
        padding: 4px 8px;
        color: #334155 !important;
    }
    .litepicker .container__months .month-item-header .button-previous-month:hover,
    .litepicker .container__months .month-item-header .button-next-month:hover {
        background: #f1f5f9 !important;
    }
    .litepicker .container__days .day-item.is-start-date,
    .litepicker .container__days .day-item.is-end-date {
        background-color: #3b82f6 !important;
        color: #ffffff !important;
    }
    .litepicker .container__days .day-item.is-in-range {
        background-color: #eff6ff !important;
        color: #1e293b !important;
    }
    .litepicker .container__footer .button-apply {
        background-color: #3b82f6 !important;
        border-radius: 6px !important;
        padding: 5px 14px !important;
        font-weight: 600;
    }
    .litepicker .container__footer .button-cancel {
        border-radius: 6px !important;
        padding: 5px 12px !important;
    }

    /* ================= MODERN SEGMENTED QUICK-DATE PILLS ================= */
    .filter-footer {
        border-top: 1px solid #e2e8f0;
        margin-top: 12px;
        padding-top: 10px;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }
    .quick-date-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }
    .quick-date-group {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 3px 4px 3px 8px;
    }
    .quick-group-label {
        font-size: 11px;
        font-weight: 600;
        color: #475569;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        white-space: nowrap;
    }
    .quick-group-label i {
        font-size: 10.5px;
        color: #3b82f6;
    }
    .quick-pill-track {
        display: inline-flex;
        align-items: center;
        background: #e2e8f0;
        border-radius: 6px;
        padding: 2px;
        gap: 2px;
    }
    .quick-date-btn {
        font-size: 11px;
        font-weight: 500;
        padding: 3px 8px;
        border-radius: 5px;
        border: none;
        background: transparent;
        color: #475569;
        line-height: 1.2;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .quick-date-btn:hover {
        color: #0f172a;
        background: rgba(255, 255, 255, 0.6);
    }
    .quick-date-btn.active {
        background: #ffffff;
        color: #2563eb;
        font-weight: 600;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.12);
    }

    /* ================= MODERN TABLE LOADER (PROGRESS BAR + FROSTED OVERLAY) ================= */
    .table-loader-host {
        position: relative;
        min-height: 140px;
    }
    .table-top-progress {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        border-radius: 10px 10px 0 0;
        overflow: hidden;
        background: rgba(59, 130, 246, 0.12);
        z-index: 22;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.18s ease;
    }
    .table-top-progress.active {
        opacity: 1;
    }
    .table-top-progress::before {
        content: '';
        position: absolute;
        top: 0;
        left: -40%;
        width: 40%;
        height: 100%;
        background: linear-gradient(90deg, transparent, #3b82f6, #2563eb, transparent);
        animation: topBarSlide 1.05s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    }
    @keyframes topBarSlide {
        0%   { left: -40%; }
        100% { left: 100%; }
    }

    .table-loader-overlay {
        position: absolute;
        inset: 0;
        z-index: 20;
        background: rgba(255, 255, 255, 0.68);
        backdrop-filter: blur(2px);
        -webkit-backdrop-filter: blur(2px);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.18s ease, visibility 0.18s ease;
    }
    .table-loader-overlay.active {
        opacity: 1;
        visibility: visible;
        pointer-events: all;
    }
    .table-loader-pill {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        padding: 8px 16px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.10);
        font-size: 12px;
        font-weight: 600;
        color: #1e293b;
    }
    .modern-ring-spinner {
        width: 16px;
        height: 16px;
        border: 2.5px solid #dbeafe;
        border-top-color: #2563eb;
        border-radius: 50%;
        animation: ringSpin 0.65s linear infinite;
        flex-shrink: 0;
    }
    @keyframes ringSpin {
        to { transform: rotate(360deg); }
    }

    /* 10 rows tak no vertical scroll, 10 se zyada par vertical scroll active */
    .table-scroll-box {
        overflow-x: auto;
        overflow-y: visible;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }
    .table-scroll-box.scroll-y-active {
        max-height: 390px;
        overflow-y: auto;
    }
    .table-scroll-box::-webkit-scrollbar,
    .picker-table-wrap::-webkit-scrollbar {
        width: 5px;
        height: 5px;
    }
    .table-scroll-box::-webkit-scrollbar-thumb,
    .picker-table-wrap::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
    .table-scroll-box::-webkit-scrollbar-thumb:hover,
    .picker-table-wrap::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    #customersTable {
        width: 100% !important;
        margin: 0 !important;
        border-collapse: separate;
        border-spacing: 0;
    }

    /* Sticky Header */
    #customersTable thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background-color: #f8fafc !important;
        color: #64748b !important;
        font-weight: 600;
        font-size: 10.5px !important;
        letter-spacing: 0.4px;
        text-transform: uppercase;
        border-bottom: 1px solid #e2e8f0 !important;
        border-top: none !important;
        padding: 7px 10px !important;
        white-space: nowrap !important;
        height: 32px;
    }

    /* Compact TD rows */
    #customersTable tbody td {
        vertical-align: middle;
        padding: 3px 10px !important;
        line-height: 1.22;
        color: #334155;
        font-size: 11.5px !important;
        font-weight: 400 !important;
        border-bottom: 1px solid #f1f5f9 !important;
        background-color: #ffffff !important;
        white-space: nowrap !important;
        --bs-table-accent-bg: transparent;
    }
    #customersTable tbody tr:last-child td {
        border-bottom: none !important;
    }
    #customersTable.table-striped tbody tr:nth-of-type(odd) td {
        background-color: #f8fafc !important;
    }
    #customersTable tbody tr:hover td {
        background-color: #eff6ff !important;
    }

    /* Left-to-right scroll par S.No column fixed rahega */
    #customersTable th:first-child,
    #customersTable td:first-child {
        position: sticky;
        left: 0;
        min-width: 50px;
        width: 50px;
    }
    #customersTable thead th:first-child {
        z-index: 4;
        background-color: #f8fafc !important;
        box-shadow: 2px 0 4px -2px rgba(15, 23, 42, 0.14);
    }
    #customersTable tbody td:first-child {
        z-index: 1;
        box-shadow: 2px 0 4px -2px rgba(15, 23, 42, 0.08);
    }

    .row-subtext {
        font-size: 10px;
        color: #64748b;
        line-height: 1.15;
    }
    .btn-row-action {
        font-size: 10.5px !important;
        padding: 2px 6px !important;
        border-radius: 4px !important;
        line-height: 1.2 !important;
    }

    /* Sorting & Pagination */
    .sortable-th {
        cursor: pointer;
        user-select: none;
    }
    .sortable-th:hover {
        color: #1e293b !important;
    }
    .sort-icon {
        margin-left: 4px;
        font-size: 10px;
        color: #94a3b8;
    }
    .sort-icon.active {
        color: #3b82f6;
    }
    .pagination .page-item.active .page-link {
        background-color: #3b82f6 !important;
        border-color: #3b82f6 !important;
        color: #ffffff !important;
    }
    .pagination .page-link {
        border-radius: 6px;
        color: #475569;
        font-size: 11.5px;
        margin: 0 2px;
        padding: 3px 8px;
    }

    /* ================= CUSTOM DOTTED CIRCULAR SPINNER ================= */
    @keyframes dottedSpin {
        from { transform: rotate(0deg); }
        to   { transform: rotate(360deg); }
    }
    .picker-icon-slot {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 16px;
        height: 16px;
    }
    .dotted-spinner {
        display: inline-block;
        width: 14px;
        height: 14px;
        border: 2.5px dotted #3b82f6;
        border-radius: 50%;
        animation: dottedSpin 0.85s linear infinite;
        vertical-align: middle;
    }
    .dotted-spinner-md {
        width: 22px;
        height: 22px;
        border-width: 3px;
    }

    /* ================= MODAL COMPACT PAGINATED DROPDOWN ================= */
    .custom-picker-dropdown {
        position: relative;
        max-width: 500px;
        width: 100%;
    }
    .picker-trigger {
        background-color: #ffffff !important;
        cursor: pointer;
        height: 34px;
        min-height: 34px;
    }
    .picker-trigger.open {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.14);
    }
    .picker-chevron {
        font-size: 10.5px;
        color: #64748b;
        transition: transform 0.16s ease;
    }
    .picker-trigger.open .picker-chevron {
        transform: rotate(180deg);
    }
    .picker-dropdown-menu {
        position: absolute;
        top: calc(100% + 5px);
        left: 0;
        width: 500px;
        max-width: 100%;
        z-index: 1065;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16);
        overflow: hidden;
    }
    .picker-dropdown-menu.open-up {
        top: auto;
        bottom: calc(100% + 5px);
        box-shadow: 0 -10px 28px rgba(15, 23, 42, 0.16);
    }

    .picker-toolbar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        padding: 7px 10px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }
    .picker-entries {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        color: #64748b;
        white-space: nowrap;
    }
    .picker-per-page {
        width: 66px !important;
        height: 26px !important;
        min-height: 26px !important;
        padding: 1px 22px 1px 7px !important;
        font-size: 11px !important;
        border-radius: 6px !important;
        border: 1px solid #cbd5e1 !important;
        background-color: #ffffff !important;
        color: #334155 !important;
        box-shadow: none !important;
    }
    .picker-search-box {
        position: relative;
        width: 195px;
        max-width: 100%;
    }
    .picker-search-icon {
        position: absolute;
        left: 9px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 10.5px;
        color: #94a3b8;
        pointer-events: none;
    }
    .picker-search-input {
        width: 100% !important;
        height: 26px !important;
        min-height: 26px !important;
        padding: 2px 8px 2px 26px !important;
        font-size: 11.5px !important;
        color: #334155 !important;
        background: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        outline: none !important;
        box-shadow: none !important;
    }
    .picker-search-input:focus {
        border-color: #3b82f6 !important;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.14) !important;
    }

    .picker-table-wrap {
        max-height: 220px;
        overflow-y: auto;
        overflow-x: auto;
        background: #ffffff;
    }
    .picker-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .picker-table thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background: #f1f5f9 !important;
        color: #475569;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        padding: 5px 10px !important;
        white-space: nowrap;
        border-bottom: 1px solid #e2e8f0;
    }
    .picker-table tbody tr {
        cursor: pointer;
    }
    .picker-table tbody td {
        font-size: 11.5px;
        padding: 4px 10px !important;
        line-height: 1.25;
        vertical-align: middle;
        white-space: nowrap;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
    }
    .picker-table tbody tr:last-child td {
        border-bottom: none;
    }
    .picker-table tbody tr:hover td {
        background-color: #f8fafc;
    }
    .picker-table tbody tr.picker-row-selected td {
        background-color: #eff6ff !important;
        font-weight: 600;
        color: #1d4ed8;
    }

    .picker-footer {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
    }
    .picker-info {
        font-size: 10.5px;
        white-space: nowrap;
    }
    .picker-pagination .page-link {
        font-size: 10.5px !important;
        padding: 2px 6px !important;
        margin: 0 1px !important;
        border-radius: 5px !important;
    }

    @media (max-width: 576px) {
        .custom-picker-dropdown,
        .picker-dropdown-menu {
            width: 100%;
            max-width: 100%;
        }
        .picker-search-box {
            width: 100%;
        }
        .picker-footer {
            justify-content: center;
        }
        .filter-footer-actions {
            width: 100%;
            justify-content: flex-end;
        }
    }

    /* Form Controls */
    .form-label-custom {
        font-size: 12px;
        font-weight: 500;
        color: #334155;
        margin-bottom: 2px !important;
    }
    .form-control-custom,
    .form-select-custom {
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 5px 10px !important;
        font-size: 12px !important;
        color: #334155;
    }
    .form-control-custom:focus,
    .form-select-custom:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }
    .input-group-custom {
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background-color: #fff;
        overflow: hidden;
    }
    .input-group-custom:focus-within {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }
    .input-group-custom .input-group-text {
        background: transparent;
        border: none;
        color: #64748b;
        padding: 6px 10px;
    }
    .input-group-custom .form-control,
    .input-group-custom .form-select {
        border: none;
        box-shadow: none;
        padding: 6px 10px;
        font-size: 12px;
        color: #334155;
    }
    .input-group-custom .form-control:focus,
    .input-group-custom .form-select:focus {
        box-shadow: none;
    }

    .modal-body {
        padding: 12px 16px !important;
    }
    .modal-body .bg-white {
        padding: 10px 12px !important;
        margin-bottom: 8px !important;
    }
    .select2-container--bootstrap-5 .select2-results__option,
    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        font-size: 12px !important;
        font-weight: normal !important;
    }
</style>

<?php
$filters = $filters ?? [
    'provider_id'       => '',
    'appt_status'       => '',
    'created_by'        => '',
    'from_date'         => '',
    'to_date'           => '',
    'created_from_date' => '',
    'created_to_date'   => '',
    'search'            => '',
];
$filter_providers = $filter_providers ?? [];
$filter_creators  = $filter_creators ?? [];

$appt_range_display = (!empty($filters['from_date']) && !empty($filters['to_date']))
    ? date('d M Y', strtotime($filters['from_date'])) . ' - ' . date('d M Y', strtotime($filters['to_date']))
    : '';

$created_range_display = (!empty($filters['created_from_date']) && !empty($filters['created_to_date']))
    ? date('d M Y', strtotime($filters['created_from_date'])) . ' - ' . date('d M Y', strtotime($filters['created_to_date']))
    : '';

$th = function (string $key, string $label) use ($p): string {
    $active = ($p['sort_by'] === $key);
    $icon   = $active ? ($p['sort_dir'] === 'ASC' ? 'fa-sort-up' : 'fa-sort-down') : 'fa-sort';
    return '<th class="sortable-th" data-sort="' . $key . '">'
        . $label . ' <i class="fa-solid ' . $icon . ' sort-icon ' . ($active ? 'active' : '') . '"></i></th>';
};
?>

<div class="container py-4" style="max-width: 1140px;">

    <?php if (session('success')): ?>
        <div id="success-alert" class="alert alert-success alert-dismissible fade show shadow-sm mb-3" role="alert" style="font-size: 13px; border-radius: 8px;">
            <i class="fa-solid fa-circle-check me-2"></i><?= session('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- AJAX notification container -->
    <div id="ajax-alert-container"></div>

    <!-- Page Header -->
    <div class="row mb-3 align-items-center">
        <div class="col-sm-8">
            <h3 class="fw-bold text-dark mb-1" style="font-size: 20px;">
                <i class="fa-solid fa-users me-2 text-primary"></i> Customer Management
            </h3>
            <p class="text-muted small mb-0">View and manage all registered customers, appointments, and assigned providers.</p>
        </div>
        <div class="col-sm-4 text-sm-end mt-3 mt-sm-0">
            <button type="button" class="btn btn-sm btn-primary fw-semibold px-3 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#addCustomerModal" style="border-radius: 6px;">
                <i class="fa-solid fa-user-plus me-1"></i> Add Customer
            </button>
        </div>
    </div>

    <!-- Top Filter Section -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card filter-card">
                <div class="row g-2 align-items-end">
                    <div class="col-12 col-sm-6 col-md-4 col-lg">
                        <label for="filterProvider" class="filter-label">Assigned Provider</label>
                        <select id="filterProvider" class="form-select filter-control">
                            <option value="">All Providers</option>
                            <?php foreach ($filter_providers as $prov): ?>
                                <?php $prov_name = trim(($prov['first_name'] ?? '') . ' ' . ($prov['last_name'] ?? '')); ?>
                                <option value="<?= $prov['id'] ?>" <?= (string) $filters['provider_id'] === (string) $prov['id'] ? 'selected' : '' ?>>
                                    <?= html_escape($prov_name ?: 'Provider #' . $prov['id']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4 col-lg">
                        <label for="filterStatus" class="filter-label">Appointment Status</label>
                        <select id="filterStatus" class="form-select filter-control">
                            <option value="">All Status</option>
                            <option value="Booked" <?= $filters['appt_status'] === 'Booked' ? 'selected' : '' ?>>Booked</option>
                            <option value="Confirmed" <?= $filters['appt_status'] === 'Confirmed' ? 'selected' : '' ?>>Confirmed</option>
                            <option value="Rescheduled" <?= $filters['appt_status'] === 'Rescheduled' ? 'selected' : '' ?>>Rescheduled</option>
                            <option value="Cancelled" <?= $filters['appt_status'] === 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            <option value="Draft" <?= $filters['appt_status'] === 'Draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="no_appointment" <?= $filters['appt_status'] === 'no_appointment' ? 'selected' : '' ?>>No Appointment</option>
                        </select>
                    </div>

                    <div class="col-12 col-sm-6 col-md-4 col-lg">
                        <label for="filterCreatedBy" class="filter-label">Created By</label>
                        <select id="filterCreatedBy" class="form-select filter-control">
                            <option value="">All Sources</option>
                            <option value="online" <?= $filters['created_by'] === 'online' ? 'selected' : '' ?>>Patient (Online)</option>
                            <?php foreach ($filter_creators as $creator): ?>
                                <?php
                                    $creator_name = trim(($creator['first_name'] ?? '') . ' ' . ($creator['last_name'] ?? ''));
                                    $role_label   = !empty($creator['role_name']) ? ' (' . $creator['role_name'] . ')' : '';
                                ?>
                                <option value="<?= $creator['id'] ?>" <?= (string) $filters['created_by'] === (string) $creator['id'] ? 'selected' : '' ?>>
                                    <?= html_escape(($creator_name ?: 'Staff #' . $creator['id']) . $role_label) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Appointment Date Range (Single Input -> Dual Calendar with Independent Arrows) -->
                    <div class="col-12 col-sm-6 col-md-6 col-lg">
                        <label for="apptDateRange" class="filter-label">Appt. Date Range</label>
                        <div class="daterange-wrap">
                            <i class="fa-regular fa-calendar daterange-icon"></i>
                            <input type="text" id="apptDateRange" class="form-control filter-control daterange-input"
                                value="<?= html_escape($appt_range_display) ?>" placeholder="From - To Date" readonly autocomplete="off">
                            <input type="hidden" id="filterFromDate" value="<?= html_escape($filters['from_date']) ?>">
                            <input type="hidden" id="filterToDate" value="<?= html_escape($filters['to_date']) ?>">
                        </div>
                    </div>

                    <!-- Created Date Range (Single Input -> Dual Calendar with Independent Arrows) -->
                    <div class="col-12 col-sm-6 col-md-6 col-lg">
                        <label for="createdDateRange" class="filter-label">Created Date Range</label>
                        <div class="daterange-wrap">
                            <i class="fa-regular fa-calendar-plus daterange-icon"></i>
                            <input type="text" id="createdDateRange" class="form-control filter-control daterange-input"
                                value="<?= html_escape($created_range_display) ?>" placeholder="From - To Date" readonly autocomplete="off">
                            <input type="hidden" id="filterCreatedFromDate" value="<?= html_escape($filters['created_from_date']) ?>">
                            <input type="hidden" id="filterCreatedToDate" value="<?= html_escape($filters['created_to_date']) ?>">
                        </div>
                    </div>
                </div>

                <!-- Compact Single-Row Segmented Quick Dates + Reset/Search -->
                <div class="filter-footer">
                    <div class="quick-date-bar">
                        <!-- Appointment Quick Date -->
                        <div class="quick-date-group">
                            <span class="quick-group-label">
                                <i class="fa-regular fa-calendar"></i> Appt
                            </span>
                            <div class="quick-pill-track">
                                <button type="button" class="quick-date-btn" data-target="appt" data-days="0">Today</button>
                                <button type="button" class="quick-date-btn" data-target="appt" data-days="6">7D</button>
                                <button type="button" class="quick-date-btn" data-target="appt" data-days="29">30D</button>
                                <button type="button" class="quick-date-btn" data-target="appt" data-days="all">All</button>
                            </div>
                        </div>

                        <!-- Created Quick Date -->
                        <div class="quick-date-group">
                            <span class="quick-group-label">
                                <i class="fa-regular fa-clock"></i> Created
                            </span>
                            <div class="quick-pill-track">
                                <button type="button" class="quick-date-btn" data-target="created" data-days="0">Today</button>
                                <button type="button" class="quick-date-btn" data-target="created" data-days="6">7D</button>
                                <button type="button" class="quick-date-btn" data-target="created" data-days="29">30D</button>
                                <button type="button" class="quick-date-btn" data-target="created" data-days="all">All</button>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 filter-footer-actions">
                        <button type="button" id="resetFilterBtn" class="btn btn-sm btn-outline-secondary px-3 fw-semibold" style="font-size: 12px; border-radius: 6px;">
                            <i class="fa-solid fa-rotate-left me-1"></i> Reset
                        </button>
                        <button type="button" id="applyFilterBtn" class="btn btn-sm btn-primary px-3 fw-semibold" style="font-size: 12px; border-radius: 6px;">
                            <i class="fa-solid fa-magnifying-glass me-1"></i> Search
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Customers Table Card -->
    <div class="row">
        <div class="col-12">
            <div class="card customers-card">

                <!-- Top Bar: Show Entries + Search -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div class="d-flex align-items-center gap-2 small text-muted">
                        <span>Show</span>
                        <select id="perPage" class="form-select form-select-sm" style="width: 72px;">
                            <?php foreach ([10, 25, 50, 100] as $size): ?>
                                <option value="<?= $size ?>" <?= $p['per_page'] === $size ? 'selected' : '' ?>><?= $size ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span>entries</span>
                    </div>

                    <div class="input-group input-group-sm" style="width: 260px;">
                        <span class="input-group-text bg-white text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                        <input type="text" id="customerSearch" class="form-control" value="<?= html_escape($filters['search']) ?>" placeholder="Search name, phone, provider...">
                    </div>
                </div>

                <!-- Table Loader Host (Overlay + Top Progress Bar stays intact across AJAX updates) -->
                <div class="table-loader-host">
                    <div id="tableTopProgress" class="table-top-progress"></div>
                    <div id="tableLoaderOverlay" class="table-loader-overlay" aria-live="polite">
                        <div class="table-loader-pill">
                            <span class="modern-ring-spinner"></span>
                            <span>Loading customers...</span>
                        </div>
                    </div>

                    <!-- AJAX Replaceable Container -->
                    <div id="customersContainer">
                        <div class="table-scroll-box <?= count($customers) > 10 ? 'scroll-y-active' : '' ?>">
                            <table id="customersTable" class="table table-striped table-hover w-100">
                                <thead>
                                    <tr>
                                        <th class="ps-3">S.No</th>
                                        <?= $th('patient', 'Patient Name') ?>
                                        <?= $th('contact', 'Contact Name') ?>
                                        <?= $th('phone', 'Phone') ?>
                                        <?= $th('provider', 'Assigned Provider') ?>
                                        <?= $th('appt', 'Appointment Date & Time') ?>
                                        <?= $th('created', 'Created By') ?>
                                        <th class="pe-3 text-center" style="width: 85px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($customers)): ?>
                                        <?php
                                        $counter    = $p['offset'];
                                        $can_delete = in_array(session('role_slug'), [DB_SLUG_ADMIN, DB_SLUG_PROVIDER], true)
                                            && !cannot('delete', PRIV_CUSTOMERS);
                                        ?>
                                        <?php foreach ($customers as $row): ?>
                                            <tr>
                                                <td class="ps-3 text-muted fw-semibold"><?= ++$counter; ?></td>
                                                <td>
                                                    <div class="fw-medium text-dark"><?= html_escape($row['first_name'] ?? ''); ?></div>
                                                    <?php if (!empty($row['email'])): ?>
                                                        <div class="row-subtext"><?= html_escape($row['email']); ?></div>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <div class="fw-medium text-dark"><?= html_escape($row['last_name'] ?? ''); ?></div>
                                                </td>
                                                <td><span><?= html_escape($row['phone_number'] ?? 'N/A'); ?></span></td>
                                                <td>
                                                    <?php if (!empty($row['provider_first_name'])): ?>
                                                        <?= html_escape($row['provider_first_name'] . ' ' . $row['provider_last_name']); ?>
                                                    <?php else: ?>
                                                        <span class="text-muted fst-italic">Unassigned</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if (!empty($row['start_datetime'])): ?>
                                                        <div>
                                                            <?= date('d M Y', strtotime($row['start_datetime'])); ?> |
                                                            <?= date('h:i A', strtotime($row['start_datetime'])); ?>
                                                            <?php if (!empty($row['end_datetime'])): ?>
                                                                - <?= date('h:i A', strtotime($row['end_datetime'])); ?>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="row-subtext">(<?= html_escape($row['appointment_status']); ?>)</div>
                                                    <?php else: ?>
                                                        <span class="text-muted fst-italic">No Appointment</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if (!empty($row['created_by'])): ?>
                                                        <div>
                                                            <?php if ((int) $row['created_by'] === (int) $row['id']): ?>
                                                                <span class="badge bg-info text-dark" style="font-size: 9.5px; padding: 2px 5px;">Patient (Online)</span>
                                                            <?php elseif (!empty($row['creator_first_name'])): ?>
                                                                <?= html_escape($row['creator_first_name']); ?>
                                                            <?php else: ?>
                                                                <span class="text-muted">Staff ID: <?= $row['created_by']; ?></span>
                                                            <?php endif; ?>
                                                        </div>
                                                        <?php if (!empty($row['create_datetime'])): ?>
                                                            <div class="row-subtext"><?= date('d M Y, h:i A', strtotime($row['create_datetime'])); ?></div>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="pe-3 text-center">
                                                    <div class="d-inline-flex align-items-center gap-1">
                                                        <button type="button"
                                                            class="btn btn-light border text-primary btn-row-action edit-customer-btn"
                                                            data-customer-id="<?= $row['id']; ?>"
                                                            title="Edit Customer">
                                                            <i class="fa-solid fa-pen-to-square"></i>
                                                        </button>

                                                        <?php if ($can_delete): ?>
                                                            <button type="button"
                                                                class="btn btn-light border text-danger btn-row-action delete-customer-btn"
                                                                data-customer-id="<?= $row['id']; ?>"
                                                                data-customer-name="<?= html_escape(trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''))); ?>"
                                                                title="Delete Customer">
                                                                <i class="fa-solid fa-trash-can"></i>
                                                            </button>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-4">No customers found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination Footer -->
                        <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 gap-2">
                            <div class="small text-muted" style="font-size: 11.5px;">
                                Showing <strong><?= $p['from'] ?></strong> to <strong><?= $p['to'] ?></strong> of <strong><?= $p['total_rows'] ?></strong> entries
                            </div>

                            <?php if ($p['total_pages'] > 1): ?>
                                <?php
                                    $start = max(1, $p['page'] - 2);
                                    $end   = min($p['total_pages'], $p['page'] + 2);
                                ?>
                                <ul class="pagination pagination-sm mb-0">
                                    <li class="page-item <?= $p['page'] <= 1 ? 'disabled' : '' ?>">
                                        <a class="page-link" href="#" data-page="<?= $p['page'] - 1 ?>">Previous</a>
                                    </li>

                                    <?php if ($start > 1): ?>
                                        <li class="page-item"><a class="page-link" href="#" data-page="1">1</a></li>
                                        <?php if ($start > 2): ?>
                                            <li class="page-item disabled"><span class="page-link">...</span></li>
                                        <?php endif; ?>
                                    <?php endif; ?>

                                    <?php for ($i = $start; $i <= $end; $i++): ?>
                                        <li class="page-item <?= $i === $p['page'] ? 'active' : '' ?>">
                                            <a class="page-link" href="#" data-page="<?= $i ?>"><?= $i ?></a>
                                        </li>
                                    <?php endfor; ?>

                                    <?php if ($end < $p['total_pages']): ?>
                                        <?php if ($end < $p['total_pages'] - 1): ?>
                                            <li class="page-item disabled"><span class="page-link">...</span></li>
                                        <?php endif; ?>
                                        <li class="page-item"><a class="page-link" href="#" data-page="<?= $p['total_pages'] ?>"><?= $p['total_pages'] ?></a></li>
                                    <?php endif; ?>

                                    <li class="page-item <?= $p['page'] >= $p['total_pages'] ? 'disabled' : '' ?>">
                                        <a class="page-link" href="#" data-page="<?= $p['page'] + 1 ?>">Next</a>
                                    </li>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Add New Customer Modal -->
<div class="modal fade" id="addCustomerModal" tabindex="-1" aria-labelledby="addCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-bottom px-3 py-2 bg-primary text-white">
                <h5 class="modal-title fw-bold" id="addCustomerModalLabel" style="font-size: 16px;">
                    <i class="fa-solid fa-user-plus me-2"></i> Add New Customer
                </h5>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="<?= site_url('customers/store') ?>" method="POST" class="customer-add-form">
                <input type="hidden" name="csrf_token" id="form_csrf_token">

                <div class="modal-body p-4 bg-light">
                    <div class="bg-white p-3 rounded-3 border shadow-sm">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label form-label-custom">Patient Name <span class="text-danger">*</span></label>
                                <input type="text" name="customer[first_name]" id="first-name1" class="form-control form-control-custom" placeholder="Enter patient name">
                                <span class="text-danger errortext small"></span>
                            </div>
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label form-label-custom mb-0">Contact Name</label>
                                    <div class="form-check form-check-inline m-0">
                                        <input class="form-check-input same-as-patient-checkbox" type="checkbox">
                                        <label class="form-check-label text-muted" style="font-size: 11px;">Same as Patient</label>
                                    </div>
                                </div>
                                <input type="text" name="customer[last_name]" id="last-name1" class="form-control form-control-custom" placeholder="Enter contact name">
                                <span class="text-danger errortext small"></span>
                            </div>
                            <div class="col-12">
                                <label class="form-label form-label-custom">Phone Number <span class="text-danger">*</span></label>
                                <input type="text" name="customer[phone_number]" id="phone-number1" class="form-control form-control-custom" required placeholder="Enter phone number">
                                <span class="text-danger errortext small"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top px-4 py-3 bg-white">
                    <button type="button" class="btn btn-light border px-4 fw-semibold text-secondary shadow-sm" data-bs-dismiss="modal" style="border-radius: 8px;">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold shadow-sm" style="border-radius: 8px;">
                        <i class="fa-solid fa-check me-1"></i> Save Customer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Single Dynamic Edit Modal -->
<div class="modal fade" id="sharedCustomerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-bottom px-3 py-2 bg-primary text-white">
                <h5 class="modal-title fw-bold" style="font-size: 16px;">
                    <i class="fa-solid fa-pen-to-square text-white me-2"></i> Edit Appointment &amp; Customer Details
                </h5>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="<?= site_url('customers/update') ?>" method="POST" class="customer-update-form">
                <div class="modal-body p-4 bg-light" id="shared-modal-body-content">
                    <div class="text-center py-4">
                        <i class="fa-solid fa-spinner fa-spin fa-2x text-primary"></i>
                        <p class="text-muted mt-2 mb-0" style="font-size: 12px;">Loading details...</p>
                    </div>
                </div>
                <div class="modal-footer border-top px-4 py-3 bg-white">
                    <button type="button" class="btn btn-light border px-4 fw-semibold text-secondary shadow-sm" data-bs-dismiss="modal" style="border-radius: 8px;">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4 fw-semibold shadow-sm" style="border-radius: 8px;">
                        <i class="fa-solid fa-check me-1"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteCustomerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
            <div class="modal-header border-bottom px-3 py-2 bg-danger text-white">
                <h6 class="modal-title fw-bold mb-0">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i> Confirm Delete
                </h6>
                <button type="button" class="btn-close btn-close-white shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-3 px-3">
                <p class="mb-1 fw-semibold text-dark" style="font-size: 13px;">
                    Delete <span id="deleteCustomerName" class="text-danger"></span>?
                </p>
                <p class="text-muted mb-0" style="font-size: 11.5px;">
                    This will permanently remove the customer and their appointments.
                </p>
                <input type="hidden" id="deleteCustomerId">
            </div>
            <div class="modal-footer border-top py-2 px-3 d-flex justify-content-between bg-light">
                <button type="button" class="btn btn-sm btn-light border px-3 fw-semibold" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="confirmDeleteBtn" class="btn btn-sm btn-danger px-3 fw-semibold">
                    <i class="fa-solid fa-trash-can me-1"></i> Delete
                </button>
            </div>
        </div>
    </div>
</div>

<?php end_section('content'); ?>

<?php section('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/litepicker/dist/litepicker.js"></script>

<script>
    $(document).ready(function() {
        const customersUrl = "<?= site_url('customers') ?>";
        const pickerUrl    = "<?= site_url('customers/picker_customers') ?>";

        let state = {
            page: <?= (int) $p['page'] ?>,
            sort_by: <?= json_encode($p['sort_by']) ?>,
            sort_dir: <?= json_encode($p['sort_dir']) ?>
        };
        let searchTimer;
        let pickerTimer;
        let selectedPickerId = null;
        let mainTableXhr     = null;
        let pickerXhr        = null;

        setTimeout(function() {
            $('#success-alert').fadeOut(200, function() {
                $(this).remove();
            });
        }, 6000);

        function escapeHtml(str) {
            return String(str || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function showAjaxAlert(type, message) {
            const icon = type === 'success' ? 'fa-circle-check' : 'fa-circle-exclamation';
            const html = `
                <div class="alert alert-${type} alert-dismissible fade show shadow-sm mb-3" role="alert" style="font-size: 13px; border-radius: 8px;">
                    <i class="fa-solid ${icon} me-2"></i>${escapeHtml(message)}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>`;
            $('#ajax-alert-container').html(html);
            setTimeout(() => $('#ajax-alert-container .alert').fadeOut(200, function() { $(this).remove(); }), 5000);
        }

        // ================= TABLE LOADER TOGGLE =================
        function setTableLoading(isLoading) {
            const $overlay  = $('#tableLoaderOverlay');
            const $progress = $('#tableTopProgress');
            const $searchBtn = $('#applyFilterBtn');

            if (isLoading) {
                $overlay.addClass('active');
                $progress.addClass('active');
                $searchBtn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i> Searching...');
            } else {
                $overlay.removeClass('active');
                $progress.removeClass('active');
                $searchBtn.prop('disabled', false).html('<i class="fa-solid fa-magnifying-glass me-1"></i> Search');
            }
        }

        // ================= DUAL-CALENDAR LITEPICKER (INDEPENDENT ARROWS) =================
        function formatYMD(dateObj) {
            const y = dateObj.getFullYear();
            const m = String(dateObj.getMonth() + 1).padStart(2, '0');
            const d = String(dateObj.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        }

        function formatDisplayDate(dateObj) {
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            const d = String(dateObj.getDate()).padStart(2, '0');
            return `${d} ${months[dateObj.getMonth()]} ${dateObj.getFullYear()}`;
        }

        function initSplitDualPicker(inputSelector, fromSelector, toSelector, quickTarget) {
            const inputEl  = document.querySelector(inputSelector);
            const initFrom = $(fromSelector).val();
            const initTo   = $(toSelector).val();

            const picker = new Litepicker({
                element: inputEl,
                singleMode: false,
                numberOfMonths: 2,
                numberOfColumns: 2,
                splitView: true, // Left aur Right dono calendars ke apne alag < aur > arrows
                autoApply: false,
                format: 'DD MMM YYYY',
                dropdowns: {
                    minYear: 2020,
                    maxYear: new Date().getFullYear() + 5,
                    months: true,
                    years: true
                },
                buttonText: {
                    apply: 'Apply',
                    cancel: 'Clear',
                    previousMonth: '<i class="fa-solid fa-chevron-left"></i>',
                    nextMonth: '<i class="fa-solid fa-chevron-right"></i>'
                },
                setup: function(p) {
                    p.on('button:apply', function(date1, date2) {
                        if (date1 && date2) {
                            const d1 = date1.dateInstance;
                            const d2 = date2.dateInstance;
                            $(fromSelector).val(formatYMD(d1));
                            $(toSelector).val(formatYMD(d2));
                            $(inputSelector).val(formatDisplayDate(d1) + ' - ' + formatDisplayDate(d2));
                            $(`.quick-date-btn[data-target="${quickTarget}"]`).removeClass('active');
                        }
                    });

                    p.on('button:cancel', function() {
                        p.clearSelection();
                        $(inputSelector).val('');
                        $(fromSelector).val('');
                        $(toSelector).val('');
                        $(`.quick-date-btn[data-target="${quickTarget}"]`).removeClass('active');
                    });
                }
            });

            if (initFrom && initTo) {
                picker.setDateRange(initFrom, initTo);
            }

            return picker;
        }

        const apptPicker    = initSplitDualPicker('#apptDateRange', '#filterFromDate', '#filterToDate', 'appt');
        const createdPicker = initSplitDualPicker('#createdDateRange', '#filterCreatedFromDate', '#filterCreatedToDate', 'created');

        function syncSameAsPatient($modal) {
            let patientInput = $modal.find('input[name="first-name"]');
            let contactInput = $modal.find('input[name="last-name"]');
            let checkbox     = $modal.find('.same-as-patient-checkbox');

            if (!patientInput.length || !contactInput.length) return;

            patientInput.off('input.sameAs');
            if (patientInput.val().trim() !== '' && patientInput.val().trim() === contactInput.val().trim()) {
                checkbox.prop('checked', true);
                patientInput.on('input.sameAs', function() {
                    contactInput.val(patientInput.val());
                });
            } else {
                checkbox.prop('checked', false);
            }
        }

        // ================= MAIN TABLE FILTERS + PAGINATION =================
        function loadCustomers(page = 1) {
            if (mainTableXhr && mainTableXhr.readyState !== 4) {
                mainTableXhr.abort();
            }

            state.page = page;
            const query = $.param({
                page: page,
                per_page: $('#perPage').val(),
                search: $.trim($('#customerSearch').val()),
                sort_by: state.sort_by,
                sort_dir: state.sort_dir,
                provider_id: $('#filterProvider').val(),
                appt_status: $('#filterStatus').val(),
                created_by: $('#filterCreatedBy').val(),
                from_date: $('#filterFromDate').val(),
                to_date: $('#filterToDate').val(),
                created_from_date: $('#filterCreatedFromDate').val(),
                created_to_date: $('#filterCreatedToDate').val()
            });

            setTableLoading(true);

            mainTableXhr = $.ajax({
                url: customersUrl + '?' + query,
                type: 'GET',
                global: false,
                success: function(response) {
                    const doc = new DOMParser().parseFromString(response, 'text/html');
                    const updated = doc.querySelector('#customersContainer');
                    if (updated) {
                        $('#customersContainer').html(updated.innerHTML);
                    }
                },
                error: function(xhr, status) {
                    if (status === 'abort') return;
                    $('#customersContainer').html('<div class="text-center text-danger py-4">Failed to load customers.</div>');
                },
                complete: function(xhr, status) {
                    if (status !== 'abort') {
                        setTableLoading(false);
                    }
                }
            });
        }

        // Top Filter Search & Reset buttons
        $('#applyFilterBtn').on('click', function() {
            loadCustomers(1);
        });

        $('#resetFilterBtn').on('click', function() {
            $('#filterProvider, #filterStatus, #filterCreatedBy, #customerSearch').val('');
            $('#apptDateRange, #filterFromDate, #filterToDate').val('');
            $('#createdDateRange, #filterCreatedFromDate, #filterCreatedToDate').val('');
            apptPicker.clearSelection();
            createdPicker.clearSelection();
            $('.quick-date-btn').removeClass('active');
            state.sort_by  = '';
            state.sort_dir = 'DESC';
            loadCustomers(1);
        });

        // Quick Date Presets (Appt. Date aur Created Date dono ke liye alag-alag)
        $('.quick-date-btn').on('click', function() {
            const target = $(this).data('target');
            const days   = $(this).data('days');

            $(`.quick-date-btn[data-target="${target}"]`).removeClass('active');
            $(this).addClass('active');

            const isAppt    = target === 'appt';
            const $input    = isAppt ? $('#apptDateRange') : $('#createdDateRange');
            const $from     = isAppt ? $('#filterFromDate') : $('#filterCreatedFromDate');
            const $to       = isAppt ? $('#filterToDate') : $('#filterCreatedToDate');
            const pickerObj = isAppt ? apptPicker : createdPicker;

            if (days === 'all') {
                pickerObj.clearSelection();
                $input.val('');
                $from.val('');
                $to.val('');
                return;
            }

            const end   = new Date();
            const start = new Date();
            start.setDate(end.getDate() - Number(days));

            const startYmd = formatYMD(start);
            const endYmd   = formatYMD(end);

            $from.val(startYmd);
            $to.val(endYmd);
            $input.val(formatDisplayDate(start) + ' - ' + formatDisplayDate(end));
            pickerObj.setDateRange(startYmd, endYmd);
        });

        // Pagination click
        $(document).on('click', '#customersContainer .page-link', function(e) {
            e.preventDefault();
            if ($(this).closest('.page-item').hasClass('disabled active')) return;
            loadCustomers($(this).data('page'));
        });

        // Column sort click
        $(document).on('click', '#customersContainer .sortable-th', function() {
            const col = $(this).data('sort');
            state.sort_dir = (state.sort_by === col && state.sort_dir === 'ASC') ? 'DESC' : 'ASC';
            state.sort_by = col;
            loadCustomers(1);
        });

        // Show entries & Table live search
        $('#perPage').on('change', () => loadCustomers(1));
        $('#customerSearch').on('input', function() {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => loadCustomers(1), 350);
        });

        // ================= MODAL CUSTOMER DROPDOWN TABLE =================
        function closePickerDropdown($scope) {
            const $target = $scope || $(document);
            $target.find('.picker-dropdown-menu').addClass('d-none').removeClass('open-up');
            $target.find('.picker-trigger').removeClass('open');
        }

        function positionPickerDropdown($dropdown) {
            const triggerEl = $dropdown.find('.picker-trigger')[0];
            const $menu     = $dropdown.find('.picker-dropdown-menu');
            if (!triggerEl) return;

            const rect       = triggerEl.getBoundingClientRect();
            const spaceBelow = window.innerHeight - rect.bottom;
            const spaceAbove = rect.top;

            if (spaceBelow < 320 && spaceAbove > spaceBelow) {
                $menu.addClass('open-up');
            } else {
                $menu.removeClass('open-up');
            }
        }

        function setPickerLoading($dropdown, isLoading) {
            const $chevron = $dropdown.find('.picker-chevron');
            const $spinner = $dropdown.find('.picker-trigger-spinner');
            if (isLoading) {
                $chevron.addClass('d-none');
                $spinner.removeClass('d-none');
            } else {
                $spinner.addClass('d-none');
                $chevron.removeClass('d-none');
            }
        }

        function loadPickerCustomers($dropdown, page = 1) {
            const $tbody   = $dropdown.find('.picker-tbody');
            const $info    = $dropdown.find('.picker-info');
            const $pager   = $dropdown.find('.picker-pagination');
            const search   = $.trim($dropdown.find('.picker-search-input').val()).slice(0, 10);
            const per_page = $dropdown.find('.picker-per-page').val() || 10;

            if (pickerXhr && pickerXhr.readyState !== 4) {
                pickerXhr.abort();
            }

            setPickerLoading($dropdown, true);
            $tbody.html(`
                <tr>
                    <td colspan="3" class="text-center py-3">
                        <span class="dotted-spinner dotted-spinner-md"></span>
                    </td>
                </tr>
            `);

            pickerXhr = $.ajax({
                url: pickerUrl,
                type: 'GET',
                dataType: 'json',
                global: false,
                data: { page: page, per_page: per_page, search: search },
                success: function(res) {
                    const rows = res.data || [];

                    if (!rows.length) {
                        $tbody.html('<tr><td colspan="3" class="text-center text-muted py-3">No customers found.</td></tr>');
                    } else {
                        let html = '';
                        rows.forEach(function(c) {
                            const isPicked = String(selectedPickerId) === String(c.id);
                            const fname    = escapeHtml(c.first_name || '');
                            const lname    = escapeHtml(c.last_name || '');
                            const phone    = escapeHtml(c.phone_number || '');

                            html += `
                                <tr class="picker-row ${isPicked ? 'picker-row-selected' : ''}"
                                    data-id="${c.id}"
                                    data-firstname="${fname}"
                                    data-lastname="${lname}"
                                    data-phone="${phone}">
                                    <td>${fname || '-'}</td>
                                    <td>${lname || '-'}</td>
                                    <td>${phone || 'N/A'}</td>
                                </tr>`;
                        });
                        $tbody.html(html);
                    }

                    $info.html(`Showing <strong>${res.from}</strong>–<strong>${res.to}</strong> of <strong>${res.total_rows}</strong>`);

                    if (res.total_pages <= 1) {
                        $pager.empty();
                        positionPickerDropdown($dropdown);
                        return;
                    }

                    const cur   = res.page;
                    const total = res.total_pages;
                    const start = Math.max(1, cur - 1);
                    const end   = Math.min(total, cur + 1);

                    let pHtml = `
                        <li class="page-item ${cur <= 1 ? 'disabled' : ''}">
                            <a class="page-link picker-page-link" href="#" data-page="${cur - 1}">Prev</a>
                        </li>`;

                    if (start > 1) {
                        pHtml += `<li class="page-item"><a class="page-link picker-page-link" href="#" data-page="1">1</a></li>`;
                        if (start > 2) pHtml += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                    }

                    for (let i = start; i <= end; i++) {
                        pHtml += `
                            <li class="page-item ${i === cur ? 'active' : ''}">
                                <a class="page-link picker-page-link" href="#" data-page="${i}">${i}</a>
                            </li>`;
                    }

                    if (end < total) {
                        if (end < total - 1) pHtml += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                        pHtml += `<li class="page-item"><a class="page-link picker-page-link" href="#" data-page="${total}">${total}</a></li>`;
                    }

                    pHtml += `
                        <li class="page-item ${cur >= total ? 'disabled' : ''}">
                            <a class="page-link picker-page-link" href="#" data-page="${cur + 1}">Next</a>
                        </li>`;

                    $pager.html(pHtml);
                    positionPickerDropdown($dropdown);
                },
                error: function(xhr, status) {
                    if (status === 'abort') return;
                    $tbody.html('<tr><td colspan="3" class="text-center text-danger py-3">Failed to load customers.</td></tr>');
                },
                complete: function(xhr, status) {
                    if (status !== 'abort') {
                        setPickerLoading($dropdown, false);
                    }
                }
            });
        }

        // Toggle between 'New' and 'Select' tabs
        $(document).on('click', '.customer-mode-toggle button', function() {
            let $group = $(this).closest('.customer-mode-toggle');
            let $modal = $(this).closest('.modal');
            let mode   = $(this).data('mode');

            $group.find('button').removeClass('active');
            $(this).addClass('active');

            let searchContainer = $modal.find('.select-search-container');
            let patientInput    = $modal.find('input[name="first-name"]');
            let contactInput    = $modal.find('input[name="last-name"]');
            let phoneInput      = $modal.find('input[name="phone-number"]');

            closePickerDropdown($modal);

            if (mode === 'select') {
                searchContainer.removeClass('d-none');
            } else {
                searchContainer.addClass('d-none');
                selectedPickerId = null;
                $modal.find('.custom-picker-dropdown').removeData('last-search');
                $modal.find('.picker-search-input').val('');
                $modal.find('.picker-per-page').val('10');
                $modal.find('.picker-trigger-label')
                    .addClass('text-muted')
                    .removeClass('text-dark fw-medium')
                    .text('Select customer from list...');

                let defaultInput = $modal.find('.default-value-holder');
                patientInput.val(defaultInput.data('fname'));
                contactInput.val(defaultInput.data('lname'));
                phoneInput.val(defaultInput.data('dphone'));
                syncSameAsPatient($modal);
            }
        });

        $(document).on('click', '.picker-trigger', function(e) {
            e.stopPropagation();
            const $dropdown = $(this).closest('.custom-picker-dropdown');
            const $menu     = $dropdown.find('.picker-dropdown-menu');
            const isOpen    = !$menu.hasClass('d-none');

            if (isOpen) {
                closePickerDropdown($dropdown);
            } else {
                $(this).addClass('open');
                $menu.removeClass('d-none');
                $dropdown.data('last-search', $.trim($dropdown.find('.picker-search-input').val()).slice(0, 10));
                positionPickerDropdown($dropdown);
                loadPickerCustomers($dropdown, 1);
                $dropdown.find('.picker-search-input').trigger('focus');
            }
        });

        $(document).on('click', '.picker-dropdown-menu', function(e) {
            e.stopPropagation();
        });

        $(document).on('click', function() {
            closePickerDropdown();
        });
        $(document).on('keydown', function(e) {
            if (e.key === 'Escape') closePickerDropdown();
        });

        $(document).on('change', '.picker-per-page', function() {
            loadPickerCustomers($(this).closest('.custom-picker-dropdown'), 1);
        });

        $(document).on('input', '.picker-search-input', function() {
            const $input    = $(this);
            const $dropdown = $input.closest('.custom-picker-dropdown');
            let val         = $input.val();

            if (val.length > 10) {
                val = val.slice(0, 10);
                $input.val(val);
            }

            const trimmed = $.trim(val);
            if (trimmed === $dropdown.data('last-search')) return;

            clearTimeout(pickerTimer);
            pickerTimer = setTimeout(function() {
                $dropdown.data('last-search', trimmed);
                loadPickerCustomers($dropdown, 1);
            }, 300);
        });

        $(document).on('click', '.picker-page-link', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if ($(this).closest('.page-item').hasClass('disabled active')) return;
            loadPickerCustomers($(this).closest('.custom-picker-dropdown'), $(this).data('page'));
        });

        $(document).on('click', '.picker-row', function() {
            const $row      = $(this);
            const $dropdown = $row.closest('.custom-picker-dropdown');
            const $modal    = $row.closest('.modal');

            selectedPickerId = $row.data('id');
            const fname = $row.attr('data-firstname') || '';
            const lname = $row.attr('data-lastname') || '';
            const phone = $row.attr('data-phone') || '';

            $modal.find('input[name="first-name"]').val(fname);
            $modal.find('input[name="last-name"]').val(lname);
            $modal.find('input[name="phone-number"]').val(phone);

            const fullLabel = `${fname} ${lname}`.trim() + (phone ? ` (${phone})` : '');
            $dropdown.find('.picker-trigger-label')
                .removeClass('text-muted')
                .addClass('text-dark fw-medium')
                .text(fullLabel || 'Select customer from list...');

            syncSameAsPatient($modal);
            closePickerDropdown($dropdown);
        });

        // ================= DELETE CUSTOMER =================
        $(document).on('click', '.delete-customer-btn', function() {
            const id   = $(this).data('customer-id');
            const name = $(this).data('customer-name') || 'this customer';

            $('#deleteCustomerId').val(id);
            $('#deleteCustomerName').text(name);
            $('#deleteCustomerModal').modal('show');
        });

        $('#confirmDeleteBtn').on('click', function() {
            const $btn       = $(this);
            const customerId = $('#deleteCustomerId').val();

            if (!customerId) return;

            $.ajax({
                url: "<?= site_url('customers/destroy'); ?>",
                type: "POST",
                dataType: "json",
                data: {
                    customer_id: customerId,
                    csrf_token: vars('csrf_token')
                },
                beforeSend: function() {
                    $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i> Deleting...');
                },
                success: function(response) {
                    $('#deleteCustomerModal').modal('hide');
                    if (response && response.success) {
                        showAjaxAlert('success', 'Customer deleted successfully.');
                        loadCustomers(state.page);
                    } else {
                        showAjaxAlert('danger', (response && response.message) ? response.message : 'Failed to delete customer.');
                    }
                },
                error: function(xhr) {
                    $('#deleteCustomerModal').modal('hide');
                    const msg = (xhr.responseJSON && xhr.responseJSON.message)
                        ? xhr.responseJSON.message
                        : 'Failed to delete customer. Please try again.';
                    showAjaxAlert('danger', msg);
                },
                complete: function() {
                    $btn.prop('disabled', false).html('<i class="fa-solid fa-trash-can me-1"></i> Delete');
                }
            });
        });

        // ================= EDIT MODAL LOAD =================
        $(document).on('click', '.edit-customer-btn', function() {
            if (pickerXhr && pickerXhr.readyState !== 4) {
                pickerXhr.abort();
            }
            selectedPickerId = null;

            let customerId = $(this).data('customer-id');
            let $modal     = $('#sharedCustomerModal');
            let $modalBody = $('#shared-modal-body-content');

            $modal.modal('show');
            $modalBody.html(`
                <div class="text-center py-4">
                    <i class="fa-solid fa-spinner fa-spin fa-2x text-primary"></i>
                    <p class="text-muted mt-2 mb-0" style="font-size: 12px;">Loading details...</p>
                </div>
            `);

            $.ajax({
                url: "<?= site_url('customers/get_edit_form'); ?>",
                type: "GET",
                data: {
                    customer_id: customerId,
                    csrf_token: vars('csrf_token')
                },
                success: function(response) {
                    $modalBody.html(response);

                    $modal.find('.select2-enable').each(function() {
                        if (!$(this).hasClass("select2-hidden-accessible")) {
                            $(this).select2({
                                theme: 'bootstrap-5',
                                dropdownParent: $modal
                            });
                        }
                    });

                    syncSameAsPatient($modal);
                },
                error: function() {
                    $modalBody.html('<div class="alert alert-danger text-center mb-0">Failed to load customer details. Please try again.</div>');
                }
            });
        });

        $('.modal').on('shown.bs.modal', function() {
            let $modal = $(this);

            $modal.find('.select2-enable').each(function() {
                if (!$(this).hasClass("select2-hidden-accessible")) {
                    $(this).select2({
                        theme: 'bootstrap-5',
                        dropdownParent: $modal
                    });
                }
            });

            syncSameAsPatient($modal);
        });

        // Same as patient checkbox
        $(document).on('change', '.same-as-patient-checkbox', function() {
            let $modal        = $(this).closest('.modal');
            let patientInput  = $modal.find('input[name="first-name"]');
            let contactInput  = $modal.find('input[name="last-name"]');
            let patientInput1 = $modal.find('#first-name1');
            let contactInput1 = $modal.find('#last-name1');

            if ($(this).is(':checked')) {
                if (patientInput.length) {
                    contactInput.val(patientInput.val());
                    patientInput.off('input.sameAs').on('input.sameAs', function() {
                        contactInput.val(patientInput.val());
                    });
                }
                if (patientInput1.length) {
                    contactInput1.val(patientInput1.val());
                    patientInput1.off('input.sameAs1').on('input.sameAs1', function() {
                        contactInput1.val(patientInput1.val());
                    });
                }
            } else {
                patientInput.off('input.sameAs');
                contactInput.val('');
                patientInput1.off('input.sameAs1');
                contactInput1.val('');
            }
        });

        // Dynamic time slots on appointment date change
        $(document).on('change', '.appointment-date', function() {
            let selectedDate = $(this).val();
            let $modal       = $(this).closest('.modal');
            let timeSelect   = $modal.find('.appointment-time');

            if (!selectedDate) return;

            timeSelect.html('<option value="">Loading slots...</option>');

            $.ajax({
                url: '<?= site_url("customers") ?>',
                type: 'GET',
                data: { date: selectedDate },
                dataType: 'json',
                success: function(response) {
                    timeSelect.empty();
                    if (response && response.length > 0) {
                        timeSelect.append('<option value="">Select Time Slot</option>');
                        $.each(response, function(index, slot) {
                            let disabledAttr = slot.available ? '' : 'disabled';
                            let badgeText    = slot.available ? '' : ' (' + slot.status.toUpperCase() + ')';
                            timeSelect.append(
                                `<option value="${slot.start}" ${disabledAttr}>${slot.label}${badgeText}</option>`
                            );
                        });
                    } else {
                        timeSelect.append('<option value="">No slots available</option>');
                    }
                },
                error: function() {
                    timeSelect.html('<option value="">Failed to load slots</option>');
                }
            });
        });

        function showFieldError($input, errorMessage, e) {
            $input.addClass('is-invalid');
            $input.siblings('.errortext').text(errorMessage);
            $input.focus();
            e.preventDefault();
            return false;
        }

        // Update customer submit
        $(document).on('submit', '.customer-update-form', function(e) {
            e.preventDefault();
            let $form  = $(this);
            let $modal = $form.closest('.modal');

            $form.find('.is-invalid').removeClass('is-invalid');
            $modal.find('.custom-error-alert').remove();

            let data = new FormData($form[0]);
            data.append('csrf_token', vars('csrf_token'));

            $.ajax({
                url: $form.attr('action'),
                type: "POST",
                dataType: "json",
                data: data,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $form.find('button[type="submit"]').prop("disabled", true).html('<i class="fa-solid fa-spinner fa-spin me-1"></i> Saving...');
                },
                success: function(response) {
                    $form.find('button[type="submit"]').prop("disabled", false).html('<i class="fa-solid fa-check me-1"></i> Save Changes');
                    if (response && response.success) {
                        $modal.modal("hide");
                        showAjaxAlert('success', 'Details updated successfully.');
                        loadCustomers(state.page);
                    } else {
                        showAjaxAlert('danger', 'Failed to update details.');
                    }
                },
                error: function() {
                    $form.find('button[type="submit"]').prop("disabled", false).html('<i class="fa-solid fa-check me-1"></i> Save Changes');
                    showAjaxAlert('danger', 'Something went wrong while updating.');
                }
            });
        });

        // Add customer submit validation
        $(document).on('submit', '.customer-add-form', function(e) {
            let $form = $(this);
            $form.find('.errortext').text('');
            $form.find('.form-control').removeClass('is-invalid');

            let $firstNameInput = $('#first-name1');
            let $phoneInput     = $('#phone-number1');

            if ($firstNameInput.val().trim() === '') {
                return showFieldError($firstNameInput, 'Patient Name is required.', e);
            }

            if ($phoneInput.val().trim() === '') {
                return showFieldError($phoneInput, 'Phone Number is required.', e);
            }

            $('#form_csrf_token').val(vars('csrf_token'));
        });
    });
</script>
<?php end_section('scripts'); ?>
