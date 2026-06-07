<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use App\Modules\User\Models\Factories\UserFactory;
use App\Modules\User\Contracts\Repositories\IUserRepository;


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

       Auth::provider('localAuth', function ($app, array $config) {
            return new UserProvider($app->make(UserFactory::class), $app->make(IUserRepository::class));
        });
    }
}
