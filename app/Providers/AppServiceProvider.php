<?php

namespace App\Providers;

use App\Models\User;
use App\Repositories\Contracts\PlayerNoteRepositoryInterface;
use App\Repositories\Eloquent\PlayerNoteRepository;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            PlayerNoteRepositoryInterface::class,
            PlayerNoteRepository::class,
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('create-player-note', function (User $user): bool {
            return $user->isSupportAgent();
        });
    }
}
