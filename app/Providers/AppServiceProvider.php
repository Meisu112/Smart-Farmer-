<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Force HTTPS in production
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        // Blade Component Aliases
        $componentPaths = [
            'dashboard' => 'components/main/dashboard',
            'finance' => 'components/main/dashboard/finance',
            'hr' => 'components/main/dashboard/hr',
            'logistics' => 'components/main/dashboard/logistics',
            'sales' => 'components/main/dashboard/sales',
            'ai-dashboard' => 'components/main/dashboard/ai',
            'ai' => 'components/main/ai-assistant',
            'ecommerce' => 'components/main/e-commerce',
            'form' => 'components/main/forms',
            'profile' => 'components/main/profile',
            'tables' => 'components/main/tables',
            'task' => 'components/main/task',
            'faq' => 'components/main/pages/faq',
            'file-manager' => 'components/main/pages/file-manager',
            'pricing' => 'components/main/pages/pricing-tables',
            'integration' => 'components/main/pages/integrations',
        ];

        foreach ($componentPaths as $namespace => $path) {
            $fullPath = resource_path('views/' . $path);

            if (is_dir($fullPath)) {
                Blade::anonymousComponentPath($fullPath, $namespace);
            }
        }
    }
}
