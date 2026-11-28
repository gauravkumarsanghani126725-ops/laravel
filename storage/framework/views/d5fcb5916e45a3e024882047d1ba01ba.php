<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Warehouse Inventory Management System'); ?></title>

    <!-- Google Fonts (Clean, Modern Typography) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- SweetAlert2 for Clean Alerts & Confirmations -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <!-- Apply saved Light/Dark theme early to prevent screen flash -->
    <script>
        (function() {
            const savedTheme = localStorage.getItem('warehouse_theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>

    <style>
        /* =========================================================
           1. THEME VARIABLES (Easy to Customize Colors Here!)
           ========================================================= */
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --primary-light: #eef2ff;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;

            /* Light Theme Surface Colors */
            --bg-page: #f1f5f9;
            --surface: #ffffff;
            --surface-soft: #f8fafc;
            --border-color: #e2e8f0;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --sidebar-width: 265px;
        }

        /* Dark Theme Color Overrides */
        [data-theme="dark"] {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: rgba(99, 102, 241, 0.18);

            --bg-page: #0b1120;
            --surface: #131c31;
            --surface-soft: #1a253d;
            --border-color: #25334d;
            --text-main: #f1f5f9;
            --text-muted: #94a3b8;
        }

        /* =========================================================
           2. BASE & LAYOUT STRUCTURE (Sidebar + Main Area)
           ========================================================= */
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-page);
            color: var(--text-main);
            min-height: 100vh;
            transition: background-color 0.25s ease, color 0.25s ease;
            -webkit-font-smoothing: antialiased;
        }

        .mono-font {
            font-family: 'JetBrains Mono', monospace;
        }

        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        /* =========================================================
           3. SIDEBAR MENU DESIGN
           ========================================================= */
        .app-sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #0f172a 0%, #1e1b4b 100%);
            color: #cbd5e1;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1045;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-header {
            padding: 1.25rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }

        .sidebar-logo-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.4);
        }

        .sidebar-menu {
            flex: 1;
            overflow-y: auto;
            padding: 1rem 0.9rem;
        }

        .sidebar-menu::-webkit-scrollbar {
            width: 5px;
        }
        .sidebar-menu::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 10px;
        }

        .sidebar-section-label {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            padding: 0.4rem 0.75rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.62rem 0.85rem;
            margin-bottom: 0.2rem;
            border-radius: 10px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .sidebar-link i {
            font-size: 1.05rem;
            width: 20px;
            text-align: center;
        }

        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            transform: translateX(4px);
        }

        .sidebar-link.active {
            background: linear-gradient(90deg, rgba(99, 102, 241, 0.28), rgba(99, 102, 241, 0.1));
            color: #ffffff;
            font-weight: 600;
            border-left: 3px solid #818cf8;
        }

        .sidebar-link-sm {
            padding: 0.45rem 0.85rem;
            font-size: 0.84rem;
        }

        .sidebar-badge {
            margin-left: auto;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 0.15rem 0.5rem;
            border-radius: 9999px;
        }

        .badge-neutral { background: rgba(255, 255, 255, 0.12); color: #e2e8f0; }
        .badge-warn { background: #f59e0b; color: #1e293b; }
        .badge-err { background: #ef4444; color: #ffffff; }

        .sidebar-footer {
            padding: 0.9rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .theme-switch-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.6rem 0.9rem;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .theme-switch-btn:hover {
            background: rgba(255, 255, 255, 0.12);
        }

        .theme-pill-indicator {
            font-size: 0.72rem;
            padding: 0.15rem 0.5rem;
            border-radius: 9999px;
            background: rgba(99, 102, 241, 0.35);
            color: #c7d2fe;
        }

        /* Main Workspace Area beside Sidebar */
        .app-main {
            flex: 1;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border-color);
            padding: 0.85rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(2px);
            z-index: 1040;
        }

        /* Mobile & Tablet Responsive Sidebar Drawer */
        @media (max-width: 991.98px) {
            .app-sidebar {
                transform: translateX(-100%);
            }
            .app-sidebar.open {
                transform: translateX(0);
            }
            .sidebar-backdrop.show {
                display: block;
            }
            .app-main {
                margin-left: 0;
            }
        }

        /* =========================================================
           4. CARDS, TABLES, INPUTS & ANIMATIONS
           ========================================================= */
        .metric-card {
            background: var(--surface);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            padding: 1.25rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 2px 10px -2px rgba(15, 23, 42, 0.05);
            height: 100%;
        }

        .metric-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -6px rgba(15, 23, 42, 0.12);
        }

        .metric-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
        }

        .metric-card.card-primary::before { background: linear-gradient(90deg, #4f46e5, #818cf8); }
        .metric-card.card-success::before { background: linear-gradient(90deg, #10b981, #34d399); }
        .metric-card.card-warning::before { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
        .metric-card.card-danger::before { background: linear-gradient(90deg, #ef4444, #f87171); }
        .metric-card.card-secondary::before { background: linear-gradient(90deg, #0ea5e9, #38bdf8); }

        .metric-icon-wrap {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
            transition: transform 0.3s ease;
        }

        .metric-card:hover .metric-icon-wrap {
            transform: scale(1.1) rotate(4deg);
        }

        .metric-icon-primary { background: rgba(79, 70, 229, 0.12); color: #6366f1; }
        .metric-icon-success { background: rgba(16, 185, 129, 0.12); color: #10b981; }
        .metric-icon-warning { background: rgba(245, 158, 11, 0.14); color: #f59e0b; }
        .metric-icon-danger { background: rgba(239, 68, 68, 0.14); color: #ef4444; }
        .metric-icon-secondary { background: rgba(14, 165, 233, 0.12); color: #0ea5e9; }

        .glass-card {
            background: var(--surface);
            border-radius: 16px;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 16px -2px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        .glass-card-header {
            padding: 1.15rem 1.4rem;
            background: var(--surface);
            border-bottom: 1px solid var(--border-color);
        }

        /* Form Elements (Works cleanly in both Light and Dark Mode) */
        .form-control, .form-select, .modal-content {
            background-color: var(--surface);
            color: var(--text-main);
            border: 1.5px solid var(--border-color);
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .form-control, .form-select {
            padding: 0.62rem 0.9rem;
            font-size: 0.92rem;
        }

        .form-control::placeholder {
            color: var(--text-muted);
        }

        .form-control:focus, .form-select:focus {
            background-color: var(--surface);
            color: var(--text-main);
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
        }

        .input-icon-group {
            position: relative;
        }

        .input-icon-group i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            pointer-events: none;
        }

        .input-icon-group .form-control {
            padding-left: 2.65rem;
        }

        /* Buttons */
        .btn {
            border-radius: 10px;
            font-weight: 600;
            padding: 0.58rem 1.15rem;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
        }

        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-ghost {
            background: transparent;
            color: var(--text-muted);
            border: 1.5px solid var(--border-color);
        }

        .btn-ghost:hover {
            background: var(--surface-soft);
            color: var(--text-main);
        }

        /* Data Table */
        .table-custom {
            margin-bottom: 0;
            vertical-align: middle;
            color: var(--text-main);
        }

        .table-custom thead th {
            background-color: var(--surface-soft);
            color: var(--text-muted);
            font-size: 0.76rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 0.95rem 1.2rem;
            border-bottom: 1.5px solid var(--border-color);
            white-space: nowrap;
        }

        .table-custom tbody td {
            background-color: transparent;
            color: var(--text-main);
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 1.2rem;
            font-size: 0.92rem;
        }

        .table-custom tbody tr {
            transition: background-color 0.2s ease;
        }

        .table-custom tbody tr:hover {
            background-color: var(--surface-soft);
        }

        /* Highlight rows gently in both Light and Dark modes */
        .row-low-stock { background-color: rgba(245, 158, 11, 0.08) !important; }
        .row-out-stock { background-color: rgba(239, 68, 68, 0.08) !important; }

        /* Badges & Pills */
        .badge-status {
            font-size: 0.76rem;
            font-weight: 700;
            padding: 0.32rem 0.72rem;
            border-radius: 9999px;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }

        .badge-in-stock { background-color: rgba(16, 185, 129, 0.14); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.3); }
        .badge-low-stock { background-color: rgba(245, 158, 11, 0.14); color: #f59e0b; border: 1px solid rgba(245, 158, 11, 0.35); animation: pulse-warning 2s infinite; }
        .badge-out-stock { background-color: rgba(239, 68, 68, 0.14); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.35); animation: pulse-danger 1.8s infinite; }

        .category-pill {
            background: var(--surface-soft);
            color: var(--text-main);
            padding: 0.25rem 0.65rem;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            border: 1px solid var(--border-color);
        }

        .sku-badge {
            font-family: 'JetBrains Mono', monospace;
            background: var(--surface-soft);
            color: var(--text-muted);
            border: 1px dashed var(--border-color);
            padding: 0.18rem 0.48rem;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* Quick + / - Stock Controls */
        .stock-control {
            display: inline-flex;
            align-items: center;
            background: var(--surface-soft);
            border-radius: 8px;
            padding: 2px;
            border: 1px solid var(--border-color);
        }

        .stock-btn {
            width: 28px;
            height: 28px;
            border-radius: 6px;
            border: none;
            background: var(--surface);
            color: var(--text-main);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .stock-btn:hover {
            background: var(--primary);
            color: #ffffff;
            transform: scale(1.08);
        }

        .stock-qty-display {
            min-width: 36px;
            text-align: center;
            font-weight: 700;
            font-size: 0.9rem;
            padding: 0 0.3rem;
        }

        .btn-icon-action {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border-color);
            background: var(--surface);
            color: var(--text-muted);
            transition: all 0.2s ease;
        }

        .btn-icon-action:hover {
            color: var(--primary);
            border-color: var(--primary);
            background: var(--primary-light);
            transform: translateY(-2px);
        }

        .btn-icon-action.btn-delete:hover {
            color: var(--danger);
            border-color: var(--danger);
            background: rgba(239, 68, 68, 0.12);
        }

        .filter-pill {
            padding: 0.4rem 0.95rem;
            border-radius: 9999px;
            font-size: 0.84rem;
            font-weight: 600;
            border: 1.5px solid var(--border-color);
            background: var(--surface);
            color: var(--text-muted);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.38rem;
            transition: all 0.2s ease;
        }

        .filter-pill:hover, .filter-pill.active {
            background: var(--primary-light);
            border-color: var(--primary);
            color: var(--primary);
        }

        /* Smooth Keyframe Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: none; }
        }
        @keyframes pulse-warning {
            0%, 100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.35); }
            50% { box-shadow: 0 0 0 6px rgba(245, 158, 11, 0); }
        }
        @keyframes pulse-danger {
            0%, 100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); }
            50% { box-shadow: 0 0 0 6px rgba(239, 68, 68, 0); }
        }

        .animate-fade-in {
            animation: fadeInUp 0.35s ease-out;
        }

        .text-dark { color: var(--text-main) !important; }
        .text-muted { color: var(--text-muted) !important; }
        .bg-light { background-color: var(--surface-soft) !important; }
        .bg-white { background-color: var(--surface) !important; }
        .border-top, .border-bottom, .border { border-color: var(--border-color) !important; }

        footer {
            margin-top: auto;
            border-top: 1px solid var(--border-color);
            background: var(--surface);
            padding: 1rem 1.5rem;
            font-size: 0.84rem;
            color: var(--text-muted);
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <div class="app-shell">
        <!-- Include the Left Sidebar Menu -->
        <?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <!-- Main Workspace Wrapper -->
        <div class="app-main">
            <!-- Top Header Bar -->
            <header class="topbar">
                <div class="d-flex align-items-center gap-3">
                    <!-- Mobile Hamburger Button -->
                    <button type="button" class="btn btn-ghost btn-sm d-lg-none px-2" onclick="toggleSidebar()" aria-label="Open menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div>
                        <span class="fw-bold d-block lh-sm"><?php echo $__env->yieldContent('page_title', 'Warehouse Inventory'); ?></span>
                        <small class="text-muted d-none d-sm-inline"><?php echo $__env->yieldContent('page_subtitle', 'Manage stock levels, categories, and warehouse locations'); ?></small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-ghost btn-sm" onclick="toggleTheme()" title="Switch Light / Dark Theme">
                        <i class="bi bi-circle-half" id="topThemeIcon"></i>
                    </button>
                    <a href="<?php echo e(route('warehouse.create')); ?>" class="btn btn-success btn-sm px-3">
                        <i class="bi bi-plus-lg"></i>
                        <span class="d-none d-sm-inline">Add Product</span>
                    </a>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-3 p-md-4 animate-fade-in">
                <div class="container-fluid px-0">
                    <?php echo $__env->yieldContent('content'); ?>
                </div>
            </main>

            <!-- Footer -->
            <footer>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span>&copy; <?php echo e(date('Y')); ?> <strong>Warehouse Hub</strong> &bull; Easy & Reliable Inventory Management</span>
                    <span class="small">Currency: <strong>INR (₹)</strong></span>
                </div>
            </footer>
        </div>
    </div>

    <!-- All Page Modals Rendered at Root Body Level (Prevents Backdrop Stacking Issues) -->
    <?php echo $__env->yieldPushContent('modals'); ?>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // CSRF token needed by Laravel for AJAX POST/PATCH/DELETE calls
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // SweetAlert Toast Setup
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });

        // Show flash success/error messages from Laravel automatically
        <?php if(session('success')): ?>
            Toast.fire({ icon: 'success', title: "<?php echo e(session('success')); ?>" });
        <?php endif; ?>
        <?php if(session('error')): ?>
            Toast.fire({ icon: 'error', title: "<?php echo e(session('error')); ?>" });
        <?php endif; ?>

        // 1. Toggle Mobile Sidebar Drawer
        function toggleSidebar() {
            document.getElementById('appSidebar').classList.toggle('open');
            document.getElementById('sidebarBackdrop').classList.toggle('show');
        }

        // 2. Toggle Light / Dark Theme and save choice in browser
        function toggleTheme() {
            const current = document.documentElement.getAttribute('data-theme');
            const nextTheme = current === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', nextTheme);
            localStorage.setItem('warehouse_theme', nextTheme);
            updateThemeLabels(nextTheme);
        }

        function updateThemeLabels(theme) {
            const icon = document.getElementById('themeIcon');
            const label = document.getElementById('themeLabel');
            if (!icon || !label) return;

            if (theme === 'dark') {
                icon.className = 'bi bi-sun-fill text-warning';
                label.textContent = 'Light Mode';
            } else {
                icon.className = 'bi bi-moon-stars-fill text-info';
                label.textContent = 'Dark Mode';
            }
        }

        // Initialize theme label & quick stock modal input on page load
        document.addEventListener('DOMContentLoaded', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
            updateThemeLabels(currentTheme);
            syncQuickStockCurrentQty();
        });

        // 3. Quick Stock (+1 / -1) directly inside the Inventory Table
        function quickAdjustStock(productId, change, btnElement) {
            const originalHtml = btnElement.innerHTML;
            btnElement.disabled = true;
            btnElement.innerHTML = '<span class="spinner-border spinner-border-sm" style="width:0.75rem;height:0.75rem;"></span>';

            fetch(`/warehouse/${productId}/stock`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ change: change })
            })
            .then(res => res.json())
            .then(data => {
                btnElement.disabled = false;
                btnElement.innerHTML = originalHtml;

                if (data.success) {
                    updateRowStockUI(productId, data.product);
                    Toast.fire({ icon: 'success', title: data.message });
                } else {
                    Toast.fire({ icon: 'error', title: data.message || 'Could not update stock' });
                }
            })
            .catch(() => {
                btnElement.disabled = false;
                btnElement.innerHTML = originalHtml;
                Toast.fire({ icon: 'error', title: 'Server connection error' });
            });
        }

        // 4. Sidebar Quick Stock Modal Helpers
        function syncQuickStockCurrentQty() {
            const select = document.getElementById('quickSelectProduct');
            const input = document.getElementById('quickNewQuantity');
            if (!select || !input || select.selectedIndex < 0) return;
            input.value = select.options[select.selectedIndex].getAttribute('data-qty');
        }

        function stepQuickInput(amount) {
            const input = document.getElementById('quickNewQuantity');
            if (!input) return;
            const currentVal = parseInt(input.value) || 0;
            input.value = Math.max(0, currentVal + amount);
        }

        function submitSidebarQuickStock(event) {
            event.preventDefault();
            const productId = document.getElementById('quickSelectProduct').value;
            const quantity = parseInt(document.getElementById('quickNewQuantity').value) || 0;

            fetch(`/warehouse/${productId}/stock`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ quantity: quantity })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const modalEl = document.getElementById('sidebarQuickStockModal');
                    bootstrap.Modal.getInstance(modalEl)?.hide();
                    Toast.fire({ icon: 'success', title: data.message });
                    setTimeout(() => window.location.reload(), 650);
                }
            })
            .catch(() => Toast.fire({ icon: 'error', title: 'Failed to update stock' }));
        }

        // Helper to update table row badge & quantity smoothly after AJAX update
        function updateRowStockUI(productId, product) {
            const row = document.getElementById(`product-row-${productId}`);
            const qtyDisplay = document.getElementById(`qty-display-${productId}`);
            const statusBadge = document.getElementById(`status-badge-${productId}`);

            if (qtyDisplay) {
                qtyDisplay.textContent = product.quantity;
            }
            if (statusBadge && row) {
                row.classList.remove('row-low-stock', 'row-out-stock');
                if (product.is_out_of_stock) {
                    statusBadge.innerHTML = '<span class="badge-status badge-out-stock"><i class="bi bi-x-circle-fill"></i> Out of Stock</span>';
                    row.classList.add('row-out-stock');
                } else if (product.is_low_stock) {
                    statusBadge.innerHTML = '<span class="badge-status badge-low-stock"><i class="bi bi-exclamation-triangle-fill"></i> Low Stock</span>';
                    row.classList.add('row-low-stock');
                } else {
                    statusBadge.innerHTML = '<span class="badge-status badge-in-stock"><i class="bi bi-check-circle-fill"></i> In Stock</span>';
                }
            }
        }

        // 5. Friendly Delete Confirmation Popup
        function confirmDelete(event, form) {
            event.preventDefault();
            Swal.fire({
                title: 'Delete this product?',
                text: 'This item will be permanently removed from your inventory.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }

        // 6. Live Stock Status Preview (Used on Add & Edit Product pages)
        function updateStockPreview() {
            const qtyInput = document.getElementById('quantity');
            const reorderInput = document.getElementById('reorder_level');
            const badge = document.getElementById('previewStatusBadge');
            if (!qtyInput || !reorderInput || !badge) return;

            const qty = parseInt(qtyInput.value) || 0;
            const reorder = parseInt(reorderInput.value) || 0;

            if (qty <= 0) {
                badge.className = 'badge-status badge-out-stock';
                badge.innerHTML = '<i class="bi bi-x-circle-fill"></i> Out of Stock';
            } else if (qty <= reorder) {
                badge.className = 'badge-status badge-low-stock';
                badge.innerHTML = '<i class="bi bi-exclamation-triangle-fill"></i> Low Stock Warning';
            } else {
                badge.className = 'badge-status badge-in-stock';
                badge.innerHTML = '<i class="bi bi-check-circle-fill"></i> In Stock (Healthy)';
            }
        }
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH E:\laragon\www\Warehouse-Inventory-Management-System\resources\views/layouts/app.blade.php ENDPATH**/ ?>