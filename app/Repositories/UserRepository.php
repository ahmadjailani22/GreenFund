<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class UserRepository implements RepositoryInterface
{
    protected $model = User::class;

    public function all(): Collection
    {
        return User::all();
    }

    public function findById(int $id): ?User
    {
        return User::with(['donasis', 'trees'])->find($id);
    }

    public function create(array $data): User
    {
        return User::create($data);
    }

    public function update(int $id, array $data): User
    {
        $user = User::find($id);
        $user->update($data);
        return $user->refresh();
    }

    public function delete(int $id): bool
    {
        return User::destroy($id) > 0;
    }

    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    public function findByUsername(string $username): ?User
    {
        return User::where('username', $username)->first();
    }

    public function getUsersByRole(string $role): Collection
    {
        return User::where('role', $role)->get();
    }

    public function countUsers(): int
    {
        return User::count();
    }

    public function countUsersByRole(string $role): int
    {
        return User::where('role', $role)->count();
    }

    public function searchUsers(string $search): Collection
    {
        return User::where('username', 'like', '%' . $search . '%')
            ->orWhere('email', 'like', '%' . $search . '%')
            ->get();
    }
}
