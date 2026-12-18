<?php

namespace Templates\School\Providers;

use Illuminate\Support\Facades\View;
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
        // Other templates compose the Base master and hide its header on every
        // site. Register after they do, and only put the green header back
        // when this template is the active one. empty(false) still prints it.
        $this->app->booted(function () {
            View::composer('templates.base::layouts.master', function ($view) {
                $name = '';
                try {
                    if (function_exists('template_name')) {
                        $name = strtolower((string) template_name());
                    }
                } catch (\Throwable $e) {
                    $name = '';
                }
                if ($name === 'school') {
                    $view->with('disable_header', false);
                }
            });
        });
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
