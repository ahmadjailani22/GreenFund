<?php

namespace App\Services;

use App\Models\Donasi;
use App\Repositories\DonationRepository;
use App\Mail\DonationApproved;
use Illuminate\Support\Facades\Mail;

class DonationService
{
    protected DonationRepository $donationRepository;

    public function __construct(DonationRepository $donationRepository)
    {
        $this->donationRepository = $donationRepository;
    }

    public function getAllDonations()
    {
        return $this->donationRepository->all();
    }

    public function getDonationById(int $id): ?Donasi
    {
        return $this->donationRepository->findById($id);
    }

    public function getUserDonations(int $userId)
    {
        return $this->donationRepository->findByUser($userId);
    }

    public function createDonation(array $data): Donasi
    {
        $donation = $this->donationRepository->create($data);
        
        $donation->status = 'pending';
        $donation->save();

        return $donation;
    }

    public function approveDonation(int $id): Donasi
    {
        $donation = $this->donationRepository->findById($id);

        if (!$donation) {
            throw new \Exception('Donation not found');
        }

        $donation = $this->donationRepository->update($id, [
            'status' => 'approved'
        ]);

        $this->sendApprovalEmail($donation);

        return $donation;
    }

    public function rejectDonation(int $id, string $reason = null): Donasi
    {
        return $this->donationRepository->update($id, [
            'status' => 'rejected',
            'reason' => $reason
        ]);
    }

    public function getDonationStatistics(int $userId = null)
    {
        return [
            'total_donations' => $this->donationRepository->countDonationsByUser($userId),
            'total_amount' => $this->donationRepository->getTotalAmount($userId),
            'pending_count' => $this->donationRepository->countByStatus('pending'),
            'approved_count' => $this->donationRepository->countByStatus('approved'),
            'rejected_count' => $this->donationRepository->countByStatus('rejected'),
        ];
    }

    protected function sendApprovalEmail(Donasi $donation): void
    {
        if ($donation->user && $donation->user->email) {
            Mail::to($donation->user->email)->send(new DonationApproved($donation));
        }
    }

    public function calculateDonationImpact(Donasi $donation): array
    {
        return [
            'trees_planted' => ceil($donation->amount / 50000),
            'co2_absorbed' => ceil($donation->amount / 50000) * 20,
            'area_greened' => ceil($donation->amount / 50000) * 10,
        ];
    }
}
