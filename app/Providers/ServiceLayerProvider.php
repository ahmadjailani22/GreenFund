<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\TreeService;
use App\Services\DonationService;
use App\Services\UserService;
use App\Repositories\TreeRepository;
use App\Repositories\DonationRepository;
use App\Repositories\UserRepository;

class ServiceLayerProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(TreeService::class, function ($app) {
            return new TreeService(
                $app->make(TreeRepository::class)
            );
        });

        $this->app->singleton(DonationService::class, function ($app) {
            return new DonationService(
                $app->make(DonationRepository::class)
            );
        });

        $this->app->singleton(UserService::class, function ($app) {
            return new UserService(
                $app->make(UserRepository::class)
            );
        });
    }

    public function boot(): void
    {
    }
}
