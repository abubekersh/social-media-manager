<?php

namespace App\Providers;

use App\Services\SocialMedia\Platforms\FacebookService;
use App\Services\SocialMedia\Platforms\InstagramService;
use App\Services\SocialMedia\Platforms\XService;
use App\Services\SocialMedia\PostPublisherService;
use Illuminate\Support\ServiceProvider;

class SocialMediaServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(FacebookService::class, function ($app) {
            return new FacebookService;
        });

        $this->app->singleton(InstagramService::class, function ($app) {
            return new InstagramService;
        });

        $this->app->singleton(XService::class, function ($app) {
            return new XService;
        });

        $this->app->singleton(PostPublisherService::class, function ($app) {
            $publisher = new PostPublisherService();


            $publisher->addPlatformService($app->make(FacebookService::class));
            $publisher->addPlatformService($app->make(InstagramService::class));
            $publisher->addPlatformService($app->make(XService::class));

            return $publisher;
        });

        $this->app->alias(PostPublisherService::class, 'social-media.manager');
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
