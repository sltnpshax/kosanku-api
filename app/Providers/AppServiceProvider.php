<?php

declare(strict_types=1);

namespace App\Providers;

use App\Repositories\Contracts\KamarRepositoryInterface;
use App\Repositories\Contracts\PenghuniRepositoryInterface;
use App\Repositories\Eloquent\KamarRepository;
use App\Repositories\Eloquent\PenghuniRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(KamarRepositoryInterface::class,KamarRepository::class);
        $this->app->bind(PenghuniRepositoryInterface::class,PenghuniRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
