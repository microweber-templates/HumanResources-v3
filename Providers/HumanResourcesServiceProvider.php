<?php

namespace Templates\HumanResources\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class HumanResourcesServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'HumanResources';

    protected string $moduleNameLower = 'humanresources';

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
