<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use App\Models\User;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Services\Contracts\ProductServiceInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductService implements ProductServiceInterface
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository
    ) {}

    public function getAllProducts(int $perPage = 15): LengthAwarePaginator
    {
        return $this->productRepository->allPaginated($perPage);
    }

    public function getUserProducts(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return $this->productRepository->forUserPaginated($user->id, $perPage);
    }

    public function createProduct(User $user, array $data): Product
    {
        return $this->productRepository->create([
            ...$data,
            'user_id' => $user->id,
        ]);
    }

    public function updateProduct(Product $product, array $data): Product
    {
        return $this->productRepository->update($product, $data);
    }

    public function deleteProduct(Product $product): bool
    {
        return $this->productRepository->delete($product);
    }
}
