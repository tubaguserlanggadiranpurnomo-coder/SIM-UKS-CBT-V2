<?php

namespace App\Providers;

use App\Models\CekKesehatan;
use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\PendaftaranPmr;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale(config('app.locale'));
        Paginator::defaultView('components.pagination');

        if ((app()->isLocal() || env('TRUSTED_PROXIES')) && request()->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }

        // Badge notifikasi pada sidebar petugas (cache singkat 30 detik)
        View::composer('layouts.app', function ($view) {
            $user = auth()->user();
            if ($user && $user->isStaff()) {
                $navBadge = Cache::remember('nav_badge_staff', now()->addSeconds(30), fn () => [
                    'kunjungan' => Kunjungan::where('status', 'Menunggu Validasi')->count(),
                    'cek_kesehatan' => CekKesehatan::where('status', CekKesehatan::STATUS_MENUNGGU)->count(),
                    'pmr' => PendaftaranPmr::where('status', 'Menunggu')->count(),
                    'obat' => Obat::menipis()->count(),
                ]);
                $view->with('navBadge', $navBadge);
            }
        });
    }
}
