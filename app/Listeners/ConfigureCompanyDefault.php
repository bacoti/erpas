<?php

namespace App\Listeners;

use App\Events\CompanyConfigured;
use App\Services\CompanySettingsService;
use App\Utilities\Currency\ConfigureCurrencies;
use Filament\Facades\Filament;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Resources\Components\Tab as ResourcesTab;

class ConfigureCompanyDefault
{
    /**
     * Handle the event.
     */
    public function handle(CompanyConfigured $event): void
    {
        $company = $event->company;
        $companyId = $company->id;

        session(['current_company_id' => $companyId]);

        $settings = CompanySettingsService::getSettings($companyId);

        $defaultLanguage = $settings['default_language'];
        
        app()->setLocale($defaultLanguage);
        locale_set_default($defaultLanguage);
        
        // Set fallback locale to the same language to ensure complete translation
        config(['app.fallback_locale' => $defaultLanguage]);

        $panel = Filament::getPanel('company');
        $panel->brandName($company->name);
        
        // Set the locale for Filament panel
        if (method_exists($panel, 'locale')) {
            $panel->locale($defaultLanguage);
        }

        DatePicker::configureUsing(static function (DatePicker $component) use ($settings) {
            $component
                ->displayFormat($settings['default_date_format'])
                ->firstDayOfWeek($settings['default_week_start']);
        });

        Tab::configureUsing(static function (Tab $tab) {
            $label = $tab->getLabel();

            if ($label) {
                $translatedLabel = translate($label);

                $tab->label(ucwords($translatedLabel));
            }
        }, isImportant: true);

        Section::configureUsing(static function (Section $section): void {
            $heading = $section->getHeading();

            if ($heading) {
                $translatedHeading = translate($heading);

                $section->heading(ucfirst($translatedHeading));
            }
        }, isImportant: true);

        ResourcesTab::configureUsing(static function (ResourcesTab $tab): void {
            $tab->localizeLabel();
        }, isImportant: true);

        ConfigureCurrencies::syncCurrencies();
    }
}
