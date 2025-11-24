<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DonationResource;
use App\Http\Requests\StoreDonationRequest;
use App\Services\DonationService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class DonationApiController extends Controller
{
    use ApiResponse;

    protected DonationService $donationService;

    public function __construct(DonationService $donationService)
    {
        $this->donationService = $donationService;
    }

    public function index(): JsonResponse
    {
        try {
            $donations = $this->donationService->getAllDonations();
            return $this->successResponse(
                DonationResource::collection($donations),
                'Donations retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $donation = $this->donationService->getDonationById($id);

            if (!$donation) {
                return $this->notFoundResponse('Donation not found');
            }

            return $this->successResponse(
                new DonationResource($donation),
                'Donation retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function store(StoreDonationRequest $request): JsonResponse
    {
        try {
            $donation = $this->donationService->createDonation($request->validated());

            return $this->successResponse(
                new DonationResource($donation),
                'Donation created successfully',
                201
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function approve(int $id): JsonResponse
    {
        try {
            $donation = $this->donationService->approveDonation($id);

            return $this->successResponse(
                new DonationResource($donation),
                'Donation approved successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function reject(int $id): JsonResponse
    {
        try {
            $reason = request()->input('reason', 'No reason provided');
            $donation = $this->donationService->rejectDonation($id, $reason);

            return $this->successResponse(
                new DonationResource($donation),
                'Donation rejected successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function getUserDonations(int $userId): JsonResponse
    {
        try {
            $donations = $this->donationService->getUserDonations($userId);

            return $this->successResponse(
                DonationResource::collection($donations),
                'User donations retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function statistics(int $userId = null): JsonResponse
    {
        try {
            $stats = $this->donationService->getDonationStatistics($userId);

            return $this->successResponse(
                $stats,
                'Statistics retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    public function impact(int $donationId): JsonResponse
    {
        try {
            $donation = $this->donationService->getDonationById($donationId);

            if (!$donation) {
                return $this->notFoundResponse('Donation not found');
            }

            $impact = $this->donationService->calculateDonationImpact($donation);

            return $this->successResponse(
                $impact,
                'Donation impact calculated successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
}
