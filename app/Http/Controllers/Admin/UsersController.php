<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Common\APIController;
use App\Modules\User\ApiMaps\UserApiMap;
use App\Modules\User\Contracts\Models\IUser;
use App\Modules\User\Contracts\Models\IUserBillingFactory;
use App\Modules\User\Contracts\Models\IUserFactory;
use App\Modules\User\Models\PasswordReset;
use App\Modules\User\InputModels\UsersBillingInput;
use App\Modules\User\InputModels\UsersInput;
use App\Modules\User\Services\UsersService;
use Cyberma\LayerFrame\Contracts\ApiMappers\IApiMapper;
use Cyberma\LayerFrame\Contracts\InputParsers\IInputParser;
use Cyberma\LayerFrame\Contracts\Pagination\IPaginator;
use Cyberma\LayerFrame\Contracts\Pagination\ITableSearcher;
use Cyberma\LayerFrame\Exceptions\Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Modules\Auth\Services\LoginService;


class UsersController extends APIController
{

    private IInputParser $inputParser;

    private UsersService $usersService;
    private IApiMapper $apiMapper;


    public function __construct(IInputParser $inputParser, UsersService $usersService, IApiMapper $apiMapper)
    {
        parent::__construct();
        $this->inputParser = $inputParser;
        $this->usersService = $usersService;
        $this->apiMapper = $apiMapper;
    }

    /**
     * @param Request $request
     * @param IPaginator $paginator
     * @return JsonResponse|Response
     */
    public function getUsers(Request $request, IPaginator $paginator)
    {
        try {
            $users = $this->usersService->getUsers($paginator);
            $totalUsers = $this->usersService->getUsersCount();
            $this->usersService->addBillingsToUsers($users);

            $usersAsArray = $users->map(function (IUser $s) {
                $user = $this->apiMapper->mapModelToApi($s, UserApiMap::MAIN_ATTRIBUTES);
                $user['billing'] = $s->getBilling() ? $this->apiMapper->mapModelToApi($s->getBilling(), UserApiMap::BILLING_MAIN) : null;

                return $user;
            });

            $meta = [
                'pagination' => array_merge($paginator->getPagination(),
                    ['total' => $totalUsers],
                    $paginator->getOrderBy()
                ),
            ];

            return $this->returnSuccess(_('Users read successfully.'), $usersAsArray, $meta);
        }
        catch(Exception $e) {
            return $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }

    /**
     * @param Request $request
     *
     * @param UsersService $usersService
     * @param UsersInput $usersInput
     */
    public function getUsersBySearch(Request $request, ITableSearcher $searcher, IPaginator $paginator)
    {
        try {
            if (!$searcher->searchFor) {
                return $this->returnSuccess(_('No users found or the search phrase is missing.'), []);
            }

            $users = $this->usersService->searchInUsers($searcher->searchFor, $paginator, $this->attributes);
            $this->usersService->addBillingsToUsers($users);


            $usersAsArray = $users->map(function (IUser $s) {
                $user = $this->apiMapper->mapModelToApi($s, UserApiMap::MAIN_ATTRIBUTES);
                $user['billing'] = $s->getBilling() ? $this->apiMapper->mapModelToApi($s->getBilling(), UserApiMap::BILLING_MAIN) : null;

                return $user;
            });

            $meta = [
                'pagination' => array_merge($paginator->getPagination(),
                    $paginator->getOrderBy()
                ),
            ];

            return $this->returnSuccess(_('Users read successfully.'), $usersAsArray, $meta);
        }
        catch(Exception $e) {
            return $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }

    /**
     * @param Request $request
     * @param UsersService $usersService
     * @param int $userId
     * @return JsonResponse|Response
     */
    public function getUser(Request $request, UsersService $usersService, int $userId)
    {
        try {
            $attributes = [];

            if ($request->has('attrSet')) {
                if ($request->attrSet == 'fsPermissions') {
                    $attributes = ['id', 'fsPermissions'];
                }
            }

            $user = $usersService->getUser($userId, $attributes);
            if(!$user) {
                return $this->returnSuccess(_('User does not exist.'));
            }

            return $this->returnSuccess(_('User read successfully.'), $this->apiMapper->mapModelToApi($user, UserApiMap::MAIN_ATTRIBUTES));
        }
        catch (Exception $e) {
            return $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }

    /**
     * @param Request $request
     * @param UsersService $usersService
     * @param string $email
     * @return JsonResponse|Response
     */
    public function getUserByEmail(Request $request, UsersService $usersService, string $email)
    {
        try {
            $attributes = [];

            $user = $usersService->getByEmail($email, $attributes);

            return $this->returnSuccess(_('User read successfully.'), $this->apiMapper->mapModelToApi($user, UserApiMap::MAIN_ATTRIBUTES));

        }
        catch (Exception $e) {
            return $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }

    /**
     * @param Request $request
     * @param UsersService $usersService
     * @param int $userId
     * @return JsonResponse|Response
     */
    public function getUserWithBilling(Request $request, UsersService $usersService, int $userId)
    {
        try {
            $attributes = [];

            if ($request->has('attrSet')) {
                if ($request->attrSet == 'filePermissions') {
                    $attributes = ['id', 'filePermissions'];
                }
            }

            $user = $usersService->getUserWithBilling($userId, $attributes);

            $userAsArray = $this->apiMapper->mapModelToApi($user, UserApiMap::ALL_USERS_TABLE);
            $billing = $user->getBilling();
            $userAsArray['billing'] = $billing ? $this->apiMapper->mapModelToApi($billing, UserApiMap::BILLING_MAIN) : null;

            return $this->returnSuccess(_('User read successfully.'), $userAsArray);
        }
        catch (Exception $e) {
            return $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }

    /**
     * @param Request $request
     * @param IUserFactory $userFactory
     * @param IUserBillingFactory $userBillingFactory
     * @param UsersInput $usersInput
     * @param UsersBillingInput $usersBillingInput
     * @return JsonResponse|Response
     */
    public function updateUser(Request $request, IUserFactory $userFactory, IUserBillingFactory $userBillingFactory,
                               UsersInput $usersInput, UsersBillingInput $usersBillingInput)
    {
        try {
            // $usersInput->__set('id', $request->body['id']);
            $usersInput = $this->inputParser->parse($usersInput, $request->body, 'updateUser');

            if ($request->body['billing']['id']) {
                $usersBillingInput = $this->inputParser->parse($usersBillingInput, $request->body['billing'], 'updateUserBilling');
            }
            else {
                $usersBillingInput = $this->inputParser->parse($usersBillingInput, $request->body['billing'], 'createUserBilling', ['userId' => $usersInput->id]);
            }

            $user = $userFactory->createModel($usersInput->toArray());
            $billing = $userBillingFactory->createModel($usersBillingInput->toArray());

            $user = $this->usersService->updateUser($user, $billing);
            $userArray = $this->apiMapper->mapModelToApi($user, UserApiMap::ALL_USERS_TABLE);

            $billing = $user->getBilling();
            $userArray['billing'] = $billing ? $this->apiMapper->mapModelToApi($billing, UserApiMap::BILLING_MAIN) : null;

            return $this->returnSuccess(_('User updated successfully.'), $userArray);
        }
        catch (Exception $e) {
            return $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }

    /**
     * @param Request $request
     * @param IUserFactory $userFactory
     * @param IUserBillingFactory $userBillingFactory
     * @param UsersInput $usersInput
     * @param UsersBillingInput $usersBillingInput
     * @param LoginService $loginService
     * @param PasswordReset $passwordReset
     * @return JsonResponse|Response
     */
    public function createUser(Request    $request, IUserFactory $userFactory, IUserBillingFactory $userBillingFactory,
                               UsersInput $usersInput, UsersBillingInput $usersBillingInput, LoginService $loginService, PasswordReset $passwordReset)
    {
        try {
            $usersInput = $this->inputParser->parse($usersInput, $request->body, 'createUser');

            $billingData = $request->body['billing'];
            $usersBillingInput = $this->inputParser->parse($usersBillingInput, $billingData, 'createUserBilling');

            $user = $userFactory->createModel($usersInput->toArray());
            $user = $this->usersService->createUser($user);

            $userBilling = $userBillingFactory->createModel($usersBillingInput->toArray());
            $userBilling->userId = $user->id;
            $userBilling = $this->usersService->createUserBilling($userBilling);
            $user->setBilling($userBilling);


            $userArray = $this->apiMapper->mapModelToApi($user, UserApiMap::ALL_USERS_TABLE);
            $billing = $user->getBilling();
            $userArray['billing'] = $billing ? $this->apiMapper->mapModelToApi($billing, UserApiMap::BILLING_MAIN) : null;

            // Send password setup email to new user
            $loginService->providePassReset($user->email, $passwordReset, 0, $user->firstName, true);

            return $this->returnSuccess(_('User added successfully.') , $userArray);
        }
        catch (Exception $e) {
            return $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }

    /**
     * @param Request $request
     * @param UsersService $usersService
     * @param int $userId
     * @return JsonResponse|Response
     */
    public function deleteUser(Request $request, UsersService $usersService, int $userId)
    {
        try {
            $numberOfDeleted = $usersService->deleteUser($userId);

            return $this->returnSuccess(_('User deleted successfully.'), ['numberOfDeleted' => $numberOfDeleted]);

        }
        catch (Exception $e) {
            return $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }
}
