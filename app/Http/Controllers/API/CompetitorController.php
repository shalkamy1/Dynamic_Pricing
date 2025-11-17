<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompetitorRequest;
use App\Http\Resources\CompetitorResource;
use App\Services\CompetitorService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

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

    public function index(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        return CompetitorResource::collection($this->competitorService->getAll());
    }

    public function store(CompetitorRequest $request): CompetitorResource|\Illuminate\Http\JsonResponse
    {
        try {
            return new CompetitorResource($this->competitorService->save($request->validated()));
        } catch (\Exception $exception) {
            report($exception);
            return response()->json(['error' => 'There is an error.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(int $id): CompetitorResource
    {
        return CompetitorResource::make($this->competitorService->getById($id));
    }

    public function update(CompetitorRequest $request, int $id): CompetitorResource|\Illuminate\Http\JsonResponse
    {
        try {
            return new CompetitorResource($this->competitorService->update($request->validated(), $id));
        } catch (\Exception $exception) {
            report($exception);
            return response()->json(['error' => 'There is an error.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(int $id): \Illuminate\Http\JsonResponse
    {
        try {
            $this->competitorService->deleteById($id);
            return response()->json(['message' => 'Deleted successfully'], Response::HTTP_OK);
        } catch (\Exception $exception) {
            report($exception);
            return response()->json(['error' => 'There is an error.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
