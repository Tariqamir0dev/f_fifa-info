<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Interfaces\HomeRepositoryInterface;
use App\Repositories\HomeRepository;
use App\Repositories\Interfaces\BranchRepositoryInterface;
use App\Repositories\BranchRepository;
use App\Repositories\Interfaces\CompanySectionRepositoryInterface;
use App\Repositories\CompanySectionRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind repository interfaces to their implementations
        $this->app->bind(HomeRepositoryInterface::class, HomeRepository::class);
        $this->app->bind(BranchRepositoryInterface::class, BranchRepository::class);
        $this->app->bind(CompanySectionRepositoryInterface::class, CompanySectionRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
