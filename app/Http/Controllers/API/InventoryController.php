<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\InventoryRequest;
use App\Http\Resources\InventoryResource;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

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

    public function index(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        return InventoryResource::collection($this->inventoryService->getAll());
    }

    public function store(InventoryRequest $request): InventoryResource|\Illuminate\Http\JsonResponse
    {
        try {
            return new InventoryResource($this->inventoryService->save($request->validated()));
        } catch (\Exception $exception) {
            report($exception);
            return response()->json(['error' => 'There is an error.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(int $id): InventoryResource
    {
        return InventoryResource::make($this->inventoryService->getById($id));
    }

    public function update(InventoryRequest $request, int $id): InventoryResource|\Illuminate\Http\JsonResponse
    {
        try {
            return new InventoryResource($this->inventoryService->update($request->validated(), $id));
        } catch (\Exception $exception) {
            report($exception);
            return response()->json(['error' => 'There is an error.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(int $id): \Illuminate\Http\JsonResponse
    {
        try {
            $this->inventoryService->deleteById($id);
            return response()->json(['message' => 'Deleted successfully'], Response::HTTP_OK);
        } catch (\Exception $exception) {
            report($exception);
            return response()->json(['error' => 'There is an error.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
