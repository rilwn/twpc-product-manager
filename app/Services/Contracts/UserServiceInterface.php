<?php

declare(strict_types=1);

namespace App\Services\Contracts;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

interface UserServiceInterface
{
    public function getAllUsers(int $perPage = 15): LengthAwarePaginator;

    public function registerUser(array $data): User;

    public function blockUser(User $user): bool;

    public function unblockUser(User $user): bool;
}
