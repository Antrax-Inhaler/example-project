<?php

namespace App\Http\Controllers\Traits;

use Cyberma\LayerFrame\Contracts\Pagination\IPaginator;
use Illuminate\Http\Request;

trait Paginator
{
    protected function setPaginator(Request $request)
    {
        $paginator = resolve(IPaginator::class);   //this is singleton for the whole app

        $page = null; $perPage = null; $orderDir = null; $orderBy = null;

        $paramNames = [
            'page' => ['page'],
            'perPage' => ['perPage', 'perpage', 'per_page'],
            'orderBy' => ['orderBy', 'order_by', 'orderby', 'order'],
            'orderDir' => ['order', 'order_direction']
        ];

        $defaults = [
            'page' => 1,
            'perPage' => 30,  //default
            'orderBy' => 'createdAt',  //default
            'orderDir' => 'asc',  //default
        ];

        foreach($paramNames as $variable => $possibilities) {
            $$variable = $defaults[$variable]; //assign default first

            foreach ($possibilities as $paramName) {
                if ($request->has($paramName)) {
                    $$variable = $request->get($paramName, $defaults[$variable]);    //$$variable is not a mistake!
                    break;
                }
            }
        }


        $paginator->setPaginator((int)$page, (int)$perPage, $orderBy, $orderDir);
    }
}
