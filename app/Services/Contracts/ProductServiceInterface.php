<?php

declare(strict_types=1);

namespace App\Services\Contracts;

use App\Models\Product;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductServiceInterface
{
    public function getAllProducts(int $perPage = 15): LengthAwarePaginator;

    public function getUserProducts(User $user, int $perPage = 15): LengthAwarePaginator;

    public function createProduct(User $user, array $data): Product;

    public function updateProduct(Product $product, array $data): Product;

    public function deleteProduct(Product $product): bool;
}
