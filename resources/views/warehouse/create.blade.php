@extends('layouts.app')

@section('title', 'Add New Product - Warehouse Hub')
@section('page_title', 'Add New Product')
@section('page_subtitle', 'Register a new item in your warehouse inventory')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <!-- Back Button -->
        <div class="mb-3">
            <a href="{{ route('warehouse.index') }}" class="btn btn-ghost btn-sm">
                <i class="bi bi-arrow-left"></i> Back to Inventory
            </a>
        </div>

        <div class="glass-card">
            <div class="glass-card-header d-flex align-items-center gap-3">
                <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-2">
                    <i class="bi bi-plus-circle-fill fs-5"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0">Product Details Form</h5>
                    <small class="text-muted">Fields marked with <span class="text-danger">*</span> are required.</small>
                </div>
            </div>

            <div class="p-4">
                <form action="{{ route('warehouse.store') }}" method="POST">
                    @csrf

                    <!-- Section 1: Basic Info -->
                    <h6 class="fw-bold text-uppercase text-muted small border-bottom pb-2 mb-3">
                        <i class="bi bi-info-circle me-1"></i> Basic Information
                    </h6>

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Product Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="e.g. Dell XPS 15 Laptop"
                               value="{{ old('name') }}" required autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="sku" class="form-label fw-semibold d-flex justify-content-between">
                                <span>SKU / Item Code <span class="text-danger">*</span></span>
                                <button type="button" class="btn btn-link p-0 text-decoration-none small" onclick="generateRandomSku()">
                                    <i class="bi bi-magic"></i> Auto Generate
                                </button>
                            </label>
                            <input type="text" name="sku" id="sku"
                                   class="form-control mono-font @error('sku') is-invalid @enderror"
                                   placeholder="e.g. DL-XPS-01"
                                   value="{{ old('sku') }}" required>
                            @error('sku')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="category" class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                            <input type="text" name="category" id="category" list="categoryList"
                                   class="form-control @error('category') is-invalid @enderror"
                                   placeholder="e.g. Electronics, Furniture"
                                   value="{{ old('category') }}" required>
                            <datalist id="categoryList">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}">
                                @endforeach
                            </datalist>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Section 2: Stock & Location -->
                    <h6 class="fw-bold text-uppercase text-muted small border-bottom pb-2 mb-3">
                        <i class="bi bi-box-seam me-1"></i> Stock & Storage Location
                    </h6>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="location" class="form-label fw-semibold">Storage Location <span class="text-danger">*</span></label>
                            <div class="input-icon-group">
                                <i class="bi bi-geo-alt"></i>
                                <input type="text" name="location" id="location"
                                       class="form-control @error('location') is-invalid @enderror"
                                       placeholder="e.g. Aisle 1, Rack A"
                                       value="{{ old('location') }}" required>
                            </div>
                            @error('location')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="quantity" class="form-label fw-semibold">Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="quantity" id="quantity" min="0"
                                   class="form-control @error('quantity') is-invalid @enderror"
                                   value="{{ old('quantity', 0) }}" required oninput="updateStockPreview()">
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="reorder_level" class="form-label fw-semibold">Reorder Level <span class="text-danger">*</span></label>
                            <input type="number" name="reorder_level" id="reorder_level" min="0"
                                   class="form-control @error('reorder_level') is-invalid @enderror"
                                   value="{{ old('reorder_level', 10) }}" required oninput="updateStockPreview()">
                            @error('reorder_level')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Live Stock Health Preview -->
                    <div class="p-3 bg-light rounded-3 mt-3 mb-4 border d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-shield-check text-primary fs-5"></i>
                            <div>
                                <span class="small text-muted d-block">Projected Stock Status:</span>
                                <span id="previewStatusBadge" class="badge-status badge-in-stock">
                                    <i class="bi bi-check-circle-fill"></i> In Stock
                                </span>
                            </div>
                        </div>
                        <small class="text-muted text-end">Alert shows when quantity &le; reorder level</small>
                    </div>

                    <!-- Section 3: Price & Notes -->
                    <h6 class="fw-bold text-uppercase text-muted small border-bottom pb-2 mb-3">
                        <i class="bi bi-tag me-1"></i> Pricing & Description
                    </h6>

                    <div class="mb-3">
                        <label for="unit_price" class="form-label fw-semibold">Unit Price (₹ INR)</label>
                        <div class="input-icon-group">
                            <i class="bi bi-currency-rupee"></i>
                            <input type="number" step="0.01" min="0" name="unit_price" id="unit_price"
                                   class="form-control @error('unit_price') is-invalid @enderror"
                                   placeholder="0.00" value="{{ old('unit_price', '0.00') }}">
                        </div>
                        @error('unit_price')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">Description / Notes</label>
                        <textarea name="description" id="description" rows="3"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Optional notes, supplier info, or specs...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('warehouse.index') }}" class="btn btn-ghost">Cancel</a>
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-check-lg"></i> Save Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Generate a random SKU based on the typed category (e.g. ELE-4821)
    function generateRandomSku() {
        const category = document.getElementById('category').value.trim();
        const prefix = category.length >= 3 ? category.substring(0, 3).toUpperCase() : 'WH';
        const number = Math.floor(1000 + Math.random() * 9000);
        document.getElementById('sku').value = `${prefix}-${number}`;
    }

    document.addEventListener('DOMContentLoaded', updateStockPreview);
</script>
@endpush
