<?php

use Illuminate\Support\Facades\View;

it('renders the chevron icon when blade icon components are disabled', function () {
    // Same as Filament\Http\Middleware\DisableBladeIconComponents
    config(['blade-icons.components.disabled' => true]);

    // Drop compiled views so the indicator is compiled with the config above
    $this->artisan('view:clear');

    $html = View::make('filament-deploy-indicator::indicator', [
        'deploy' => [],
        'history' => [],
    ])->render();

    // Path data of heroicon-m-chevron-down
    $chevronPathData = 'M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72';

    expect($html)->toContain('fi-deploy-indicator')
        ->and($html)->toContain($chevronPathData);
});
