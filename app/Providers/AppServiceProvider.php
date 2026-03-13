<?php

declare(strict_types=1);

namespace App\Providers;

use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\ProductRepository;
use App\Repositories\UserRepository;
use App\Services\Contracts\ProductServiceInterface;
use App\Services\Contracts\UserServiceInterface;
use App\Services\ProductService;
use App\Services\UserService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Repositories
        $this->app->bind(
            abstract: ProductRepositoryInterface::class,
            concrete: ProductRepository::class,
        );

        $this->app->bind(
            abstract: UserRepositoryInterface::class,
            concrete: UserRepository::class,
        );

        // Services
        $this->app->bind(
            abstract: ProductServiceInterface::class,
            concrete: ProductService::class,
        );

        $this->app->bind(
            abstract: UserServiceInterface::class,
            concrete: UserService::class,
        );
    }

    public function boot(): void
    {
        //
    }
}
