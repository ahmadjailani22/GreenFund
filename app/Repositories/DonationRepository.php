<?php

namespace App\Repositories;

use App\Models\Donasi;
use Illuminate\Database\Eloquent\Collection;

class DonationRepository implements RepositoryInterface
{
    protected $model = Donasi::class;

    public function all(): Collection
    {
        return Donasi::with(['user', 'tree'])->get();
    }

    public function findById(int $id): ?Donasi
    {
        return Donasi::with(['user', 'tree'])->find($id);
    }

    public function create(array $data): Donasi
    {
        return Donasi::create($data);
    }

    public function update(int $id, array $data): Donasi
    {
        $donation = Donasi::find($id);
        $donation->update($data);
        return $donation->refresh();
    }

    public function delete(int $id): bool
    {
        return Donasi::destroy($id) > 0;
    }

    public function findByUser(int $userId): Collection
    {
        return Donasi::where('user_id', $userId)
            ->with(['tree'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function findByStatus(string $status): Collection
    {
        return Donasi::where('status', $status)
            ->with(['user', 'tree'])
            ->get();
    }

    public function getTotalAmount(int $userId = null): float
    {
        $query = Donasi::query();

        if ($userId) {
            $query->where('user_id', $userId);
        }

        return $query->sum('amount');
    }

    public function countByStatus(string $status): int
    {
        return Donasi::where('status', $status)->count();
    }

    public function countDonationsByUser(int $userId): int
    {
        return Donasi::where('user_id', $userId)->count();
    }
}
