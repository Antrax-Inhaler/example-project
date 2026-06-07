<?php
/**
 * Created by Cyberma s.r.o.
 * Web: www.cyberma.net
 * User: Peter Matisko
 * Date: 27.02.2021
 */

namespace App\Modules\User\Providers;

use App\Modules\User\Contracts\InputModels\IUsersInput;
use App\Modules\User\Contracts\Models\IUser;
use App\Modules\User\Contracts\ModelMaps\IUserMap;
use App\Modules\User\Contracts\Models\IUserFactory;
use App\Modules\User\Contracts\Repositories\IUserRepository;

use App\Modules\User\InputModels\UsersInput;
use App\Modules\User\ModelMaps\UserMap;
use App\Modules\User\Models\Factories\UserFactory;
use App\Modules\User\Repositories\UserRepository;

use App\Modules\User\Contracts\ModelMaps\IUserBillingMap;
use App\Modules\User\Contracts\Models\IUserBillingFactory;
use App\Modules\User\Contracts\Repositories\IUserBillingRepository;

use App\Modules\User\ModelMaps\UserBillingMap;
use App\Modules\User\Models\Factories\UserBillingFactory;
use App\Modules\User\Repositories\UserBillingRepository;

use App\Modules\UserFinance\Contracts\ModelMaps\IUserFinanceMap;
use App\Modules\UserFinance\Contracts\Models\IUserFinanceFactory;
use App\Modules\UserFinance\Contracts\Repositories\IUserFinanceRepository;

use App\Modules\UserFinance\ModelMaps\UserFinanceMap;
use App\Modules\UserFinance\Models\Factories\UserFinanceFactory;
use App\Modules\UserFinance\Repositories\UserFinanceRepository;

use App\Modules\Role\Contracts\ModelMaps\IRoleMap;
use App\Modules\Role\Contracts\Models\IRoleFactory;
use App\Modules\Role\Contracts\Repositories\IRoleRepository;

use App\Modules\Role\ModelMaps\RoleMap;
use App\Modules\Role\Models\Factories\RoleFactory;
use App\Modules\Role\Repositories\RoleRepository;

use App\Modules\User\Contracts\Models\IPasswordReset;
use App\Modules\User\Contracts\ModelMaps\IPasswordResetMap;
use App\Modules\User\Contracts\Models\IPasswordResetFactory;
use App\Modules\User\Contracts\Repositories\IPasswordResetRepository;

use App\Modules\User\ModelMaps\PasswordResetMap;
use App\Modules\User\Models\Factories\PasswordResetFactory;
use App\Modules\User\Repositories\PasswordResetRepository;

use Cyberma\LayerFrame\Contracts\DBMappers\IDBMapper;
use Cyberma\LayerFrame\Contracts\DBStorage\IDBStorage;
use Cyberma\LayerFrame\Contracts\Repositories\IRepository;

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;


class UserServiceProvider extends ServiceProvider
{
    public function register()
    {
        // User
        $this->app->singleton(IUser::class, function($app) {
            $currentUser = Auth::user();
            if($currentUser) return $currentUser;

            $userFactory = $app->make(IUserFactory::class);

            return $userFactory->createModel();
        });
        $this->app->singleton(IUsersInput::class, UsersInput::class);
        $this->app->singleton(IUserFactory::class, UserFactory::class);
        $this->app->singleton(IUserMap::class, UserMap::class);



        $this->app->singleton(IUserRepository::class, function(Application $app) {

            $userFactory = $app->make(IUserFactory::class);
            $userMap = $app->make(IUserMap::class);
            $userDBMapper = $app->make(IDBMapper::class, [
                'modelMap' => $userMap,
                'modelFactory' => $userFactory
            ]);
            $dbStorage = $app->make(IDBStorage::class, ['modelMap' => $userMap]);
            $baseRepository = $app->make(IRepository::class, [
                'dbStorage' => $dbStorage,
                'dbMapper' => $userDBMapper,
                'modelFactory' => $userFactory,
                'modelMap' => $userMap
            ]);

            $roleRepository = $app->make(IRoleRepository::class);

            return new UserRepository($baseRepository, $dbStorage, $userDBMapper, $roleRepository);
        });

        // UserBilling
        $this->app->singleton(IUserBillingFactory::class, UserBillingFactory::class);
        $this->app->singleton(IUserBillingMap::class, UserBillingMap::class);
        $this->app->singleton(IUserBillingRepository::class, function(Application $app) {

            $userBillingFactory = $app->make(IUserBillingFactory::class);
            $userBillingMap = $app->make(IUserBillingMap::class);
            $userBillingDBMapper = $app->make(IDBMapper::class, [
                'modelMap' => $userBillingMap,
                'modelFactory' => $userBillingFactory
            ]);
            $dbStorage = $app->make(IDBStorage::class, ['modelMap' => $userBillingMap]);
            $baseRepository = $app->make(IRepository::class, [
                'dbStorage' => $dbStorage,
                'dbMapper' => $userBillingDBMapper,
                'modelFactory' => $userBillingFactory,
                'modelMap' => $userBillingMap
            ]);

            return new UserBillingRepository($baseRepository, $dbStorage, $userBillingDBMapper);
        });

        // UserFinance
        $this->app->singleton(IUserFinanceFactory::class, UserFinanceFactory::class);
        $this->app->singleton(IUserFinanceMap::class, UserFinanceMap::class);
        $this->app->singleton(IUserFinanceRepository::class, function(Application $app) {

            $userFinanceFactory = $app->make(IUserFinanceFactory::class);
            $userFinanceMap = $app->make(IUserFinanceMap::class);
            $userFinanceDBMapper = $app->make(IDBMapper::class, [
                'modelMap' => $userFinanceMap,
                'modelFactory' => $userFinanceFactory
            ]);
            $dbStorage = $app->make(IDBStorage::class, ['modelMap' => $userFinanceMap]);
            $baseRepository = $app->make(IRepository::class, [
                'dbStorage' => $dbStorage,
                'dbMapper' => $userFinanceDBMapper,
                'modelFactory' => $userFinanceFactory,
                'modelMap' => $userFinanceMap
            ]);

            return new UserFinanceRepository($baseRepository, $dbStorage, $userFinanceDBMapper);
        });

        // Role
        $this->app->singleton(IRoleFactory::class, RoleFactory::class);
        $this->app->singleton(IRoleMap::class, RoleMap::class);
        $this->app->singleton(IRoleRepository::class, function(Application $app) {

            $roleFactory = $app->make(IRoleFactory::class);
            $roleMap = $app->make(IRoleMap::class);
            $roleDBMapper = $app->make(IDBMapper::class, [
                'modelMap' => $roleMap,
                'modelFactory' => $roleFactory
            ]);
            $dbStorage = $app->make(IDBStorage::class, ['modelMap' => $roleMap]);
            $baseRepository = $app->make(IRepository::class, [
                'dbStorage' => $dbStorage,
                'dbMapper' => $roleDBMapper,
                'modelFactory' => $roleFactory,
                'modelMap' => $roleMap
            ]);

            return new RoleRepository($baseRepository, $dbStorage, $roleDBMapper);
        });

        // PasswordReset
        $this->app->singleton(IPasswordReset::class, function($app) {
            $passwordResetFactory = $app->make(IPasswordResetFactory::class);

            return $passwordResetFactory->createModel();
        });

        $this->app->singleton(IPasswordResetFactory::class, PasswordResetFactory::class);
        $this->app->singleton(IPasswordResetMap::class, PasswordResetMap::class);
        $this->app->singleton(IPasswordResetRepository::class, function(Application $app) {

            $passwordResetFactory = $app->make(IPasswordResetFactory::class);
            $passwordResetMap = $app->make(IPasswordResetMap::class);
            $passwordResetDBMapper = $app->make(IDBMapper::class, [
                'modelMap' => $passwordResetMap,
                'modelFactory' => $passwordResetFactory
            ]);

            $dbStorage = $app->make(IDBStorage::class, ['modelMap' => $passwordResetMap]);
            $baseRepository = $app->make(IRepository::class, [
                'dbStorage' => $dbStorage,
                'dbMapper' => $passwordResetDBMapper,
                'modelFactory' => $passwordResetFactory,
                'modelMap' => $passwordResetMap
            ]);

            return new PasswordResetRepository($baseRepository, $dbStorage, $passwordResetDBMapper);
        });
    }
}
