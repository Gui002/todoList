<?php

namespace App\Providers;

use Carbon\CarbonInterval;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
// use Laravel\Mcp\Request;
use Illuminate\http\Request;
use Laravel\Passport\Passport;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Passport::tokensCan([
            'notes:read' => 'Ler notas e etiquetas',
            'notes:write' => 'Criar editar e apagar notas e etiquetas',
            'folders:manage' => 'Gerir pastas'
        ]);

        Passport::tokensExpireIn(CarbonInterval::day(15));
        Passport::refreshTokensExpireIn(CarbonInterval::day(30));
        Passport::personalAccessTokensExpireIn(CarbonInterval::days(30));

        RateLimiter::for('login', fn (Request $request) => 
            Limit::perMinute(5)->by($request->input('email').'|'.$request->ip()));

        Scramble::afterOpenApiGenerated(function (OpenApi $openAPi) {
            $openAPi->secure(SecurityScheme::http('bearer'));
        });        
        
        
    }
}
