<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // Tambahan fix untuk enum agar Doctrine bisa mengenali
        try {
            $platform = DB::connection()->getDoctrineSchemaManager()->getDatabasePlatform();
            $platform->registerDoctrineTypeMapping('enum', 'string');
            $platform->registerDoctrineTypeMapping('bit', 'boolean');
            $platform->registerDoctrineTypeMapping('json', 'text');
        } catch (\Throwable $e) {
            // Abaikan error jika Doctrine belum siap
        }
    }
}
