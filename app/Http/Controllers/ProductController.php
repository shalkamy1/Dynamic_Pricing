<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Services\ProductService;

class ProductController extends Controller
{
    /**
     * @var ProductService
     */
    protected ProductService $productService;

    /**
     * DummyModel Constructor
     *
     * @param ProductService $productService
     *
     */
    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index(): \Illuminate\Contracts\View\View
    {
        $products = $this->productService->getAll();
        return view('products.index', compact('products'));
    }

    public function create(): \Illuminate\Contracts\View\View
    {
        $categories=Category::all();
        return view('products.create' ,compact('categories'));
    }

    public function store(ProductRequest $request)
    {
        $product = $this->productService->save($request->validated());

        // لو الريكوست جاي من AJAX أو JSON
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'product' => $product
            ]);
        }

        // لو الريكوست عادي (submit عادي)
        return redirect()
            ->route('products.index')
            ->with('success', 'Created successfully');
    }


    public function show(int $id): \Illuminate\Contracts\View\View
    {
        $product = $this->productService->getById($id);
        return view('products.show', compact('product'));
    }

    public function edit(int $id): \Illuminate\Contracts\View\View
    {
        $categories=Category::all();
        $product = $this->productService->getEditId($id);
        return view('products.edit', compact('product','categories'));

    }

    public function update(ProductRequest $request, int $id)
    {
       $product= $this->productService->update($request->validated(), $id);
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'product' => $product
            ]);
        }

        return redirect()->route('products.index')->with('success', 'Updated successfully');
    }

    public function destroy(int $id): \Illuminate\Http\RedirectResponse
    {
        $this->productService->deleteById($id);
        return redirect()->route('products.index')->with('success', 'Deleted successfully');
    }
    public function predict(Request $request)
    {
        try {
            $response = Http::post('http://127.0.0.1:8000/predict', [
                "sku" => $request->sku,
                "current_price" => $request->current_price,
                "cost_price" => $request->cost_price,
                "inventory_level" => $request->inventory_level,
                "min_margin_pct" => $request->min_margin_pct,
                "target_margin_pct" => $request->target_margin_pct,
                "category" => $request->category,
                "brand" => $request->brand,
                "units_sold" => $request->units_sold,
                "revenue" => $request->revenue
            ]);

            if ($response->successful()) {
                return response()->json($response->json());
            } else {
                return response()->json([
                    'error' => 'FastAPI request failed',
                    'details' => $response->body()
                ], $response->status());
            }
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Connection error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
