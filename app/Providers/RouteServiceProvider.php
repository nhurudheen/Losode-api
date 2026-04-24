<?php

namespace App\Providers;

use App\Http\Middleware\ApiKeyMiddleware;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public const HOME = '/home';
    protected $namespace = null;


    public function boot(): void
    {
        RateLimiter::for('api', static function (Request $request) {
            return [
                Limit::perMinute(50)->by($request->ip()),
                Limit::perSecond(2)->by($request->ip()),
            ];
        });

        Route::middleware([ApiKeyMiddleware::class, 'throttle:api',])
            ->group(
                function () {
                    $this->authRoutes();
                    $this->vendorRoutes();
                    $this->userRoutes();
                }
            );
    }


    public function authRoutes(): void
    {
        Route::prefix('api/v1/auth/')
            ->namespace($this->namespace)
            ->group(function () {
                include base_path('routes/v1/auth.php');
            });
    }

    public function vendorRoutes(): void
    {
        Route::prefix('api/v1/vendor/')
            ->middleware(['access.vendor'])
            ->namespace($this->namespace)
            ->group(function () {
                include base_path('routes/v1/vendor.php');
            });
    }

    public function userRoutes(): void
    {
        Route::prefix('api/v1/user/')
            ->namespace($this->namespace)
            ->group(function () {
                include base_path('routes/v1/user.php');
            });
    }
}
