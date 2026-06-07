<?php
namespace App\Modules\User\Services;

use App\Modules\User\Contracts\Models\IUser;
use App\Modules\User\Contracts\Models\IUserBilling;
use App\Modules\User\Contracts\Repositories\IUserBillingRepository;
use App\Modules\User\Contracts\Repositories\IUserRepository;
use App\Modules\User\InputModels\UserFilterInput;
use App\Modules\User\Models\User;
use App\Modules\User\InputModels\UsersInput;
use App\Modules\User\InputModels\UsersBillingInput;
use Illuminate\Support\Collection;
use Cyberma\LayerFrame\Contracts\Pagination\IPaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;


class UsersService
{
    private IUserRepository $userRepository;
    private IUserBillingRepository $userBillingRepository;

    public function __construct(IUserRepository $userRepository, IUserBillingRepository $userBillingRepository)
    {
        $this->userRepository = $userRepository;
        $this->userBillingRepository = $userBillingRepository;
    }

    public function getById(int $userId): IUser
    {
        return $this->userRepository->getById($userId);
    }

    public function getUsers(IPaginator $paginator, UserFilterInput $filter = null): Collection
    {
        return $this->userRepository->get(
            optional($filter)->toArray() ?? [], [],
            $paginator->getPagination(), $paginator->getOrderBy()
        );
    }

    public function getUsersByIds(array $ids): Collection
    {
        return $this->userRepository->getUsersByIDs($ids, ['firstName', 'lastName']);
    }

    public function getUsersCount(array $conditions = []): int
    {
        return $this->userRepository->getCount($conditions);
    }

    public function searchInUsers(string $keywords, IPaginator $pagination, array $attributes = []): Collection
    {
        return $this->userRepository->searchInAttributes(
            $keywords, ['email', 'firstName', 'lastName', 'username'],
            $attributes, $pagination->getPagination()
        );
    }

    public function addBillingsToUser(IUser $user): ?IUserBilling
    {
        return $this->userBillingRepository->getByUserId($user->id);
    }

    public function addBillingsToUsers(Collection $users): Collection
    {
        $ids = $users->map(fn(IUser $u) => $u->id);
        $billings = $this->userBillingRepository->getByUserIDs($ids->toArray());
        $users->each(function (IUser $user) use ($billings) {
            $b = $billings->get($user->id);
            if ($b) $user->setBilling($b);
        });
        return $users;
    }

    public function getUsersNames(array $ids): array
    {
        return $this->userRepository->getUsersByIDs($ids, ['firstName', 'lastName', 'username']);
    }

    public function getByEmail(string $email, array $attributes = []): ?IUser
    {
        return $this->userRepository->getByEmail($email, $attributes);
    }

    public function getUser(int $userId, array $attributes = []): ?User
    {
        return $this->userRepository->getById($userId, $attributes);
    }

    public function getByUsername(string $username, array $attributes = []): IUser
    {
        return $this->userRepository->getByUsername($username, $attributes);
    }

    public function getUserWithBilling(int $userId, array $attributes = []): IUser
    {
        $user = $this->userRepository->getById($userId, $attributes);
        $billing = $this->userBillingRepository->getByUserId($userId);
        if ($billing) $user->setBilling($billing);
        return $user;
    }

    /**
     * Update profile using raw DB queries — bypasses LayerFrame ORM entirely.
     * Confirmed working via debug_update.php tinker test.
     */
    public function updateUser(IUser $user, IUserBilling $billing): IUser
    {
        // ── DIAGNOSTIC: log every property on both models ─────────────────────
        Log::info('[updateUser] user model received', [
            'id'        => $user->id,
            'firstName' => $user->firstName,
            'lastName'  => $user->lastName,
            'email'     => $user->email,
            'username'  => $user->username,
            'phone'     => $user->phone,
        ]);
        Log::info('[updateUser] billing model received', [
            'id'            => $billing->id,
            'userId'        => $billing->userId,
            'country'       => $billing->country,
            'currency'      => $billing->currency,
            'company'       => $billing->company,
            'companyNumber' => $billing->companyNumber,
            'vat'           => $billing->vat,
            'address1'      => $billing->address1,
            'city'          => $billing->city,
        ]);

        // ── 1. Update users ───────────────────────────────────────────────────
        $userUpdate = [
            'first_name' => $user->firstName,
            'last_name'  => $user->lastName,
            'email'      => $user->email,
            'username'   => $user->username,
            'phone'      => $user->phone,
            'updated_at' => now(),
        ];
        if (!is_null($user->timezone)) {
            $userUpdate['time_zone'] = $user->timezone;
        }

        $userRows = DB::table('users')->where('id', $user->id)->update($userUpdate);
        Log::info('[updateUser] users rows affected', ['rows' => $userRows, 'id' => $user->id]);

        // ── 2. Update or insert billing ───────────────────────────────────────
        $billingUpdate = [
            'company'        => $billing->company,
            'company_number' => $billing->companyNumber,
            'vat'            => $billing->vat,
            'address1'       => $billing->address1,
            'address2'       => $billing->address2,
            'city'           => $billing->city,
            'state'          => $billing->state,
            'country'        => $billing->country,
            'currency'       => $billing->currency,
            'zip'            => $billing->zip ?? null,
            'updated_at'     => now(),
        ];

        if (!empty($billing->id)) {
            $billingRows = DB::table('user_billings')
                ->where('id', $billing->id)
                ->update($billingUpdate);
            Log::info('[updateUser] user_billings rows affected', ['rows' => $billingRows, 'billing_id' => $billing->id]);
        } else {
            $billingUpdate['user_id']    = $user->id;
            $billingUpdate['created_at'] = now();
            $newId = DB::table('user_billings')->insertGetId($billingUpdate);
            Log::info('[updateUser] user_billings inserted', ['new_id' => $newId]);
        }

        // ── 3. Re-fetch ground truth from DB ─────────────────────────────────
        $savedUser    = $this->userRepository->getById($user->id);
        $savedBilling = $this->userBillingRepository->getByUserId($user->id);
        if ($savedBilling) $savedUser->setBilling($savedBilling);

        Log::info('[updateUser] re-fetched from DB', [
            'firstName'     => $savedUser->firstName,
            'country'       => $savedBilling?->country,
            'companyNumber' => $savedBilling?->companyNumber,
        ]);

        return $savedUser;
    }

    public function createUser(IUser $user): IUser
    {
        $user->password = Hash::make($user->password);
        $this->userRepository->store($user);
        return $user;
    }

    public function createUserBilling(IUserBilling $userBilling): IUserBilling
    {
        $userBilling->braintree = json_encode($userBilling->braintree);
        $userBilling = $this->userBillingRepository->store($userBilling);
        return $this->userBillingRepository->getByUserId($userBilling->userId);
    }

    public function deleteUser(int $userId): int
    {
        $b = $this->userBillingRepository->getByUserId($userId);
        if ($b) $this->userBillingRepository->deleteById($b->id);
        return $this->userRepository->deleteById($userId);
    }
}