<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompetitorProductRequest;
use App\Services\CompetitorProductService;

class CompetitorProductController extends Controller
{
    /**
     * @var CompetitorProductService
     */
    protected CompetitorProductService $competitorProductService;

    /**
     * DummyModel Constructor
     *
     * @param CompetitorProductService $competitorProductService
     *
     */
    public function __construct(CompetitorProductService $competitorProductService)
    {
        $this->competitorProductService = $competitorProductService;
    }

    public function index(): \Illuminate\Contracts\View\View
    {
        $competitor_products = $this->competitorProductService->getAll();
        return view('competitor_products.index', compact('competitor_products'));
    }

    public function create(): \Illuminate\Contracts\View\View
    {
        return view('competitor_products.create');
    }

    public function store(CompetitorProductRequest $request): \Illuminate\Http\RedirectResponse
    {
        $this->competitorProductService->save($request->validated());
        return redirect()->route('competitor_products.index')->with('success', 'Created successfully');
    }

    public function show(int $id): \Illuminate\Contracts\View\View
    {
        $competitorProduct = $this->competitorProductService->getById($id);
        return view('competitor_products.show', compact('competitorProduct'));
    }

    public function edit(int $id): \Illuminate\Contracts\View\View
    {
        $competitorProduct = $this->competitorProductService->getById($id);
        return view('competitor_products.edit', compact('competitorProduct'));
    }

    public function update(CompetitorProductRequest $request, int $id): \Illuminate\Http\RedirectResponse
    {
        $this->competitorProductService->update($request->validated(), $id);
        return redirect()->route('competitor_products.index')->with('success', 'Updated successfully');
    }

    public function destroy(int $id): \Illuminate\Http\RedirectResponse
    {
        $this->competitorProductService->deleteById($id);
        return redirect()->route('competitor_products.index')->with('success', 'Deleted successfully');
    }
}
