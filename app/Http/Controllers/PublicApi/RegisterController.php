<?php

namespace App\Http\Controllers\PublicApi;

use App\Modules\Auth\InputModels\UserRegistrationInput;
use App\Modules\Auth\Services\RegistrationService;
use App\Modules\User\ApiMaps\UserApiMap;
use App\Modules\User\Contracts\Models\IUserBillingFactory;
use App\Modules\User\Contracts\Models\IUserFactory;
use App\Modules\User\InputModels\UsersInputMapper;
use App\Modules\UserFinance\Contracts\Models\IUserFinanceFactory;
use App\Http\Controllers\Common\APIController;
use App\Utils\GeoFunctions;
use Cyberma\LayerFrame\Contracts\ApiMappers\IApiMapper;
use Cyberma\LayerFrame\Contracts\InputParsers\IInputParser;
use Cyberma\LayerFrame\Exceptions\Exception;
use Cyberma\LayerFrame\InputParsers\InputParser;
use Cyberma\LayerFrame\Utils\Context;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;


class RegisterController extends APIController
{
    private IApiMapper $apiMapper;
    private IInputParser $inputParser;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(IApiMapper $apiMapper, IInputParser $inputParser)
    {
        parent::__construct();

        $this->apiMapper = $apiMapper;
        $this->inputParser = $inputParser;
    }

    /**
     * @param Request $request
     * @param RegistrationService $registrationService
     * @param UsersInputMapper $userInputMapper
     * @param UserRegistrationInput $registrationInput
     * @param IUserFactory $userFactory
     * @param IUserBillingFactory $userBillingFactory
     * @param IUserFinanceFactory $userFinanceFactory
     * @return JsonResponse|Response
     */
    public function register (Request $request, RegistrationService $registrationService, UsersInputMapper $userInputMapper,
                              UserRegistrationInput $registrationInput, IUserFactory $userFactory, IUserBillingFactory $userBillingFactory, IUserFinanceFactory $userFinanceFactory)
    {
        try {
            $registrationInput = $this->inputParser->parse($registrationInput, $request->body, 'register');

            // user location, if valid  data came from api, use them. Otherwise detect by PHP
            $IP = empty($registrationInput->location['IP']) ? GeoFunctions::anonymizeIP(request()->ip()) : $registrationInput->location['IP'];

            // context handles extra data - IP and location
            $context = Context::create([
                'IP' => $IP,
                'region' =>  $registrationInput->location['region'],
                'detectedCountry' => $registrationInput->location['detectedCountry'],
                'selectedCountry' => $registrationInput->location['selectedCountry'],
            ]);

            // hash password
            $registrationInput->bcryptPassword();
            $user = $userFactory->createModel();
            $userFinance = $userFinanceFactory->createModel();
            $userBilling = $userBillingFactory->createModel();

            $user = $userInputMapper->mapRegistrationInput($registrationInput, $user, $context);

            $registrationService->registerUser($context, $user, $userBilling, $userFinance);

            return $this->returnSuccess(_('User was created successfully. Check for verification email.'));
        }
        catch (Exception $e) {
            return $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }

    /**
     * @param Request $request
     * @param RegistrationService $registrationService
     * @param InputParser $inputParser
     * @param UserRegistrationInput $registrationInput
     * @return JsonResponse|\Illuminate\Http\Response
     * @throws \Exception
     */
    public function verify (Request $request, RegistrationService $registrationService, UserRegistrationInput $registrationInput)
    {
        try {

            $verificationInput = $this->inputParser->parse($registrationInput, $request->body, 'verificationCode');

            $user = $registrationService->verifyAccount($verificationInput->email, $verificationInput->verificationCode);

            $apiUser = $this->apiMapper->mapModelToApi($user, UserApiMap::MAIN_ATTRIBUTES);

            $request->session()->regenerate();

            return $this->returnSuccess(_('Account verification was successful. User logged in.'), ['user' => $apiUser ]);
        }
        catch (Exception $e) {
            return $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }

    /**
     * @param Request $request
     * @param RegistrationService $registrationService
     * @param InputParser $inputParser
     * @param UserRegistrationInput $registrationInput
     * @return JsonResponse|Response
     */
    public function newVerificationEmail (Request $request, RegistrationService $registrationService, UserRegistrationInput $registrationInput)
    {
        try {

            $userVerification = $this->inputParser->parse($registrationInput, $request->body, 'newVerificationEmail');

            $registrationService->requestNewVerificationEmail($userVerification->email);

            return $this->returnSuccess(_('New verification code has been sent to your email.'));
        }
        catch (Exception $e) {
            return $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }
}
