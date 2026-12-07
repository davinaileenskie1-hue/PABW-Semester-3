<?php

namespace Modules\Perpustakaan\Providers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\ServiceProvider;

class PerpustakaanServiceProvider extends ServiceProvider
{
    /**
     * Nama modul.
     */
    protected string $moduleName = 'Perpustakaan';

    /**
     * Provider yang dijalankan oleh modul ini.
     * RouteServiceProvider bertugas memuat file route/web.php milik modul.
     *
     * @var array<int, string>
     */
    protected array $providers = [
        EventServiceProvider::class,
        RouteServiceProvider::class,
    ];

    /**
     * Daftarkan provider bawaan modul.
     */
    public function register(): void
    {
        foreach ($this->providers as $provider) {
            $this->app->register($provider);
        }
    }

    /**
     * Salin file JavaScript modul ke folder public saat aplikasi dijalankan.
     * Dengan begitu perubahan pada resources/assets/js/buku.js ikut terbaca browser.
     */
    public function boot(): void
    {
        // Daftarkan namespace view "perpustakaan::" ke folder views modul.
        $this->loadViewsFrom(module_path($this->moduleName, 'resources/views'), 'perpustakaan');

        $sumber = module_path($this->moduleName, 'resources/assets/js/buku.js');
        $tujuan = public_path('js/perpustakaan/buku.js');

        if (File::exists($sumber)
            && (! File::exists($tujuan) || File::lastModified($sumber) > File::lastModified($tujuan))) {
            File::ensureDirectoryExists(dirname($tujuan));
            File::copy($sumber, $tujuan);
        }
    }
}
