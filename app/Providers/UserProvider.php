<?php

namespace App\Providers;

use App\Modules\User\Contracts\Models\IUser;
use App\Modules\User\Models\Factories\UserFactory;
use Cyberma\LayerFrame\Exceptions\CodeException;
use Illuminate\Contracts\Auth\UserProvider as IUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use App\Modules\User\Contracts\Repositories\IUserRepository;


class UserProvider implements IUserProvider
{

    /**
     * @var IUserRepository
     */
    private $userRepository;

    public function __construct(UserFactory $userfactory, IUserRepository $userRepository)
    {
       $this->model = $userfactory->createModel();
       $this->userRepository = $userRepository;
    }


    public function retrieveByCredentials(array $credentials)
    {
        dd('This should not be used');  //we do logging in manually in the auth service
    }


    public function validateCredentials(Authenticatable $user, Array $credentials)
    {
        return true;
    }

    /**
     * @param mixed $identifier
     * @return Authenticatable|null
     * @throws CodeException
     */
    public function retrieveById($identifier)
    {
        return $this->userRepository->getById($identifier);   /** @var IUser $user */
    }

    /**
     * @param int $identifier
     * @param string $token
     * @return Authenticatable|null
     * @throws CodeException
     */
    public function retrieveByToken($identifier, $token)
    {
        $user = $this->userRepository->getFirst(['id' => $identifier, 'rememberToken' => $token]);  /** @var IUser $user */

        if(empty($user)) {
            $user = $this->userRepository->getByUsername('guest');
        }

        return $user;
    }

    /**
     * @param Authenticatable $user
     * @param string $token
     * @throws CodeException
     */
    public function updateRememberToken(Authenticatable $user, $token)
    {
        $user->setRememberToken($token);
        $this->userRepository->store($user);
    }

    public function rehashPasswordIfRequired(Authenticatable $user, array $credentials, bool $force = false)
    {
        dd('rehashPasswordIfRequired is not implemented');
    }
}
