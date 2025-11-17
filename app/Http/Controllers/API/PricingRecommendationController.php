<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\PricingRecommendationRequest;
use App\Http\Resources\PricingRecommendationResource;
use App\Services\PricingRecommendationService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PricingRecommendationController extends Controller
{
    /**
     * @var PricingRecommendationService
     */
    protected PricingRecommendationService $pricingRecommendationService;

    /**
     * DummyModel Constructor
     *
     * @param PricingRecommendationService $pricingRecommendationService
     *
     */
    public function __construct(PricingRecommendationService $pricingRecommendationService)
    {
        $this->pricingRecommendationService = $pricingRecommendationService;
    }

    public function index(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        return PricingRecommendationResource::collection($this->pricingRecommendationService->getAll());
    }

    public function store(PricingRecommendationRequest $request): PricingRecommendationResource|\Illuminate\Http\JsonResponse
    {
        try {
            return new PricingRecommendationResource($this->pricingRecommendationService->save($request->validated()));
        } catch (\Exception $exception) {
            report($exception);
            return response()->json(['error' => 'There is an error.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(int $id): PricingRecommendationResource
    {
        return PricingRecommendationResource::make($this->pricingRecommendationService->getById($id));
    }

    public function update(PricingRecommendationRequest $request, int $id): PricingRecommendationResource|\Illuminate\Http\JsonResponse
    {
        try {
            return new PricingRecommendationResource($this->pricingRecommendationService->update($request->validated(), $id));
        } catch (\Exception $exception) {
            report($exception);
            return response()->json(['error' => 'There is an error.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(int $id): \Illuminate\Http\JsonResponse
    {
        try {
            $this->pricingRecommendationService->deleteById($id);
            return response()->json(['message' => 'Deleted successfully'], Response::HTTP_OK);
        } catch (\Exception $exception) {
            report($exception);
            return response()->json(['error' => 'There is an error.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
