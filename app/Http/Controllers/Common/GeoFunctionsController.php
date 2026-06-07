<?php

namespace App\Http\Controllers\Common;

use App\Utils\GeoFunctions;
use DateTimeZone;
use Illuminate\Http\Request;


class GeoFunctionsController extends APIController
{
    public function getAllCountries ()
    {              
        $countriesArray = GeoFunctions::getCountries();

        return $this->returnSuccess(_('Countries read successfully.'), $countriesArray);
    }


    public function getTimeZones ()
    {
        $timezonesArray = DateTimeZone::listIdentifiers();

        return $this->returnSuccess(_('Timezones read successfully.'), $timezonesArray);
    }


    public function getAllCurrencies(Request $request)
    {              
        $currencies = GeoFunctions::getCurrencies();

        return $this->returnSuccess(_('Currencies read successfully.'), $currencies);
    }
}
