<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductRepository implements ProductRepositoryInterface
{
    public function __construct(
        private readonly Product $model
    ) {}

    public function allPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model
            ->with('user:id,name,email')
            ->latest()
            ->paginate($perPage);
    }

    public function forUserPaginated(int $userId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model
            ->ownedBy($userId)
            ->latest()
            ->paginate($perPage);
    }

    public function findById(string $id): ?Product
    {
        return $this->model->find($id);
    }

    public function create(array $data): Product
    {
        return $this->model->create($data);
    }

    public function update(Product $product, array $data): Product
    {
        $product->update($data);

        return $product->fresh();
    }

    public function delete(Product $product): bool
    {
        return (bool) $product->delete();
    }
}
