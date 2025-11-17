<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\PricingRecommendationRequest;
use App\Services\PricingRecommendationService;

class PricingRecommendationController extends Controller
{
    /**
     * @var PricingRecommendationService
     */
    protected PricingRecommendationService $pricingRecommendationService;

    /**
     * DummyModel Constructor
     *
     * @param PricingRecommendationService $pricingRecommendationService
     *
     */
    public function __construct(PricingRecommendationService $pricingRecommendationService)
    {
        $this->pricingRecommendationService = $pricingRecommendationService;
    }

    public function index(): \Illuminate\Contracts\View\View
    {
        $pricing_recommendations = $this->pricingRecommendationService->getAll();
        return view('pricing_recommendations.index', compact('pricing_recommendations'));
    }

    public function create(): \Illuminate\Contracts\View\View
    {
        return view('pricing_recommendations.create');
    }

    public function store(PricingRecommendationRequest $request): \Illuminate\Http\RedirectResponse
    {
        $this->pricingRecommendationService->save($request->validated());
        return redirect()->route('pricing_recommendations.index')->with('success', 'Created successfully');
    }

    public function show(int $id): \Illuminate\Contracts\View\View
    {
        $pricingRecommendation = $this->pricingRecommendationService->getById($id);
        return view('pricing_recommendations.show', compact('pricingRecommendation'));
    }

    public function edit(int $id): \Illuminate\Contracts\View\View
    {
        $pricingRecommendation = $this->pricingRecommendationService->getById($id);
        return view('pricing_recommendations.edit', compact('pricingRecommendation'));
    }

    public function update(PricingRecommendationRequest $request, int $id): \Illuminate\Http\RedirectResponse
    {
        $this->pricingRecommendationService->update($request->validated(), $id);
        return redirect()->route('pricing_recommendations.index')->with('success', 'Updated successfully');
    }

    public function destroy(int $id): \Illuminate\Http\RedirectResponse
    {
        $this->pricingRecommendationService->deleteById($id);
        return redirect()->route('pricing_recommendations.index')->with('success', 'Deleted successfully');
    }
}
