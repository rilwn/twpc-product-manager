<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class UserRepository implements UserRepositoryInterface
{
    public function __construct(
        private readonly User $model
    ) {}

    public function allPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model
            ->withCount('products')
            ->where('is_admin', false)
            ->latest()
            ->paginate($perPage);
    }

    public function findById(int $id): ?User
    {
        return $this->model->find($id);
    }

    public function findByEmail(string $email): ?User
    {
        return $this->model->where('email', $email)->first();
    }

    public function create(array $data): User
    {
        return $this->model->create($data);
    }

    public function block(User $user): bool
    {
        return $user->update(['is_blocked' => true]);
    }

    public function unblock(User $user): bool
    {
        return $user->update(['is_blocked' => false]);
    }
}
