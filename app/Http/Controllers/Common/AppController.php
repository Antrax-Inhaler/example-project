<?php

namespace App\Http\Controllers\Common;

use App\Modules\User\ApiMaps\UserApiMap;
use Cyberma\LayerFrame\Contracts\ApiMappers\IApiMapper;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;


class AppController extends APIController
{
    private IApiMapper $apiMapper;

    public function __construct(IApiMapper $apiMapper)
    {
        parent::__construct();
        $this->apiMapper = $apiMapper;
    }


    /**
     * @return JsonResponse
     */
    public function getInitState ()
    {
        $loggedUser = Auth::user();

        $initialState = [
          'user' => $loggedUser ? $this->apiMapper->mapModelToApi($loggedUser, UserApiMap::MAIN_ATTRIBUTES) : null,
          'loggedIn' => Auth::check(),
        ];

        return $this->returnSuccess('', $initialState);
    }
}
