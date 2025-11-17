<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\PricingStrategyRequest;
use App\Services\PricingStrategyService;

class PricingStrategyController extends Controller
{
    /**
     * @var PricingStrategyService
     */
    protected PricingStrategyService $pricingStrategyService;

    /**
     * DummyModel Constructor
     *
     * @param PricingStrategyService $pricingStrategyService
     *
     */
    public function __construct(PricingStrategyService $pricingStrategyService)
    {
        $this->pricingStrategyService = $pricingStrategyService;
    }

    public function index(): \Illuminate\Contracts\View\View
    {
        $pricing_strategies = $this->pricingStrategyService->getAll();
        return view('pricing_strategies.index', compact('pricing_strategies'));
    }

    public function create(): \Illuminate\Contracts\View\View
    {
        return view('pricing_strategies.create');
    }

    public function store(PricingStrategyRequest $request): \Illuminate\Http\RedirectResponse
    {
        $this->pricingStrategyService->save($request->validated());
        return redirect()->route('pricing_strategies.index')->with('success', 'Created successfully');
    }

    public function show(int $id): \Illuminate\Contracts\View\View
    {
        $pricingStrategy = $this->pricingStrategyService->getById($id);
        return view('pricing_strategies.show', compact('pricingStrategy'));
    }

    public function edit(int $id): \Illuminate\Contracts\View\View
    {
        $pricingStrategy = $this->pricingStrategyService->getById($id);
        return view('pricing_strategies.edit', compact('pricingStrategy'));
    }

    public function update(PricingStrategyRequest $request, int $id): \Illuminate\Http\RedirectResponse
    {
        $this->pricingStrategyService->update($request->validated(), $id);
        return redirect()->route('pricing_strategies.index')->with('success', 'Updated successfully');
    }

    public function destroy(int $id): \Illuminate\Http\RedirectResponse
    {
        $this->pricingStrategyService->deleteById($id);
        return redirect()->route('pricing_strategies.index')->with('success', 'Deleted successfully');
    }
}
