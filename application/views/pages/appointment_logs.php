<?php extend('layouts/backend_layout'); ?>

<?php section('content'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', sans-serif;
        background-color: #f8fafc;
    }
    .filter-card,
    .logs-card {
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
        background: #ffffff;
        padding: 14px 16px !important;
    }
    .filter-label {
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .quick-date-btn {
        font-size: 11px;
        padding: 3px 10px;
        border-radius: 6px;
    }
    .quick-date-btn.active {
        background-color: #5A3FEE;
        border-color: #5A3FEE;
        color: #ffffff;
    }

    /* 10 rows tak no scroll, usse zyada hone par vertical scroll */
    .table-scroll-box {
        max-height: 365px;
        overflow-y: auto;
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }
    #activityLogsTable {
        width: 100%;
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }
    #activityLogsTable thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background-color: #f1f5f9 !important;
        color: #475569 !important;
        font-weight: 700;
        font-size: 10px !important;
        text-transform: uppercase;
        border-bottom: 1px solid #e2e8f0;
        padding: 7px 10px !important;
        white-space: nowrap;
        height: 34px;
    }
    #activityLogsTable tbody td {
        vertical-align: middle;
        padding: 4px 10px !important;
        height: 32px;
        font-size: 11.5px !important;
        color: #1e293b;
        border-bottom: 1px solid #f1f5f9;
        white-space: nowrap;
        background-color: #ffffff;
    }
    #activityLogsTable tbody tr:hover td {
        background-color: #f8fafc;
    }

    /* Horizontal scroll par S.No column fixed rahega */
    #activityLogsTable th:first-child,
    #activityLogsTable td:first-child {
        position: sticky;
        left: 0;
        min-width: 55px;
        width: 55px;
    }
    #activityLogsTable thead th:first-child {
        z-index: 4;
        background-color: #f1f5f9 !important;
        box-shadow: 2px 0 4px -2px rgba(15, 23, 42, 0.14);
    }
    #activityLogsTable tbody td:first-child {
        z-index: 1;
        background-color: #ffffff !important;
        box-shadow: 2px 0 4px -2px rgba(15, 23, 42, 0.08);
    }
    #activityLogsTable tbody tr:hover td:first-child {
        background-color: #f8fafc !important;
    }

    /* Sorting icons */
    .sortable-th { cursor: pointer; user-select: none; }
    .sortable-th:hover { color: #1e293b !important; }
    .sort-icon { margin-left: 4px; font-size: 10px; color: #94a3b8; }
    .sort-icon.active { color: #5A3FEE; }

    .badge-action { font-weight: 600; padding: 2px 7px !important; border-radius: 5px; font-size: 10px !important; }
    .pagination .page-item.active .page-link { background-color: #5A3FEE !important; border-color: #5A3FEE !important; color: #fff !important; }
    .pagination .page-link { border-radius: 6px; color: #334155; font-size: 11.5px; margin: 0 2px; }
    .table-loading { opacity: 0.55; pointer-events: none; }
</style>

<?php
$staff_list = vars('staff_list') ?? [];
$logs       = vars('logs') ?? [];
$p          = vars('pagination');

$render_th = function (string $key, string $label, string $extra = '') use ($p): string {
    $is_active = ($p['sort_by'] === $key);
    $icon = $is_active ? ($p['sort_dir'] === 'ASC' ? 'fa-sort-up' : 'fa-sort-down') : 'fa-sort';
    return '<th class="sortable-th ' . $extra . '" data-sort="' . $key . '">'
        . $label . ' <i class="fa-solid ' . $icon . ' sort-icon ' . ($is_active ? 'active' : '') . '"></i>'
        . '</th>';
};
?>

<div class="container py-4" style="max-width: 1180px;">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="fw-bold text-dark mb-0" style="font-size: 19px;">
                <i class="fa-solid fa-clock-rotate-left me-2 text-primary"></i> Appointment Activity Logs
            </h3>
            <p class="text-muted small mb-0">Track all actions, cancellations, rescheduling, and status changes.</p>
        </div>
        <a href="<?= site_url('calendar') ?>" class="btn btn-sm btn-light border fw-semibold px-3">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Calendar
        </a>
    </div>

    <!-- Top Filter Section -->
    <div class="card filter-card mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-4 col-sm-6">
                <label for="staffFilter" class="filter-label">Staff Name</label>
                <select id="staffFilter" class="form-select form-select-sm">
                    <option value="">All Staff</option>
                    <?php foreach ($staff_list as $staff_name): ?>
                        <option value="<?= html_escape($staff_name) ?>"><?= html_escape($staff_name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 col-sm-6">
                <label for="fromDate" class="filter-label">From Date</label>
                <input type="date" id="fromDate" class="form-control form-control-sm">
            </div>
            <div class="col-md-3 col-sm-6">
                <label for="toDate" class="filter-label">To Date</label>
                <input type="date" id="toDate" class="form-control form-control-sm">
            </div>
            <div class="col-md-2 col-sm-6 d-flex gap-2">
                <button type="button" id="applyFilterBtn" class="btn btn-sm btn-primary w-100">
                    <i class="fa-solid fa-magnifying-glass me-1"></i> Search
                </button>
                <button type="button" id="resetBtn" class="btn btn-sm btn-outline-secondary" title="Reset">
                    <i class="fa-solid fa-rotate-left"></i>
                </button>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2 mt-2 pt-2 border-top">
            <span class="text-muted" style="font-size: 11px; font-weight: 600;">Quick Date:</span>
            <button type="button" class="btn btn-outline-secondary quick-date-btn" data-days="0">Today</button>
            <button type="button" class="btn btn-outline-secondary quick-date-btn" data-days="6">Last 7 Days</button>
            <button type="button" class="btn btn-outline-secondary quick-date-btn" data-days="29">Last 30 Days</button>
            <button type="button" class="btn btn-outline-secondary quick-date-btn" data-days="all">All Time</button>
        </div>
    </div>

    <!-- Logs Table Card -->
    <div class="card logs-card">
        <!-- Toolbar: Left = Show Entries, Right = Search -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div class="d-flex align-items-center gap-2">
                <label for="perPageSelect" class="text-muted mb-0" style="font-size: 12px;">Show</label>
                <select id="perPageSelect" class="form-select form-select-sm" style="width: 70px;">
                    <option value="10" selected>10</option>
                    <option value="15">15</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                </select>
                <span class="text-muted" style="font-size: 12px;">entries</span>
            </div>

            <div class="d-flex align-items-center gap-2">
                <div class="input-group input-group-sm" style="width: 240px;">
                    <input type="text" id="searchInput" class="form-control" placeholder="Search customer, phone, details...">
                    <button type="button" id="tableSearchBtn" class="btn btn-outline-primary">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>
                <button type="button" id="refreshBtn" class="btn btn-sm btn-light border" title="Refresh">
                    <i class="fa-solid fa-arrows-rotate"></i>
                </button>
            </div>
        </div>

        <!-- AJAX Replaceable Container (Table + Pagination) -->
        <div id="logsContainer">
            <div class="table-scroll-box">
                <table id="activityLogsTable" class="table table-hover w-100">
                    <thead>
                        <tr>
                            <th class="ps-3">S.No</th>
                            <?= $render_th('user_name', 'Staff Name'); ?>
                            <?= $render_th('customer_name', 'Customer Name'); ?>
                            <?= $render_th('customer_phone', 'Customer Phone'); ?>
                            <?= $render_th('action', 'Action Performed'); ?>
                            <?= $render_th('details', 'Details'); ?>
                            <?= $render_th('created_at', 'Created At', 'pe-3'); ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($logs)): ?>
                            <?php $counter = $p['offset']; ?>
                            <?php foreach ($logs as $log): ?>
                                <?php
                                    $action = (string) ($log['action'] ?? '');
                                    $badgeColor = 'bg-dark text-white';
                                    if (stripos($action, 'Canceled') !== false || stripos($action, 'Deleted') !== false) {
                                        $badgeColor = 'bg-danger text-white';
                                    } elseif (stripos($action, 'Rescheduled') !== false) {
                                        $badgeColor = 'bg-warning text-dark';
                                    } elseif (stripos($action, 'Checked In') !== false || stripos($action, 'Sent') !== false || stripos($action, 'Confirmed') !== false) {
                                        $badgeColor = 'bg-success text-white';
                                    } elseif (stripos($action, 'Created') !== false) {
                                        $badgeColor = 'bg-primary text-white';
                                    }
                                    $ts = !empty($log['created_at']) ? strtotime($log['created_at']) : false;
                                ?>
                                <tr>
                                    <td class="ps-3 fw-bold text-muted"><?= ++$counter; ?></td>
                                    <td class="fw-semibold text-dark"><?= html_escape($log['user_name'] ?? ''); ?></td>
                                    <td class="fw-semibold text-primary"><?= html_escape($log['customer_name'] ?? 'N/A'); ?></td>
                                    <td class="text-primary"><?= html_escape($log['customer_phone'] ?? 'N/A'); ?></td>
                                    <td><span class="badge badge-action <?= $badgeColor; ?>"><?= html_escape($action); ?></span></td>
                                    <td>
                                        <?php if (!empty($log['details'])): ?>
                                            <span class="text-dark bg-light border px-2 rounded" style="font-size: 11px;"><?= html_escape($log['details']); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="pe-3 text-muted"><?= $ts ? date('d M Y, h:i A', $ts) : '-'; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No activity logs found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Showing Info + Pagination -->
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center mt-3 gap-2">
                <div class="text-muted" style="font-size: 11.5px;">
                    Showing <strong><?= $p['from']; ?></strong> to <strong><?= $p['to']; ?></strong> of <strong><?= $p['total_rows']; ?></strong> activity logs
                </div>

                <?php if ($p['total_pages'] > 1): ?>
                    <?php
                        $start = max(1, $p['current_page'] - 2);
                        $end   = min($p['total_pages'], $p['current_page'] + 2);
                    ?>
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item <?= $p['current_page'] <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link" href="#" data-page="<?= max(1, $p['current_page'] - 1) ?>">Previous</a>
                        </li>

                        <?php if ($start > 1): ?>
                            <li class="page-item"><a class="page-link" href="#" data-page="1">1</a></li>
                            <?php if ($start > 2): ?>
                                <li class="page-item disabled"><span class="page-link">...</span></li>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php for ($i = $start; $i <= $end; $i++): ?>
                            <li class="page-item <?= $i === $p['current_page'] ? 'active' : '' ?>">
                                <a class="page-link" href="#" data-page="<?= $i ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($end < $p['total_pages']): ?>
                            <?php if ($end < $p['total_pages'] - 1): ?>
                                <li class="page-item disabled"><span class="page-link">...</span></li>
                            <?php endif; ?>
                            <li class="page-item"><a class="page-link" href="#" data-page="<?= $p['total_pages'] ?>"><?= $p['total_pages'] ?></a></li>
                        <?php endif; ?>

                        <li class="page-item <?= $p['current_page'] >= $p['total_pages'] ? 'disabled' : '' ?>">
                            <a class="page-link" href="#" data-page="<?= min($p['total_pages'], $p['current_page'] + 1) ?>">Next</a>
                        </li>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php end_section('content'); ?>

<?php section('scripts'); ?>
<script>
$(function () {
    let currentPage = 1;
    let sortBy = 'created_at';
    let sortDir = 'DESC';

    function loadLogs(page = 1) {
        currentPage = page;
        const query = $.param({
            page: page,
            per_page: $('#perPageSelect').val(),
            search: $.trim($('#searchInput').val()),
            staff: $('#staffFilter').val(),
            from_date: $('#fromDate').val(),
            to_date: $('#toDate').val(),
            sort_by: sortBy,
            sort_dir: sortDir
        });

        $('#logsContainer').addClass('table-loading').load(
            window.location.pathname + '?' + query + ' #logsContainer > *',
            function () {
                $(this).removeClass('table-loading');
            }
        );
    }

    // Pagination click
    $(document).on('click', '#logsContainer .page-link', function (e) {
        e.preventDefault();
        if ($(this).closest('.page-item').hasClass('disabled active')) return;
        loadLogs($(this).data('page'));
    });

    // Column sorting click
    $(document).on('click', '#logsContainer .sortable-th', function () {
        const col = $(this).data('sort');
        if (sortBy === col) {
            sortDir = (sortDir === 'ASC') ? 'DESC' : 'ASC';
        } else {
            sortBy = col;
            sortDir = 'ASC';
        }
        loadLogs(1);
    });

    // Show entries, Search, Refresh
    $('#perPageSelect').on('change', () => loadLogs(1));
    $('#applyFilterBtn, #tableSearchBtn').on('click', () => loadLogs(1));
    $('#refreshBtn').on('click', () => loadLogs(currentPage));
    $('#searchInput').on('keypress', e => { if (e.which === 13) loadLogs(1); });

    // Quick Date presets (sirf input fill karega, Search button par hit hoga)
    $('.quick-date-btn').on('click', function () {
        $('.quick-date-btn').removeClass('active');
        $(this).addClass('active');
        const days = $(this).data('days');

        if (days === 'all') {
            $('#fromDate, #toDate').val('');
            return;
        }
        const today = new Date(), past = new Date();
        past.setDate(today.getDate() - Number(days));
        $('#fromDate').val(past.toISOString().slice(0, 10));
        $('#toDate').val(today.toISOString().slice(0, 10));
    });

    $('#fromDate, #toDate').on('change', () => $('.quick-date-btn').removeClass('active'));

    // Reset
    $('#resetBtn').on('click', function () {
        $('#staffFilter, #fromDate, #toDate, #searchInput').val('');
        $('.quick-date-btn').removeClass('active');
        sortBy = 'created_at';
        sortDir = 'DESC';
        loadLogs(1);
    });
});
</script>
<?php end_section('scripts'); ?>
