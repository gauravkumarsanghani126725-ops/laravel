<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class WarehouseController extends Controller
{
    /**
     * Show the main warehouse dashboard with search, filters, and summary numbers.
     */
    public function index(Request $request): View
    {
        // Step 1: Start building a database query for products
        $query = Product::query();

        // Step 2: Filter by search text (Name, SKU, Location, or Category)
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        // Step 3: Filter by selected category
        $category = $request->input('category');
        if ($category && ! in_array($category, ['All Categories', 'all'], true)) {
            $query->where('category', $category);
        }

        // Step 4: Filter by stock health status (in_stock, low_stock, out_of_stock)
        $statusFilter = $request->input('status');
        if ($statusFilter === 'low_stock' || $request->boolean('low_stock')) {
            $query->where('quantity', '>', 0)->whereColumn('quantity', '<=', 'reorder_level');
        } elseif ($statusFilter === 'out_of_stock' || $request->boolean('out_of_stock')) {
            $query->where('quantity', '<=', 0);
        } elseif ($statusFilter === 'in_stock') {
            $query->whereColumn('quantity', '>', 'reorder_level');
        }

        // Step 5: Sort results safely using an allowed column list
        $sort = $request->input('sort', 'updated_at');
        $direction = $request->input('direction') === 'asc' ? 'asc' : 'desc';
        $allowedSorts = ['name', 'sku', 'category', 'quantity', 'reorder_level', 'unit_price', 'updated_at'];

        if (in_array($sort, $allowedSorts, true)) {
            $query->orderBy($sort, $direction);
        } else {
            $query->latest('updated_at');
        }

        // Step 6: Paginate 12 products per page and keep filter parameters in page links
        $products = $query->paginate(12)->withQueryString();

        // Step 7: Calculate top dashboard summary cards
        $totalProducts = Product::count();
        $totalUnits = (int) Product::sum('quantity');
        $lowStockCount = Product::where('quantity', '>', 0)->whereColumn('quantity', '<=', 'reorder_level')->count();
        $outOfStockCount = Product::where('quantity', '<=', 0)->count();
        $totalInventoryValue = (float) Product::selectRaw('SUM(quantity * unit_price) as total_val')->value('total_val') ?? 0.0;
        $categories = $this->getCategoryList();

        return view('warehouse.index', compact(
            'products',
            'categories',
            'totalProducts',
            'totalUnits',
            'lowStockCount',
            'outOfStockCount',
            'totalInventoryValue'
        ));
    }

    /**
     * Show the "Add New Product" form page.
     */
    public function create(): View
    {
        $categories = $this->getCategoryList();

        return view('warehouse.create', compact('categories'));
    }

    /**
     * Save a newly added product into the database.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProduct($request);
        $product = Product::create($data);

        return redirect()
            ->route('warehouse.index')
            ->with('success', "Product '{$product->name}' added successfully!");
    }

    /**
     * Show the "Edit Product" form page with existing product details.
     */
    public function edit(int $id): View
    {
        $product = Product::findOrFail($id);
        $categories = $this->getCategoryList();

        return view('warehouse.edit', compact('product', 'categories'));
    }

    /**
     * Save updated product details into the database.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $product = Product::findOrFail($id);
        $data = $this->validateProduct($request, $product->id);

        $product->update($data);

        return redirect()
            ->route('warehouse.index')
            ->with('success', "Product '{$product->name}' updated successfully!");
    }

    /**
     * Quickly increase, decrease, or set a product's stock quantity via AJAX or form.
     */
    public function adjustStock(Request $request, int $id): JsonResponse|RedirectResponse
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'change' => 'nullable|integer',
            'quantity' => 'nullable|integer|min:0',
        ]);

        if (isset($validated['quantity'])) {
            // Set an exact stock number
            $product->quantity = $validated['quantity'];
        } elseif (isset($validated['change'])) {
            // Add or subtract from current stock (never go below 0)
            $product->quantity = max(0, $product->quantity + $validated['change']);
        }

        $product->save();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Stock updated for '{$product->name}'. New quantity: {$product->quantity}",
                'product' => [
                    'id' => $product->id,
                    'quantity' => $product->quantity,
                    'reorder_level' => $product->reorder_level,
                    'unit_price' => (float) $product->unit_price,
                    'is_low_stock' => $product->isLowStock(),
                    'is_out_of_stock' => $product->isOutOfStock(),
                ],
            ]);
        }

        return redirect()->back()->with('success', "Stock updated for '{$product->name}'!");
    }

    /**
     * Delete a product permanently from the database.
     */
    public function destroy(int $id): RedirectResponse
    {
        $product = Product::findOrFail($id);
        $name = $product->name;
        $product->delete();

        return redirect()
            ->route('warehouse.index')
            ->with('success', "Product '{$name}' deleted successfully!");
    }

    /**
     * Download the current inventory list as an Excel-friendly CSV file.
     */
    public function exportCsv(): StreamedResponse
    {
        $fileName = 'warehouse-inventory-'.now()->format('Y-m-d').'.csv';
        $products = Product::orderBy('name')->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ];

        $callback = function () use ($products) {
            $file = fopen('php://output', 'w');

            // Write CSV header row
            fputcsv($file, ['ID', 'Product Name', 'SKU', 'Category', 'Quantity', 'Reorder Level', 'Location', 'Unit Price (INR)', 'Total Value (INR)', 'Status']);

            // Write each product row
            foreach ($products as $product) {
                $status = $product->isOutOfStock()
                    ? 'Out of Stock'
                    : ($product->isLowStock() ? 'Low Stock' : 'In Stock');

                fputcsv($file, [
                    $product->id,
                    $product->name,
                    $product->sku,
                    $product->category,
                    $product->quantity,
                    $product->reorder_level,
                    $product->location,
                    number_format((float) $product->unit_price, 2, '.', ''),
                    number_format((float) ($product->quantity * $product->unit_price), 2, '.', ''),
                    $status,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Helper: Validate form inputs for both creating and updating a product.
     *
     * @return array<string, mixed>
     */
    private function validateProduct(Request $request, ?int $ignoreProductId = null): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'sku' => ['required', 'string', 'max:50', Rule::unique('products', 'sku')->ignore($ignoreProductId)],
            'category' => 'required|string|max:100',
            'quantity' => 'required|integer|min:0',
            'location' => 'required|string|max:100',
            'reorder_level' => 'required|integer|min:0',
            'unit_price' => 'nullable|numeric|min:0',
            'description' => 'nullable|string|max:1000',
        ]);
    }

    /**
     * Helper: Get a clean alphabetical list of all unique categories.
     *
     * @return list<string>
     */
    private function getCategoryList(): array
    {
        return Product::select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->toArray();
    }
}
