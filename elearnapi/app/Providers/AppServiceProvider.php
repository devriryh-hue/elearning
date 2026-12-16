<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Quizze;
use Illuminate\Support\Facades\Route;
use App\Domain\GoalCategory\Repositories\GoalCategoryRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\GoalCategoryRepository;
use App\Domain\QuizzeImage\Repositories\QuizzeImageRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\QuizzeImageRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        $this->app->bind(\App\Application\Bus\CommandBus::class, \App\Application\Bus\LaravelBus::class);
        $this->app->bind(\App\Application\Bus\QueryBus::class, \App\Application\Bus\LaravelBus::class);

        // Repositories
        $this->app->bind(
            GoalCategoryRepositoryInterface::class,
            GoalCategoryRepository::class
        );
        $this->app->bind(
            QuizzeImageRepositoryInterface::class,
            QuizzeImageRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
        Route::model('quiz', Quizze::class);
    }
}
