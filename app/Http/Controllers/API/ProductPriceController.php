<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductPriceRequest;
use App\Http\Resources\ProductPriceResource;
use App\Services\ProductPriceService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProductPriceController extends Controller
{
    /**
     * @var ProductPriceService
     */
    protected ProductPriceService $productPriceService;

    /**
     * DummyModel Constructor
     *
     * @param ProductPriceService $productPriceService
     *
     */
    public function __construct(ProductPriceService $productPriceService)
    {
        $this->productPriceService = $productPriceService;
    }

    public function index(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        return ProductPriceResource::collection($this->productPriceService->getAll());
    }

    public function store(ProductPriceRequest $request): ProductPriceResource|\Illuminate\Http\JsonResponse
    {
        try {
            return new ProductPriceResource($this->productPriceService->save($request->validated()));
        } catch (\Exception $exception) {
            report($exception);
            return response()->json(['error' => 'There is an error.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(int $id): ProductPriceResource
    {
        return ProductPriceResource::make($this->productPriceService->getById($id));
    }

    public function update(ProductPriceRequest $request, int $id): ProductPriceResource|\Illuminate\Http\JsonResponse
    {
        try {
            return new ProductPriceResource($this->productPriceService->update($request->validated(), $id));
        } catch (\Exception $exception) {
            report($exception);
            return response()->json(['error' => 'There is an error.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(int $id): \Illuminate\Http\JsonResponse
    {
        try {
            $this->productPriceService->deleteById($id);
            return response()->json(['message' => 'Deleted successfully'], Response::HTTP_OK);
        } catch (\Exception $exception) {
            report($exception);
            return response()->json(['error' => 'There is an error.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
