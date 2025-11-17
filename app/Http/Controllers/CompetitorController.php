<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompetitorRequest;
use App\Services\CompetitorService;

class CompetitorController extends Controller
{
    /**
     * @var CompetitorService
     */
    protected CompetitorService $competitorService;

    /**
     * DummyModel Constructor
     *
     * @param CompetitorService $competitorService
     *
     */
    public function __construct(CompetitorService $competitorService)
    {
        $this->competitorService = $competitorService;
    }

    public function index(): \Illuminate\Contracts\View\View
    {
        $competitors = $this->competitorService->getAll();
        return view('competitors.index', compact('competitors'));
    }

    public function create(): \Illuminate\Contracts\View\View
    {
        return view('competitors.create');
    }

    public function store(CompetitorRequest $request): \Illuminate\Http\RedirectResponse
    {
        $this->competitorService->save($request->validated());
        return redirect()->route('competitors.index')->with('success', 'Created successfully');
    }

    public function show(int $id): \Illuminate\Contracts\View\View
    {
        $competitor = $this->competitorService->getById($id);
        return view('competitors.show', compact('competitor'));
    }

//    public function edit(int $id): \Illuminate\Contracts\View\View
//    {
//        $competitor = $this->competitorService->getById($id);
//        return view('competitors.edit', compact('competitor'));
//    }
//
//    public function update(CompetitorRequest $request, int $id): \Illuminate\Http\RedirectResponse
//    {
//        $this->competitorService->update($request->validated(), $id);
//        return redirect()->route('competitors.index')->with('success', 'Updated successfully');
//    }

    public function destroy(int $id): \Illuminate\Http\RedirectResponse
    {
        $this->competitorService->deleteById($id);
        return redirect()->route('competitors.index')->with('success', 'Deleted successfully');
    }
}
