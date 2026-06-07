<?php
/**
 * Created by Cyberma s.r.o.
 * Web: www.cyberma.net
 * User: Peter Matisko
 * Date: 26.02.2021
 */

namespace App\Modules\User\Contracts\Models;

use App\Modules\Role\Contracts\Models\IRole;
use App\Modules\UserFinance\Contracts\Models\IUserFinance;
use Cyberma\LayerFrame\Contracts\Models\IModel;

/**
 * Interface IUser
 * @property int $id
 * @property int $roleId
 * @property string $email
 * @property string $phone
 * @property string $firstName
 * @property string $lastName
 * @property string $username
 * @property string $password
 * @property string $rememberToken
 * @property string $aboutMe
 * @property string $timezone
 * @property array $fsPermissions
 * @property string|\DateTime $createdAt
 * @property string|\DateTime $updatedAt
 */
interface IUser extends IModel
{

    public function hasPermission(string|array $permission) : bool;

    public function getPermissions() : ?array;

    public function getRememberTokenName();

    public function isBannedForVerification();

    public function isVerified();

    public function isVerificationPossible();

    public function isVerificatationCodeValid(string $verificationCode);

    public function verifyAccount();

    public function newVerificationAttempt();

    public function bannedForVerificationSentNow();

    public function receivedBannedNotification(): bool;

    public function isVerificationBanned(): bool;

    public function clearVerificationBan();

    public function setVerificationCode(string $verificationCode);

    public function getIdentifier();

    public function isRoot(): bool;

    public function withAccessToken(string $accessToken);

    public function routeNotificationForMail($notification);

    public function notifyUser($instance);

    public function getRole(): IRole;

    public function setRole(IRole $role): void;

    public function getUserFSGroups(): array;

    public function getBilling(): ?IUserBilling;

    public function setBilling(IUserBilling $billing): void;

    public function getFinance(): ?IUserFinance;

    public function setFinance(IUserFinance $finance): void;
}
