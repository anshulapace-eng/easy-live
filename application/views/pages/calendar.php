<?php extend('layouts/backend_layout'); ?>

<?php section('content'); ?>

<!-- FontAwesome & Google Fonts for Exact UI Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    * {
        box-sizing: border-box;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    body {
        background-color: #f4f5f7;
        margin: 0;
        padding: 0;
        color: #1e293b;
    }

    .appointment-diary-wrapper {
        display: flex;
        flex-direction: column;
        height: 100vh;
        background: #f8fafc;
        overflow: hidden;
    }

    /* Top Action Bar / Header */
    .diary-header {
        background: #F4F4F8;
        padding: 12px 24px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .header-left .icon-box {
        background: #5A3FEE;
        color: white;
        padding: 8px 10px;
        border-radius: 8px;
        font-size: 16px;
    }

    .header-left h4 {
        margin: 0;
        font-size: 22px;
        font-weight: 700;
        color: #000000;
    }

    .date-navigator {
        display: flex;
        align-items: center;
        gap: 12px;
        position: relative;
    }

    .nav-btn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 6px 12px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        color: #000000;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .nav-btn:hover {
        background: #f1f5f9;
    }

    .current-date-range {
        font-size: 18px;
        font-weight: 700;
        color: #000000;
        min-width: 220px;
        text-align: center;
    }

    .header-right {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .btn-blue {
        background: #0052cc;
        color: white;
        border: none;
        border-radius: 6px;
        padding: 8px 16px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .btn-blue:hover {
        background: #0043a8;
    }

    .btn-icon-only {
        background: white;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 8px 12px;
        cursor: pointer;
        color: #334155;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-icon-only:hover {
        background: #f1f5f9;
    }

    /* Status Legends Top Bar */
    .legend-bar {
        background: #F4F4F8;
        padding: 10px 24px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 24px;
        font-size: 12px;
        font-weight: 600;
        color: #000000;
        overflow-x: auto;
        white-space: nowrap;
        scrollbar-width: thin;
    }

    .legend-bar::-webkit-scrollbar {
        height: 4px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* Main Container */
    .diary-body {
        display: flex;
        flex: 1;
        overflow: hidden;
        position: relative;
    }

    /* Sidebar Design */
    .diary-sidebar {
        width: 240px;
        background: #F4F4F8;
        border-right: 1px solid #e2e8f0;
        padding: 16px;
        display: flex;
        flex-direction: column;
        flex-shrink: 0;
        overflow-y: auto;
    }

    .mini-calendar-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: 700;
        font-size: 15px;
        color: #000000;
        margin-bottom: 12px;
    }

    .mini-cal-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 2px;
        text-align: center;
        font-size: 11px;
        margin-bottom: 16px;
    }

    .mini-cal-day-head {
        color: #000000;
        font-weight: 700;
        padding: 2px 0;
        font-size: 11px;
    }

    .mini-cal-date {
        padding: 4px 0;
        border-radius: 50%;
        color: #000000;
        font-weight: 600;
        cursor: pointer;
        font-size: 12px;
    }

    .mini-cal-date.active {
        background: #5A3FEE;
        color: white;
        font-weight: 700;
    }

    .mini-cal-date.other-month {
        color: #cbd5e1;
        font-weight: 500;
    }

    .sidebar-section-title {
        font-size: 14px;
        font-weight: 700;
        color: #000000;
        margin-top: 12px;
        margin-bottom: 8px;
    }

    .view-toggle-group {
        background: #f1f5f9;
        border-radius: 8px;
        padding: 3px;
        display: flex;
        gap: 2px;
    }

    .view-toggle-btn {
        flex: 1;
        border: none;
        background: transparent;
        padding: 6px;
        font-size: 13px;
        font-weight: 600;
        border-radius: 6px;
        cursor: pointer;
        color: #000000;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .view-toggle-btn.active {
        background: #5A3FEE;
        color: #ffffff;
    }

    /* Sidebar Promo Card */
    .sidebar-promo-card {
        margin-top: 24px;
        background: #ece8f9;
        border-radius: 16px;
        padding: 22px 14px 20px 14px;
        text-align: center;
        border: none;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .promo-illustration-box {
        width: 105px;
        height: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }

    .promo-title {
        font-size: 12px;
        font-weight: 700;
        color: #5A3FEE;
        margin-top: 8px;
        margin-bottom: 4px;
        line-height: 1.35;
    }

    .promo-desc {
        font-size: 10px;
        font-weight: 600;
        color: #1E293B;
        line-height: 1.4;
        margin: 0;
    }

    .staff-box {
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        color: #000000;
    }

    .settings-btn {
        background: transparent;
        border: none;
        color: #000000;
        font-size: 13px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        padding: 8px 0;
    }

    /* Main Grid Section + Subtle Chunk Loader */
    .diary-grid-wrapper {
        flex: 1;
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        background: #ffffff;
    }

    .diary-grid-container {
        flex: 1;
        overflow: auto;
        background: #ffffff;
        position: relative;
        -webkit-overflow-scrolling: touch;
        overscroll-behavior-x: contain;
    }

    .chunk-loader-pill {
        position: absolute;
        top: 52px;
        right: 16px;
        z-index: 30;
        background: rgba(15, 23, 42, 0.88);
        color: #ffffff;
        font-size: 11px;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 999px;
        display: none;
        align-items: center;
        gap: 7px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2);
        pointer-events: none;
    }

    .chunk-loader-pill.left-edge {
        right: auto;
        left: 92px;
    }

    @keyframes chunkDotSpin {
        from { transform: rotate(0deg); }
        to   { transform: rotate(360deg); }
    }

    .chunk-dotted-spinner {
        width: 12px;
        height: 12px;
        border: 2px dotted #a5b4fc;
        border-radius: 50%;
        animation: chunkDotSpin 0.8s linear infinite;
        display: inline-block;
    }

    .diary-table {
        width: max-content;
        border-collapse: separate;
        border-spacing: 0;
        table-layout: fixed;
    }

    .diary-table th {
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        border-right: 1px solid #f1f5f9;
        padding: 2px 4px !important;
        text-align: center;
        position: sticky;
        top: 0;
        z-index: 10;
        width: 130px !important;
        min-width: 130px !important;
        max-width: 130px !important;
        height: 42px !important;
        vertical-align: middle !important;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .diary-table th:first-child {
        position: sticky;
        left: 0;
        z-index: 12;
        background: #ffffff;
        border-right: 1px solid #e2e8f0;
        width: 80px !important;
        min-width: 80px !important;
        max-width: 80px !important;
    }

    .diary-table th.today-col-header {
        background: #eef2ff !important;
        border-bottom: 2px solid #5A3FEE !important;
    }

    .th-day-name {
        font-size: 14px !important;
        line-height: 1.1 !important;
        margin-bottom: 0px !important;
        font-weight: 700;
        text-transform: none;
    }

    .th-day-date {
        font-size: 13px !important;
        line-height: 1.1 !important;
        margin-top: 2px !important;
        font-weight: 700;
        text-transform: none;
    }

    .diary-table td {
        border-bottom: 1px solid #f1f5f9;
        border-right: 1px solid #f1f5f9;
        padding: 2px 4px;
        height: 28px;
        vertical-align: middle;
        font-size: 11px;
        width: 130px !important;
        min-width: 130px !important;
        max-width: 130px !important;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .time-cell {
        width: 80px !important;
        min-width: 80px !important;
        max-width: 80px !important;
        text-align: right;
        padding-right: 8px !important;
        font-weight: 700;
        font-size: 11.5px;
        color: #000000;
        background: #ffffff;
        position: sticky;
        left: 0;
        z-index: 5;
        border-right: 1px solid #e2e8f0 !important;
    }

    .diary-grid-container::-webkit-scrollbar {
        height: 12px !important;
    }

    .diary-grid-container::-webkit-scrollbar-track {
        background: #f1f5f9;
    }

    .diary-grid-container::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 6px;
    }

    .diary-grid-container::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    .slot-cell {
        cursor: pointer;
        transition: background-color 0.12s ease-in-out;
    }

    .slot-cell:hover {
        background-color: #f8fafc;
    }

    .apt-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 4px 6px;
        border-radius: 4px;
        font-size: 11px;
        margin: 1px 0;
        width: 100%;
        max-width: 120px;
        box-sizing: border-box;
        overflow: hidden;
    }

    .apt-confirmed {
        background: #f8fafc;
        color: #000000;
    }

    .apt-pending {
        background: #fefce8;
        color: #854d0e;
    }

    .apt-not-sent {
        background: #fef2f2;
        color: #991b1b;
    }

    .apt-left-info {
        display: flex;
        align-items: center;
        gap: 6px;
        overflow: hidden;
        white-space: nowrap;
    }

    .apt-name {
        font-weight: 700;
        color: #000000;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .apt-right-icons {
        display: flex;
        align-items: center;
        gap: 4px;
        flex-shrink: 0;
    }

    .blocked-slot {
        text-align: center;
        color: #94a3b8;
    }

    .holiday-col {
        background: #fafafa;
        text-align: center;
        vertical-align: middle !important;
    }

    .holiday-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #000000;
        height: 100%;
    }

    .holiday-icon {
        font-size: 28px;
        margin-bottom: 8px;
        color: #64748b;
    }

    .festival-day-header {
        height: auto !important;
        min-height: 54px;
        white-space: normal !important;
    }

    .festival-day-name {
        margin-top: 2px;
        color: #9a3412;
        font-size: 10px;
        font-weight: 700;
        line-height: 1.2;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .mini-cal-date.festival-day {
        position: relative;
        color: #9a3412;
        background: #ffedd5;
    }

    .mini-cal-date.festival-day::after {
        content: '';
        position: absolute;
        bottom: 1px;
        left: 50%;
        width: 4px;
        height: 4px;
        border-radius: 50%;
        background: #ea580c;
        transform: translateX(-50%);
    }

    .mini-cal-date.active.festival-day {
        color: #ffffff;
        background: #c2410c;
    }

    .mini-cal-date.active.festival-day::after {
        background: #ffffff;
    }

    .custom-toast {
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        background: #1f1f23;
        color: #fff;
        padding: 18px 22px;
        border-radius: 16px;
        min-width: 420px;
        display: none;
        justify-content: space-between;
        align-items: center;
        z-index: 99999;
        font-size: 16px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, .25);
    }

    .custom-toast button {
        background: transparent;
        border: 0;
        color: #999;
        font-size: 20px;
        cursor: pointer;
    }

    .mobile-mini-cal-btn {
        display: none;
    }

    @media (max-width: 768px) {
        .diary-body {
            flex-direction: column;
        }

        .diary-sidebar {
            width: 100%;
            height: auto;
            border-right: none;
            border-bottom: 1px solid #e2e8f0;
            padding: 8px 12px;
            order: -1;
            flex-direction: row;
            flex-wrap: wrap;
            align-items: center;
            background: #ffffff;
        }

        .sidebar-controls-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            gap: 6px;
            flex-wrap: nowrap;
            order: 1;
        }

        .sidebar-controls-wrapper > div:first-child {
            display: flex;
            align-items: center;
            gap: 6px;
            flex: 1;
            overflow-x: auto;
        }

        .mini-cal-wrapper {
            display: none;
            width: 100%;
            margin-top: 8px;
            padding-top: 8px;
            border-top: 1px solid #e2e8f0;
            order: 2;
        }

        .mini-cal-wrapper.mobile-visible {
            display: block;
            animation: fadeIn 0.2s ease-in-out;
        }

        .sidebar-section-title {
            display: none;
        }

        .view-toggle-group {
            width: auto !important;
            flex-shrink: 0;
            margin-bottom: 0 !important;
        }

        .sidebar-controls-wrapper #scroll-left-btn,
        .sidebar-controls-wrapper #scroll-right-btn {
            flex-shrink: 0;
            padding: 6px 10px !important;
            font-size: 12px !important;
            width: auto;
        }

        .mobile-mini-cal-btn {
            display: flex;
            flex-shrink: 0;
            padding: 6px 10px;
        }

        .mobile-mini-cal-btn.active-btn {
            background: #0052cc;
            color: white;
            border-color: #0052cc;
        }

        .settings-btn,
        .sidebar-promo-card {
            display: none;
        }

        .modal-dialog {
            max-width: 95% !important;
            margin: 10px auto;
        }

        .custom-toast {
            min-width: 90%;
            font-size: 14px;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    }

    @media (max-width: 500px) {
        .diary-header {
            padding: 10px 12px;
            gap: 8px;
        }

        .header-left h4 {
            font-size: 18px;
        }

        .date-navigator {
            gap: 4px;
            width: 100%;
            justify-content: center;
        }

        .current-date-range {
            font-size: 12px;
            min-width: auto;
            padding: 0 4px;
            white-space: nowrap;
        }

        .nav-btn {
            padding: 4px 8px;
            font-size: 10px;
        }

        .btn-icon-only {
            padding: 5px 8px;
            font-size: 12px;
        }

        .header-right {
            width: 100%;
            justify-content: flex-start;
        }

        .btn-blue {
            padding: 6px 12px;
            font-size: 12px;
            justify-content: center;
        }

        .legend-bar {
            padding: 8px 12px;
        }

        #new-appointment-btn {
            padding: 7px;
            font-size: 14px;
        }

        .diary-table th:first-child,
        .diary-table td.time-cell {
            width: 70px !important;
            min-width: 70px !important;
            max-width: 70px !important;
            padding-left: 2px !important;
            padding-right: 2px !important;
            font-size: 12px !important;
        }
    }

    /* --- DAY VIEW SPECIFIC OVERRIDES --- */
    .diary-table.day-view-active {
        width: 100%;
        table-layout: auto;
    }

    .diary-table.day-view-active th:not(.time-cell):not(:first-child),
    .diary-table.day-view-active td:not(.time-cell):not(:first-child) {
        width: auto !important;
        min-width: auto !important;
        max-width: none !important;
        text-align: center !important;
        vertical-align: middle !important;
    }

    .diary-table.day-view-active .apt-card {
        margin: 4px auto;
        max-width: 90%;
    }

    .diary-table.day-view-active .blocked-slot,
    .diary-table.day-view-active .break-slot {
        display: table-cell;
        vertical-align: middle !important;
    }

    .modal-header,
    #message-modal .modal-header,
    .modal-delete .modal-header,
    #appointment-details-modal .modal-header {
        background-color: #0052cc !important;
        background: #0052cc !important;
        color: #ffffff !important;
    }

    .modal-header h3,
    .modal-header h5,
    .modal-header .modal-title,
    .modal-header .modal-header-title,
    #message-modal .modal-header h3,
    #message-modal .modal-header .modal-title {
        color: #ffffff !important;
    }

    .modal-header .btn-close,
    .modal-header .btn-close-custom {
        filter: brightness(0) invert(1) !important;
        color: #ffffff !important;
        opacity: 1 !important;
    }

    .modal-footer .btn,
    .modal-footer .btn-primary,
    .modal-footer .btn-secondary,
    .modal-footer button,
    #message-modal .modal-footer .btn,
    #message-modal .modal-footer button {
        background-color: #0052cc !important;
        border-color: #0052cc !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(0, 82, 204, 0.25) !important;
        transition: all 0.25s ease;
    }

    .modal-footer .btn:hover,
    .modal-footer .btn-primary:hover,
    .modal-footer .btn-secondary:hover,
    .modal-footer button:hover,
    #message-modal .modal-footer .btn:hover,
    #message-modal .modal-footer button:hover {
        background-color: #0043a8 !important;
        border-color: #0043a8 !important;
        transform: translateY(-1px);
        color: #ffffff !important;
    }

    .export-btn-shadow {
        border: 1px solid #e2e8f0 !important;
        border-radius: 8px !important;
        box-shadow: 0px 1px 3px rgba(0, 0, 0, 0.08) !important;
        transition: all 0.2s ease;
    }

    .export-btn-shadow:hover {
        box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.12) !important;
        background-color: #f8fafc !important;
    }

    /* Past / Expired Slots Styling */
    .slot-cell.past-slot {
        background-color: #f1f5f9 !important;
        color: #cbd5e1 !important;
        cursor: not-allowed !important;
        pointer-events: none !important;
    }

    .slot-cell.past-slot .apt-card {
        opacity: 0.6;
        pointer-events: none;
    }

    /* --- SUDARSHAN CHAKRA & BLINKING EFFECT --- */
    @keyframes spinChakra {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    @keyframes blinkPulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.6; transform: scale(0.95); }
    }

    .chakra-badge-wrapper {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-left: 8px;
        vertical-align: middle;
        width: 32px;
        height: 32px;
        animation: blinkPulse 1.2s infinite ease-in-out;
    }

    .chakra-badge-wrapper::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        border-radius: 50%;
        border: 2px dashed;
        animation: spinChakra 3s linear infinite;
    }

    .chakra-badge-wrapper.new::before {
        border-color: #3b82f6;
    }

    .chakra-badge-text.new {
        background-color: #dbeafe;
        color: #1e40af;
    }

    .chakra-badge-wrapper.old::before {
        border-color: #94a3b8;
    }

    .chakra-badge-text.old {
        background-color: #f1f5f9;
        color: #475569;
    }

    .chakra-badge-text {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 8px;
        font-weight: 800;
        text-transform: uppercase;
        z-index: 2;
        letter-spacing: 0px;
    }
</style>

<div id="toast-message" class="custom-toast">
    <span id="toast-text"></span>
    <button type="button" onclick="hideToast()">
        <i class="fas fa-times"></i>
    </button>
</div>

<div class="appointment-diary-wrapper">
    <!-- Header -->
    <div class="diary-header">
        <div class="header-left">
            <div class="icon-box"><i class="fa-regular fa-calendar-days"></i></div>
            <h4>Appointment Diary</h4>
        </div>

        <div class="date-navigator">
            <button class="nav-btn" id="prev-btn"><i class="fa-solid fa-chevron-left"></i></button>
            <div class="current-date-range" id="date-range-display">Loading...</div>
            <button class="nav-btn" id="next-btn"><i class="fa-solid fa-chevron-right"></i></button>

            <button class="nav-btn" id="today-btn">Today</button>

            <button class="btn-icon-only" id="datepicker-trigger-btn" title="Pick Date">
                <i class="fa-regular fa-calendar"></i>
            </button>
            <input type="date" id="calendar-date-picker" style="position: absolute; opacity: 0; pointer-events: none; width: 0; height: 0;">
        </div>

        <div class="header-right">
            <button id="reload-appointments" style="display: none;"></button>
            <a href="#" id="insert-appointment" style="display: none;"></a>
            <a href="#" id="insert-unavailability" style="display: none;"></a>

            <!-- Export Report Dropdown -->
            <div class="dropdown export-btn-shadow" style="display: inline-block;">
                <button class="btn-blue dropdown-toggle shadow-sm" type="button" id="exportDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="background-color: #fff; color:#000000;">
                    <i class="fa-solid fa-file-excel" style="color: #137333 !important;"></i> Export Report
                </button>
                <ul class="dropdown-menu p-3 shadow-sm" aria-labelledby="exportDropdown" style="width: 250px; font-size: 13px;">
                    <li><a class="dropdown-item fw-bold export-option" href="#" data-range="today"><i class="fa-solid fa-calendar-day me-2 text-primary"></i> Today</a></li>
                    <li>
                        <a class="dropdown-item fw-bold export-option d-flex align-items-center py-2" href="#" data-range="yesterday">
                            <div style="width: 24px; text-align: center; display: flex; justify-content: center;">
                                <span class="d-inline-flex align-items-center justify-content-center bg-success text-white rounded-circle" style="width: 16px; height: 16px;">
                                    <i class="fa-solid fa-arrow-right-long" style="font-size: 9px;"></i>
                                </span>
                            </div>
                            Yesterday
                        </a>
                    </li>
                    <li><a class="dropdown-item fw-bold export-option" href="#" data-range="tomorrow"><i class="fa-solid fa-calendar-plus me-2 text-success"></i> Tomorrow</a></li>
                    <li><a class="dropdown-item fw-bold export-option" href="#" data-range="week"><i class="fa-solid fa-calendar-week me-2 text-warning"></i> This Week</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <label class="form-label fw-bold mb-1">Custom Range:</label>
                        <input type="date" id="export-start-date" class="form-control form-control-sm mb-2">
                        <input type="date" id="export-end-date" class="form-control form-control-sm mb-2">
                        <button type="button" class="btn btn-sm btn-primary w-100" id="btn-custom-export">Download Excel</button>
                    </li>
                </ul>
            </div>

            <button class="btn" style="background: #5A3FEE; color:#fff;" id="new-appointment-btn"><i class="fa-solid fa-plus"></i> New Appointment</button>
        </div>
    </div>

    <!-- Legends Bar -->
    <div class="legend-bar">
        <div class="legend-item"><span style="width: 14px; height: 14px; display: inline-block; background: #93c5fd; border-radius: 3px;"></span> Booked</div>
        <div class="legend-item"><span style="width: 14px; height: 14px; display: inline-block; background: #bbf7d0; border-radius: 3px;"></span> Checked In</div>
        <div class="legend-item"><span style="width: 14px; height: 14px; display: inline-block; background: #cbd5e1; border-radius: 3px;"></span> Checked Out</div>
        <div class="legend-item"><span style="width: 14px; height: 14px; display: inline-block; background: #c084fc; border-radius: 3px;"></span> Today's Booking</div>
        <div class="legend-item"><span style="width: 14px; height: 14px; display: inline-block; background: #bfdbfe; border-radius: 3px;"></span> Past Booking</div>
        <div class="legend-item"><span style="width: 14px; height: 14px; display: inline-block; background: #fca5a5; border-radius: 3px;"></span> Cancelled</div>
        <div class="legend-item"><span style="width: 14px; height: 14px; display: inline-block; background: #a78bfa; border-radius: 3px;"></span> Video Visit</div>
        <div class="legend-item"><span style="width: 14px; height: 14px; display: inline-block; background: #eff6ff; border-left: 3px solid #3b82f6; border-radius: 2px;"></span> New Patient</div>
        <div class="legend-item"><span style="width: 14px; height: 14px; display: inline-block; background: #f8fafc; border-left: 3px solid #64748b; border-radius: 2px;"></span> Old Patient</div>
        <div class="legend-item"><i class="fa-brands fa-whatsapp legend-icon" style="color: #22c55e;"></i> WhatsApp sent &amp; Patient Confirmed</div>
        <div class="legend-item"><i class="fa-regular fa-clock legend-icon" style="color: #eab308;"></i> WhatsApp sent &amp; Not yet responded</div>
        <div class="legend-item"><i class="fa-solid fa-circle-exclamation legend-icon" style="color: #ef4444;"></i> WhatsApp not sent</div>
        <div class="legend-item"><i class="fa-solid fa-ban legend-icon" style="color: #64748b;"></i> Blocked by office (Unavailable)</div>
        <div class="legend-item"><i class="fa-regular fa-square legend-icon" style="color: #cbd5e1;"></i> Vacant Slot (Available)</div>
        <div class="legend-item"><i class="fa-solid fa-star legend-icon" style="color: #f59e0b;"></i> Advance booking &ge; 2 weeks</div>
        <div class="legend-item"><i class="fa-solid fa-star" style="color: #ea580c;"></i> Festival / high-demand day</div>
    </div>

    <!-- Main Body -->
    <div class="diary-body">
        <!-- Sidebar -->
        <div class="diary-sidebar">

            <div class="mini-cal-wrapper">
                <div class="mini-calendar-header">
                    <span id="mini-cal-month-year">Month Year</span>
                    <div>
                        <i class="fa-solid fa-chevron-left" id="mini-prev-month" style="cursor:pointer; margin-right: 6px;"></i>
                        <i class="fa-solid fa-chevron-right" id="mini-next-month" style="cursor:pointer;"></i>
                    </div>
                </div>

                <div class="mini-cal-grid" id="mini-cal-days-grid"></div>
            </div>

            <div class="sidebar-controls-wrapper">
                <div>
                    <div class="sidebar-section-title">View</div>
                    <div class="view-toggle-group">
                        <button class="view-toggle-btn active" id="view-week"><i class="fa-regular fa-calendar-days"></i> Week</button>
                        <button class="view-toggle-btn" id="view-day"><i class="fa-regular fa-calendar"></i> Day</button>
                    </div>

                    <!-- Left / Right Smooth Scroll + Auto-Chunk Trigger Buttons -->
                    <div style="display: flex; gap: 6px; margin-top: 8px; margin-bottom: 4px;">
                        <button type="button" class="nav-btn" id="scroll-left-btn" style="flex: 1; padding: 6px 4px; font-size: 11.5px; justify-content: center;" title="Scroll Left">
                            <i class="fa-solid fa-chevron-left"></i> Prev
                        </button>
                        <button type="button" class="nav-btn" id="scroll-right-btn" style="flex: 1; padding: 6px 4px; font-size: 11.5px; justify-content: center;" title="Scroll Right">
                            Next <i class="fa-solid fa-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <button type="button" class="btn-icon-only mobile-mini-cal-btn" id="toggle-mini-cal-btn" title="Toggle Calendar">
                    <i class="fa-regular fa-calendar-days"></i>
                </button>

                <div style="display: none;" class="desktop-only-staff">
                    <div class="sidebar-section-title">Staff (All)</div>
                    <div class="staff-box">All Staff</div>
                </div>
            </div>

            <!-- SIDEBAR PROMO CARD -->
            <div class="sidebar-promo-card">
                <div class="promo-illustration-box">
                    <svg viewBox="0 0 120 110" fill="none" xmlns="http://www.w3.org/2000/svg" style="width: 100%; height: 100%;">
                        <circle cx="60" cy="48" r="42" fill="#E9E3FF"/>
                        <rect x="28" y="72" width="28" height="6" rx="3" fill="#6D48E5"/>
                        <rect x="74" y="72" width="22" height="6" rx="3" fill="#6D48E5"/>
                        <rect x="36" y="28" width="46" height="44" rx="6" fill="#FFFFFF"/>
                        <path d="M36 34C36 30.6863 38.6863 28 42 28H76C79.3137 28 82 30.6863 82 34V40H36V34Z" fill="#7C3AED"/>
                        <rect x="43" y="24" width="4" height="8" rx="2" fill="#C4B5FD"/>
                        <rect x="71" y="24" width="4" height="8" rx="2" fill="#C4B5FD"/>
                        <rect x="42" y="44" width="6" height="6" rx="2" fill="#C4B5FD"/>
                        <rect x="51" y="44" width="6" height="6" rx="2" fill="#C4B5FD"/>
                        <rect x="60" y="44" width="6" height="6" rx="2" fill="#7C3AED"/>
                        <rect x="69" y="44" width="6" height="6" rx="2" fill="#7C3AED"/>
                        <rect x="42" y="53" width="6" height="6" rx="2" fill="#C4B5FD"/>
                        <rect x="51" y="53" width="6" height="6" rx="2" fill="#7C3AED"/>
                        <rect x="60" y="53" width="6" height="6" rx="2" fill="#7C3AED"/>
                        <rect x="42" y="62" width="6" height="6" rx="2" fill="#C4B5FD"/>
                        <rect x="51" y="62" width="6" height="6" rx="2" fill="#C4B5FD"/>
                        <circle cx="70" cy="62" r="14" fill="#A78BFA" stroke="#6D48E5" stroke-width="2.5"/>
                        <path d="M70 55V62L74 64" stroke="#6D48E5" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="70" cy="62" r="1.5" fill="#6D48E5"/>
                    </svg>
                </div>
                <div class="promo-title">Manage your appointments</div>
                <p class="promo-desc">efficiently and never miss a schedule.</p>
            </div>

        </div>

        <!-- Calendar Main Grid -->
        <div class="diary-grid-wrapper">
            <div class="chunk-loader-pill" id="chunk-loader-pill">
                <span class="chunk-dotted-spinner"></span>
                <span id="chunk-loader-text">Loading more dates...</span>
            </div>

            <div class="diary-grid-container" id="diary-grid-container">
                <table class="diary-table">
                    <thead id="diary-thead"></thead>
                    <tbody id="appointment-tbody"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Page Modal Components -->
<?php component('appointments_modal', [
    'available_services' => vars('available_services'),
    'appointment_status_options' => vars('appointment_status_options'),
    'timezones' => vars('timezones'),
    'require_first_name' => vars('require_first_name'),
    'require_last_name' => vars('require_last_name'),
    'require_email' => vars('require_email'),
    'require_phone_number' => vars('require_phone_number'),
    'require_address' => vars('require_address'),
    'require_city' => vars('require_city'),
    'require_zip_code' => vars('require_zip_code'),
    'require_notes' => vars('require_notes'),
]); ?>

<?php component('unavailabilities_modal', [
    'timezones' => vars('timezones'),
    'timezone' => vars('timezone'),
]); ?>

<?php component('working_plan_exceptions_modal'); ?>

<div class="modal fade" id="appointment-details-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 350px; margin: auto;">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.15); font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; overflow: hidden; background: #ffffff;">

            <!-- Header -->
            <div class="modal-header" style="background: #ffffff; border: none; padding: 10px 14px 4px 14px; display: flex; align-items: center; justify-content: space-between;">
                <button type="button" class="btn" style="background: none; border: none; font-size: 14px; color: #1e293b; padding: 0; cursor: pointer; display: flex; align-items: center;">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <h5 class="modal-title" style="margin: 0; font-size: 13px; font-weight: 700; color: #0f172a; flex: 1; text-align: center;">Appointment Details</h5>
                <button type="button" class="btn-close-custom" data-bs-dismiss="modal" aria-label="Close" style="background: none; border: none; font-size: 15px; color: #475569; padding: 0; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Body -->
            <div class="modal-body" style="padding: 4px 14px 12px 14px;">

                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                    <div style="width: 40px; height: 40px; background: #ede9fe; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #7c3aed; font-weight: 700; font-size: 14px; flex-shrink: 0;" class="customer-avatar">SM</div>

                    <div style="flex: 1; min-width: 0; display: flex; flex-direction: column; align-items: flex-start; justify-content: center;">
                        <div style="display: flex; align-items: center; gap: 8px; max-width: 100%;">
                            <h6 style="margin: 0; font-size: 14px; font-weight: 700; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" class="customer-name">Sophia Martin</h6>
                            <div class="patient-badge-container" style="flex-shrink: 0; display: flex; align-items: center;"></div>
                        </div>
                        <span style="display: inline-block; margin-top: 4px; padding: 2px 8px; background: #e6f4ea; color: #137333; border-radius: 12px; font-size: 10px; font-weight: 600;" class="appointment-status">Confirmed</span>
                    </div>

                    <!-- Vitals Dropdown Button -->
                    <div class="dropdown" style="flex-shrink: 0;">
                        <button type="button" class="btn shadow-sm" data-bs-toggle="dropdown" aria-expanded="false" style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 6px; padding: 4px 8px; font-size: 11px; font-weight: 700; color: #16a34a; display: flex; align-items: center; gap: 4px;" title="Add Vitals & Check-In">
                            <i class="fa-solid fa-heart-pulse"></i> Vitals
                        </button>

                        <div class="dropdown-menu dropdown-menu-end shadow p-3" style="width: 220px; border-radius: 12px; border: 1px solid #e2e8f0; z-index: 1050;">
                            <div style="font-size: 12px; font-weight: 700; color: #0f172a; margin-bottom: 10px;">
                                Enter Vitals to Check-In
                            </div>
                            <div class="mb-2">
                                <label style="font-size: 10px; font-weight: 600; color: #64748b; margin-bottom: 2px;">Blood Pressure</label>
                                <input type="text" id="vital-bp" class="form-control form-control-sm" placeholder="e.g. 120/80" style="font-size: 11px; border-radius: 6px;">
                            </div>
                            <div class="mb-3">
                                <label style="font-size: 10px; font-weight: 600; color: #64748b; margin-bottom: 2px;">Weight (kg)</label>
                                <input type="text" id="vital-weight" class="form-control form-control-sm" placeholder="e.g. 65" style="font-size: 11px; border-radius: 6px;">
                            </div>
                            <button type="button" id="save-vitals-btn" class="btn btn-success btn-sm w-100" style="font-weight: 700; font-size: 11px; border-radius: 6px; padding: 6px; background: #16a34a; border: none; display: flex; align-items: center; justify-content: center; gap: 6px; color: #fff;">
                                <i class="fa-solid fa-circle-check"></i> Save &amp; Check-In
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Date, Time, Location Box -->
                <div style="display: flex; flex-direction: column; gap: 4px; margin-bottom: 8px; background: #f8fafc; padding: 6px 10px; border-radius: 8px;">
                    <div style="display: flex; align-items: center; gap: 8px; font-size: 11px; color: #334155; font-weight: 500;">
                        <i class="fa-regular fa-calendar" style="color: #64748b; width: 14px; text-align: center;"></i>
                        <span class="appointment-date">Mon, 15 June 2026</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px; font-size: 11px; color: #334155; font-weight: 500;">
                        <i class="fa-regular fa-clock" style="color: #64748b; width: 14px; text-align: center;"></i>
                        <span class="appointment-time">12:15 PM – 12:30 PM <span style="color: #94a3b8; font-weight: 400;">(15 min)</span></span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px; font-size: 11px; color: #334155; font-weight: 500;">
                        <i class="fa-solid fa-location-dot" style="color: #64748b; width: 14px; text-align: center;"></i>
                        <span class="appointment-location">Main Clinic – Room 2</span>
                    </div>
                </div>

                <!-- Booked Details -->
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2px;">
                    <span style="font-size: 11px; color: #0f172a; font-weight: 600;">Booked on</span>
                    <span style="font-size: 11px; color: #334155; font-weight: 500;" class="booked-on">13 June 2026, 09:15 AM</span>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <span style="font-size: 11px; color: #0f172a; font-weight: 600;">Booked by</span>
                    <div style="text-align: right;" class="booked-by">
                        <span style="font-size: 11px; color: #334155; font-weight: 500;">Jane Smith </span>
                        <span style="font-size: 10px; color: #64748b;">(Receptionist)</span>
                    </div>
                </div>

                <!-- Call / WhatsApp Buttons -->
                <div style="display: flex; gap: 8px; margin-bottom: 8px;">
                    <a href="tel:1234567899" class="btn btn-call-phone" style="flex: 1; padding: 4px 8px; border: 1.5px solid #22c55e; background: white; color: #16a34a; border-radius: 6px; font-weight: 700; font-size: 11px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 4px; text-decoration: none;">
                        <i class="fa-solid fa-phone" style="font-size: 10px;"></i> Call
                    </a>
                    <a href="#" target="_blank" class="btn btn-send-whatsapp" style="flex: 1; padding: 4px 8px; border: 1.5px solid #22c55e; background: white; color: #16a34a; border-radius: 6px; font-weight: 700; font-size: 11px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 4px; text-decoration: none;">
                        <i class="fa-brands fa-whatsapp" style="font-size: 12px;"></i> WhatsApp
                    </a>
                </div>

                <!-- Message Box -->
                <div style="margin-bottom: 8px;">
                    <div style="font-size: 10px; color: #0f172a; font-weight: 700; margin-bottom: 2px;">
                        Message <span style="color: #94a3b8; font-weight: 400;">(Copy for WhatsApp)</span>
                    </div>
                    <div style="background: #ffffff; border: 1px solid #e2e8f0; padding: 6px 8px; border-radius: 6px; display: flex; align-items: center; justify-content: space-between; gap: 6px;">
                        <p style="margin: 0; font-size: 10px; color: #334155; line-height: 1.3; font-weight: 500;" class="message-text"></p>
                        <button type="button" class="copy-msg-btn" style="background: none; border: none; color: #2563eb; cursor: pointer; padding: 2px; font-size: 12px; flex-shrink: 0;" title="Copy Message">
                            <i class="fa-regular fa-copy"></i>
                        </button>
                    </div>
                </div>

                <!-- Status Toggles -->
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">
                    <span style="font-size: 11px; color: #0f172a; font-weight: 600;">WhatsApp sent</span>
                    <div style="display: flex; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 1px;">
                        <span class="whatsapp-sent-status" onclick="handleAppointmentAction(this, $('#cancelid').val(), { action: 'toggle_whatsapp' })" style="padding: 1px 6px; border-radius: 4px; font-size: 9px; font-weight: 700; display: flex; align-items: center; gap: 4px; cursor: pointer;">
                            -
                        </span>
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                    <span style="font-size: 11px; color: #0f172a; font-weight: 600;">Confirmed by patient</span>
                    <div style="display: flex; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 1px;">
                        <span class="confirmed-patient"
                            onclick="handleAppointmentAction(this, $('#cancelid').val(), { action: 'toggle_confirm' })"
                            style="padding: 1px 6px; background: #fee2e2; color: #991b1b; border-radius: 4px; font-size: 9px; font-weight: 700; display: flex; align-items: center; gap: 4px; cursor: pointer;">
                            No <i class="fa-solid fa-circle-xmark" style="font-size: 9px;"></i>
                        </span>
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                    <span style="font-size: 11px; color: #0f172a; font-weight: 600;">Patient Type</span>
                    <div style="display: flex; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 1px;">
                        <span class="patient-type-toggle"
                            onclick="handleAppointmentAction(this, $('#cancelid').val(), { action: 'toggle_patient_type' })"
                            style="padding: 1px 6px; border-radius: 4px; font-size: 9px; font-weight: 700; display: flex; align-items: center; gap: 4px; cursor: pointer;">
                            -
                        </span>
                    </div>
                </div>

                <!-- Appointment Type (In-Clinic / Video) -->
                <div style="display: flex; gap: 6px; margin-bottom: 10px;">
                    <div class="appointment-type-inclinic"
                        onclick="handleAppointmentAction(this, $('#cancelid').val(), { appointment_type: 'in-clinic' })"
                        style="flex: 1; border: 1px solid #e2e8f0; border-radius: 6px; padding: 4px 6px; display: flex; align-items: center; justify-content: space-between; cursor: pointer;">
                        <div style="display: flex; align-items: center; gap: 4px;">
                            <i class="fa-regular fa-calendar-check" style="color: #16a34a; font-size: 11px;"></i>
                            <div>
                                <div style="font-size: 9px; font-weight: 700; color: #0f172a;">In Clinic</div>
                                <div style="font-size: 7px; color: #64748b;">Face to face</div>
                            </div>
                        </div>
                        <div style="width: 10px; height: 10px; border: 1.5px solid #cbd5e1; border-radius: 50%;" class="type-indicator"></div>
                    </div>

                    <div class="appointment-type-video"
                        onclick="handleAppointmentAction(this, $('#cancelid').val(), { appointment_type: 'video' })"
                        style="flex: 1; border: 1px solid #e2e8f0; background: #ffffff; border-radius: 6px; padding: 4px 6px; display: flex; align-items: center; justify-content: space-between; cursor: pointer;">
                        <div style="display: flex; align-items: center; gap: 4px;">
                            <i class="fa-solid fa-video" style="color: #9333ea; font-size: 10px;"></i>
                            <div>
                                <div style="font-size: 9px; font-weight: 700; color: #0f172a;">Video Call</div>
                                <div style="font-size: 7px; color: #64748b;" class="type-subtext">Online video</div>
                            </div>
                        </div>
                        <div style="width: 10px; height: 10px; border: 1.5px solid #cbd5e1; border-radius: 50%;" class="type-indicator"></div>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div id="modal-action-buttons" style="display: flex; gap: 6px;">
                    <input type="hidden" id="cancelid" name="cancelid" value="">
                    <input type="hidden" id="modal-start-datetime" value="">
                    <input type="hidden" id="modal-end-datetime" value="">

                    <div class="dropdown" style="flex: 1;">
                        <button class="btn dropdown-toggle w-100" type="button" id="appointmentActionsDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="padding: 5px 0; border: 1px solid #cbd5e1; background: #ffffff; color: #334155; border-radius: 6px; font-weight: 700; font-size: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 4px;">
                            Actions
                        </button>
                        <ul class="dropdown-menu shadow-sm" aria-labelledby="appointmentActionsDropdown" style="font-size: 11px; min-width: 110px;">
                            <li><a class="dropdown-item text-success fw-bold action-check-status checkin-status" href="#" data-check-type="1" style="padding: 4px 10px;"><i class="fa-solid fa-circle-check me-1"></i> Check In</a></li>
                            <li><a class="dropdown-item text-primary fw-bold action-check-status checkout-status" href="#" data-check-type="0" style="padding: 4px 10px;"><i class="fa-solid fa-circle-right me-1"></i> Check Out</a></li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li><a class="dropdown-item text-danger fw-bold action-cancel" href="#" style="padding: 4px 10px;" id="cancelbutton"><i class="fa-regular fa-calendar-xmark me-1"></i> Cancel</a></li>
                        </ul>
                    </div>

                    <button type="button" class="btn btn-reschedule-appointment" data-appointment="" style="flex: 1.2; padding: 5px 0; border: 1px solid #93c5fd; background: #ffffff; color: #2563eb; border-radius: 6px; font-weight: 700; font-size: 10px;">
                        <i class="fa-regular fa-calendar-days"></i> Reschedule/Edit
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade modal-delete" id="deleteAppointmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Appointment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure that you want to cancel this appointment? This action cannot be undone.
            </div>
            <div class="modal-footer border-0">
                <input type="hidden" id="delete-appointment-id" value="">
                <input type="hidden" id="delete-start-datetime" value="">
                <input type="hidden" id="delete-end-datetime" value="">
                <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">No</button>
                <button type="button" class="btn btn-confirm-delete" id="btn-confirm-delete-action">Yes</button>
            </div>
        </div>
    </div>
</div>

<!-- Custom Add New Event Choice Modal -->
<div class="modal fade" id="addNewEventModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 480px; margin: auto;">
        <div class="modal-content" style="border-radius: 16px; border: none; box-shadow: 0 20px 40px -15px rgba(0, 82, 204, 0.15); overflow: hidden; background: #ffffff;">

            <div class="modal-header" style="background-color: #0052cc !important; border: none; padding: 16px 20px; display: flex; align-items: center; justify-content: space-between;">
                <h5 class="modal-title" style="margin: 0; font-size: 16px; font-weight: 700; color: #ffffff;">
                    Add New Event
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="filter: brightness(0) invert(1); cursor: pointer;"></button>
            </div>

            <div class="modal-body" style="padding: 25px 20px; font-size: 15px; color: #334155; font-weight: 500; text-align: left;">
                What kind of event would you like to add?
            </div>

            <div class="modal-footer border-0" style="padding: 10px 20px 20px 20px; display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" id="btn-event-unavailability" class="btn" style="background-color: #0052cc; border-color: #0052cc; color: #ffffff; font-weight: 600; padding: 8px 24px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0, 82, 204, 0.25);">
                    Unavailability
                </button>
                <button type="button" id="btn-event-appointment" class="btn" style="background-color: #16a34a; border-color: #16a34a; color: #ffffff; font-weight: 600; padding: 8px 24px; border-radius: 8px; box-shadow: 0 4px 12px rgba(22, 163, 74, 0.25);">
                    Appointment
                </button>
            </div>

        </div>
    </div>
</div>

<?php end_section('content'); ?>

<?php section('scripts'); ?>
<script src="<?= asset_url('assets/vendor/fullcalendar/index.global.min.js') ?>"></script>
<script src="<?= asset_url('assets/vendor/fullcalendar-moment/index.global.min.js') ?>"></script>
<script src="<?= asset_url('assets/vendor/jquery-jeditable/jquery.jeditable.min.js') ?>"></script>
<script src="<?= asset_url('assets/js/utils/ui.js') ?>"></script>
<script src="<?= asset_url('assets/js/utils/calendar_default_view.js') ?>"></script>
<script src="<?= asset_url('assets/js/utils/calendar_table_view.js') ?>"></script>
<script src="<?= asset_url('assets/js/utils/calendar_event_popover.js') ?>"></script>
<script src="<?= asset_url('assets/js/http/calendar_http_client.js') ?>"></script>
<script src="<?= asset_url('assets/js/http/customers_http_client.js') ?>"></script>
<?php if (vars('calendar_view') === CALENDAR_VIEW_DEFAULT): ?>
    <script src="<?= asset_url('assets/js/utils/calendar_sync.js') ?>"></script>
    <script src="<?= asset_url('assets/js/http/google_http_client.js') ?>"></script>
    <script src="<?= asset_url('assets/js/http/caldav_http_client.js') ?>"></script>
<?php endif; ?>
<script src="<?= asset_url('assets/js/pages/calendar.js') ?>"></script>

<script>
    function showToast(message) {
        $('#toast-text').text(message);
        $('#toast-message').fadeIn(200);
        setTimeout(function() {
            $('#toast-message').fadeOut(200);
        }, 6000);
    }

    function hideToast() {
        $('#toast-message').fadeOut(200);
    }

    $(document).ready(function() {

        // Export Option Click Handler
        $(document).on('click', '.export-option', function(e) {
            e.preventDefault();
            let range = $(this).data('range');
            window.location.href = "<?= site_url('calendar/export_excel'); ?>?range=" + range;
        });

        // Custom Date Range Export Handler
        $(document).on('click', '#btn-custom-export', function(e) {
            e.stopPropagation();
            let startDate = $('#export-start-date').val();
            let endDate = $('#export-end-date').val();

            if (!startDate || !endDate) {
                alert("Please select both start and end dates.");
                return;
            }

            window.location.href = "<?= site_url('calendar/export_excel'); ?>?start_date=" + startDate + "&end_date=" + endDate;
        });

        // Toggle Mini Calendar on Mobile
        $('#toggle-mini-cal-btn').on('click', function() {
            $('.mini-cal-wrapper').toggleClass('mobile-visible');
            $(this).toggleClass('active-btn');
        });

        // Auto-refresh trigger listener (Easy!Appointments modal save hook)
        $('#reload-appointments').on('click', function() {
            window.refreshCalendar(true);
        });

        $(document).on('click', '.btn-reschedule-appointment', function() {
            let appointment = JSON.parse($(this).attr('data-appointment'));

            App.Components.AppointmentsModal.resetModal();

            if (String(appointment.check_type) === "0") {
                $('#appointment-id').val('');
                $('#appointment-status').val('booked');
            } else {
                $('#appointment-id').val(appointment.id);
                $('#appointment-status').val(appointment.status);
            }
            $('#appointment-location').val(appointment.location);
            $('#appointment-meeting-link').val(appointment.meeting_link);
            $('#appointment-notes').val(appointment.notes);

            const appointmentType = appointment.appointment_type || 'in_clinic';
            $('#appointment-type').val(appointmentType);

            const serviceId = appointment.id_services || appointment.service?.id || '';
            const providerId = appointment.id_users_provider || appointment.provider?.id || '';
            const $serviceSelect = $('#select-service');
            const $providerSelect = $('#select-provider');

            $serviceSelect.val(serviceId);
            $providerSelect.empty();

            vars('available_providers').forEach((provider) => {
                const canProvideService = provider.services.some((providerServiceId) => Number(providerServiceId) === Number(serviceId));
                const canAccessProvider =
                    vars('role_slug') !== App.Layouts.Backend.DB_SLUG_PROVIDER &&
                    vars('role_slug') !== App.Layouts.Backend.DB_SLUG_SECRETARY ?
                    true :
                    vars('role_slug') === App.Layouts.Backend.DB_SLUG_PROVIDER ?
                    Number(provider.id) === Number(vars('user_id')) :
                    (vars('secretary_providers') || []).includes(Number(provider.id));

                if (canProvideService && canAccessProvider) {
                    $providerSelect.append(new Option([provider.first_name, provider.last_name].filter(Boolean).join(' ') || 'Provider', provider.id));
                }
            });

            if (providerId && $providerSelect.find(`option[value="${providerId}"]`).length) {
                $providerSelect.val(providerId);
            } else if ($providerSelect.find('option').length) {
                $providerSelect.val($providerSelect.find('option').first().val());
            }

            const startDateTime = new Date(appointment.start_datetime.replace(' ', 'T'));
            const endDateTime = new Date(appointment.end_datetime.replace(' ', 'T'));

            App.Utils.UI.setDateTimePickerValue($('#start-datetime'), startDateTime);
            App.Utils.UI.setDateTimePickerValue($('#end-datetime'), endDateTime);

            $('#customer-id').val(appointment.customer?.id);
            $('#first-name').val(appointment.customer?.first_name);
            $('#last-name').val(appointment.customer?.last_name);
            $('#email').val(appointment.customer?.email);
            $('#phone-number').val(appointment.customer?.phone_number);
            $('#address').val(appointment.customer?.address);
            $('#city').val(appointment.customer?.city);
            $('#zip-code').val(appointment.customer?.zip_code);
            $('#timezone').val(appointment.customer?.timezone);
            $('#language').val(appointment.customer?.language);
            $('#customer-notes').val(appointment.customer?.notes);

            const modal = new bootstrap.Modal(document.getElementById('appointments-modal'));
            modal.show();
            $('#appointment-details-modal').modal('hide');
        });

        $(document).on('click', '#cancelbutton', function() {
            const appointmentId = $('#cancelid').val();
            const startDatetime = $('#modal-start-datetime').val();
            const endDatetime = $('#modal-end-datetime').val();
            if (appointmentId) {
                $('#delete-appointment-id').val(appointmentId);
                $('#delete-start-datetime').val(startDatetime);
                $('#delete-end-datetime').val(endDatetime);
                $('#appointment-details-modal').modal('hide');
                $('#deleteAppointmentModal').modal('show');
            } else {
                alert("Appointment ID nahi mili!");
            }
        });

        $("#btn-confirm-delete-action").on("click", function() {
            const appointmentId = $("#delete-appointment-id").val();
            const startDatetime = $("#delete-start-datetime").val();
            const endDatetime = $("#delete-end-datetime").val();
            if (!appointmentId) {
                alert("Appointment ID nahi mili!");
                return;
            }

            $.ajax({
                url: "<?= site_url('calendar/cancel_appointment') ?>",
                type: "POST",
                dataType: "json",
                data: {
                    appointment_id: appointmentId,
                    start_datetime: startDatetime,
                    end_datetime: endDatetime,
                    cancellation_reason: "noting",
                    notify_users: true,
                    csrf_token: vars('csrf_token')
                },
                beforeSend: function() {
                    $("#btn-confirm-delete-action").prop("disabled", true).text("Deleting...");
                },
                success: function(response) {
                    $("#btn-confirm-delete-action").prop("disabled", false).text("Yes");
                    if (response.success) {
                        $("#deleteAppointmentModal").modal("hide");
                        showToast("Appointment cancelled successfully.");
                        window.refreshCalendar(true);
                    } else {
                        alert(response.message);
                    }
                },
                error: function() {
                    $("#btn-confirm-delete-action").prop("disabled", false).text("Yes");
                    alert("Something went wrong.");
                }
            });
        });

        $(document).on('click', '#save-vitals-btn', function(e) {
            e.preventDefault();

            const appointmentId = $('#cancelid').val();
            const startDatetime = $('#modal-start-datetime').val();
            const endDatetime = $('#modal-end-datetime').val();
            const bp = $('#vital-bp').val().trim();
            const weight = $('#vital-weight').val().trim();

            if (!bp && !weight) {
                alert("Please enter BP or Weight to Check-In.");
                return;
            }

            const $btn = $(this);
            const originalText = $btn.html();

            $.ajax({
                url: "<?= site_url('calendar/update_check_status') ?>",
                type: "POST",
                dataType: "json",
                data: {
                    appointment_id: appointmentId,
                    start_datetime: startDatetime,
                    end_datetime: endDatetime,
                    check_type: 1,
                    bp: bp,
                    weight: weight,
                    csrf_token: vars('csrf_token')
                },
                beforeSend: function() {
                    $btn.html('<i class="fa-solid fa-spinner fa-spin"></i> Saving...').prop('disabled', true);
                },
                success: function(response) {
                    $btn.html(originalText).prop('disabled', false);
                    if (response.success) {
                        $('.dropdown-toggle').dropdown('hide');
                        $('#appointment-details-modal').modal('hide');

                        showToast("Vitals saved & Checked-In successfully.");
                        window.refreshCalendar(true);
                    } else {
                        alert(response.message || "Something went wrong.");
                    }
                },
                error: function() {
                    $btn.html(originalText).prop('disabled', false);
                    alert("Server connection error.");
                }
            });
        });

        $(document).on('click', '.action-check-status', function(e) {
            e.preventDefault();

            const appointmentId = $('#cancelid').val();
            const startDatetime = $('#modal-start-datetime').val();
            const endDatetime = $('#modal-end-datetime').val();
            const checkType = $(this).data('check-type');
            const successMsg = checkType === 1 ? "Checked in successfully." : "Checked out successfully.";

            if (!appointmentId) {
                alert("Appointment ID nahi mili!");
                return;
            }

            $.ajax({
                url: "<?= site_url('calendar/update_check_status') ?>",
                type: "POST",
                dataType: "json",
                data: {
                    appointment_id: appointmentId,
                    start_datetime: startDatetime,
                    end_datetime: endDatetime,
                    check_type: checkType,
                    csrf_token: vars('csrf_token')
                },
                success: function(response) {
                    if (response.success) {
                        $('#appointment-details-modal').modal('hide');
                        showToast(successMsg);
                        window.refreshCalendar(true);
                    } else {
                        alert(response.message || "Something went wrong.");
                    }
                },
                error: function() {
                    alert("Server connection error.");
                }
            });
        });
    });

    function handleAppointmentAction(element, appointmentId, actionData) {
        if (!appointmentId) {
            alert("Appointment ID nahi mili!");
            return;
        }

        let $el = $(element);
        let postData = {
            appointment_id: appointmentId,
            csrf_token: vars('csrf_token')
        };
        let successMsg = "Updated successfully.";

        if (actionData.action === 'toggle_confirm') {
            let currentText = $el.text().trim();
            postData.status = currentText.startsWith('No') ? 'confirmed' : 'booked';
            successMsg = postData.status === 'confirmed' ? "Appointment confirmed" : "Status updated to unconfirmed.";
        }

        if (actionData.action === 'toggle_whatsapp') {
            let currentText = $el.text().trim();
            postData.is_whatsapp_sent = (currentText.startsWith('No') || currentText === "-") ? '1' : '0';
            successMsg = postData.is_whatsapp_sent === '1' ? "WhatsApp marked as sent." : "WhatsApp marked as not sent.";
        }

        if (actionData.action === 'toggle_patient_type') {
            let currentText = $el.text().trim();
            if (currentText.startsWith('New')) {
                postData.patient_type = 'Old';
            } else if (currentText.startsWith('Old')) {
                postData.patient_type = 'New';
            }
            successMsg = "Patient Type manually set to " + postData.patient_type;
        }

        if (actionData.appointment_type) {
            postData.appointment_type = actionData.appointment_type;
            successMsg = postData.appointment_type === 'video' ? "Changed to Video Call." : "Changed to In-Clinic.";
        }

        if (actionData.check_type !== undefined) {
            postData.check_type = actionData.check_type;
            successMsg = postData.check_type === 1 ? "Checked in successfully." : "Checked out successfully.";
        }

        if (actionData.action === 'delete_unavailability') {
            if (!confirm("Are you sure you want to make this slot available?")) {
                return;
            }
            if (actionData.start_datetime) {
                postData.start_datetime = actionData.start_datetime;
            }
            if (actionData.end_datetime) {
                postData.end_datetime = actionData.end_datetime;
            }
            postData.is_unavailability = 0;
            successMsg = "Slot is now available!";
        }

        $.ajax({
            url: "<?= site_url('calendar/update_appointment_field') ?>",
            type: "POST",
            dataType: "json",
            data: postData,
            success: function(response) {
                if (response.success) {
                    if (postData.is_whatsapp_sent !== undefined) {
                        if (Number(postData.is_whatsapp_sent) === 1) {
                            $el.css({ 'background': '#dcfce7', 'color': '#15803d' })
                               .html('Yes <i class="fa-solid fa-circle-check" style="font-size: 10px;"></i>');
                        } else {
                            $el.css({ 'background': '#fee2e2', 'color': '#991b1b' })
                               .html('No <i class="fa-solid fa-circle-xmark" style="font-size: 10px;"></i>');
                        }
                    }

                    if (postData.status) {
                        if (postData.status === 'confirmed') {
                            $el.css({ 'background': '#dcfce7', 'color': '#15803d' })
                               .html('Yes <i class="fa-solid fa-circle-check" style="font-size: 10px;"></i>');
                        } else {
                            $el.css({ 'background': '#fee2e2', 'color': '#991b1b' })
                               .html('No <i class="fa-solid fa-circle-xmark" style="font-size: 10px;"></i>');
                        }
                    }

                    if (postData.appointment_type) {
                        let $modal = $('#appointment-details-modal');
                        let $inClinic = $modal.find('.appointment-type-inclinic');
                        let $video = $modal.find('.appointment-type-video');

                        if (postData.appointment_type === 'video') {
                            $video.css({ 'border': '1px solid #c084fc', 'background': '#faf5ff' });
                            $video.find('.type-indicator').replaceWith('<i class="fa-solid fa-circle-check type-indicator" style="color: #7e22ce; font-size: 12px;"></i>');

                            $inClinic.css({ 'border': '1px solid #e2e8f0', 'background': '#ffffff' });
                            $inClinic.find('.type-indicator').replaceWith('<div style="width: 12px; height: 12px; border: 1.5px solid #cbd5e1; border-radius: 50%;" class="type-indicator"></div>');
                        } else {
                            $inClinic.css({ 'border': '1px solid #16a34a', 'background': '#f0fdf4' });
                            $inClinic.find('.type-indicator').replaceWith('<i class="fa-solid fa-circle-check type-indicator" style="color: #16a34a; font-size: 12px;"></i>');

                            $video.css({ 'border': '1px solid #e2e8f0', 'background': '#ffffff' });
                            $video.find('.type-indicator').replaceWith('<div style="width: 12px; height: 12px; border: 1.5px solid #cbd5e1; border-radius: 50%;" class="type-indicator"></div>');
                        }
                    }

                    if (postData.patient_type) {
                        let newType = postData.patient_type;
                        let badgeClass = newType.toLowerCase();

                        if (badgeClass === 'old') {
                            $el.css({ 'background': '#f1f5f9', 'color': '#475569' })
                               .html('Old <i class="fa-solid fa-clock-rotate-left" style="font-size: 9px;"></i>');
                        } else {
                            $el.css({ 'background': '#dbeafe', 'color': '#1e40af' })
                               .html('New <i class="fa-solid fa-star" style="font-size: 9px;"></i>');
                        }

                        let badgeHtml = `
                            <span class="chakra-badge-wrapper ${badgeClass}" style="margin-left: 0;">
                                <span class="chakra-badge-text ${badgeClass}">${newType}</span>
                            </span>
                        `;
                        $('#appointment-details-modal').find('.patient-badge-container').html(badgeHtml);
                    }

                    if (postData.is_unavailability === '0') {
                        $el.removeClass('blocked-slot')
                            .addClass('slot-cell')
                            .removeAttr('style')
                            .removeAttr('onclick')
                            .css({
                                'cursor': 'pointer',
                                'background-color': '#ffffff',
                                'border-bottom': '1px solid #f1f5f9',
                                'height': '28px'
                            })
                            .html('');
                    }

                    $('#appointment-details-modal').modal('hide');
                    showToast(successMsg);
                    window.refreshCalendar(true);
                } else {
                    alert(response.message || "Failed to update.");
                }
            },
            error: function() {
                alert("Server connection error.");
            }
        });
    }
</script>

<script>
    $(function() {
        const CALENDAR_API_URL   = "<?= site_url('calendar/get_calendar_appointments_for_table_view'); ?>";
        const INITIAL_PAST_DAYS  = 3;   // Aaj se 3 din peeche pre-loaded (mobile par left swipe instant start)
        const INITIAL_AHEAD_DAYS = 14;  // Aaj + 14 din aage pre-loaded (total 18 din, ultra-fast load)
        const APPEND_CHUNK_DAYS  = 14;  // Right swipe ke paas aate hi +14 din silently load honge
        const PREPEND_CHUNK_DAYS = 7;   // Left swipe ke paas aate hi -7 din silently load honge
        const RIGHT_THRESHOLD_PX = 450; // Right edge se kitna pehle next chunk pre-fetch ho
        const LEFT_THRESHOLD_PX  = 160; // Left edge se kitna pehle prev chunk pre-fetch ho

        let currentView           = 'week';
        let selectedDate          = stripTime(new Date());
        let loadedDays            = []; // Array of day objects currently in DOM (Week / Infinite Scroll mode)
        let uniqueTimeSlots       = [];
        let appointmentsData      = [];
        let unavailabilitiesData  = [];
        let blockedPeriodsData    = [];
        let workingPlanExceptions = [];

        let isLoadingRight = false;
        let isLoadingLeft  = false;
        let isInitialLoad  = false;
        let scrollRafId    = null;
        let activeReqSeq   = 0;

        let workingPlan = {};
        try {
            workingPlan = JSON.parse(vars('company_working_plan') || '{}');
        } catch (e) {
            console.error("Invalid working plan JSON", e);
        }

        const monthNames      = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
        const shortMonthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
        const dayKeysMap      = ["sunday", "monday", "tuesday", "wednesday", "thursday", "friday", "saturday"];
        const dayNamesShort   = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];

        const dayColors = {
            0: '#9333ea',
            1: '#2563eb',
            2: '#16a34a',
            3: '#f97316',
            4: '#ec4899',
            5: '#ef4444',
            6: '#0d9488'
        };

        const festivalDates       = {};
        const festivalStorageKey  = 'easyappointments-indian-festival-dates';
        let festivalRequest       = null;
        let festivalDataVersion   = 0;
        let calendarDataLoaded    = false;

        function stripTime(d) {
            return new Date(d.getFullYear(), d.getMonth(), d.getDate());
        }

        function addDays(d, delta) {
            const copy = new Date(d.getFullYear(), d.getMonth(), d.getDate());
            copy.setDate(copy.getDate() + delta);
            return copy;
        }

        function formatDateKey(date) {
            const year  = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day   = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        function buildDayMeta(dateObj) {
            const clean = stripTime(dateObj);
            return {
                dateObj: clean,
                dateKey: formatDateKey(clean),
                dayKey: dayKeysMap[clean.getDay()],
                dayIndex: clean.getDay(),
                name: dayNamesShort[clean.getDay()],
                dateStr: `${shortMonthNames[clean.getMonth()]} ${clean.getDate()}`
            };
        }

        function buildDayRange(startDate, count) {
            const list = [];
            for (let i = 0; i < count; i++) {
                list.push(buildDayMeta(addDays(startDate, i)));
            }
            return list;
        }

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, (character) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[character]);
        }

        function mergeById(existingArr, incomingArr) {
            const map = new Map();
            (existingArr || []).forEach((item, idx) => {
                const key = item && item.id !== undefined ? `id_${item.id}` : `ex_${idx}_${JSON.stringify(item)}`;
                map.set(key, item);
            });
            (incomingArr || []).forEach((item, idx) => {
                const key = item && item.id !== undefined ? `id_${item.id}` : `in_${idx}_${JSON.stringify(item)}`;
                map.set(key, item);
            });
            return Array.from(map.values());
        }

        function getColumnWidth() {
            const $col = $('#diary-thead th:eq(1)');
            return ($col.length && $col.outerWidth() > 0) ? $col.outerWidth() : 130;
        }

        function showChunkLoader(direction, show) {
            const $pill = $('#chunk-loader-pill');
            if (!show) {
                $pill.hide();
                return;
            }
            if (direction === 'left') {
                $pill.addClass('left-edge');
                $('#chunk-loader-text').text('Loading earlier dates...');
            } else {
                $pill.removeClass('left-edge');
                $('#chunk-loader-text').text('Loading more dates...');
            }
            $pill.css('display', 'inline-flex');
        }

        // Silent AJAX fetcher (global: false -> full-page blocker spinner nahi aayega)
        function fetchCalendarChunk(startDateObj, endDateObj) {
            return $.ajax({
                url: CALENDAR_API_URL,
                type: 'POST',
                dataType: 'json',
                global: false,
                data: {
                    start_date: formatDateKey(startDateObj),
                    end_date: formatDateKey(endDateObj),
                    csrf_token: vars('csrf_token')
                }
            });
        }

        function loadFestivalDates() {
            if (!festivalRequest) {
                try {
                    const cached = JSON.parse(window.localStorage.getItem(festivalStorageKey) || 'null');
                    if (cached && cached.expiresAt > Date.now() && Array.isArray(cached.holidays) && cached.holidays.length > 0) {
                        cached.holidays.forEach((holiday) => {
                            if (holiday.date && holiday.name) {
                                festivalDates[holiday.date] = holiday.name;
                            }
                        });
                        festivalDataVersion++;
                        return $.Deferred().resolve().promise();
                    }
                } catch (error) {
                    // Ignore unavailable storage
                }

                festivalRequest = $.ajax({
                    url: "<?= site_url('calendar/get_indian_festival_holidays'); ?>",
                    dataType: 'json',
                    global: false,
                    timeout: 25000
                }).done((holidays) => {
                    const validHolidays = Array.isArray(holidays) ? holidays.filter((h) => h.date && h.name) : [];
                    validHolidays.forEach((holiday) => {
                        festivalDates[holiday.date] = holiday.name;
                    });
                    if (validHolidays.length === 0) {
                        festivalRequest = null;
                        return;
                    }
                    festivalDataVersion++;
                    try {
                        window.localStorage.setItem(festivalStorageKey, JSON.stringify({
                            expiresAt: Date.now() + 86400000,
                            holidays: validHolidays
                        }));
                    } catch (error) {}
                }).fail(() => {
                    festivalRequest = null;
                });
            }
            return festivalRequest;
        }

        function festivalNameForDate(dateKey) {
            return festivalDates[dateKey] || '';
        }

        function generateSlotsWithBreaks(dateStr, dayKey) {
            let slotList = [];
            let dayPlan = null;
            let exception = workingPlanExceptions.find(ex => dateStr >= ex.start_date && dateStr <= ex.end_date);

            if (exception) {
                if (!exception.start_time || !exception.end_time) {
                    return slotList;
                }
                dayPlan = {
                    start: exception.start_time,
                    end: exception.end_time,
                    breaks: exception.breaks ? JSON.parse(exception.breaks) : []
                };
            } else {
                dayPlan = workingPlan[dayKey];
            }

            if (!dayPlan || !dayPlan.start || !dayPlan.end) return slotList;

            let [startHour, startMin] = dayPlan.start.split(':').map(Number);
            let [endHour, endMin]     = dayPlan.end.split(':').map(Number);

            let currentMinutes = startHour * 60 + startMin;
            let endMinutes     = endHour * 60 + endMin;
            let breaks         = dayPlan.breaks || [];

            while (currentMinutes < endMinutes) {
                let h = Math.floor(currentMinutes / 60);
                let m = currentMinutes % 60;

                let isBreak = breaks.some(b => {
                    let [bStartH, bStartM] = b.start.split(':').map(Number);
                    let [bEndH, bEndM]     = b.end.split(':').map(Number);
                    return currentMinutes >= (bStartH * 60 + bStartM) && currentMinutes < (bEndH * 60 + bEndM);
                });

                let period      = h >= 12 ? 'PM' : 'AM';
                let displayHour = h % 12 || 12;
                let displayMin  = String(m).padStart(2, '0');
                slotList.push({
                    time: `${displayHour}:${displayMin} ${period}`,
                    isBreak: isBreak
                });

                currentMinutes += 15;
            }
            return slotList;
        }

        function formatTimeSlotTo24(timeSlot) {
            const [time, period] = timeSlot.split(' ');
            let [hour, minutes]  = time.split(':').map(Number);
            if (period === 'PM' && hour !== 12) hour += 12;
            if (period === 'AM' && hour === 12) hour = 0;
            return `${String(hour).padStart(2, '0')}:${String(minutes).padStart(2, '0')}`;
        }

        function computeUniqueTimeSlots(daysList) {
            const slotSet = new Map();
            // Pehle standard working plan ke saare din scan karein taaki rows consistent rahein
            dayKeysMap.forEach((dk) => {
                if (workingPlan[dk]) {
                    generateSlotsWithBreaks('1970-01-01', dk).forEach((s) => slotSet.set(s.time, true));
                }
            });
            // Loaded days (including working_plan_exceptions) ke slots merge karein
            daysList.forEach((d) => {
                generateSlotsWithBreaks(d.dateKey, d.dayKey).forEach((s) => slotSet.set(s.time, true));
            });

            return Array.from(slotSet.keys()).sort((a, b) => formatTimeSlotTo24(a).localeCompare(formatTimeSlotTo24(b)));
        }

        function findAppointmentAt(dateKey, time) {
            const slotTime = formatTimeSlotTo24(time);
            const prefix   = `${dateKey} ${slotTime}`;
            return appointmentsData.find((appointment) => {
                const isCanceled = Number(appointment.is_canceled) === 1 || appointment.status?.toLowerCase() === 'canceled';
                if (isCanceled) return false;
                return appointment.start_datetime && appointment.start_datetime.indexOf(prefix) === 0;
            });
        }

        function findUnavailabilityAt(dateKey, time) {
            const slotStart = new Date(`${dateKey}T${formatTimeSlotTo24(time)}:00`);
            return unavailabilitiesData.find((unavailability) => {
                const start = new Date(unavailability.start_datetime.replace(' ', 'T'));
                const end   = new Date(unavailability.end_datetime.replace(' ', 'T'));
                return slotStart >= start && slotStart < end;
            });
        }

        function findBlockedPeriodAt(dateKey, time) {
            const slotStart = new Date(`${dateKey}T${formatTimeSlotTo24(time)}:00`);
            return blockedPeriodsData.find((blocked) => {
                const start = new Date(blocked.start_datetime.replace(' ', 'T'));
                const end   = new Date(blocked.end_datetime.replace(' ', 'T'));
                return slotStart >= start && slotStart < end;
            });
        }

        function getAppointmentById(appointmentId) {
            return appointmentsData.find((appointment) => Number(appointment.id) === Number(appointmentId));
        }

        // Header date-range ko current visible scroll window ke hisaab se live update karein
        function updateVisibleDateRangeHeader() {
            if (currentView !== 'week' || !loadedDays.length) return;

            const container = document.getElementById('diary-grid-container');
            if (!container) return;

            const colWidth      = getColumnWidth();
            const timeColWidth  = $('#diary-thead th:first-child').outerWidth() || 80;
            const visibleWidth  = Math.max(colWidth, container.clientWidth - timeColWidth);
            const firstIdx      = Math.max(0, Math.min(loadedDays.length - 1, Math.floor(container.scrollLeft / colWidth)));
            const visibleCols   = Math.max(1, Math.floor(visibleWidth / colWidth));
            const lastIdx       = Math.max(firstIdx, Math.min(loadedDays.length - 1, firstIdx + visibleCols - 1));

            const startDay = loadedDays[firstIdx].dateObj;
            const endDay   = loadedDays[lastIdx].dateObj;

            if (startDay.getTime() === endDay.getTime()) {
                $('#date-range-display').text(`${monthNames[startDay.getMonth()]} ${startDay.getDate()}, ${startDay.getFullYear()}`);
            } else {
                $('#date-range-display').text(`${monthNames[startDay.getMonth()]} ${startDay.getDate()} – ${monthNames[endDay.getMonth()]} ${endDay.getDate()}, ${endDay.getFullYear()}`);
            }

            // Mini calendar month bhi live sync rakhein agar scroll karke agle mahine mein chale gaye
            const visibleDate = loadedDays[firstIdx].dateObj;
            if (visibleDate.getMonth() !== selectedDate.getMonth() || visibleDate.getFullYear() !== selectedDate.getFullYear()) {
                selectedDate = stripTime(visibleDate);
                renderMiniCalendar();
            }
        }

        function scrollToDateKey(targetDateKey, smooth = false) {
            const idx = loadedDays.findIndex((d) => d.dateKey === targetDateKey);
            if (idx === -1) return false;

            const targetScrollLeft = idx * getColumnWidth();
            const $grid = $('#diary-grid-container');

            if (smooth) {
                $grid.stop(true).animate({ scrollLeft: targetScrollLeft }, 250, updateVisibleDateRangeHeader);
            } else {
                $grid.scrollLeft(targetScrollLeft);
                updateVisibleDateRangeHeader();
            }
            return true;
        }

        function buildHeaderCellHtml(d, todayKey) {
            const dayColor       = dayColors[d.dayIndex] || '#334155';
            const festivalName   = festivalNameForDate(d.dateKey);
            const festivalClass  = festivalName ? 'festival-day-header' : '';
            const todayClass     = d.dateKey === todayKey ? 'today-col-header' : '';
            const festivalMarkup = festivalName
                ? `<div class="festival-day-name" title="${escapeHtml(festivalName)}"><i class="fa-solid fa-star"></i> ${escapeHtml(festivalName)}</div>`
                : '';

            return `<th class="${festivalClass} ${todayClass}" data-date-col="${d.dateKey}" style="text-align: center; background: #F4F5F8; padding: 10px 4px; border-bottom: 1px solid #e2e8f0;">
                <div class="th-day-name" style="font-size: 14px; font-weight: 700; color: ${dayColor}; text-transform: none;">${d.name}</div>
                <div class="th-day-date" style="font-size: 13px; font-weight: 600; color: ${dayColor}; margin-top: 2px; text-transform: none;">${d.dateStr}</div>
                ${festivalMarkup}
            </th>`;
        }

        function buildDayCellHtml(d, time, rowIndex, totalRows, daySlots, cutoffTime) {
            const dateAttr = d.dateKey;

            if (daySlots.length === 0) {
                if (rowIndex === 0) {
                    return `<td rowspan="${totalRows}" class="holiday-col" data-date-col="${dateAttr}" style="background: #FAF9FF; text-align: center; border-right: 1px solid #e2e8f0;">
                        <div class="holiday-content" style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%;">
                            <div style="margin-bottom: 8px; filter: drop-shadow(0px 4px 6px rgba(157, 123, 255, 0.35));">
                                <i class="fa-solid fa-calendar-xmark" style="font-size: 36px; color: #9D7BFF;"></i>
                            </div>
                            <div style="font-weight: 700; font-size: 15px; color: #1E1B4B; margin-bottom: 2px; letter-spacing: -0.3px;">Holiday</div>
                            <div style="font-size: 12.5px; font-weight: 600; color: #9D7BFF;">(Office Closed)</div>
                        </div>
                    </td>`;
                }
                return '';
            }

            const currentSlot = daySlots.find((s) => s.time === time);
            if (!currentSlot) {
                return `<td data-date-col="${dateAttr}" style="background: #f1f5f9;"></td>`;
            }

            if (currentSlot.isBreak) {
                return `<td class="break-slot" data-date-col="${dateAttr}" style="background-color: rgb(190, 190, 190); color: #000; text-align: center;">
                    <i class="fa-solid fa-ban"></i> Unavailable
                </td>`;
            }

            const appointment    = findAppointmentAt(dateAttr, time);
            const unavailability = appointment ? null : findUnavailabilityAt(dateAttr, time);
            const blockedPeriod  = appointment || unavailability ? null : findBlockedPeriodAt(dateAttr, time);

            if (unavailability || blockedPeriod) {
                const blockId    = unavailability ? unavailability.id : blockedPeriod.id;
                const blockStart = unavailability ? unavailability.start_datetime : blockedPeriod.start_datetime;
                const blockEnd   = unavailability ? unavailability.end_datetime : blockedPeriod.end_datetime;
                return `<td class="blocked-slot" data-date-col="${dateAttr}" data-date="${dateAttr}" data-slot="${time}" onclick="handleAppointmentAction(this, '${blockId}', { action: 'delete_unavailability', start_datetime: '${blockStart}', end_datetime: '${blockEnd}' })" style="background-color: rgb(190, 190, 190); color: #000; cursor: pointer; text-align: center;">
                    <i class="fa-solid fa-ban"></i> Unavailable
                </td>`;
            }

            if (appointment) {
                return `<td class="slot-cell" data-date-col="${dateAttr}" data-date="${dateAttr}" data-slot="${time}" data-appointment-id="${appointment.id}">${createCardHtml(appointment)}</td>`;
            }

            const [yearVal, monthVal, dayVal] = dateAttr.split('-').map(Number);
            const [hVal, minVal] = formatTimeSlotTo24(time).split(':').map(Number);
            const slotDateTime   = new Date(yearVal, monthVal - 1, dayVal, hVal, minVal);
            const isPastSlot     = slotDateTime < cutoffTime;
            const pastClass      = isPastSlot ? 'past-slot' : '';

            return `<td class="slot-cell ${pastClass}" data-date-col="${dateAttr}" data-date="${dateAttr}" data-slot="${time}" ${isPastSlot ? '' : 'style="cursor: pointer;"'}></td>`;
        }

        // Full render (Initial load, Day view, or Refresh)
        window.renderCalendar = function() {
            const thead      = $('#diary-thead').empty();
            const tbody      = $('#appointment-tbody').empty();
            const diaryTable = $('.diary-table');
            const todayKey   = formatDateKey(new Date());
            const cutoffTime = new Date(Date.now() - (5 * 60 * 60 * 1000));

            renderMiniCalendar();

            if (currentView === 'week') {
                diaryTable.removeClass('day-view-active');
                uniqueTimeSlots = computeUniqueTimeSlots(loadedDays);

                // Precompute day slots ONCE per day (1000x faster than computing inside every row)
                const daySlotsCache = new Map();
                loadedDays.forEach((d) => {
                    daySlotsCache.set(d.dateKey, generateSlotsWithBreaks(d.dateKey, d.dayKey));
                });

                let headRow = `<tr><th style="width: 80px; text-align: center; background: #F9F9FA !important; color: #3a3838 !important; vertical-align: middle; font-weight: 700;">Time</th>`;
                loadedDays.forEach((d) => {
                    headRow += buildHeaderCellHtml(d, todayKey);
                });
                headRow += `</tr>`;
                thead.html(headRow);

                let rowsHtml = '';
                uniqueTimeSlots.forEach((time, rowIndex) => {
                    rowsHtml += `<tr data-time-slot="${time}"><td class="time-cell" style="background: #F9F9FA !important; color: #3a3838 !important; text-align: center !important; padding-right: 0 !important; border-bottom: 1px solid #e2e8f0 !important;">${time}</td>`;
                    loadedDays.forEach((d) => {
                        rowsHtml += buildDayCellHtml(d, time, rowIndex, uniqueTimeSlots.length, daySlotsCache.get(d.dateKey), cutoffTime);
                    });
                    rowsHtml += `</tr>`;
                });
                tbody.html(rowsHtml);

                updateVisibleDateRangeHeader();

            } else if (currentView === 'day') {
                diaryTable.addClass('day-view-active');
                const dayKey   = dayKeysMap[selectedDate.getDay()];
                const dateAttr = formatDateKey(selectedDate);

                $('#date-range-display').text(`${monthNames[selectedDate.getMonth()]} ${selectedDate.getDate()}, ${selectedDate.getFullYear()}`);

                const currentDayIndex = selectedDate.getDay();
                const dayColor        = dayColors[currentDayIndex] || '#334155';
                const festivalName    = festivalNameForDate(dateAttr);
                const festivalClass   = festivalName ? 'festival-day-header' : '';
                const festivalMarkup  = festivalName ? `<div class="festival-day-name"><i class="fa-solid fa-star"></i> ${escapeHtml(festivalName)}</div>` : '';

                thead.html(`<tr>
                    <th style="width: 80px; text-align: center; background: #F9F9FA !important; color: #000 !important; border-bottom: 1px solid #e2e8f0; vertical-align: middle; font-weight: 700;">Time</th>
                    <th class="${festivalClass}" style="text-align: center; background: #F4F5F8; padding: 12px 0; border-bottom: 1px solid #e2e8f0;">
                        <div class="th-day-name" style="font-size: 16px; font-weight: 700; color: ${dayColor}; text-transform: none;">${dayNamesShort[currentDayIndex]}</div>
                        <div class="th-day-date" style="font-size: 15px; font-weight: 600; color: ${dayColor}; margin-top: 4px; text-transform: none;">${shortMonthNames[selectedDate.getMonth()]} ${selectedDate.getDate()}</div>
                        ${festivalMarkup}
                    </th>
                </tr>`);

                const daySlots = generateSlotsWithBreaks(dateAttr, dayKey);
                if (daySlots.length === 0) {
                    tbody.html(`<tr><td colspan="2" class="holiday-col" style="height: 400px; text-align: center; background: #FAF9FF;">
                        <div class="holiday-content" style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%;">
                            <div style="margin-bottom: 10px; filter: drop-shadow(0px 4px 6px rgba(157, 123, 255, 0.35));">
                                <i class="fa-solid fa-calendar-xmark" style="font-size: 42px; color: #9D7BFF;"></i>
                            </div>
                            <div style="font-weight: 700; font-size: 18px; color: #1E1B4B; margin-bottom: 4px; letter-spacing: -0.3px;">Holiday</div>
                            <div style="font-size: 14px; font-weight: 600; color: #9D7BFF;">(Office Closed)</div>
                        </div>
                    </td></tr>`);
                    return;
                }

                let rowsHtml = '';
                daySlots.forEach((slotObj) => {
                    rowsHtml += `<tr><td class="time-cell" style="background: #F9F9FA !important; color: #000 !important; text-align: center !important; padding-right: 0 !important; border-bottom: 1px solid #000 !important;">${slotObj.time}</td>`;

                    if (slotObj.isBreak) {
                        rowsHtml += `<td class="break-slot" style="background-color: rgb(190, 190, 190); color: #000; text-align: center;">
                            <i class="fa-solid fa-ban"></i> Unavailable
                        </td>`;
                    } else {
                        const appointment    = findAppointmentAt(dateAttr, slotObj.time);
                        const unavailability = appointment ? null : findUnavailabilityAt(dateAttr, slotObj.time);
                        const blockedPeriod  = appointment || unavailability ? null : findBlockedPeriodAt(dateAttr, slotObj.time);

                        const [yearVal, monthVal, dayVal] = dateAttr.split('-').map(Number);
                        const [hVal, minVal] = formatTimeSlotTo24(slotObj.time).split(':').map(Number);
                        const slotDateTime   = new Date(yearVal, monthVal - 1, dayVal, hVal, minVal);
                        const isPastSlot     = slotDateTime < cutoffTime;

                        if (unavailability || blockedPeriod) {
                            const blockId    = unavailability ? unavailability.id : blockedPeriod.id;
                            const blockStart = unavailability ? unavailability.start_datetime : blockedPeriod.start_datetime;
                            const blockEnd   = unavailability ? unavailability.end_datetime : blockedPeriod.end_datetime;
                            rowsHtml += `<td class="blocked-slot" data-date="${dateAttr}" data-slot="${slotObj.time}" onclick="handleAppointmentAction(this, '${blockId}', { action: 'delete_unavailability', start_datetime: '${blockStart}', end_datetime: '${blockEnd}' })" style="text-align: center; color: #94a3b8; background-color: #ffffff; padding: 10px; border-bottom: 1px solid #f1f5f9; cursor: pointer;">
                                <i class="fa-solid fa-ban" style="color: #cbd5e1;"></i> Blocked Slot
                            </td>`;
                        } else if (appointment) {
                            rowsHtml += `<td class="slot-cell day-view-slot" data-date="${dateAttr}" data-slot="${slotObj.time}" data-appointment-id="${appointment.id}" style="padding: 0; background-color: #ffffff;">${createCardHtml(appointment)}</td>`;
                        } else {
                            const pastClass = isPastSlot ? 'past-slot' : '';
                            rowsHtml += `<td class="slot-cell ${pastClass}" data-date="${dateAttr}" data-slot="${slotObj.time}" style="${isPastSlot ? '' : 'cursor: pointer;'} background-color: #ffffff; border-bottom: 1px solid #f1f5f9; height: 42px;"></td>`;
                        }
                    }
                    rowsHtml += `</tr>`;
                });
                tbody.html(rowsHtml);
            }
        };

        // Incremental DOM Append (Right Swipe) -> zero scroll jump, zero full re-render
        function appendColumnsToDom(newDays) {
            const newSlots = computeUniqueTimeSlots(loadedDays);
            const slotsChanged = newSlots.length !== uniqueTimeSlots.length || newSlots.some((s, i) => s !== uniqueTimeSlots[i]);
            const $grid = $('#diary-grid-container');

            if (slotsChanged) {
                const prevLeft = $grid.scrollLeft();
                const prevTop  = $grid.scrollTop();
                window.renderCalendar();
                $grid.scrollLeft(prevLeft).scrollTop(prevTop);
                return;
            }

            const todayKey   = formatDateKey(new Date());
            const cutoffTime = new Date(Date.now() - (5 * 60 * 60 * 1000));
            const daySlotsCache = new Map();
            newDays.forEach((d) => daySlotsCache.set(d.dateKey, generateSlotsWithBreaks(d.dateKey, d.dayKey)));

            let headHtml = '';
            newDays.forEach((d) => { headHtml += buildHeaderCellHtml(d, todayKey); });
            $('#diary-thead tr').append(headHtml);

            const $rows = $('#appointment-tbody tr');
            uniqueTimeSlots.forEach((time, rowIndex) => {
                let cellsHtml = '';
                newDays.forEach((d) => {
                    cellsHtml += buildDayCellHtml(d, time, rowIndex, uniqueTimeSlots.length, daySlotsCache.get(d.dateKey), cutoffTime);
                });
                if (cellsHtml) {
                    $rows.eq(rowIndex).append(cellsHtml);
                }
            });

            updateVisibleDateRangeHeader();
        }

        // Incremental DOM Prepend (Left Swipe) -> scrollLeft auto-adjust taaki screen bilkul na hile
        function prependColumnsToDom(newDays) {
            const $grid       = $('#diary-grid-container');
            $grid.stop(true, false);
            const colWidth    = getColumnWidth();
            const addedPixels = newDays.length * colWidth;
            const prevLeft    = $grid.scrollLeft();
            const prevTop     = $grid.scrollTop();

            const newSlots     = computeUniqueTimeSlots(loadedDays);
            const slotsChanged = newSlots.length !== uniqueTimeSlots.length || newSlots.some((s, i) => s !== uniqueTimeSlots[i]);

            if (slotsChanged) {
                window.renderCalendar();
                $grid.scrollLeft(prevLeft + addedPixels).scrollTop(prevTop);
                updateVisibleDateRangeHeader();
                return;
            }

            const todayKey   = formatDateKey(new Date());
            const cutoffTime = new Date(Date.now() - (5 * 60 * 60 * 1000));
            const daySlotsCache = new Map();
            newDays.forEach((d) => daySlotsCache.set(d.dateKey, generateSlotsWithBreaks(d.dateKey, d.dayKey)));

            let headHtml = '';
            newDays.forEach((d) => { headHtml += buildHeaderCellHtml(d, todayKey); });
            $('#diary-thead tr th:first-child').after(headHtml);

            const $rows = $('#appointment-tbody tr');
            uniqueTimeSlots.forEach((time, rowIndex) => {
                let cellsHtml = '';
                newDays.forEach((d) => {
                    cellsHtml += buildDayCellHtml(d, time, rowIndex, uniqueTimeSlots.length, daySlotsCache.get(d.dateKey), cutoffTime);
                });
                if (cellsHtml) {
                    $rows.eq(rowIndex).find('td.time-cell').after(cellsHtml);
                }
            });

            // Viewport rock-solid rakhne ke liye exact prepended width add karein
            $grid.scrollLeft(prevLeft + addedPixels);
            updateVisibleDateRangeHeader();
        }

        // Right Infinite Scroll Loader (+14 days)
        function loadMoreRight() {
            if (isLoadingRight || isInitialLoad || currentView !== 'week' || !loadedDays.length) return;
            isLoadingRight = true;
            showChunkLoader('right', true);

            const lastLoadedDate = loadedDays[loadedDays.length - 1].dateObj;
            const chunkStart     = addDays(lastLoadedDate, 1);
            const chunkEnd       = addDays(chunkStart, APPEND_CHUNK_DAYS - 1);
            const newDays        = buildDayRange(chunkStart, APPEND_CHUNK_DAYS);
            const seq            = activeReqSeq;

            fetchCalendarChunk(chunkStart, chunkEnd)
                .done((response) => {
                    if (seq !== activeReqSeq || currentView !== 'week') return;
                    appointmentsData      = mergeById(appointmentsData, response.appointments || []);
                    unavailabilitiesData  = mergeById(unavailabilitiesData, response.unavailabilities || []);
                    blockedPeriodsData    = mergeById(blockedPeriodsData, response.blocked_periods || []);
                    workingPlanExceptions = mergeById(workingPlanExceptions, response.working_plan_exceptions || []);

                    loadedDays = loadedDays.concat(newDays);
                    appendColumnsToDom(newDays);
                })
                .always(() => {
                    isLoadingRight = false;
                    showChunkLoader('right', false);
                });
        }

        // Left Infinite Scroll Loader (-7 days)
        function loadMoreLeft() {
            if (isLoadingLeft || isInitialLoad || currentView !== 'week' || !loadedDays.length) return;
            isLoadingLeft = true;
            showChunkLoader('left', true);

            const firstLoadedDate = loadedDays[0].dateObj;
            const chunkEnd        = addDays(firstLoadedDate, -1);
            const chunkStart      = addDays(firstLoadedDate, -PREPEND_CHUNK_DAYS);
            const newDays         = buildDayRange(chunkStart, PREPEND_CHUNK_DAYS);
            const seq             = activeReqSeq;

            fetchCalendarChunk(chunkStart, chunkEnd)
                .done((response) => {
                    if (seq !== activeReqSeq || currentView !== 'week') return;
                    appointmentsData      = mergeById(appointmentsData, response.appointments || []);
                    unavailabilitiesData  = mergeById(unavailabilitiesData, response.unavailabilities || []);
                    blockedPeriodsData    = mergeById(blockedPeriodsData, response.blocked_periods || []);
                    workingPlanExceptions = mergeById(workingPlanExceptions, response.working_plan_exceptions || []);

                    loadedDays = newDays.concat(loadedDays);
                    prependColumnsToDom(newDays);
                })
                .always(() => {
                    isLoadingLeft = false;
                    showChunkLoader('left', false);
                });
        }

        // Initial / Reset / Refresh Loader
        window.refreshCalendar = function(preserveCurrentWindow = false) {
            const seq = ++activeReqSeq;
            isInitialLoad = true;
            isLoadingLeft = false;
            isLoadingRight = false;

            const $grid    = $('#diary-grid-container');
            const prevLeft = $grid.scrollLeft();
            const prevTop  = $grid.scrollTop();

            const festivalVersionBefore = festivalDataVersion;
            loadFestivalDates().done(() => {
                if (calendarDataLoaded && festivalDataVersion !== festivalVersionBefore) {
                    const curLeft = $grid.scrollLeft();
                    const curTop  = $grid.scrollTop();
                    window.renderCalendar();
                    $grid.scrollLeft(curLeft).scrollTop(curTop);
                }
            });

            let fetchStart, fetchEnd;

            if (currentView === 'day') {
                fetchStart = stripTime(selectedDate);
                fetchEnd   = stripTime(selectedDate);
            } else if (preserveCurrentWindow && loadedDays.length > 0) {
                fetchStart = loadedDays[0].dateObj;
                fetchEnd   = loadedDays[loadedDays.length - 1].dateObj;
            } else {
                // Fresh window: selectedDate - 3 days se selectedDate + 14 days (total 18 days)
                fetchStart = addDays(selectedDate, -INITIAL_PAST_DAYS);
                const totalInitial = INITIAL_PAST_DAYS + INITIAL_AHEAD_DAYS + 1;
                loadedDays = buildDayRange(fetchStart, totalInitial);
                fetchEnd   = loadedDays[loadedDays.length - 1].dateObj;
            }

            $('#appointment-tbody').css('opacity', '0.6');

            return fetchCalendarChunk(fetchStart, fetchEnd)
                .done((response) => {
                    if (seq !== activeReqSeq) return;
                    appointmentsData      = response.appointments || [];
                    unavailabilitiesData  = response.unavailabilities || [];
                    blockedPeriodsData    = response.blocked_periods || [];
                    workingPlanExceptions = response.working_plan_exceptions || [];
                    calendarDataLoaded    = true;

                    window.renderCalendar();

                    if (currentView === 'week') {
                        if (preserveCurrentWindow && prevLeft > 0) {
                            $grid.scrollLeft(prevLeft).scrollTop(prevTop);
                            updateVisibleDateRangeHeader();
                        } else {
                            // Selected date (Today) ko exact Time column ke right mein align karein
                            scrollToDateKey(formatDateKey(selectedDate), false);
                        }
                    }
                })
                .always(() => {
                    if (seq === activeReqSeq) {
                        isInitialLoad = false;
                        $('#appointment-tbody').css('opacity', '1');
                    }
                });
        };

        // Smooth 60fps Infinite Scroll Listener (Mobile Touch + Desktop Mouse/Scrollbar)
        $('#diary-grid-container').on('scroll', function() {
            if (currentView !== 'week' || isInitialLoad) return;

            if (scrollRafId) return;
            scrollRafId = window.requestAnimationFrame(() => {
                scrollRafId = null;
                const el = document.getElementById('diary-grid-container');
                if (!el) return;

                updateVisibleDateRangeHeader();

                const remainingRight = el.scrollWidth - (el.scrollLeft + el.clientWidth);
                if (remainingRight <= RIGHT_THRESHOLD_PX) {
                    loadMoreRight();
                }

                if (el.scrollLeft <= LEFT_THRESHOLD_PX) {
                    loadMoreLeft();
                }
            });
        });

        // Sidebar Prev / Next -> Smooth scroll (aur edge par pahunchte hi infinite loader auto-fetch karega)
        $('#scroll-left-btn').on('click', function() {
            if (currentView === 'day') {
                selectedDate = addDays(selectedDate, -1);
                window.refreshCalendar(false);
                return;
            }
            const $grid = $('#diary-grid-container');
            const stepPx = getColumnWidth() * 4;
            if ($grid.scrollLeft() <= LEFT_THRESHOLD_PX) {
                loadMoreLeft();
            }
            $grid.stop(true).animate({ scrollLeft: Math.max(0, $grid.scrollLeft() - stepPx) }, 240);
        });

        $('#scroll-right-btn').on('click', function() {
            if (currentView === 'day') {
                selectedDate = addDays(selectedDate, 1);
                window.refreshCalendar(false);
                return;
            }
            const $grid = $('#diary-grid-container');
            const stepPx = getColumnWidth() * 4;
            $grid.stop(true).animate({ scrollLeft: $grid.scrollLeft() + stepPx }, 240);
        });

        // Top Header < / > -> 7 din jump (agar date already loaded hai to instant smooth scroll, warna fresh load)
        function jumpToDate(targetDate) {
            selectedDate = stripTime(targetDate);
            if (currentView === 'day') {
                window.refreshCalendar(false);
                return;
            }
            const key = formatDateKey(selectedDate);
            const idx = loadedDays.findIndex((d) => d.dateKey === key);
            // Agar target date loaded window ke safe beech mein hai to bina reload ke smooth scroll
            if (idx >= 2 && idx <= loadedDays.length - 7) {
                scrollToDateKey(key, true);
                renderMiniCalendar();
            } else {
                window.refreshCalendar(false);
            }
        }

        $('#prev-btn').on('click', function() {
            jumpToDate(addDays(selectedDate, currentView === 'week' ? -7 : -1));
        });

        $('#next-btn').on('click', function() {
            jumpToDate(addDays(selectedDate, currentView === 'week' ? 7 : 1));
        });

        $('#today-btn').on('click', function() {
            jumpToDate(new Date());
        });

        $('#datepicker-trigger-btn').on('click', function() {
            const dateInput = $('#calendar-date-picker')[0];
            if (dateInput.showPicker) {
                dateInput.showPicker();
            } else {
                $('#calendar-date-picker').focus().click();
            }
        });

        $('#calendar-date-picker').on('change', function() {
            const val = $(this).val();
            if (val) {
                jumpToDate(new Date(val + 'T00:00:00'));
            }
        });

        $('#view-week').on('click', function() {
            $('.view-toggle-btn').removeClass('active');
            $(this).addClass('active');
            currentView = 'week';
            window.refreshCalendar(false);
        });

        $('#view-day').on('click', function() {
            $('.view-toggle-btn').removeClass('active');
            $(this).addClass('active');
            currentView = 'day';
            window.refreshCalendar(false);
        });

        $('#mini-prev-month').on('click', function() {
            selectedDate = new Date(selectedDate.getFullYear(), selectedDate.getMonth() - 1, 1);
            renderMiniCalendar();
        });

        $('#mini-next-month').on('click', function() {
            selectedDate = new Date(selectedDate.getFullYear(), selectedDate.getMonth() + 1, 1);
            renderMiniCalendar();
        });

        $(document).on('click', '.mini-cal-date:not(.other-month)', function() {
            const day = parseInt($(this).data('day'), 10);
            jumpToDate(new Date(selectedDate.getFullYear(), selectedDate.getMonth(), day));
        });

        function renderMiniCalendar() {
            const year  = selectedDate.getFullYear();
            const month = selectedDate.getMonth();
            $('#mini-cal-month-year').text(`${monthNames[month]} ${year}`);
            const grid = $('#mini-cal-days-grid').empty();

            ['S', 'M', 'T', 'W', 'T', 'F', 'S'].forEach(h => grid.append(`<div class="mini-cal-day-head">${h}</div>`));

            const firstDayIndex     = new Date(year, month, 1).getDay();
            const totalDays         = new Date(year, month + 1, 0).getDate();
            const prevMonthLastDate = new Date(year, month, 0).getDate();

            for (let x = firstDayIndex; x > 0; x--) {
                grid.append(`<div class="mini-cal-date other-month">${prevMonthLastDate - x + 1}</div>`);
            }
            for (let i = 1; i <= totalDays; i++) {
                const isSelected    = i === selectedDate.getDate() && month === selectedDate.getMonth() && year === selectedDate.getFullYear();
                const dateKey       = formatDateKey(new Date(year, month, i));
                const festivalName  = festivalNameForDate(dateKey);
                const festivalClass = festivalName ? 'festival-day' : '';
                const title         = festivalName ? ` title="${escapeHtml(festivalName)}"` : '';
                grid.append(`<div class="mini-cal-date ${isSelected ? 'active' : ''} ${festivalClass}" data-day="${i}"${title}>${i}</div>`);
            }
        }

        function showAppointmentDetails(appointment) {
            const customerName = appointment.customer.first_name === appointment.customer.last_name
                ? appointment.customer.first_name
                : [appointment.customer.first_name, appointment.customer.last_name].filter(Boolean).join(' - ') || '-';
            const customerInitials = ((appointment.customer.first_name?.[0] || '') + (appointment.customer.last_name?.[0] || '')).toUpperCase() || 'AP';

            const providerName    = [appointment.provider.first_name, appointment.provider.last_name].filter(Boolean).join(' ') || '-';
            const location        = appointment.location || '-';
            const status          = appointment.status || 'pending';
            const appointmentType = appointment.appointment_type || 'in_clinic';

            const startDate = new Date(appointment.start_datetime.replace(' ', 'T'));
            const endDate   = new Date(appointment.end_datetime.replace(' ', 'T'));
            const duration  = Math.round((endDate - startDate) / 60000);

            const today   = stripTime(new Date());
            const aptDate = stripTime(startDate);

            if (appointment.is_canceled === "1") {
                $('#modal-action-buttons').hide();
            } else if (String(appointment.check_type) === "0") {
                $('#modal-action-buttons').show();
                $('#appointmentActionsDropdown').prop('disabled', true).css('opacity', '0.5');
                $('.btn-reschedule-appointment').html('<i class="fa-solid fa-plus"></i> Re-book / New');
            } else if (aptDate < today) {
                $('#modal-action-buttons').hide();
            } else {
                $('#modal-action-buttons').show();
                $('#appointmentActionsDropdown').prop('disabled', false).css('opacity', '1');
                $('.btn-reschedule-appointment').html('<i class="fa-regular fa-calendar-days"></i> Reschedule/Edit');
            }

            if (appointment.check_type == null) {
                $(".checkout-status").prop('disabled', true).addClass('disabled');
            } else {
                $(".checkout-status").prop('disabled', false).removeClass('disabled');
            }

            if (appointment.check_type != null) {
                $(".checkin-status").addClass('disabled').css({ 'pointer-events': 'none', 'opacity': '0.5' });
            } else {
                $(".checkin-status").removeClass('disabled').css({ 'pointer-events': 'auto', 'opacity': '1' });
            }

            const formattedStartDate = startDate.toLocaleDateString('en-US', {
                weekday: 'short', year: 'numeric', month: 'short', day: 'numeric'
            });
            const formattedStartTime = startDate.toLocaleTimeString('en-US', {
                hour: '2-digit', minute: '2-digit', hour12: true
            });
            const formattedEndTime = endDate.toLocaleTimeString('en-US', {
                hour: '2-digit', minute: '2-digit', hour12: true
            });

            const bookedOn = new Date(appointment.create_datetime || new Date()).toLocaleString('en-US', {
                year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit', hour12: true
            });

            const $modal = $('#appointment-details-modal');

            $modal.find('.customer-avatar').text(customerInitials);
            let patientType = appointment.patient_type || 'Old';
            let badgeHtml = '';

            if (patientType !== '') {
                let badgeClass = patientType.toLowerCase();
                badgeHtml = `
                    <span class="chakra-badge-wrapper ${badgeClass}" style="margin-left: 0;">
                        <span class="chakra-badge-text ${badgeClass}">${patientType}</span>
                    </span>
                `;
            }
            $modal.find('.customer-name').text(customerName);
            $modal.find('.patient-badge-container').html(badgeHtml);
            $modal.find('#cancelid').val(appointment.id);
            $modal.find('#modal-start-datetime').val(appointment.start_datetime);
            $modal.find('#modal-end-datetime').val(appointment.end_datetime);

            const customerPhone = appointment.customer?.phone_number || '';
            let cleanPhone = String(customerPhone).replace(/\D/g, '');
            if (cleanPhone.length === 10) {
                cleanPhone = '91' + cleanPhone;
            }

            let whatsappMessage = '';
            if (appointmentType === 'video' || appointmentType === 'video_call') {
                whatsappMessage = `Your Appointment with Dr. Monashis Sahu (Endocrinologist) has been scheduled for :
                Date: ${formattedStartDate}
                Time: ${formattedStartTime}
                Location: Video Call`;
            } else {
                whatsappMessage = `Your Appointment with Dr. Monashis Sahu (Endocrinologist) has been scheduled for :
                Date: ${formattedStartDate}
                Time: ${formattedStartTime}
                Location: Dr. Sahu's Clinic, E 339, GK1, New Delhi
                Map location : https://maps.app.goo.gl/Z7oFhN7qNqTSPofV9`;
            }

            const $patientTypeSpan = $modal.find('.patient-type-toggle');
            if (patientType.toLowerCase() === 'old') {
                $patientTypeSpan.css({ 'background': '#f1f5f9', 'color': '#475569' })
                                .html('Old <i class="fa-solid fa-clock-rotate-left" style="font-size: 9px;"></i>');
            } else if (patientType.toLowerCase() === 'new') {
                $patientTypeSpan.css({ 'background': '#dbeafe', 'color': '#1e40af' })
                                .html('New <i class="fa-solid fa-star" style="font-size: 9px;"></i>');
            }

            $modal.find('.btn-send-whatsapp').attr('href', `https://wa.me/${cleanPhone}`);
            $modal.find('.appointment-status').text(status.charAt(0).toUpperCase() + status.slice(1));
            $modal.find('.appointment-date').text(formattedStartDate);
            $modal.find('.appointment-time').html(`${formattedStartTime} - ${formattedEndTime} <span style="color: #94a3b8;">(${duration} min)</span>`);
            $modal.find('.appointment-location').text(location);
            $modal.find('.booked-on').text(bookedOn);

            const bookedByName = appointment.creator_name ? appointment.creator_name : providerName;
            const bookedByRole = appointment.creator_role ? appointment.creator_role : 'Provider';
            $modal.find('.booked-by').html(`${bookedByName}<span style="font-size: 11px; color: #64748b;">(${bookedByRole})</span>`);

            let visibleMessage = `Your Appointment with Dr. Monashis Sahu (Endocrinologist) has been scheduled for :<br>
            <b>Date:</b> ${formattedStartDate}
            <b>Time:</b> ${formattedStartTime} <span style="color: #94a3b8;">...</span>`;

            $modal.find('.message-text').html(visibleMessage);
            $modal.find('#vital-bp').val(appointment.bp || '');
            $modal.find('#vital-weight').val(appointment.weight || '');

            $modal.find('.copy-msg-btn').off('click').on('click', function() {
                navigator.clipboard.writeText(whatsappMessage).then(() => {
                    showToast("WhatsApp message copied to clipboard!");
                }).catch(err => console.error('Failed to copy: ', err));
            });

            const callPhoneNum = appointment.customer?.phone_number || '9810826144';
            $modal.find('.btn-call-phone').attr('href', `tel:${callPhoneNum}`);

            const isWhatsappSent = Number(appointment.is_whatsapp_sent) === 1;
            const $whatsappStatusSpan = $modal.find('.whatsapp-sent-status');
            if (isWhatsappSent) {
                $whatsappStatusSpan.css({ 'background': '#dcfce7', 'color': '#15803d' })
                                   .html('Yes <i class="fa-solid fa-circle-check" style="font-size: 10px;"></i>');
            } else {
                $whatsappStatusSpan.css({ 'background': '#fee2e2', 'color': '#991b1b' })
                                   .html('No <i class="fa-solid fa-circle-xmark" style="font-size: 10px;"></i>');
            }

            let isConfirmed = false;
            if (appointment && appointment.status) {
                let currentStatus = appointment.status.toLowerCase();
                if (currentStatus === 'confirm' || currentStatus === 'confirmed') {
                    isConfirmed = true;
                }
            }

            const $confirmedSpan = $modal.find('.confirmed-patient');
            $confirmedSpan.attr('data-appointment-id', appointment.id);
            if (isConfirmed) {
                $confirmedSpan.css({ 'background': '#dcfce7', 'color': '#15803d' })
                              .html('Yes <i class="fa-solid fa-circle-check" style="font-size: 10px;"></i>');
            } else {
                $confirmedSpan.css({ 'background': '#fee2e2', 'color': '#991b1b' })
                              .html('No <i class="fa-solid fa-circle-xmark" style="font-size: 10px;"></i>');
            }

            const $inClinicOption = $modal.find('.appointment-type-inclinic');
            const $videoOption    = $modal.find('.appointment-type-video');

            if (appointmentType === 'video' || appointmentType === 'video_call') {
                $videoOption.css({ 'border': '1px solid #c084fc', 'background': '#faf5ff' });
                $videoOption.find('.type-subtext').text('Online video');
                $videoOption.find('.type-indicator').replaceWith('<i class="fa-solid fa-circle-check type-indicator" style="color: #7e22ce; font-size: 12px;"></i>');

                $inClinicOption.css({ 'border': '1px solid #e2e8f0', 'background': '#ffffff' });
                $inClinicOption.find('.type-indicator').replaceWith('<div style="width: 12px; height: 12px; border: 1.5px solid #cbd5e1; border-radius: 50%;" class="type-indicator"></div>');
            } else {
                $inClinicOption.css({ 'border': '1px solid #16a34a', 'background': '#f0fdf4' });
                $inClinicOption.find('.type-indicator').replaceWith('<i class="fa-solid fa-circle-check type-indicator" style="color: #16a34a; font-size: 12px;"></i>');

                $videoOption.css({ 'border': '1px solid #e2e8f0', 'background': '#ffffff' });
                $videoOption.find('.type-indicator').replaceWith('<div style="width: 12px; height: 12px; border: 1.5px solid #cbd5e1; border-radius: 50%;" class="type-indicator"></div>');
            }

            const modal = new bootstrap.Modal(document.getElementById('appointment-details-modal'));
            modal.show();
            $('.btn-reschedule-appointment').attr('data-appointment', JSON.stringify(appointment));
        }

        window.openNewAppointmentModal = function(startDateTime) {
            App.Components.AppointmentsModal.resetModal();
            $('#appointment-id').val('');

            const $appointmentsModal = $('#appointments-modal');
            const $startDateTime     = $appointmentsModal.find('#start-datetime');
            const $endDateTime       = $appointmentsModal.find('#end-datetime');
            const $selectService     = $appointmentsModal.find('#select-service');
            const $selectProvider    = $appointmentsModal.find('#select-provider');

            if ($selectService.find('option').length) {
                $selectService.val($selectService.find('option').first().val()).trigger('change');
            }
            if ($selectProvider.find('option').length) {
                $selectProvider.val($selectProvider.find('option').first().val()).trigger('change');
            }

            App.Utils.UI.setDateTimePickerValue($startDateTime, startDateTime);

            const serviceId   = $selectService.val();
            const service     = vars('available_services').find((s) => Number(s.id) === Number(serviceId));
            const duration    = service && Number.isFinite(Number(service.duration)) ? Number(service.duration) : 30;
            const endDateTime = new Date(startDateTime.getTime() + duration * 60000);
            App.Utils.UI.setDateTimePickerValue($endDateTime, endDateTime);

            $appointmentsModal.find('.modal-header h3').text(lang('new_appointment_title'));
            $appointmentsModal.modal('show');
        };

        window.openNewUnavailabilityModal = function(startDateTime) {
            App.Components.UnavailabilitiesModal.resetModal();
            const $unavailabilitiesModal = $('#unavailabilities-modal');
            const $startDateTime         = $unavailabilitiesModal.find('#unavailability-start');
            const $endDateTime           = $unavailabilitiesModal.find('#unavailability-end');

            App.Utils.UI.setDateTimePickerValue($startDateTime, startDateTime);
            App.Utils.UI.setDateTimePickerValue($endDateTime, new Date(startDateTime.getTime() + 15 * 60000));

            $unavailabilitiesModal.find('.modal-header h3').text(lang('new_unavailability_title'));
            $unavailabilitiesModal.modal('show');
        };

        let globalSelectedStartDateTime = null;

        function showAddNewEventDialog(startDateTime) {
            globalSelectedStartDateTime = startDateTime;

            $('#btn-event-unavailability').text(lang('unavailability') || 'Unavailability');
            $('#btn-event-appointment').text(lang('appointment') || 'Appointment');
            $('#addNewEventModal .modal-title').text(lang('add_new_event') || 'Add New Event');
            $('#addNewEventModal .modal-body').text(lang('what_kind_of_event') || 'What kind of event would you like to add?');

            $('#addNewEventModal').modal('show');
        }

        $(document).on('click', '#btn-event-unavailability', function() {
            $('#addNewEventModal').modal('hide');
            if (typeof openNewUnavailabilityModal === 'function' && globalSelectedStartDateTime) {
                openNewUnavailabilityModal(globalSelectedStartDateTime);
            }
        });

        $(document).on('click', '#btn-event-appointment', function() {
            $('#addNewEventModal').modal('hide');
            if (typeof openNewAppointmentModal === 'function' && globalSelectedStartDateTime) {
                openNewAppointmentModal(globalSelectedStartDateTime);
            }
        });

        function createCardHtml(data) {
            let bgClass     = 'apt-confirmed';
            let icon        = '';
            let customStyle = '';

            const isCanceled  = Number(data.is_canceled) === 1 || data.status?.toLowerCase() === 'canceled';
            const isConfirmed = ['confirm', 'confirmed'].includes(data.status?.toLowerCase());

            if (Number(data.is_whatsapp_sent) === 1) {
                if (!isConfirmed) {
                    icon = `<i class="fa-regular fa-clock" style="color: #eab308;" title="WhatsApp sent & Not yet responded"></i>`;
                } else {
                    icon = `<i class="fa-brands fa-whatsapp" style="color: #22c55e;" title="WhatsApp Sent & Confirmed"></i>`;
                }
            } else {
                icon = `<i class="fa-solid fa-circle-exclamation" style="color: #ef4444;" title="WhatsApp Not Sent"></i>`;
            }

            if (data.status === 'pending') {
                bgClass = 'apt-pending';
                icon = `<i class="fa-regular fa-clock" style="color: #eab308;"></i>`;
            } else if (data.status === 'not-sent') {
                bgClass = 'apt-not-sent';
                icon = `<i class="fa-solid fa-circle-exclamation" style="color: #ef4444;"></i>`;
            }

            const aptType = data.appointment_type || 'in-clinic';
            let typeIcon = '';
            if (aptType === 'video' || aptType === 'video_call') {
                typeIcon = `<i class="fa-solid fa-video" style="color: #9333ea; font-size: 11px;" title="Video Call"></i>`;
            } else {
                typeIcon = `<i class="fa-regular fa-calendar-check" style="color: #16a34a; font-size: 11px;" title="In Clinic"></i>`;
            }

            const isStatusBookedOrConfirmed = ['booked', 'confirm', 'confirmed'].includes(data.status?.toLowerCase());
            const isVideoAppointment        = aptType === 'video' || aptType === 'video_call' || String(data.check_type).toLowerCase() === 'video';

            if (isStatusBookedOrConfirmed) {
                customStyle = 'background-color: #E3F4EE;';
            }

            if (isVideoAppointment) {
                customStyle = 'background-color: #F8EEF5;';
            }

            const isSelfBooked = data.created_by && Number(data.created_by) === Number(data.id_users_customer);
            if (isSelfBooked && !isCanceled) {
                customStyle = 'background-color: #ecfdf5; border-left: 3px solid #f43f5e;';
            }

            let patientType = data.patient_type || 'Old';
            if (!isCanceled && patientType !== '' && patientType.toLowerCase() === 'new') {
                customStyle = 'background-color: #fff7ed; border-left: 3px solid #f97316;';
            }

            let rightIcons = '';
            if (data.check_type !== null && data.check_type !== undefined && data.check_type !== "") {
                if (Number(data.check_type) === 1) {
                    rightIcons += `<i class="fa-solid fa-circle-right" style="color: #16a34a; font-size: 11px;" title="Checked In"></i> `;
                } else if (Number(data.check_type) === 0) {
                    rightIcons += `<i class="fa-solid fa-circle-right" style="color: #ef4444; font-size: 11px;" title="Checked Out"></i> `;
                }
            }

            rightIcons += typeIcon;

            if (data.meeting_link && aptType !== 'video' && aptType !== 'video_call') {
                rightIcons += `<i class="fa-solid fa-video" style="color: #6366f1; font-size: 11px;" title="Meeting Link"></i>`;
            }

            if (data.blocked) {
                rightIcons += `<i class="fa-solid fa-circle-minus" style="color: #ef4444; font-size: 11px;"></i>`;
            }

            if (data.start_datetime && !isCanceled) {
                const appointmentDate = stripTime(new Date(data.start_datetime.replace(' ', 'T')));
                const bookedDate      = stripTime(data.create_datetime ? new Date(data.create_datetime.replace(' ', 'T')) : new Date());
                const diffDays        = Math.round((appointmentDate.getTime() - bookedDate.getTime()) / (1000 * 60 * 60 * 24));

                if (diffDays >= 14 || data.star) {
                    rightIcons += ` <i class="fa-solid fa-star" style="color: #f59e0b; font-size: 11px;" title="Advance booking >= 2 weeks"></i>`;
                }
            }

            let displayName = escapeHtml(data.customer?.first_name || lang('appointment'));

            if (isCanceled) {
                customStyle = 'background-color: #fca5a5; opacity: 0.9; color: #ffffff !important;';
                icon        = `<i class="fa-solid fa-ban" style="color: #ffffff;" title="Canceled"></i>`;
                rightIcons  = '';
                displayName = 'Cancelled';
            }

            return `<div class="apt-card ${bgClass}" data-appointment-id="${data.id}" style="${customStyle}" draggable="true" title="Drag to Reschedule">
                        <div class="apt-left-info">
                            ${icon}
                            <div class="apt-name">${displayName}</div>
                        </div>
                        <div class="apt-right-icons">${rightIcons}</div>
                    </div>`;
        }

        // Drag & Drop Reschedule
        $(document).on('dragstart', '.apt-card', function(e) {
            let aptId = $(this).attr('data-appointment-id');
            e.originalEvent.dataTransfer.effectAllowed = 'move';
            e.originalEvent.dataTransfer.setData('text/plain', aptId);
            setTimeout(() => { $(this).css('opacity', '0.4'); }, 0);
        });

        $(document).on('dragend', '.apt-card', function() {
            $(this).css('opacity', '1');
        });

        $(document).on('dragover', '.slot-cell', function(e) {
            e.preventDefault();
            e.originalEvent.dataTransfer.dropEffect = 'move';
            $(this).css('background-color', '#e2e8f0');
        });

        $(document).on('dragleave', '.slot-cell', function() {
            $(this).css('background-color', '');
        });

        $(document).on('drop', '.slot-cell', function(e) {
            e.preventDefault();
            e.stopPropagation();
            $(this).css('background-color', '');

            let aptId      = e.originalEvent.dataTransfer.getData('text/plain');
            let newDate    = $(this).attr('data-date');
            let newTimeStr = $(this).attr('data-slot');

            if (!aptId || !newDate || !newTimeStr) return;

            if ($(this).find('.apt-card').length > 0 || $(this).hasClass('blocked-slot') || $(this).hasClass('break-slot')) {
                showToast("Cannot drop here. Slot is unavailable or occupied!");
                return;
            }

            if (confirm(`Are you sure you want to reschedule this appointment to ${newDate} at ${newTimeStr}?`)) {
                processDragDropReschedule(aptId, newDate, newTimeStr);
            }
        });

        function processDragDropReschedule(appointmentId, newDate, newTimeStr) {
            let appointment = getAppointmentById(appointmentId);
            if (!appointment) return;

            let isWhatsappSent  = Number(appointment.is_whatsapp_sent) === 1;
            let currentStatus   = appointment.status ? appointment.status.toLowerCase() : '';
            let isConfirmed     = ['confirm', 'confirmed'].includes(currentStatus);
            let formatted24Time = formatTimeSlotTo24(newTimeStr);

            let oldStart   = new Date(appointment.start_datetime.replace(' ', 'T'));
            let oldEnd     = new Date(appointment.end_datetime.replace(' ', 'T'));
            let durationMs = oldEnd.getTime() - oldStart.getTime();
            if (isNaN(durationMs) || durationMs <= 0) durationMs = 15 * 60000;

            let [y, m, d]   = newDate.split('-');
            let [h, min]    = formatted24Time.split(':');
            let newStartObj = new Date(y, m - 1, d, h, min, 0);
            let newEndObj   = new Date(newStartObj.getTime() + durationMs);

            let pad = (n) => String(n).padStart(2, '0');
            let newStartDatetime = `${newStartObj.getFullYear()}-${pad(newStartObj.getMonth() + 1)}-${pad(newStartObj.getDate())} ${pad(newStartObj.getHours())}:${pad(newStartObj.getMinutes())}:00`;
            let newEndDatetime   = `${newEndObj.getFullYear()}-${pad(newEndObj.getMonth() + 1)}-${pad(newEndObj.getDate())} ${pad(newEndObj.getHours())}:${pad(newEndObj.getMinutes())}:00`;

            let postData = {
                appointment_id: appointmentId,
                start_datetime: newStartDatetime,
                end_datetime: newEndDatetime,
                csrf_token: vars('csrf_token')
            };

            if (isWhatsappSent) postData.is_whatsapp_sent = 0;
            if (isConfirmed) postData.status = 'booked';

            $.ajax({
                url: "<?= site_url('calendar/reschedule_appointment_drag_drop') ?>",
                type: "POST",
                dataType: "json",
                data: postData,
                success: function(response) {
                    if (response.success) {
                        showToast("Appointment Rescheduled Successfully!");
                        window.refreshCalendar(true);
                    } else {
                        alert(response.message || "Failed to reschedule.");
                    }
                },
                error: function() {
                    alert("Server connection error.");
                }
            });
        }

        // Card & Empty Slot Clicks
        $(document).on('click', '.apt-card', function(event) {
            event.stopPropagation();
            const appointmentId = $(this).data('appointment-id');
            const appointment   = getAppointmentById(appointmentId);
            if (appointment) {
                showAppointmentDetails(appointment);
            }
        });

        $(document).on('click', '.slot-cell', function() {
            if ($(this).hasClass('past-slot') || $(this).data('appointment-id')) {
                return;
            }

            const date = $(this).data('date');
            const time = $(this).data('slot');
            if (!date || !time) return;

            const [year, month, day]  = date.split('-').map(Number);
            const [timeStr, period]   = time.split(' ');
            const [hourStr, minStr]   = timeStr.split(':');
            let hour                  = Number(hourStr);
            const minutes             = Number(minStr);

            if (period === 'PM' && hour !== 12) hour += 12;
            if (period === 'AM' && hour === 12) hour = 0;

            showAddNewEventDialog(new Date(year, month - 1, day, hour, minutes));
        });

        $('#new-appointment-btn').on('click', function(e) {
            e.preventDefault();
            showAddNewEventDialog(new Date());
        });

        // Initial Load
        window.refreshCalendar(false);
    });
</script>
<?php end_section('scripts'); ?>
