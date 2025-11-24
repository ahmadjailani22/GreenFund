<?php

namespace App\Services;

use App\Models\Tree;
use App\Repositories\TreeRepository;
use Illuminate\Support\Facades\Storage;

class TreeService
{
    protected TreeRepository $treeRepository;

    public function __construct(TreeRepository $treeRepository)
    {
        $this->treeRepository = $treeRepository;
    }

    public function getAllTrees()
    {
        return $this->treeRepository->all();
    }

    public function getTreeById(int $id): ?Tree
    {
        return $this->treeRepository->findById($id);
    }

    public function getTreesByUser(int $userId)
    {
        return $this->treeRepository->findByUser($userId);
    }

    public function createTree(array $data): Tree
    {
        if (isset($data['image'])) {
            $data['image'] = $this->storeImage($data['image']);
        }

        return $this->treeRepository->create($data);
    }

    public function updateTree(int $id, array $data): Tree
    {
        $tree = $this->treeRepository->findById($id);

        if (!$tree) {
            throw new \Exception('Tree not found');
        }

        if (isset($data['image'])) {
            $this->deleteImage($tree->image);
            $data['image'] = $this->storeImage($data['image']);
        }

        return $this->treeRepository->update($id, $data);
    }

    public function deleteTree(int $id): bool
    {
        $tree = $this->treeRepository->findById($id);

        if (!$tree) {
            throw new \Exception('Tree not found');
        }

        if ($tree->image) {
            $this->deleteImage($tree->image);
        }

        return $this->treeRepository->delete($id);
    }

    public function storeImage($imageFile): string
    {
        return $imageFile->store('trees', 'public');
    }

    public function deleteImage(?string $imagePath): bool
    {
        if ($imagePath) {
            return Storage::disk('public')->delete($imagePath);
        }
        return false;
    }

    public function getStatistics(int $userId = null)
    {
        return [
            'total_trees' => $this->treeRepository->countTrees($userId),
            'approved_trees' => $this->treeRepository->countByStatus('approved', $userId),
            'planted_trees' => $this->treeRepository->countByStatus('planted', $userId),
        ];
    }
}
