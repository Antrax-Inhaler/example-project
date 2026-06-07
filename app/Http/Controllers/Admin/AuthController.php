<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Common\APIController;
use Cyberma\LayerFrame\Contracts\ApiMappers\IApiMapper;
use Cyberma\LayerFrame\Contracts\InputParsers\IInputParser;
use Illuminate\Support\Str;


class AuthController extends APIController
{
    private IInputParser $inputParser;
    private IApiMapper $apiMapper;


    public function __construct(IInputParser $inputParser, IApiMapper $apiMapper)
    {
        parent::__construct();
        $this->inputParser = $inputParser;
        $this->apiMapper = $apiMapper;
    }


    public function createToken()
    {
        $plainToken = Str::random(40);

        return $this->returnSuccess('Bearer Token', [
            'Bearer' => $plainToken,
            'tokenHash' => hash('sha256', $plainToken)
        ]);
    }
}
