<?php

namespace Templates\School\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class SchoolServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'School';

    protected string $moduleNameLower = 'school';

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
