<?php
/**
 * Created by Cyberma s.r.o.
 * User: Peter Matisko
 * Date: 6.2.2022
 * Time: 19:35
 */

namespace App\Modules\User\Models;

use App\Modules\Role\Contracts\Models\IRole;
use App\Modules\User\Contracts\Models\IUser;
use App\Modules\User\Contracts\Models\IUserBilling;
use App\Modules\UserFinance\Contracts\Models\IUserFinance;
use Cyberma\LayerFrame\Models\Model;
use Cyberma\LayerFrame\Models\Traits\Authenticatable;
use Cyberma\LayerFrame\Models\Traits\JsonData;
use Cyberma\LayerFrame\Exceptions\CodeException;
use Carbon\Carbon;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableInterface;


class User extends Model implements AuthenticatableInterface, IUser
{
    use Notifiable, CanResetPassword;
    use Authenticatable, Authorizable, JsonData;

    protected $_roleId;

    protected $_email;

    protected $_phone;

    protected $_firstName;

    protected $_lastName;

    protected $_username;

    protected $_password;

    protected $_rememberToken;

    protected $_registrationLocation;

    protected $_fsPermissions = [];

    protected $_aboutMe;

    protected $_verified;

    protected $_timezone;

    protected $_roleName;

    protected $_permissions = [];

    // for maxAttempts throttle control
    public int $api = 0;

    protected IRole $role;

    protected IUserBilling $billing;

    protected IUserFinance $finance;

    protected $accessToken;

    /**
     * User constructor.
     * @param array $attributes
     */
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }

    /**
     * Get the value of the model's primary key.
     *
     * @return mixed
     */
    public function getKey()
    {
        return $this->getAttribute($this->primaryKey);
    }

    /**
     * @param string|array $permissions
     * @return bool
     */
    public function hasPermission(string|array $permissions) : bool
    {
        if($this->_roleName === 'root' || in_array('root', $this->_permissions))
            return true;

        if(is_string($permissions)) {
            return in_array($permissions, $this->_permissions);
        }

        foreach($permissions as $permission) {
            if(!in_array($permission, $this->_permissions)) {
                return false;
            }
        }

        return true;
    }


    public function getPermissions() : ?array
    {
        return $this->_permissions;
    }


    /**
     * @return string
     */
    public function getRememberTokenName()
    {
        return 'rememberToken';
    }


    /**
     * @return bool
     */
    public function isBannedForVerification()
    {
        $bannedForVerificationSent = $this->getData('bannedForVerificationSent');

        if (empty($bannedForVerificationSent))
            return false;

        if (Carbon::parse($bannedForVerificationSent)->addMinutes(15)->greaterThanOrEqualTo(Carbon::now()))
            return true;

        return false;
    }


    /**
     * @return bool
     */
    public function isVerified()
    {
        return $this->_verified == 1;
    }

    /**
     * @return bool
     */
    public function isVerificationPossible()
    {
        $attempts = $this->getData('verificationAttempts');
        if (empty($attempts))
            return true;

        return $attempts > 4 ? false : true;
    }

    /**
     * @param int $verificationCode
     * @return bool
     */
    public function isVerificatationCodeValid (string $verificationCode)
    {

        $savedCode = $this->getData('verificationCode');
        if (empty($savedCode))
            return false;

        return $savedCode == $verificationCode;
    }

    /**
     *
     */
    public function verifyAccount ()
    {  //verifies and cleans up
        $this->verified = 1;

        $this->makeAttributeDirty('verified');

        // $this->deleteDataItem('verificationAttempts');
        // $this->deleteDataItem('bannedForVerificationSent');
        // $this->deleteDataItem('verificationCode');
    }

    /**
     * @return bool
     */
    public function newVerificationAttempt()
    {

       $attempts = $this->getData('verificationAttempts');

       if (empty($attempts))
            $attempts = 0;

        $attempts ++;
        $this->setData('verificationAttempts', $attempts);

        if ($attempts > 4) {
            return false;  //is banned
        }

        return true;
    }

    /**
     *
     */
    public function bannedForVerificationSentNow()
    {
        $this->setData('bannedForVerificationSent', Carbon::now()->toDateTimeString());
    }

    /**
     * @return bool
     */
    public function receivedBannedNotification(): bool
    {

        return empty($this->getData('bannedForVerificationSent'))
            ? false
            : $this->isVerificationBanned();   //checks if ban expired or not
    }

    /**
     * @return bool
     */
    public function isVerificationBanned(): bool
    {

        $bannedForVerificationSent = $this->getData('bannedForVerificationSent');
        return empty($bannedForVerificationSent)
            ? false
            : Carbon::parse($bannedForVerificationSent)->addMinutes(15)->greaterThan(Carbon::now());
    }


    public function clearVerificationBan()
    {
        unset($this->attributes['data']['bannedForVerificationSent']);
        $this->attributes['data']['verificationAttempts'] = 0;
    }

    /**
     * @param string $verificationCode
     */
    public function setVerificationCode(string $verificationCode)
    {
        $this->setData('verificationCode', $verificationCode);
    }


    public function getIdentifier()
    {
        return $this->attributes['id'];
    }


    public function isRoot(): bool
    {
        return $this->_roleName === 'root' || in_array('root', $this->_permissions);
    }


    /**
     * Set the current access token for the user.
     *
     * @return $this
     */
    public function withAccessToken($accessToken)
    {
        $this->accessToken = $accessToken;

        return $this;
    }


    public function routeNotificationForMail($notification)
    {
        return property_exists($notification, 'email')
            ? $notification->email
            : $this->_email;

    }


    public function notifyUser($instance)
    {
        $this->notify($instance);
    }

    /**
     * @return IRole
     */
    public function getRole(): IRole
    {

        if(is_null($this->role)) {
            throw new CodeException(_('Role has not been set for this user.'), 'usr125', ['class' => $this], 500);
        }

        return $this->role;
    }

    /**
     * @param IRole $role
     */
    public function setRole(IRole $role): void
    {
        $this->role = $role;
        $this->_roleName = $role->roleName;
    }

    /**
     * Returns user's filesystem groups
     *
     * @return array
     */
    public function getUserFSGroups(): array
    {
        if(empty($this->_fsPermissions))
            return [];

        return (array_key_exists('groups', $this->_fsPermissions))
            ? $this->_fsPermissions['groups']
            : [];
    }

    /**
     * @return IUserBilling
     */
    public function getBilling(): ?IUserBilling
    {
        return isset($this->billing) ? $this->billing : null;
    }

    /**
     * @param IUserBilling $billing
     */
    public function setBilling(IUserBilling $billing): void
    {
        $this->billing = $billing;
    }

    /**
     * @return IUserFinance
     */
    public function getFinance(): ?IUserFinance
    {
        return $this->finance;
    }

    /**
     * @param IUserFinance $finance
     */
    public function setFinance(IUserFinance $finance): void
    {
        $this->finance = $finance;
    }

    /**
     * @param array $whichAttributes
     * @param array $except
     * @return array
     */
    public function toArray(array $whichAttributes = [], array $except = []) : array
    {
        $except[] = ['password'];

        $userAsArray = parent::toArray($whichAttributes, $except);

        $userAsArray['permissions'] = isset($this->role) ? $this->role->permissions : [];

        return $userAsArray;
    }

    public function getAuthPasswordName()
    {
        return 'password';
    }
}
