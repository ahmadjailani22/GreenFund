<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TreeResource;
use App\Http\Requests\StoreTreeRequest;
use App\Http\Requests\UpdateTreeRequest;
use App\Services\TreeService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class TreeApiController extends Controller
{
    use ApiResponse;

    protected TreeService $treeService;

    public function __construct(TreeService $treeService)
    {
        $this->treeService = $treeService;
    }

    public function index(): JsonResponse
    {
        try {
            $trees = $this->treeService->getAllTrees();
            return $this->successResponse(
                TreeResource::collection($trees),
                'Trees retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $tree = $this->treeService->getTreeById($id);

            if (!$tree) {
                return $this->notFoundResponse('Tree not found');
            }

            return $this->successResponse(
                new TreeResource($tree),
                'Tree retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function store(StoreTreeRequest $request): JsonResponse
    {
        try {
            $tree = $this->treeService->createTree($request->validated());

            return $this->successResponse(
                new TreeResource($tree),
                'Tree created successfully',
                201
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function update(UpdateTreeRequest $request, int $id): JsonResponse
    {
        try {
            $tree = $this->treeService->updateTree($id, $request->validated());

            return $this->successResponse(
                new TreeResource($tree),
                'Tree updated successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->treeService->deleteTree($id);

            return $this->successResponse(
                null,
                'Tree deleted successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function getUserTrees(int $userId): JsonResponse
    {
        try {
            $trees = $this->treeService->getTreesByUser($userId);

            return $this->successResponse(
                TreeResource::collection($trees),
                'User trees retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function statistics(int $userId = null): JsonResponse
    {
        try {
            $stats = $this->treeService->getStatistics($userId);

            return $this->successResponse(
                $stats,
                'Statistics retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
}
