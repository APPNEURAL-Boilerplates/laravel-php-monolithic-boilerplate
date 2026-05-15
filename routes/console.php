<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('app:about', function (): void {
    $this->info('Laravel monolithic boilerplate');
})->purpose('Display basic application information');
