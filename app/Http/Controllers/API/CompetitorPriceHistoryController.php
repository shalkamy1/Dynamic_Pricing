<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompetitorPriceHistoryRequest;
use App\Http\Resources\CompetitorPriceHistoryResource;
use App\Services\CompetitorPriceHistoryService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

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

    public function index(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        return CompetitorPriceHistoryResource::collection($this->competitorPriceHistoryService->getAll());
    }

    public function store(CompetitorPriceHistoryRequest $request): CompetitorPriceHistoryResource|\Illuminate\Http\JsonResponse
    {
        try {
            return new CompetitorPriceHistoryResource($this->competitorPriceHistoryService->save($request->validated()));
        } catch (\Exception $exception) {
            report($exception);
            return response()->json(['error' => 'There is an error.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(int $id): CompetitorPriceHistoryResource
    {
        return CompetitorPriceHistoryResource::make($this->competitorPriceHistoryService->getById($id));
    }

    public function update(CompetitorPriceHistoryRequest $request, int $id): CompetitorPriceHistoryResource|\Illuminate\Http\JsonResponse
    {
        try {
            return new CompetitorPriceHistoryResource($this->competitorPriceHistoryService->update($request->validated(), $id));
        } catch (\Exception $exception) {
            report($exception);
            return response()->json(['error' => 'There is an error.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(int $id): \Illuminate\Http\JsonResponse
    {
        try {
            $this->competitorPriceHistoryService->deleteById($id);
            return response()->json(['message' => 'Deleted successfully'], Response::HTTP_OK);
        } catch (\Exception $exception) {
            report($exception);
            return response()->json(['error' => 'There is an error.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
