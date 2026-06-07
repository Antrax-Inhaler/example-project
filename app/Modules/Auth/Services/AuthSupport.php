<?php
/**
 * Created by Cyberma s.r.o.
 * User: Peter Matisko
 * Date: 19.1.2018
 * Time: 17:04
 */

namespace App\Modules\Auth\Services;


class AuthSupport
{
    /**
     * @param int $length
     * @return int
     */
    public static function generateVerificationCode (int $length = 4)    //creates verification code for email/smsm verification
    {
        return rand(10**$length, 10**($length+1) -1);
    }

}
