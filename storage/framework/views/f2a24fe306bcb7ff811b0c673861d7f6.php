<?php $__env->startSection('title', 'Warehouse Inventory Dashboard'); ?>
<?php $__env->startSection('page_title', 'Warehouse Inventory Dashboard'); ?>
<?php $__env->startSection('page_subtitle', 'Real-time stock tracking, alerts, and quick controls'); ?>

<?php $__env->startSection('content'); ?>
<!-- =========================================================
     1. TOP SUMMARY CARDS (KPIs)
     ========================================================= -->
<div class="row g-3 mb-4">
    <!-- Card 1: Total Unique Items -->
    <div class="col-6 col-md-4 col-xl">
        <a href="<?php echo e(route('warehouse.index')); ?>" class="text-decoration-none text-reset">
            <div class="metric-card card-primary">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted fw-semibold small text-uppercase">Total Items</span>
                        <h2 class="fw-bold mt-2 mb-0"><?php echo e(number_format($totalProducts)); ?></h2>
                        <small class="text-muted">Unique SKUs</small>
                    </div>
                    <div class="metric-icon-wrap metric-icon-primary">
                        <i class="bi bi-boxes"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Card 2: Total Physical Units -->
    <div class="col-6 col-md-4 col-xl">
        <div class="metric-card card-secondary">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="text-muted fw-semibold small text-uppercase">Total Units</span>
                    <h2 class="fw-bold mt-2 mb-0"><?php echo e(number_format($totalUnits)); ?></h2>
                    <small class="text-muted">Items in stock</small>
                </div>
                <div class="metric-icon-wrap metric-icon-secondary">
                    <i class="bi bi-archive-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 3: Low Stock Warning Count -->
    <div class="col-6 col-md-4 col-xl">
        <a href="<?php echo e(route('warehouse.index', ['status' => 'low_stock'])); ?>" class="text-decoration-none text-reset">
            <div class="metric-card card-warning <?php echo e(request('status') === 'low_stock' ? 'border-warning' : ''); ?>">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted fw-semibold small text-uppercase">Low Stock</span>
                        <h2 class="fw-bold mt-2 mb-0 text-warning"><?php echo e(number_format($lowStockCount)); ?></h2>
                        <small class="text-muted">Reorder soon</small>
                    </div>
                    <div class="metric-icon-wrap metric-icon-warning">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Card 4: Out of Stock Count -->
    <div class="col-6 col-md-6 col-xl">
        <a href="<?php echo e(route('warehouse.index', ['status' => 'out_of_stock'])); ?>" class="text-decoration-none text-reset">
            <div class="metric-card card-danger <?php echo e(request('status') === 'out_of_stock' ? 'border-danger' : ''); ?>">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted fw-semibold small text-uppercase">Out of Stock</span>
                        <h2 class="fw-bold mt-2 mb-0 text-danger"><?php echo e(number_format($outOfStockCount)); ?></h2>
                        <small class="text-muted">Zero units left</small>
                    </div>
                    <div class="metric-icon-wrap metric-icon-danger">
                        <i class="bi bi-x-octagon-fill"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Card 5: Total Asset Value in INR -->
    <div class="col-12 col-md-6 col-xl">
        <div class="metric-card card-success">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="text-muted fw-semibold small text-uppercase">Total Value</span>
                    <h2 class="fw-bold mt-2 mb-0 text-success">₹<?php echo e(number_format($totalInventoryValue, 2)); ?></h2>
                    <small class="text-muted">Inventory worth</small>
                </div>
                <div class="metric-icon-wrap metric-icon-success">
                    <i class="bi bi-currency-rupee"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- =========================================================
     2. SEARCH & FILTER BAR
     ========================================================= -->
<div class="glass-card mb-4">
    <div class="p-3">
        <form action="<?php echo e(route('warehouse.index')); ?>" method="GET" id="filterForm">
            <div class="row g-2 align-items-center">
                <!-- Live Search Input -->
                <div class="col-12 col-md-4">
                    <div class="input-icon-group">
                        <i class="bi bi-search"></i>
                        <input type="text" name="search" id="liveSearchInput" class="form-control"
                               placeholder="Search Name, SKU, Location..." value="<?php echo e(request('search')); ?>">
                    </div>
                </div>

                <!-- Category Dropdown -->
                <div class="col-6 col-md-3">
                    <select name="category" class="form-select" onchange="this.form.submit()">
                        <option value="">All Categories (<?php echo e(count($categories)); ?>)</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($cat); ?>" <?php echo e(request('category') === $cat ? 'selected' : ''); ?>>
                                <?php echo e($cat); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <!-- Sort Order Dropdown -->
                <div class="col-6 col-md-3">
                    <select name="sort" class="form-select" onchange="this.form.submit()">
                        <option value="updated_at" <?php echo e(request('sort') === 'updated_at' ? 'selected' : ''); ?>>Recently Updated</option>
                        <option value="name" <?php echo e(request('sort') === 'name' ? 'selected' : ''); ?>>Name (A-Z)</option>
                        <option value="quantity" <?php echo e(request('sort') === 'quantity' ? 'selected' : ''); ?>>Stock Quantity</option>
                        <option value="unit_price" <?php echo e(request('sort') === 'unit_price' ? 'selected' : ''); ?>>Price (₹)</option>
                    </select>
                </div>

                <!-- Filter & Reset Buttons -->
                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-funnel-fill"></i> Filter
                    </button>
                    <?php if(request()->hasAny(['search', 'category', 'status', 'sort'])): ?>
                        <a href="<?php echo e(route('warehouse.index')); ?>" class="btn btn-ghost" title="Reset Filters">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Quick Filter Pills -->
            <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top">
                <span class="text-muted small fw-semibold me-1 align-self-center">Quick Status:</span>
                <a href="<?php echo e(route('warehouse.index')); ?>" class="filter-pill <?php echo e(!request('status') ? 'active' : ''); ?>">
                    All Items
                </a>
                <a href="<?php echo e(route('warehouse.index', array_merge(request()->except('page'), ['status' => 'in_stock']))); ?>"
                   class="filter-pill <?php echo e(request('status') === 'in_stock' ? 'active' : ''); ?>">
                    <i class="bi bi-check-circle text-success"></i> In Stock
                </a>
                <a href="<?php echo e(route('warehouse.index', array_merge(request()->except('page'), ['status' => 'low_stock']))); ?>"
                   class="filter-pill <?php echo e(request('status') === 'low_stock' ? 'active' : ''); ?>">
                    <i class="bi bi-exclamation-triangle text-warning"></i> Low Stock
                </a>
                <a href="<?php echo e(route('warehouse.index', array_merge(request()->except('page'), ['status' => 'out_of_stock']))); ?>"
                   class="filter-pill <?php echo e(request('status') === 'out_of_stock' ? 'active' : ''); ?>">
                    <i class="bi bi-x-circle text-danger"></i> Out of Stock
                </a>
            </div>
        </form>
    </div>
</div>

<!-- =========================================================
     3. PRODUCTS INVENTORY TABLE
     ========================================================= -->
<div class="glass-card">
    <div class="glass-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-0">Products Catalog</h5>
            <small class="text-muted">Showing <?php echo e($products->firstItem() ?? 0); ?> to <?php echo e($products->lastItem() ?? 0); ?> of <?php echo e($products->total()); ?> items</small>
        </div>
        <div class="text-muted small">
            <i class="bi bi-lightbulb text-warning me-1"></i> Tip: Click <strong>+ / -</strong> to adjust stock instantly.
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-custom align-middle" id="inventoryTable">
            <thead>
                <tr>
                    <th style="width: 28%;">Product Info</th>
                    <th>Category</th>
                    <th>Stock Level</th>
                    <th>Location</th>
                    <th>Unit Price</th>
                    <th>Status</th>
                    <th class="text-end" style="width: 140px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr id="product-row-<?php echo e($product->id); ?>"
                        class="<?php echo e($product->isOutOfStock() ? 'row-out-stock' : ($product->isLowStock() ? 'row-low-stock' : '')); ?>">

                        <!-- Product Name & SKU -->
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-3 bg-light border p-2 text-primary d-none d-sm-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <i class="bi bi-box-seam fs-5"></i>
                                </div>
                                <div>
                                    <a href="javascript:void(0)" class="fw-bold text-dark text-decoration-none"
                                       onclick="openQuickView(<?php echo e(\Illuminate\Support\Js::from($product)); ?>)">
                                        <?php echo e($product->name); ?>

                                    </a>
                                    <div class="d-flex align-items-center gap-2 mt-1">
                                        <span class="sku-badge"><?php echo e($product->sku); ?></span>
                                        <?php if($product->description): ?>
                                            <small class="text-muted text-truncate d-inline-block" style="max-width: 170px;" title="<?php echo e($product->description); ?>">
                                                <?php echo e($product->description); ?>

                                            </small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </td>

                        <!-- Category -->
                        <td>
                            <span class="category-pill"><?php echo e($product->category); ?></span>
                        </td>

                        <!-- Quick + / - Stock Control -->
                        <td>
                            <div class="stock-control mb-1">
                                <button type="button" class="stock-btn" onclick="quickAdjustStock(<?php echo e($product->id); ?>, -1, this)" title="Decrease by 1">
                                    <i class="bi bi-dash"></i>
                                </button>
                                <span class="stock-qty-display" id="qty-display-<?php echo e($product->id); ?>"><?php echo e($product->quantity); ?></span>
                                <button type="button" class="stock-btn" onclick="quickAdjustStock(<?php echo e($product->id); ?>, 1, this)" title="Increase by 1">
                                    <i class="bi bi-plus"></i>
                                </button>
                            </div>
                            <div class="small text-muted" style="font-size: 0.74rem;">Min: <?php echo e($product->reorder_level); ?></div>
                        </td>

                        <!-- Location -->
                        <td>
                            <div class="d-flex align-items-center gap-1 text-muted fw-semibold small">
                                <i class="bi bi-geo-alt-fill text-danger"></i>
                                <span><?php echo e($product->location); ?></span>
                            </div>
                        </td>

                        <!-- Unit Price & Total in INR -->
                        <td>
                            <div class="fw-bold text-dark">₹<?php echo e(number_format($product->unit_price, 2)); ?></div>
                            <small class="text-muted">Total: ₹<?php echo e(number_format($product->quantity * $product->unit_price, 2)); ?></small>
                        </td>

                        <!-- Stock Health Status -->
                        <td>
                            <span id="status-badge-<?php echo e($product->id); ?>">
                                <?php if($product->isOutOfStock()): ?>
                                    <span class="badge-status badge-out-stock"><i class="bi bi-x-circle-fill"></i> Out of Stock</span>
                                <?php elseif($product->isLowStock()): ?>
                                    <span class="badge-status badge-low-stock"><i class="bi bi-exclamation-triangle-fill"></i> Low Stock</span>
                                <?php else: ?>
                                    <span class="badge-status badge-in-stock"><i class="bi bi-check-circle-fill"></i> In Stock</span>
                                <?php endif; ?>
                            </span>
                        </td>

                        <!-- Row Action Buttons -->
                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-1">
                                <button type="button" class="btn-icon-action" onclick="openQuickView(<?php echo e(\Illuminate\Support\Js::from($product)); ?>)" title="Quick View">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <a href="<?php echo e(route('warehouse.edit', $product->id)); ?>" class="btn-icon-action" title="Edit Product">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="<?php echo e(route('warehouse.destroy', $product->id)); ?>" method="POST" class="d-inline" onsubmit="confirmDelete(event, this)">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-icon-action btn-delete" title="Delete Product">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="py-3">
                                <div class="display-6 text-muted mb-2"><i class="bi bi-inbox"></i></div>
                                <h5 class="fw-bold">No Products Found</h5>
                                <p class="text-muted mb-3">Try clearing your filters or add a new product.</p>
                                <a href="<?php echo e(route('warehouse.index')); ?>" class="btn btn-ghost btn-sm">Clear Filters</a>
                                <a href="<?php echo e(route('warehouse.create')); ?>" class="btn btn-primary btn-sm ms-2">Add Product</a>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if($products->hasPages()): ?>
        <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="text-muted small">Page <?php echo e($products->currentPage()); ?> of <?php echo e($products->lastPage()); ?></div>
            <div><?php echo e($products->links('pagination::bootstrap-5')); ?></div>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<!-- =========================================================
     4. QUICK VIEW PRODUCT MODAL (Placed at body root)
     ========================================================= -->
<?php $__env->startPush('modals'); ?>
<div class="modal fade" id="quickViewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header bg-dark text-white border-0 py-3">
                <h5 class="modal-title fw-bold d-flex align-items-center gap-2">
                    <i class="bi bi-box-seam-fill text-primary"></i>
                    <span id="modalProductName">Product Details</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="sku-badge fs-6" id="modalProductSku"></span>
                    <span id="modalProductStatus"></span>
                </div>

                <div class="p-3 bg-light rounded-3 mb-3 border">
                    <div class="row g-2">
                        <div class="col-6">
                            <span class="text-muted small">Category</span>
                            <div class="fw-bold" id="modalProductCategory"></div>
                        </div>
                        <div class="col-6">
                            <span class="text-muted small">Location</span>
                            <div class="fw-bold" id="modalProductLocation"></div>
                        </div>
                        <div class="col-6 mt-2">
                            <span class="text-muted small">Quantity</span>
                            <div class="fw-bold fs-5 text-primary" id="modalProductQuantity"></div>
                        </div>
                        <div class="col-6 mt-2">
                            <span class="text-muted small">Reorder Level</span>
                            <div class="fw-bold fs-5" id="modalProductReorder"></div>
                        </div>
                        <div class="col-6 mt-2">
                            <span class="text-muted small">Unit Price</span>
                            <div class="fw-bold text-success fs-5" id="modalProductPrice"></div>
                        </div>
                        <div class="col-6 mt-2">
                            <span class="text-muted small">Total Stock Value</span>
                            <div class="fw-bold fs-5" id="modalProductTotalVal"></div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="text-muted small fw-bold">Description / Notes</label>
                    <p class="bg-light border p-2 rounded-2 small mb-0" id="modalProductDesc">-</p>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="#" id="modalEditLink" class="btn btn-primary btn-sm">
                        <i class="bi bi-pencil-square"></i> Edit Product
                    </a>
                    <button type="button" class="btn btn-ghost btn-sm" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Filter table rows instantly while typing in search box
    const liveSearch = document.getElementById('liveSearchInput');
    const tableRows = document.querySelectorAll('#inventoryTable tbody tr');

    if (liveSearch) {
        liveSearch.addEventListener('keyup', function () {
            const text = this.value.toLowerCase();
            tableRows.forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(text) ? '' : 'none';
            });
        });
    }

    // Fill and open the Quick View Modal when user clicks a product
    function openQuickView(product) {
        document.getElementById('modalProductName').textContent = product.name;
        document.getElementById('modalProductSku').textContent = product.sku;
        document.getElementById('modalProductCategory').textContent = product.category;
        document.getElementById('modalProductLocation').textContent = product.location;
        document.getElementById('modalProductQuantity').textContent = product.quantity + ' units';
        document.getElementById('modalProductReorder').textContent = product.reorder_level + ' units';
        document.getElementById('modalProductPrice').textContent = '₹' + parseFloat(product.unit_price || 0).toFixed(2);

        const total = (parseFloat(product.quantity || 0) * parseFloat(product.unit_price || 0)).toFixed(2);
        document.getElementById('modalProductTotalVal').textContent = '₹' + total;
        document.getElementById('modalProductDesc').textContent = product.description || 'No description provided.';
        document.getElementById('modalEditLink').href = `/warehouse/${product.id}/edit`;

        const statusContainer = document.getElementById('modalProductStatus');
        if (product.quantity <= 0) {
            statusContainer.innerHTML = '<span class="badge-status badge-out-stock"><i class="bi bi-x-circle-fill"></i> Out of Stock</span>';
        } else if (product.quantity <= product.reorder_level) {
            statusContainer.innerHTML = '<span class="badge-status badge-low-stock"><i class="bi bi-exclamation-triangle-fill"></i> Low Stock</span>';
        } else {
            statusContainer.innerHTML = '<span class="badge-status badge-in-stock"><i class="bi bi-check-circle-fill"></i> In Stock</span>';
        }

        bootstrap.Modal.getOrCreateInstance(document.getElementById('quickViewModal')).show();
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\laragon\www\Warehouse-Inventory-Management-System\resources\views/warehouse/index.blade.php ENDPATH**/ ?>