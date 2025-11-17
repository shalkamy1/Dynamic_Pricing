<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\RetailerRequest;
use App\Services\RetailerService;

class RetailerController extends Controller
{
    /**
     * @var RetailerService
     */
    protected RetailerService $retailerService;

    /**
     * DummyModel Constructor
     *
     * @param RetailerService $retailerService
     *
     */
    public function __construct(RetailerService $retailerService)
    {
        $this->retailerService = $retailerService;
    }

    public function index(): \Illuminate\Contracts\View\View
    {
        $retailers = $this->retailerService->getAll();
        return view('retailers.index', compact('retailers'));
    }

    public function create(): \Illuminate\Contracts\View\View
    {
        return view('retailers.create');
    }

    public function store(RetailerRequest $request): \Illuminate\Http\RedirectResponse
    {
        $this->retailerService->save($request->validated());
        return redirect()->route('retailers.index')->with('success', 'Created successfully');
    }

    public function show(int $id): \Illuminate\Contracts\View\View
    {
        $retailer = $this->retailerService->getById($id);
        return view('retailers.show', compact('retailer'));
    }

    public function edit(int $id): \Illuminate\Contracts\View\View
    {
        $retailer = $this->retailerService->getById($id);
        return view('retailers.edit', compact('retailer'));
    }

    public function update(RetailerRequest $request, int $id): \Illuminate\Http\RedirectResponse
    {
        $this->retailerService->update($request->validated(), $id);
        return redirect()->route('retailers.index')->with('success', 'Updated successfully');
    }

    public function destroy(int $id): \Illuminate\Http\RedirectResponse
    {
        $this->retailerService->deleteById($id);
        return redirect()->route('retailers.index')->with('success', 'Deleted successfully');
    }
}
