<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use App\Models\Guru;
use App\Models\Jabatan;
use App\Models\UnitKerja;
use App\Models\MataPelajaran;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Route parameter binding untuk custom primary key
        Route::bind('guru', function ($value) {
            return Guru::where('ID_GURU', $value)->firstOrFail();
        });
        
        Route::bind('jabatan', function ($value) {
            return Jabatan::where('ID_JABATAN', $value)->firstOrFail();
        });
        
        Route::bind('unit_kerja', function ($value) {
            return UnitKerja::where('ID_UNIT', $value)->firstOrFail();
        });
        
        Route::bind('mata_pelajaran', function ($value) {
            return MataPelajaran::where('ID_MAPEL', $value)->firstOrFail();
        });
    }
}
