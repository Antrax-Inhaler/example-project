<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Traits\Paginator;
use App\Http\Controllers\Traits\Searcher;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller as BaseController;
use Cyberma\LayerFrame\Exceptions\ExceptionHandler;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;


class APIController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests, Paginator, Searcher;

    protected ExceptionHandler $exceptionHandler;

    protected array $attributes = [];

    public function __construct()
    {
        $request = app('request');

        $this->setPaginator($request);
        $this->setSearching($request);
        $this->getAttributes($request);
       // $this->setDataLanguage($request);

        $this->exceptionHandler = resolve(ExceptionHandler::class);
    }

    protected function getAttributes(Request $request)
    {
        if(!$request->has('attributes')) return;

        $attributes = explode(",", $request->input('attributes'));
        foreach($attributes as $i => $attribute) {
            $attributes[$i] = substr(trim($attribute), 0, 30);
        }

        $this->attributes = $attributes;
    }

    /**
     * @param Request $request
     * @return void
     */
    protected function setSearching (Request $request)
    {
        $searchParamsExist = $request->has('searchAt') || $request->has('searchat') || $request->has('search_at')
            || $request->has('searchFor') || $request->has('searchfor') || $request->has('search_for');

        if ($searchParamsExist) {
            $this->setSearcher($request);
        }
    }

    /**
     * @param string $errCode
     * @param string $errorMessage
     * @param $data
     * @param array $meta
     * @return JsonResponse
     */
    protected function returnError(string $errCode, string $errorMessage, $data = null, array $meta = [])
    {
        return response()
            ->json(array(
            'error' => true,
            'message' => $errorMessage,
            'data' => $data,
            'meta' => $meta
        ), $errCode);
    }

    /**
     * @param string $message
     * @param $data
     * @param array $meta
     * @return JsonResponse
     */
    protected function returnSuccess (string $message, $data = null, array $meta = [])
    {
        return response()
            ->json(array(
                'error' => false,
                'message' => $message,
                'data' => $data,
                'header' => [
                ],
                'meta' => $meta
            ), 200);
    }
}
