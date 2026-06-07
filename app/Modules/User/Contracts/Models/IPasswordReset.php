<?php
/**
 * Created by Cyberma s.r.o.
 * Web: www.cyberma.net
 * User: Peter Matisko
 * Date: 28.02.2021
 */

namespace App\Modules\User\Contracts\Models;

use Cyberma\LayerFrame\Contracts\Models\IModel;
use Cyberma\LayerFrame\Exceptions\Exception;


interface IPasswordReset extends IModel
{

    /**
     * @return mixed
     */
    public function getExpiration ();

    /**
     * @throws Exception
     */
    public function increaseAttempts ();

    /**
     * @param string $token
     * @return bool
     * @throws Exception
     */
    public function isTokenValid (string $token): bool;

    /**
     * @param string $verificationCode
     * @return bool
     * @throws Exception
     */
    public function isCodeValid (string $verificationCode): bool;

    /**
     * @param string $verificationCode
     */
    public function setVerificationCode(string $verificationCode);

}
