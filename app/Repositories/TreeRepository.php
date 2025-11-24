<?php

namespace App\Repositories;

use App\Models\Tree;
use Illuminate\Database\Eloquent\Collection;

class TreeRepository implements RepositoryInterface
{
    protected $model = Tree::class;

    public function all(): Collection
    {
        return Tree::with(['planter', 'donation'])->get();
    }

    public function findById(int $id): ?Tree
    {
        return Tree::with(['planter', 'donation', 'photos'])->find($id);
    }

    public function findByUser(int $userId): Collection
    {
        return Tree::where('planted_by', $userId)
            ->with(['donation', 'planter'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function create(array $data): Tree
    {
        return Tree::create($data);
    }

    public function update(int $id, array $data): Tree
    {
        $tree = Tree::find($id);
        $tree->update($data);
        return $tree->refresh();
    }

    public function delete(int $id): bool
    {
        return Tree::destroy($id) > 0;
    }

    public function countTrees(int $userId = null): int
    {
        $query = Tree::query();
        
        if ($userId) {
            $query->where('planted_by', $userId);
        }
        
        return $query->count();
    }

    public function countByStatus(string $status, int $userId = null): int
    {
        $query = Tree::where('status', $status);
        
        if ($userId) {
            $query->where('planted_by', $userId);
        }
        
        return $query->count();
    }

    public function searchTrees(string $search, int $userId = null)
    {
        $query = Tree::query();

        if ($userId) {
            $query->where('planted_by', $userId);
        }

        return $query->where(function ($q) use ($search) {
            $q->where('tree_type', 'like', '%' . $search . '%')
              ->orWhere('tree_code', 'like', '%' . $search . '%')
              ->orWhere('species', 'like', '%' . $search . '%');
        })->get();
    }

    public function findTreesWithDonation()
    {
        return Tree::with('donation')->whereNotNull('donation_id')->get();
    }

    public function getTreesByStatus(string $status)
    {
        return Tree::where('status', $status)->get();
    }
}
