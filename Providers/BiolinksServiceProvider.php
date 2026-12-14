<?php

namespace Templates\Biolinks\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class BiolinksServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Biolinks';

    protected string $moduleNameLower = 'biolinks';

    /**
     * Boot the application events.
     */
    public function boot(): void
    {

    }


    /**
     * Register the service provider.
     */
    public function register(): void
    {
        $this->registerTranslations();
        $this->registerConfig();
        $this->registerViews();

    }

}
