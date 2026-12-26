<?php

namespace WebMotionLab;

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

final class Provider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../views', 'lab');
        Livewire::component('lab-preferences', Preferences::class);
        Livewire::component('lab-estimate', Estimate::class);
    }
}
