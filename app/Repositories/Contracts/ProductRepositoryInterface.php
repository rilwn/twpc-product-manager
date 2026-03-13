<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductRepositoryInterface
{
    public function allPaginated(int $perPage = 15): LengthAwarePaginator;

    public function forUserPaginated(int $userId, int $perPage = 15): LengthAwarePaginator;

    public function findById(string $id): ?Product;

    public function create(array $data): Product;

    public function update(Product $product, array $data): Product;

    public function delete(Product $product): bool;
}
