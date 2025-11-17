<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\RetailerRequest;
use App\Http\Resources\RetailerResource;
use App\Services\RetailerService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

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

    public function index(): \Illuminate\Http\Resources\Json\AnonymousResourceCollection
    {
        return RetailerResource::collection($this->retailerService->getAll());
    }

    public function store(RetailerRequest $request): RetailerResource|\Illuminate\Http\JsonResponse
    {
        try {
            return new RetailerResource($this->retailerService->save($request->validated()));
        } catch (\Exception $exception) {
            report($exception);
            return response()->json(['error' => 'There is an error.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(int $id): RetailerResource
    {
        return RetailerResource::make($this->retailerService->getById($id));
    }

    public function update(RetailerRequest $request, int $id): RetailerResource|\Illuminate\Http\JsonResponse
    {
        try {
            return new RetailerResource($this->retailerService->update($request->validated(), $id));
        } catch (\Exception $exception) {
            report($exception);
            return response()->json(['error' => 'There is an error.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(int $id): \Illuminate\Http\JsonResponse
    {
        try {
            $this->retailerService->deleteById($id);
            return response()->json(['message' => 'Deleted successfully'], Response::HTTP_OK);
        } catch (\Exception $exception) {
            report($exception);
            return response()->json(['error' => 'There is an error.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
