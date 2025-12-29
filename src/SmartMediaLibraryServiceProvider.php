<?php

namespace Sandeep\SmartMediaLibrary;

use Illuminate\Support\ServiceProvider;

class SmartMediaLibraryServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'smart-media-library');

        \Livewire\Livewire::component('sandeep.smart-media-library.livewire.media-picker-modal', \Sandeep\SmartMediaLibrary\Livewire\MediaPickerModal::class);
    }
}
