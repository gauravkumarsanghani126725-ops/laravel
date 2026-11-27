<!-- Sidebar Backdrop for Mobile Devices -->
<div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>

<!-- Left Sidebar Navigation -->
<aside class="app-sidebar" id="appSidebar">
    <!-- 1. Brand Header -->
    <div class="sidebar-header">
        <a href="{{ route('warehouse.index') }}" class="sidebar-brand">
            <div class="sidebar-logo-icon">
                <i class="bi bi-box-seam-fill"></i>
            </div>
            <div>
                <div class="fw-bold text-white lh-1" style="font-size: 1.08rem;">Warehouse Hub</div>
                <small class="text-indigo-200" style="font-size: 0.72rem; color: #a5b4fc;">Inventory OS</small>
            </div>
        </a>
        <button type="button" class="btn-close btn-close-white d-lg-none" onclick="toggleSidebar()" aria-label="Close menu"></button>
    </div>

    <!-- 2. Scrollable Menu Links -->
    <div class="sidebar-menu">
        <!-- Main Menu -->
        <div class="sidebar-section-label">Main Menu</div>
        <a href="{{ route('warehouse.index') }}"
           class="sidebar-link {{ request()->routeIs('warehouse.index') && !request()->hasAny(['status', 'category']) ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>All Inventory</span>
            <span class="sidebar-badge badge-neutral">{{ $sidebarTotalCount }}</span>
        </a>

        <a href="{{ route('warehouse.create') }}"
           class="sidebar-link {{ request()->routeIs('warehouse.create') ? 'active' : '' }}">
            <i class="bi bi-plus-circle-fill"></i>
            <span>Add New Product</span>
        </a>

        <!-- Stock Health Filters -->
        <div class="sidebar-section-label mt-3">Stock Alerts</div>
        <a href="{{ route('warehouse.index', ['status' => 'low_stock']) }}"
           class="sidebar-link {{ request('status') === 'low_stock' ? 'active' : '' }}">
            <i class="bi bi-exclamation-triangle-fill text-warning"></i>
            <span>Low Stock Items</span>
            @if($sidebarLowStockCount > 0)
                <span class="sidebar-badge badge-warn">{{ $sidebarLowStockCount }}</span>
            @endif
        </a>

        <a href="{{ route('warehouse.index', ['status' => 'out_of_stock']) }}"
           class="sidebar-link {{ request('status') === 'out_of_stock' ? 'active' : '' }}">
            <i class="bi bi-x-octagon-fill text-danger"></i>
            <span>Out of Stock</span>
            @if($sidebarOutOfStockCount > 0)
                <span class="sidebar-badge badge-err">{{ $sidebarOutOfStockCount }}</span>
            @endif
        </a>

        <a href="{{ route('warehouse.index', ['status' => 'in_stock']) }}"
           class="sidebar-link {{ request('status') === 'in_stock' ? 'active' : '' }}">
            <i class="bi bi-check-circle-fill text-success"></i>
            <span>Healthy Stock</span>
        </a>

        <!-- Quick Functions (Tools directly usable from sidebar) -->
        <div class="sidebar-section-label mt-3">Quick Functions</div>
        <button type="button" class="sidebar-link w-100 text-start border-0 bg-transparent"
                data-bs-toggle="modal" data-bs-target="#sidebarQuickStockModal">
            <i class="bi bi-lightning-charge-fill text-info"></i>
            <span>Quick Stock Update</span>
        </button>

        <a href="{{ route('warehouse.export') }}" class="sidebar-link">
            <i class="bi bi-file-earmark-spreadsheet-fill text-success"></i>
            <span>Export CSV Report</span>
        </a>

        <!-- Categories Shortcut List -->
        @if($sidebarCategories->isNotEmpty())
            <div class="sidebar-section-label mt-3">Categories</div>
            @foreach($sidebarCategories as $cat)
                <a href="{{ route('warehouse.index', ['category' => $cat]) }}"
                   class="sidebar-link sidebar-link-sm {{ request('category') === $cat ? 'active' : '' }}">
                    <i class="bi bi-tag-fill"></i>
                    <span class="text-truncate">{{ $cat }}</span>
                </a>
            @endforeach
        @endif
    </div>

    <!-- 3. Bottom Theme Switcher -->
    <div class="sidebar-footer">
        <button type="button" class="theme-switch-btn" onclick="toggleTheme()" id="sidebarThemeBtn">
            <span class="d-flex align-items-center gap-2">
                <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
                <span id="themeLabel">Dark Mode</span>
            </span>
            <span class="theme-pill-indicator">Switch</span>
        </button>
    </div>
</aside>

<!-- Sidebar Quick Stock Update Modal (Rendered cleanly at body root) -->
@push('modals')
<div class="modal fade" id="sidebarQuickStockModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h5 class="modal-title fw-bold d-flex align-items-center gap-2">
                    <i class="bi bi-lightning-charge-fill text-info"></i>
                    <span>Quick Stock Update</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                @if($sidebarProducts->isEmpty())
                    <p class="text-muted text-center mb-0">No products available yet. Add a product first!</p>
                @else
                    <form id="sidebarQuickStockForm" onsubmit="submitSidebarQuickStock(event)">
                        <div class="mb-3">
                            <label for="quickSelectProduct" class="form-label fw-semibold">Select Product</label>
                            <select id="quickSelectProduct" class="form-select" required onchange="syncQuickStockCurrentQty()">
                                @foreach($sidebarProducts as $item)
                                    <option value="{{ $item->id }}" data-qty="{{ $item->quantity }}">
                                        {{ $item->name }} ({{ $item->sku }}) — Current: {{ $item->quantity }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="quickNewQuantity" class="form-label fw-semibold">New Stock Quantity</label>
                            <div class="input-group">
                                <button type="button" class="btn btn-outline-secondary" onclick="stepQuickInput(-1)">-1</button>
                                <input type="number" id="quickNewQuantity" class="form-control text-center fw-bold" min="0" required>
                                <button type="button" class="btn btn-outline-secondary" onclick="stepQuickInput(1)">+1</button>
                                <button type="button" class="btn btn-outline-primary" onclick="stepQuickInput(10)">+10</button>
                            </div>
                            <small class="text-muted">Set the exact new stock count and click Save.</small>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-2">
                            <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i> Update Stock
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endpush
