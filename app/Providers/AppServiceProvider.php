<?php

namespace App\Providers;

use App\Http\Repositories\Auth\ValidationCodeRepository;
use App\Http\Repositories\CategoryRepository;
use App\Http\Repositories\EnterpriseRepository;
use App\Http\Repositories\FavoriteRepository;
use App\Http\Repositories\SearchHistoryRepository;
use App\Http\Repositories\TwitterRepository;
use App\Http\Repositories\UserRepository;
use App\Http\Services\Auth\ValidationCodeService;
use App\Http\Services\CategoryService;
use App\Http\Services\EnterpriseService;
use App\Http\Services\FavoriteService;
use App\Http\Services\SearchHistoryService;
use App\Http\Services\TwitterServices;
use App\Http\Services\UserService;
use Laravel\Passport\Passport;
use App\Http\Services\Services;
use Illuminate\Support\Facades\Gate;
use App\Http\Repositories\Repository;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        Passport::ignoreRoutes();
        $this->app->bind(Services::class, Repository::class);
        $this->app->bind(TwitterServices::class, TwitterRepository::class);
        $this->app->bind(UserService::class, UserRepository::class);
        $this->app->bind(ValidationCodeService::class, ValidationCodeRepository::class);
        $this->app->bind(CategoryService::class, CategoryRepository::class);
        $this->app->bind(EnterpriseService::class, EnterpriseRepository::class);
        $this->app->bind(FavoriteService::class, FavoriteRepository::class);
        $this->app->bind(SearchHistoryService::class, SearchHistoryRepository::class);
    }
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
    }
}
