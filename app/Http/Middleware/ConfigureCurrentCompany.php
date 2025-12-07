<?php

namespace App\Http\Middleware;

use App\Events\CompanyConfigured;
use App\Models\Company;
use App\Services\CompanySettingsService;
use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ConfigureCurrentCompany
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Company $company */
        $company = Filament::getTenant();

        if ($company) {
            CompanyConfigured::dispatch($company);
            
            // Ensure locale is set for every request
            $defaultLanguage = CompanySettingsService::getDefaultLanguage($company->id);
            app()->setLocale($defaultLanguage);
            config(['app.fallback_locale' => $defaultLanguage]);
        }

        return $next($request);
    }
}
