<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\PricingStrategyRequest;
use App\Http\Resources\PricingStrategyResource;
use App\Services\PricingStrategyService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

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

    public function index(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        return PricingStrategyResource::collection($this->pricingStrategyService->getAll());
    }

    public function store(PricingStrategyRequest $request): PricingStrategyResource|\Illuminate\Http\JsonResponse
    {
        try {
            return new PricingStrategyResource($this->pricingStrategyService->save($request->validated()));
        } catch (\Exception $exception) {
            report($exception);
            return response()->json(['error' => 'There is an error.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(int $id): PricingStrategyResource
    {
        return PricingStrategyResource::make($this->pricingStrategyService->getById($id));
    }

    public function update(PricingStrategyRequest $request, int $id): PricingStrategyResource|\Illuminate\Http\JsonResponse
    {
        try {
            return new PricingStrategyResource($this->pricingStrategyService->update($request->validated(), $id));
        } catch (\Exception $exception) {
            report($exception);
            return response()->json(['error' => 'There is an error.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(int $id): \Illuminate\Http\JsonResponse
    {
        try {
            $this->pricingStrategyService->deleteById($id);
            return response()->json(['message' => 'Deleted successfully'], Response::HTTP_OK);
        } catch (\Exception $exception) {
            report($exception);
            return response()->json(['error' => 'There is an error.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
