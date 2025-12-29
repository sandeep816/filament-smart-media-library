<?php

namespace Sandeep\SmartMediaLibrary;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Sandeep\SmartMediaLibrary\Filament\Resources\MediaResource;

class SmartMediaLibraryPlugin implements Plugin
{
    public function getId(): string
    {
        return 'smart-media-library';
    }

    public function register(Panel $panel): void
    {
        $panel
            ->resources([
                MediaResource::class,
            ]);
    }

    public function boot(Panel $panel): void
    {
        //
    }

    public static function make(): static
    {
        return app(static::class);
    }
}
