<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\InventoryRequest;
use App\Models\Product;
use App\Services\InventoryService;

class InventoryController extends Controller
{
    /**
     * @var InventoryService
     */
    protected InventoryService $inventoryService;

    /**
     * DummyModel Constructor
     *
     * @param InventoryService $inventoryService
     *
     */
    public function __construct(InventoryService $inventoryService)
    {
        $this->inventoryService = $inventoryService;
    }

    public function index(): \Illuminate\Contracts\View\View
    {
        $inventories = $this->inventoryService->getAll();
        return view('inventories.index', compact('inventories'));
    }

    public function create(): \Illuminate\Contracts\View\View
    {
        $products=Product::all();
        return view('inventories.create' ,compact('products'));
    }

    public function store(InventoryRequest $request): \Illuminate\Http\RedirectResponse
    {
        $this->inventoryService->save($request->validated());

        return redirect()->route('inventories.index')->with('success', 'Created successfully');
    }

    public function show(int $id): \Illuminate\Contracts\View\View
    {
        $inventory = $this->inventoryService->getById($id);
        return view('inventories.show', compact('inventory'));
    }

    public function edit(int $id): \Illuminate\Contracts\View\View
    {
        $inventory = $this->inventoryService->getById($id);
        return view('inventories.edit', compact('inventory'));
    }

    public function update(InventoryRequest $request, int $id): \Illuminate\Http\RedirectResponse
    {
        $this->inventoryService->update($request->validated(), $id);
        return redirect()->route('inventories.index')->with('success', 'Updated successfully');
    }

    public function destroy(int $id): \Illuminate\Http\RedirectResponse
    {
        $this->inventoryService->deleteById($id);
        return redirect()->route('inventories.index')->with('success', 'Deleted successfully');
    }
}
