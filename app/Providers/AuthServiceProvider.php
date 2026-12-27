<?php

namespace App\Providers;

use App\Prodi;
use App\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Gate::define('view-prodi', function (User $user, Prodi $prodi) {
            return in_array($user->role, ['Admin', 'Ketua LPM'], true)
                || $user->prodi_kode === $prodi->kode
                || (in_array($user->role, ['Dosen', 'UPPS'], true)
                    && in_array($user->prodi_kode, [null, '', '-'], true));
        });

        Gate::define('manage-prodi', function (User $user, Prodi $prodi) {
            return in_array($user->role, ['Admin', 'Ketua LPM'], true)
                || (in_array($user->role, ['Ketua Program Studi', 'Dosen', 'UPPS'], true)
                    && $user->prodi_kode === $prodi->kode);
        });
    }
}
