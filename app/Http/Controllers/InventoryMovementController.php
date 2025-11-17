<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\InventoryMovementRequest;
use App\Services\InventoryMovementService;

class InventoryMovementController extends Controller
{
    /**
     * @var InventoryMovementService
     */
    protected InventoryMovementService $inventoryMovementService;

    /**
     * DummyModel Constructor
     *
     * @param InventoryMovementService $inventoryMovementService
     *
     */
    public function __construct(InventoryMovementService $inventoryMovementService)
    {
        $this->inventoryMovementService = $inventoryMovementService;
    }

    public function index(): \Illuminate\Contracts\View\View
    {
        $inventory_movements = $this->inventoryMovementService->getAll();
        return view('inventory_movements.index', compact('inventory_movements'));
    }

    public function create(): \Illuminate\Contracts\View\View
    {
        return view('inventory_movements.create');
    }

    public function store(InventoryMovementRequest $request): \Illuminate\Http\RedirectResponse
    {
        $this->inventoryMovementService->save($request->validated());
        return redirect()->route('inventory_movements.index')->with('success', 'Created successfully');
    }

    public function show(int $id): \Illuminate\Contracts\View\View
    {
        $inventoryMovement = $this->inventoryMovementService->getById($id);
        return view('inventory_movements.show', compact('inventoryMovement'));
    }

    public function edit(int $id): \Illuminate\Contracts\View\View
    {
        $inventoryMovement = $this->inventoryMovementService->getById($id);
        return view('inventory_movements.edit', compact('inventoryMovement'));
    }

    public function update(InventoryMovementRequest $request, int $id): \Illuminate\Http\RedirectResponse
    {
        $this->inventoryMovementService->update($request->validated(), $id);
        return redirect()->route('inventory_movements.index')->with('success', 'Updated successfully');
    }

    public function destroy(int $id): \Illuminate\Http\RedirectResponse
    {
        $this->inventoryMovementService->deleteById($id);
        return redirect()->route('inventory_movements.index')->with('success', 'Deleted successfully');
    }
}
