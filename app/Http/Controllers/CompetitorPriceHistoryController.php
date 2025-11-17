<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompetitorPriceHistoryRequest;
use App\Services\CompetitorPriceHistoryService;

class CompetitorPriceHistoryController extends Controller
{
    /**
     * @var CompetitorPriceHistoryService
     */
    protected CompetitorPriceHistoryService $competitorPriceHistoryService;

    /**
     * DummyModel Constructor
     *
     * @param CompetitorPriceHistoryService $competitorPriceHistoryService
     *
     */
    public function __construct(CompetitorPriceHistoryService $competitorPriceHistoryService)
    {
        $this->competitorPriceHistoryService = $competitorPriceHistoryService;
    }

    public function index(): \Illuminate\Contracts\View\View
    {
        $competitor_price_histories = $this->competitorPriceHistoryService->getAll();
        return view('competitor_price_histories.index', compact('competitor_price_histories'));
    }

    public function create(): \Illuminate\Contracts\View\View
    {
        return view('competitor_price_histories.create');
    }

    public function store(CompetitorPriceHistoryRequest $request): \Illuminate\Http\RedirectResponse
    {
        $this->competitorPriceHistoryService->save($request->validated());
        return redirect()->route('competitor_price_histories.index')->with('success', 'Created successfully');
    }

    public function show(int $id): \Illuminate\Contracts\View\View
    {
        $competitorPriceHistory = $this->competitorPriceHistoryService->getById($id);
        return view('competitor_price_histories.show', compact('competitorPriceHistory'));
    }

    public function edit(int $id): \Illuminate\Contracts\View\View
    {
        $competitorPriceHistory = $this->competitorPriceHistoryService->getById($id);
        return view('competitor_price_histories.edit', compact('competitorPriceHistory'));
    }

    public function update(CompetitorPriceHistoryRequest $request, int $id): \Illuminate\Http\RedirectResponse
    {
        $this->competitorPriceHistoryService->update($request->validated(), $id);
        return redirect()->route('competitor_price_histories.index')->with('success', 'Updated successfully');
    }

    public function destroy(int $id): \Illuminate\Http\RedirectResponse
    {
        $this->competitorPriceHistoryService->deleteById($id);
        return redirect()->route('competitor_price_histories.index')->with('success', 'Deleted successfully');
    }
}
