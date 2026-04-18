<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;

class UserService
{
    /**
     * Get all users with optional pagination.
     */
    public function getAllUsers(?int $perPage = null): Collection|LengthAwarePaginator
    {
        $query = User::query()->orderBy('created_at', 'desc');

        return $perPage ? $query->paginate($perPage) : $query->get();
    }

    /**
     * Find user by ID.
     */
    public function findUser(int $id): ?User
    {
        return User::find($id);
    }

    /**
     * Find user by email.
     */
    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    /**
     * Create a new user.
     */
    public function createUser(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }

    /**
     * Update existing user.
     */
    public function updateUser(User $user, array $data): User
    {
        $updateData = [];

        if (isset($data['name'])) {
            $updateData['name'] = $data['name'];
        }

        if (isset($data['email'])) {
            $updateData['email'] = $data['email'];
        }

        if (isset($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $user->update($updateData);

        return $user->fresh();
    }

    /**
     * Delete user.
     */
    public function deleteUser(User $user): bool
    {
        return $user->delete();
    }

    /**
     * Search users by name or email.
     */
    public function searchUsers(string $query, ?int $perPage = null): Collection|LengthAwarePaginator
    {
        $searchQuery = User::query()
            ->where('name', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->orderBy('created_at', 'desc');

        return $perPage ? $searchQuery->paginate($perPage) : $searchQuery->get();
    }

    /**
     * Get active users count.
     */
    public function getActiveUsersCount(): int
    {
        return User::whereNotNull('email_verified_at')->count();
    }

    /**
     * Verify user email.
     */
    public function verifyEmail(User $user): User
    {
        $user->email_verified_at = now();
        $user->save();

        return $user;
    }
}
