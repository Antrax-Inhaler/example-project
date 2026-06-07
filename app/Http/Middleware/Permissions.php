<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Http\Response;


class Permissions
{
    /**
     * @param Request $request
     * @param Closure $next
     * @param string $permission
     * @return Application|ResponseFactory|Response|mixed
     */
    public function handle(Request $request, Closure $next, string $permission)
    {
        $hasPermission = $request->user()->hasPermission($permission);
        if(!$hasPermission) {
            return response([
                    'error' => true,
                    'message' => 'You do not have a permission to load this data',
                    'code' => '1',
                    'data' => null,
            ], 401);
        }

        return $next($request);
    }
}
