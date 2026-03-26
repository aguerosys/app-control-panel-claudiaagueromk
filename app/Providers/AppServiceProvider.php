<?php

namespace App\Providers;

use App\Repositories\WorkPhotoRepository;
use App\Repositories\WorkPhotoRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(WorkPhotoRepositoryInterface::class, WorkPhotoRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
