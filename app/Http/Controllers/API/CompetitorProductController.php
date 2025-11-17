<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompetitorProductRequest;
use App\Http\Resources\CompetitorProductResource;
use App\Services\CompetitorProductService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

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

    public function index(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        return CompetitorProductResource::collection($this->competitorProductService->getAll());
    }

    public function store(CompetitorProductRequest $request): CompetitorProductResource|\Illuminate\Http\JsonResponse
    {
        try {
            return new CompetitorProductResource($this->competitorProductService->save($request->validated()));
        } catch (\Exception $exception) {
            report($exception);
            return response()->json(['error' => 'There is an error.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(int $id): CompetitorProductResource
    {
        return CompetitorProductResource::make($this->competitorProductService->getById($id));
    }

    public function update(CompetitorProductRequest $request, int $id): CompetitorProductResource|\Illuminate\Http\JsonResponse
    {
        try {
            return new CompetitorProductResource($this->competitorProductService->update($request->validated(), $id));
        } catch (\Exception $exception) {
            report($exception);
            return response()->json(['error' => 'There is an error.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(int $id): \Illuminate\Http\JsonResponse
    {
        try {
            $this->competitorProductService->deleteById($id);
            return response()->json(['message' => 'Deleted successfully'], Response::HTTP_OK);
        } catch (\Exception $exception) {
            report($exception);
            return response()->json(['error' => 'There is an error.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
