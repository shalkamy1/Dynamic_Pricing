<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductPriceRequest;
use App\Models\PricingStrategy;
use App\Models\Product;
use App\Services\PricingStrategyService;
use App\Services\ProductPriceService;
use App\Services\MLPricingService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\View;

class ProductPriceController extends Controller
{
    protected ProductPriceService $productPriceService;
    protected MLPricingService $mlService;

    public function __construct(
        ProductPriceService $productPriceService,
        MLPricingService $mlService
    ) {
        $this->productPriceService = $productPriceService;
        $this->mlService = $mlService;
    }

    public function index(): View
    {
        $product_prices = $this->productPriceService->getAll();
        return view('product_prices.index', compact('product_prices'));
    }

    public function create(Request $request): View
    {
        $product = null;

        if ($request->has('product_id')) {
            $product = Product::find($request->get('product_id'));
        }
        return view('product_prices.create', compact('product'));
    }

    public function store(ProductPriceRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        // 🔹 ننده على ML API عشان يدي سعر مقترح
        $prediction = $this->mlService->predict($validated);

        if ($prediction) {
            $validated['recommended_price'] = $prediction['recommended_price'] ?? null;
            $validated['confidence'] = $prediction['confidence'] ?? null;
            $validated['strategy'] = $prediction['strategy'] ?? null;
            $validated['metadata'] = json_encode($prediction['metadata'] ?? []);
        }

        $this->productPriceService->save($validated);

        return redirect()->route('product_prices.index')->with('success', 'Created successfully');
    }

    /**
     * Preview pricing strategy in real-time
     */
    /**
     * Preview pricing strategy in real-time
     */
    public function previewStrategy(Request $request)
    {
        try {
            $validated = $request->validate([
                'product_id' => 'required|exists:products,id',
                'price' => 'required|numeric|min:0',
                'strategy_id' => 'nullable|exists:pricing_strategies,id'
            ]);

            $product = Product::findOrFail($validated['product_id']);
            $basePrice = $validated['price'];

            // لو مفيش strategy محددة، ارجع السعر الأساسي
            if (empty($validated['strategy_id'])) {
                return response()->json([
                    'final_price' => round($basePrice, 2),
                    'applied_strategies' => [],
                    'message' => 'No strategy applied'
                ]);
            }

            // جيب الـ strategy المحددة
            $strategy = PricingStrategy::find($validated['strategy_id']);

            if (!$strategy) {
                return response()->json([
                    'final_price' => round($basePrice, 2),
                    'applied_strategies' => [],
                    'message' => 'Strategy not found'
                ]);
            }

            // طبق الـ strategy حسب النوع
            $finalPrice = $basePrice;
            $appliedStrategies = [];

            $rules = json_decode($strategy->rules_config, true) ?? [];

            switch ($strategy->strategy_type) {
                case 'cost_plus':
                    $finalPrice = $this->applyCostPlusPreview($product, $basePrice, $rules);
                    $appliedStrategies[] = "Cost Plus: " . ($rules['markup_percent'] ?? 0) . "% markup";
                    break;

                case 'competitive':
                    $finalPrice = $this->applyCompetitivePreview($product, $basePrice, $rules);
                    $appliedStrategies[] = "Competitive: Match competitor with " . ($rules['beat_by_percent'] ?? 0) . "% beat";
                    break;

                case 'dynamic':
                    $finalPrice = $this->applyDynamicPreview($product, $basePrice, $rules);
                    $appliedStrategies[] = "Dynamic: Demand & seasonal adjustments";
                    break;

                case 'promotional':
                    $finalPrice = $this->applyPromotionalPreview($product, $basePrice, $rules);
                    $discount = $rules['discount_percent'] ?? 0;
                    $appliedStrategies[] = "Promotional: {$discount}% discount";
                    break;

                default:
                    $appliedStrategies[] = $strategy->strategy_name ?? 'Unknown Strategy';
            }

            return response()->json([
                'final_price' => round($finalPrice, 2),
                'applied_strategies' => $appliedStrategies,
                'original_price' => $basePrice,
                'strategy_type' => $strategy->strategy_type,
                'message' => 'Strategy applied successfully'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'error' => 'Validation failed',
                'message' => $e->getMessage()
            ], 422);

        } catch (\Exception $e) {
            \Log::error('Pricing preview error: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());

            return response()->json([
                'error' => 'Failed to preview pricing strategy',
                'message' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Helper methods for preview (نفس اللوجيك من الـ Service)
     */
    private function applyCostPlusPreview(Product $product, float $price, array $rules): float
    {
        $cost = $product->cost ?? $price;
        $markupPercent = $rules['markup_percent'] ?? 0;
        $minimumMargin = $rules['minimum_margin'] ?? 0;

        $newPrice = $cost * (1 + $markupPercent / 100);

        if ($minimumMargin > 0) {
            $minPrice = $cost / (1 - ($minimumMargin / 100));
            return max($newPrice, $minPrice);
        }

        return $newPrice;
    }

    private function applyCompetitivePreview(Product $product, float $price, array $rules): float
    {
        $competitorPrice = $product->competitor_price ?? $price;
        $matchThreshold = $rules['match_threshold'] ?? 0.05;
        $beatByPercent = $rules['beat_by_percent'] ?? 0;

        if ($competitorPrice > 0 && abs($price - $competitorPrice) / $price <= $matchThreshold) {
            $price = $competitorPrice * (1 - $beatByPercent / 100);
        }

        return $price;
    }

    private function applyDynamicPreview(Product $product, float $price, array $rules): float
    {
        $demandFactor = $product->demand_index ?? 1;
        $seasonalMultiplier = $rules['seasonal_multiplier'] ?? false;

        if ($seasonalMultiplier) {
            $seasonFactor = now()->month >= 6 && now()->month <= 8 ? 1.1 : 1;
            $price *= $seasonFactor;
        }

        if (!empty($rules['demand_responsive'])) {
            $price *= $demandFactor;
        }

        if (!empty($rules['max_increase_pct']) && isset($product->base_price)) {
            $maxAllowed = $product->base_price * (1 + $rules['max_increase_pct'] / 100);
            $price = min($price, $maxAllowed);
        }

        return $price;
    }

    private function applyPromotionalPreview(Product $product, float $price, array $rules): float
    {
        $discountPercent = $rules['discount_percent'] ?? 0;
        $fixedDiscount = $rules['fixed_discount'] ?? 0;

        if ($discountPercent > 0) {
            $price -= ($price * $discountPercent / 100);
        }

        if ($fixedDiscount > 0) {
            $price -= $fixedDiscount;
        }

        return max($price, 0);
    }

    public function show(int $id): View
    {
        $productPrice = $this->productPriceService->getProductId($id);
        return view('product_prices.show', compact('productPrice'));
    }

    public function edit(int $id, request $request) : View
    {
        $productPrice = $this->productPriceService->getById($id);
        $product = $productPrice->product;
        $strategies = PricingStrategy::all();
        return view('product_prices.edit', compact('productPrice','product','strategies'));
    }

    public function update(ProductPriceRequest $request, int $id): RedirectResponse
    {
        $validated = $request->validated();

        $prediction = $this->mlService->predict($validated);

        if ($prediction) {
            $validated['recommended_price'] = $prediction['recommended_price'] ?? null;
            $validated['confidence'] = $prediction['confidence'] ?? null;
            $validated['strategy'] = $prediction['strategy'] ?? null;
            $validated['metadata'] = json_encode($prediction['metadata'] ?? []);
        }

        $this->productPriceService->update($validated, $id);

        return redirect()->route('product_prices.index')->with('success', 'Updated successfully');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->productPriceService->deleteById($id);
        return redirect()->route('product_prices.index')->with('success', 'Deleted successfully');
    }

    /**
     * Get ML-predicted price for a product
     */
    public function predict(Product $product)
    {
        try {
            // تجهيز الـ payload للـ ML service
            $payload = [
                'sku' => $product->sku,
                'current_price' => optional($product->productprice)->original_price ?? 0,
                'cost_price' => $product->cost_price ?? 0,
                'inventory_level' => optional($product->inventory)->available_stock ?? 0,
                'units_sold' => optional($product->ProductStatistecs)->units_sold ?? 0,
                'category' => optional($product->category)->category_name ?? 'Uncategorized',
                'brand' => $product->brand ?? 'N/A',
                'days_since_launch' => $product->days_since_launch ?? 30,
                'min_margin_pct' => $product->min_margin_percent ?? 15.0,
                'title' => $product->product_name ?? '',
            ];

            // استدعاء الـ ML service
            $prediction = $this->mlService->predict($payload);

            if (!$prediction) {
                return response()->json([
                    'error' => 'Prediction service unavailable',
                    'message' => 'Unable to get price prediction at this time'
                ], 503);
            }

            return response()->json($prediction);

        } catch (\Exception $e) {
            \Log::error('ML Prediction error for product ' . $product->id . ': ' . $e->getMessage());
            \Log::error($e->getTraceAsString());

            return response()->json([
                'error' => 'Prediction failed',
                'message' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }
}
