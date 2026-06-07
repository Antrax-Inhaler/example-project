<?php
/**
 * Created by PhpStorm.
 * User: Peter
 * Date: 21.1.2018
 * Time: 22:00
 */

namespace App\Modules\Auth\Services;

use App\Modules\Auth\InputModels\UserLoginInput;
use App\Modules\User\Contracts\Models\IPasswordReset;
use APp\Modules\User\Contracts\Models\IUser;
use App\Modules\User\Contracts\Models\IUserFactory;
use App\Modules\User\Contracts\Repositories\IPasswordResetRepository;
use App\Modules\User\Contracts\Repositories\IUserRepository;
use App\Modules\User\Notifications\ResetPassword;
use App\Notifications\Auth\VerificationNotify;
use Cyberma\LayerFrame\Exceptions\CodeException;
use Cyberma\LayerFrame\Exceptions\Exception;
use App\Utils\StringUtils;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;


class LoginService
{

    private IUserRepository $userRepository;
    private IPasswordResetRepository $passResetRepository;


    public function __construct(IUserRepository $userRepository, IPasswordResetRepository $passResetRepository)
    {
        $this->userRepository = $userRepository;
        $this->passResetRepository = $passResetRepository;
    }

    /**
     * @param string $email
     * @param string $password
     * @param bool $remember
     * @return mixed
     * @throws CodeException
     * @throws Exception
     */
    public function loginUser(string $email, string $password, bool $remember = false)
    {
        $user = $this->userRepository->getByEmail($email, ['*', 'password']);
        $this->checkCredentials($user, $password);

        if($user->isVerified()) {
            Auth::login($user, $remember);
        }
        else {
            // when user is not verified, provide only necessary data
            $userFactory = resolve(IUserFactory::class);
            $user = $userFactory->createModel(['email' => $email, 'verified' => 0]);
        }

        return [
            'admin' => $user->hasPermission('Admin/dashboard'),
            'user' => $user
        ];
    }

    /**
     * @param IUser | null $user
     * @param UserLoginInput $userLogin
     * @return IUser
     * @throws Exception
     * @throws CodeException
     */
    public function checkCredentials (IUser | null $user, string $password): IUser
    {
        if (empty($user))
            throw new Exception(_('User does not exist in our system.'), 'usr101');

        if (!$this->checkPassword($user->password, $password))
            throw new Exception(_('Password is incorrect.'), 'usr102');

        return $user;
    }

    /**
     * @param mixed $userPassword
     * @param mixed $enteredPassword
     * @return bool
     */
    public function checkPassword($userPassword, $enteredPassword)
    {
        return Hash::check($enteredPassword, $userPassword);
    }

    /**
     * @param UserLoginInput $userLogin
     * @param IPasswordReset $passReset
     * @param bool $webRequest
     * @return IPasswordReset
     */
    public function providePassReset (string $email, IPasswordReset $passReset, bool $includeLink = false, string $userFirstName = '', bool $isNewUser = false)
    {
        $user = $this->userRepository->getByEmail($email);

        if (empty($user))
            throw new Exception(_('Email does not exist in our system.'), 'usr104');

        $randomStrings = StringUtils::randomString(40);
        $token = StringUtils::encryptString($randomStrings . $user->id); // token contains encrypted user ID

        $passReset->setAttributes([
            'userId' => $user->id,
            'token' => $token,
        ]);

        $verificationCode = AuthSupport::generateVerificationCode();

        $passReset->setVerificationCode($verificationCode);

        $this->passResetRepository->store($passReset);

        $this->sendPasswordToUser($user, $token);

        return $passReset;
    }

    /**
     * @param string $email
     * @param string $token
     * @param string $verificationCode
     * @param string $newPassword
     * @param IUser $user
     * @return void
     * @throws Exception
     */
    public function doPassReset (string $token, string $password)
    {
        $passwordReset = $this->passResetRepository->getByToken($token);
        if (empty($passwordReset))
            throw new Exception(_('User does not exist or the token is invalid.'), 'usr106');

        $user = $this->userRepository->getById($passwordReset->userId);

        if (empty($user))
            throw new Exception(_('Email does not exist in our system.'), 'usr105');

        // check the verification token
        if (!$passwordReset->isTokenValid($token))
            throw new Exception(_('Password reset token has expired.'), 'usr107');

        // Everything OK, save new password for the user
        $user->setAttributes(['password' => bcrypt($password)]);
        $user->verified = 1;
        $this->userRepository->store($user);

        // and mark password reset session as completed
        $passwordReset->completed = 1;
        $this->passResetRepository->store($passwordReset);
    }

    /**
     * @param UserLoginInput $userLogin
     * @throws Exception
     */
    public function isPassResetTokenValid (UserLoginInput $userLogin)
    {
        $user = $this->userRepository->getByEmail($userLogin->email);

        if (empty($user))
            throw new Exception(_('Email does not exist in our system.'), 'usr105');

        $passReset = $this->passResetRepository->getByToken($user->id, $userLogin->token);

        if (empty($passReset))
            throw new Exception(_('Password reset link is incorrect.'), 'usr109');
    }

    public function getPasswordResetByToken(string $token)
    {
        $passwordReset = $this->passResetRepository->getByToken($token);

        return $passwordReset;
    }

    /**
     * @param IUser $user
     * @param UserLoginInput $userLoginInput
     * @throws Exception
     */
    public function checkOneTimeLoginToken (IUser $user, string $loginToken)
    {
        // throw exception if $user is empty or wrong loginToken
        if (empty($user) || $user->getAttribute('data')['loginToken'] !== $loginToken)
            throw new Exception(_('Login unsuccessful, try again or contact our support.'), 'usr110');

    }

    /**
     * @param IUser $user
     * @param $verificationCode
     */
    public function sendVerificationCodeToUser (IUser $user, string $verificationCode, string $token, bool $includeLink, string $userFirstName, bool $isNewUser)
    {
        $user->notifyUser((new VerificationNotify($verificationCode, $token, $includeLink, $userFirstName, $isNewUser))->onQueue('emails'));
    }

    public function sendPasswordToUser (IUser $user, string $token)
    {
        $user->notifyUser((new ResetPassword($token))->onQueue('emails'));
    }

    /**
     * @param IUser $user
     * @return mixed
     * @throws CodeException
     * @throws Exception
     */
    public function loginWithSocial(IUser $userInput)
    {
        $user = $this->userRepository->getByEmail($userInput->email);
        if (!$user) {
            $userInput->password = Hash::make(Str::random(10));
            $user = $this->userRepository->store($userInput);
        }

        Auth::login($user);

        $loginToken = Auth::user()->createToken('Auth token')->accessToken;
        return $loginToken;
    }

    /**
     * Invalidate token
     *
     * @param string $tokenId
     * @return bool
     */
    public function logout(string $tokenId)
    {
        return $this->tokenRepository->revokeAccessToken($tokenId);
    }
}
