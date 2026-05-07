<?php

declare(strict_types=1);

namespace App\Providers;

use App\Application\Joke\Port\JokeRemoteSourceInterface;
use App\Application\Visit\Support\HourBucketResolver;
use App\Domain\Joke\Repository\JokeRepositoryInterface;
use App\Domain\Visit\Repository\VisitRepositoryInterface;
use App\Infrastructure\Http\OfficialJokeApiClient;
use App\Infrastructure\Persistence\Eloquent\Repositories\EloquentJokeRepository;
use App\Infrastructure\Persistence\Eloquent\Repositories\EloquentVisitRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(JokeRepositoryInterface::class, EloquentJokeRepository::class);
        $this->app->bind(VisitRepositoryInterface::class, EloquentVisitRepository::class);

        $this->app->bind(JokeRemoteSourceInterface::class, function (): OfficialJokeApiClient {
            return new OfficialJokeApiClient(
                endpointUrl: (string) config('services.joke_api.url'),
            );
        });

        $this->app->singleton(HourBucketResolver::class, function (): HourBucketResolver {
            return new HourBucketResolver(
                timezone: (string) config('app.timezone', 'UTC'),
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
