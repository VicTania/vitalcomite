<?php

namespace Kaely\VitalComite;

use Illuminate\Support\ServiceProvider;
use Filament\Support\Assets\Asset;
use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;

class VitalComiteServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/vitalcomite.php', 'vitalcomite'
        );
    }

    public function boot(): void
    {
        // Publicar configuración
        $this->publishes([
            __DIR__.'/../config/vitalcomite.php' => config_path('vitalcomite.php'),
        ], 'vitalcomite-config');

        // Cargar migraciones
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        // Registrar assets de Filament si está disponible y los archivos existen
        if (class_exists(FilamentAsset::class)) {
            $assets = [];

            $cssPath = __DIR__ . '/../resources/dist/vitalcomite.css';
            $jsPath = __DIR__ . '/../resources/dist/vitalcomite.js';

            if (file_exists($cssPath)) {
                $assets[] = Css::make('vitalcomite-styles', $cssPath);
            }

            if (file_exists($jsPath)) {
                $assets[] = Js::make('vitalcomite-scripts', $jsPath);
            }

            if (!empty($assets)) {
                FilamentAsset::register($assets, 'kaely/vitalcomite');
            }
        }

        // Cargar vistas
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'vitalcomite');

        // Publicar vistas
        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/vitalcomite'),
        ], 'vitalcomite-views');

        // Publicar assets
        $this->publishes([
            __DIR__.'/../resources/dist' => public_path('vendor/vitalcomite'),
        ], 'vitalcomite-assets');
    }

    /**
     * Get the services provided by the provider.
     */
    public function provides(): array
    {
        return [];
    }
}