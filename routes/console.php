<?php

use App\Models\User;
use App\Services\Security\PermissionRegistrar;
use Illuminate\Support\Facades\Artisan;

Artisan::command('about:moshtariyar', function (): void {
    $this->info('MoshtariYar is ready.');
})->purpose('Show MoshtariYar status');

Artisan::command('moshtariyar:sync-permissions', function (PermissionRegistrar $registrar): void {
    $primaryAdmin = User::query()->where('is_primary_admin', true)->first();

    $registrar->seedDefaults($primaryAdmin);

    $this->info('Permissions synced.');
})->purpose('Sync MoshtariYar permissions');
