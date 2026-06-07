<?php

namespace App\Http\Controllers\Traits;

use Cyberma\LayerFrame\Contracts\Pagination\ITableSearcher;
use Illuminate\Http\Request;

trait Searcher
{
    protected function setSearcher(Request $request)
    {
        $searcher = resolve(ITableSearcher::class);   //this is singleton for the whole app

        $searchAt = null;
        $searchFor = null;
        $searchOperator = null;

        $paramNames = [
            'searchAt' => ['searchAt', 'searchat', 'search_at'],
            'searchFor' => ['searchFor', 'searchfor', 'search_for'],
            'searchOperator' => ['searchOperator', 'searchoperator', 'search_operator'],
        ];

        $defaults = [
            'searchAt' => null,
            'searchFor' => null,  //default
            'searchOperator' => 'eq',  //default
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

        $searcher->setSearcher($searchAt, $searchFor, $searchOperator);
    }
}
