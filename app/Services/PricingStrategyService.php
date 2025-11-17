<?php

namespace App\Services;

use App\Models\PricingStrategy;
use App\Repositories\PricingStrategyRepository;
use Exception;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use App\Models\Product;

class PricingStrategyService
{
    /**
     * @var PricingStrategyRepository $pricingStrategyRepository
     */
    protected $pricingStrategyRepository;

    /**
     * Constructor
     *
     * @param PricingStrategyRepository $pricingStrategyRepository
     */
    public function __construct(PricingStrategyRepository $pricingStrategyRepository)
    {
        $this->pricingStrategyRepository = $pricingStrategyRepository;
    }

    /**
     * Apply pricing strategies to a product
     *
     * @param Product $product
     * @param float $basePrice (prediction from ML or cost+markup start)
     * @return array
     */
    public function applyStrategies(Product $product, float $basePrice): array
    {
        $strategies = PricingStrategy::where('retailer_id', $product->retailer_id)
            ->where('is_active', 1)
            ->orderByDesc('priority')
            ->get();

        $currentPrice = $basePrice;
        $applied = [];

        foreach ($strategies as $strategy) {
            $rules = json_decode($strategy->rules_config, true) ?? [];

            switch ($strategy->strategy_type) {
                case 'cost_plus':
                    $currentPrice = $this->applyCostPlus($product, $currentPrice, $rules);
                    break;

                case 'competitive':
                    $currentPrice = $this->applyCompetitive($product, $currentPrice, $rules);
                    break;

                case 'dynamic':
                    $currentPrice = $this->applyDynamic($product, $currentPrice, $rules);
                    break;

                case 'promotional':
                    $currentPrice = $this->applyPromotional($product, $currentPrice, $rules);
                    break;
            }

            $applied[] = [
                'strategy' => $strategy->strategy_name,
                'type'     => $strategy->strategy_type,
                'new_price'=> round($currentPrice, 2)
            ];
        }

        return [
            'final_price'        => round($currentPrice, 2),
            'applied_strategies' => $applied
        ];
    }

    private function applyCostPlus(Product $product, float $price, array $rules): float
    {
        $cost = $product->cost ?? $price;

        $markupPercent  = $rules['markup_percent'] ?? 0;
        $minimumMargin  = $rules['minimum_margin'] ?? 0;

        $newPrice = $cost * (1 + $markupPercent / 100);

        // enforce minimum margin
        if ($minimumMargin > 0) {
            $minPrice = $cost / (1 - ($minimumMargin / 100));
            return max($newPrice, $minPrice);
        }

        return $newPrice;
    }

    private function applyCompetitive(Product $product, float $price, array $rules): float
    {
        $competitorPrice = $product->competitor_price ?? $price;

        $matchThreshold = $rules['match_threshold'] ?? 0.05; // 5%
        $beatByPercent  = $rules['beat_by_percent'] ?? 0;

        // Match competitor if within threshold
        if ($competitorPrice > 0 && abs($price - $competitorPrice) / $price <= $matchThreshold) {
            $price = $competitorPrice * (1 - $beatByPercent / 100);
        }

        return $price;
    }

    private function applyDynamic(Product $product, float $price, array $rules): float
    {
        $demandFactor = $product->demand_index ?? 1; // e.g. 1.2 if demand high
        $seasonalMultiplier = $rules['seasonal_multiplier'] ?? false;

        if ($seasonalMultiplier) {
            // simulate season adjustment
            $seasonFactor = now()->month >= 6 && now()->month <= 8 ? 1.1 : 1; // summer bump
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

    private function applyPromotional(Product $product, float $price, array $rules): float
    {
        $discountPercent = $rules['discount_percent'] ?? 0;
        $fixedDiscount   = $rules['fixed_discount'] ?? 0;

        if ($discountPercent > 0) {
            $price -= ($price * $discountPercent / 100);
        }

        if ($fixedDiscount > 0) {
            $price -= $fixedDiscount;
        }

        return max($price, 0); // never negative
    }

    // ===== CRUD Methods =====

    public function getAll()
    {
        return $this->pricingStrategyRepository->all();
    }

    public function getById(int $id)
    {
        return $this->pricingStrategyRepository->getById($id);
    }

    public function save(array $data)
    {
        return $this->pricingStrategyRepository->save($data);
    }

    public function update(array $data, int $id)
    {
        DB::beginTransaction();
        try {
            $pricingStrategyRepository = $this->pricingStrategyRepository->update($data, $id);
            DB::commit();
            return $pricingStrategyRepository;
        } catch (Exception $e) {
            DB::rollBack();
            report($e);
            throw new InvalidArgumentException('Unable to update strategy data');
        }
    }

    public function deleteById(int $id)
    {
        DB::beginTransaction();
        try {
            $pricingStrategyRepository = $this->pricingStrategyRepository->delete($id);
            DB::commit();
            return $pricingStrategyRepository;
        } catch (Exception $e) {
            DB::rollBack();
            report($e);
            throw new InvalidArgumentException('Unable to delete strategy data');
        }
    }
}
