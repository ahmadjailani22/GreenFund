<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\TreeRepository;
use App\Repositories\DonationRepository;
use App\Repositories\UserRepository;
use App\Repositories\RepositoryInterface;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(TreeRepository::class, TreeRepository::class);
        $this->app->bind(DonationRepository::class, DonationRepository::class);
        $this->app->bind(UserRepository::class, UserRepository::class);
    }

    public function boot(): void
    {
    }
}
