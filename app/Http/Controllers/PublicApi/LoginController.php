<?php

namespace App\Http\Controllers\PublicApi;

use App\Modules\Auth\InputModels\UserLoginInput;
use App\Modules\Auth\Services\LoginService;
use App\Modules\User\ApiMaps\UserApiMap;
use App\Modules\User\Models\PasswordReset;
use App\Http\Controllers\Common\APIController;
use Cyberma\LayerFrame\Contracts\ApiMappers\IApiMapper;
use Cyberma\LayerFrame\Contracts\InputParsers\IInputParser;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Cyberma\LayerFrame\Exceptions\Exception;
use Illuminate\Support\Facades\Auth;


class LoginController extends APIController
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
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
     * @param LoginService $loginService
     * @param UserLoginInput $userLoginInput
     * @return JsonResponse|\Illuminate\Http\Response
     * @throws \Illuminate\Validation\ValidationException
     */
    public function login (Request $request, LoginService $loginService, UserLoginInput $userLoginInput)
    {
        try {
            if ($this->hasTooManyLoginAttempts($request)) {
                $this->fireLockoutEvent($request);

                $this->sendLockoutResponse($request);  //throws exception
            }

            $userLoginInput = $this->inputParser->parse($userLoginInput, $request->body, 'login');

            $loginData = $loginService->loginUser($userLoginInput->email, $userLoginInput->password, $userLoginInput->remember);

            $loginData['user'] = $this->apiMapper->mapModelToApi($loginData['user'], UserApiMap::MAIN_ATTRIBUTES);

            return $this->returnSuccess(_('Login successful. Loading ...'), $loginData)->withCookie(cookie('wg_session', session()->getId()));
        }
        catch (Exception $e) {
            return $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }

    /**
     * Return an empty response simply to trigger the storage of the CSRF cookie in the browser.
     * Copied from Sanctum package
     */
    public function csrfCookie(Request $request)
    {
        if ($request->expectsJson()) {
            return new JsonResponse(status: 204);
        }

        return new Response(status: 204);
    }

    /**
     * @param Request $request
     * @param LoginService $loginService
     * @param UserLoginInput $userLoginInput
     * @param PasswordReset $passwordReset
     * @return JsonResponse|Response
     */
    public function passResetRequest (Request $request, LoginService $loginService, UserLoginInput $userLoginInput, PasswordReset $passwordReset)
    {
        try {
            $userLoginInput = $this->inputParser->parse($userLoginInput, $request->body, 'passResetRequest');

            $includeLink = false;
            if(array_key_exists('includeLink', $request->body)) {
                $includeLink = (bool)$request->body['includeLink'];
            }

            $passReset = $loginService->providePassReset($userLoginInput->email, $passwordReset, $includeLink);

            return $this->returnSuccess(_('Please, check your email for the link.'), ['expiration' => $passReset->getExpiration()]);
        }
        catch (Exception $e) {
            return $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }

    /**
     * @param Request $request
     * @param LoginService $loginService
     * @param UserLoginInput $userLoginInput
     * @return JsonResponse|Response
     */
    public function passReset (Request $request, LoginService $loginService, UserLoginInput $userLoginInput)
    {
        try {
            $userLoginInput = $this->inputParser->parse($userLoginInput, $request->body, 'passReset');

            $loginService->doPassReset($userLoginInput->token, $userLoginInput->password);

            return $this->returnSuccess(_('Password reset successful. You can log in.'));
        }
        catch (Exception $e) {
            return $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }

    /**
     * @param Request $request
     * @param LoginService $loginService
     * @param string $token
     * @return JsonResponse|Response
     */
    public function getPasswordResetByToken(Request $request, LoginService $loginService, string $token)
    {
        try {
            $passwordReset = $loginService->getPasswordResetByToken($token);
            if(!$passwordReset || !$passwordReset->isTokenValid($token))
                throw new Exception(_('Password reset token is not valid.'), 'usr111');

            return $this->returnSuccess(_('Password reset read successful.'), ['token' => $passwordReset->token]);
        }
        catch (Exception $e) {
            return $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }

    /**
     * @param Request $request
     * @param LoginService $loginService
     *
     * @return JsonResponse
     */
    public function logout (Request $request, LoginService $loginService)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return $this->returnSuccess(_('Logged out'));
    }
}
