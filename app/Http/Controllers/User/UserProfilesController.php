<?php

namespace App\Http\Controllers\User;

use App\Modules\Auth\InputModels\UserProfilesInput;
use App\Modules\User\Services\UsersService;
use App\Http\Controllers\Common\APIController;
use App\Modules\Role\Services\RolesService;
use App\Modules\User\ApiMaps\UserApiMap;
use App\Modules\User\Contracts\Models\IUserBillingFactory;
use App\Modules\User\Contracts\Models\IUserFactory;
use App\Modules\User\InputModels\UsersBillingInput;
use Cyberma\LayerFrame\Contracts\InputParsers\IInputParser;
use Cyberma\LayerFrame\Exceptions\Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Utils\GeoFunctions;
use Cyberma\LayerFrame\Contracts\ApiMappers\IApiMapper;
use App\Modules\User\InputModels\UsersInput;


class UserProfilesController extends APIController
{

    private UsersService $userProfilesService;

    private $inputParser;

    private IApiMapper $apiMapper;


    public function __construct(UsersService $userProfilesService, IInputParser $inputParser, IApiMapper $apiMapper)
    {
        parent::__construct();
        $this->userProfilesService = $userProfilesService;
        $this->inputParser = $inputParser;
        $this->apiMapper = $apiMapper;
    }


    public function getAllProfiles()
    {
    }


    public function getProfile(Request $request, UsersService $usersService, RolesService $rolesService)
    {
        try {
            $userRaw = $usersService->getUserWithBilling(Auth::user()->id);
            $user = $this->apiMapper->mapModelToApi($userRaw, UserApiMap::MAIN_ATTRIBUTES);

            if ($userRaw->getBilling()) {
                $user['billing'] = $this->apiMapper->mapModelToApi($userRaw->getBilling(), UserApiMap::BILLING_MAIN);

                if ($user['roleId']) {
                    $role = $rolesService->getRole($user['roleId']);
                    $user['roleName'] = $role->roleName;
                }

                if ($user['billing']['country']) {
                    $user['billing']['countryName'] = GeoFunctions::getCountries($user['billing']['country']);
                }
            }

            return $this->returnSuccess(_('Profile read successfully.'), $user);

        } catch (Exception $e) {
            return $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }


    public function updateAccount(Request $request, UserProfilesInput $userProfilesInput)
    {
        try {
            $userProfilesInput->setInputOperation('updateAccount');
            $userProfilesInput = $this->inputParser->parse($userProfilesInput, $request->body);
            $this->userProfilesService->updateAccount($userProfilesInput, Auth::user());

            return $this->returnSuccess(_('Update Account Successful. Verify your email if you have email changes.'), []);

        } catch (Exception $e) {
            return $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }


    public function updatePassword(Request $request, UserProfilesInput $userProfilesInput)
    {
        try {
            $userProfilesInput->setInputOperation('updatePassword');
            $userProfilesInput = $this->inputParser->parse($userProfilesInput, $request->body);
            $user = Auth::user();

            if (!$this->userProfilesService->updatePassword($userProfilesInput, $user))
                throw new Exception(_('Old password does not match.'), 'usr123');

            return $this->returnSuccess(_('Update Password Successful.'), []);

        } catch (Exception $e) {
            return $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }


    /**
     * PATCH /api/user/profile
     *
     * Reads JSON via $request->json()->all() (not $request->body which is null
     * for JSON requests through the web+api middleware stack).
     *
     * id and roleId are always overridden from Auth::user() so they cannot
     * be spoofed by the client.
     */
    public function updateProfile(
        Request             $request,
        IUserFactory        $userFactory,
        IUserBillingFactory $userBillingFactory,
        UsersInput          $usersInput,
        UsersBillingInput   $usersBillingInput
    ) {
        try {
            $authUser = Auth::user();

            // $request->body is null for JSON — use json()->all() instead
            $body             = $request->json()->all();
            $body['id']       = $authUser->id;      // enforce server-side — cannot be spoofed
            $body['roleId']   = $authUser->roleId;  // enforce server-side

            // Parse and validate user fields
            $usersInput = $this->inputParser->parse($usersInput, $body, 'updateUser');

            // Parse and validate billing fields
            $billingData           = $body['billing'] ?? [];
            $billingData['userId'] = $authUser->id;
            $billingOp             = !empty($billingData['id']) ? 'updateUserBilling' : 'createUserBilling';
            $usersBillingInput     = $this->inputParser->parse($usersBillingInput, $billingData, $billingOp);

            // Build domain models from validated input
            $user    = $userFactory->createModel($usersInput->toArray());
            $billing = $userBillingFactory->createModel($usersBillingInput->toArray());

            // updateUser uses raw DB queries — bypasses LayerFrame ORM INSERT/UPDATE ambiguity
            $user = $this->userProfilesService->updateUser($user, $billing);

            // Map saved (re-fetched) data for the API response
            $userArray = $this->apiMapper->mapModelToApi($user, UserApiMap::ALL_USERS_TABLE);

            $savedBilling = $user->getBilling();
            $userArray['billing'] = $savedBilling
                ? $this->apiMapper->mapModelToApi($savedBilling, UserApiMap::BILLING_MAIN)
                : null;

            return $this->returnSuccess(_('User updated successfully.'), $userArray);

        } catch (\Throwable $e) {
            Log::error('[updateProfile] exception', [
                'class' => get_class($e),
                'msg'   => $e->getMessage(),
                'file'  => $e->getFile(),
                'line'  => $e->getLine(),
            ]);
            return $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }


    public function saveProfile()
    {
    }

    public function resendEmailConfigrmation()
    {
    }

    public function confirmEmailChange()
    {
    }

    public function changeCountry()
    {
    }

    public function getDownloads()
    {
    }
}