<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserService
{
    protected UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function getAllUsers()
    {
        return $this->userRepository->all();
    }

    public function getUserById(int $id): ?User
    {
        return $this->userRepository->findById($id);
    }

    public function getUserByEmail(string $email): ?User
    {
        return $this->userRepository->findByEmail($email);
    }

    public function getUserByUsername(string $username): ?User
    {
        return $this->userRepository->findByUsername($username);
    }

    public function createUser(array $data): User
    {
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $data['role'] = $data['role'] ?? 'donor';

        return $this->userRepository->create($data);
    }

    public function updateUser(int $id, array $data): User
    {
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        return $this->userRepository->update($id, $data);
    }

    public function updateUserPhoto(int $id, $photoFile): User
    {
        $user = $this->userRepository->findById($id);

        if (!$user) {
            throw new \Exception('User not found');
        }

        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
        }

        $photoPath = $photoFile->store('profile', 'public');

        return $this->userRepository->update($id, ['photo' => $photoPath]);
    }

    public function deleteUser(int $id): bool
    {
        $user = $this->userRepository->findById($id);

        if (!$user) {
            throw new \Exception('User not found');
        }

        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
        }

        return $this->userRepository->delete($id);
    }

    public function getUsersByRole(string $role)
    {
        return $this->userRepository->getUsersByRole($role);
    }

    public function getUserStatistics(int $userId = null)
    {
        if ($userId) {
            $user = $this->userRepository->findById($userId);

            if (!$user) {
                throw new \Exception('User not found');
            }

            return [
                'username' => $user->username,
                'email' => $user->email,
                'role' => $user->role,
                'total_donations' => $user->donasis()->count(),
                'total_donated' => $user->donasis()->sum('amount'),
                'trees_planted' => $user->trees()->count(),
                'created_at' => $user->created_at,
            ];
        }

        return [
            'total_users' => $this->userRepository->countUsers(),
            'donors' => $this->userRepository->countUsersByRole('donor'),
            'admins' => $this->userRepository->countUsersByRole('admin'),
        ];
    }

    public function searchUsers(string $search)
    {
        return $this->userRepository->searchUsers($search);
    }

    public function validateCredentials(string $email, string $password): bool
    {
        $user = $this->userRepository->findByEmail($email);

        if (!$user) {
            return false;
        }

        return Hash::check($password, $user->password);
    }
}
