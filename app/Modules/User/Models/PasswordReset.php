<?php

namespace App\Modules\User\Models;

use App\Settings\WEBconstants;
use App\Modules\User\Contracts\Models\IPasswordReset;
use Cyberma\LayerFrame\Models\Model;
use Cyberma\LayerFrame\Models\Traits\JsonData;
use Cyberma\LayerFrame\Exceptions\Exception;
use Carbon\Carbon;


class PasswordReset extends Model implements IPasswordReset
{
    use JsonData;

    protected $_id;

    protected $_userId;

    protected $_token;

    protected $_completed = 0;

    protected $_createdAt;

    protected $_updatedAt;

    /**
     * PasswordReset constructor.
     * @param array $attributes
     */
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }

    /**
     * @return mixed
     */
    public function getExpiration ()
    {
        if (empty($this->_createdAt)) {
            $this->_createdAt = date('Y-m-d H:i:s');
            // return null;
        }

        return Carbon::parse($this->_createdAt)->addHour()->toDateTimeString();
    }

    /**
     * @throws Exception
     */
    public function increaseAttempts ()
    {
        $attempts = $this->getData('verificationAttempts');

        if (empty($attempts))
            $attempts = 0;

        $attempts++;

        if ($attempts > 3)
            $this->_completed = 1;  //too many attempts, request no longer valid

        $this->setData('verificationAttempts', $attempts);

        if ($attempts > 3)
            throw new Exception(_('Too many password reset attempts. Request a new verification email.'), 'usr112');
    }

    /**
     * @param string $token
     * @return bool
     * @throws Exception
     */
    public function isTokenValid(string $token): bool
    {
        if ($this->_completed)
            throw new Exception(_('Password reset session is already completed.'), 'usr113');

        return Carbon::createFromFormat('Y-m-d H:i:s', $this->_createdAt)
            ->addMinutes(WEBconstants::passwordTokenValidity())
            ->greaterThan(Carbon::now());
    }

    /**
     * @param string $verificationCode
     * @return bool
     * @throws Exception
     */
    public function isCodeValid (string $verificationCode): bool
    {
        if ($this->_completed)
            throw new Exception(_('Password reset session is already completed.'), 'usr113');

        $this->increaseAttempts();

        if (empty($this->getData('verificationCode')) || $this->getData('verificationCode') != $verificationCode)
            return false;

        return true;
    }

    /**
     * @param string $verificationCode
     */
    public function setVerificationCode(string $verificationCode)
    {
        $this->setData('verificationCode', $verificationCode);
    }

}


