<?php

namespace App\Http\Controllers\Traits;

use App\Settings\WEBconstants;
use Illuminate\Support\Facades\Session;

trait Languages
{
    protected function setEnvLanguage()
    {
        if (Session::has('locale')) {
            $locale = Session::get('locale', 'en_US');
        }
        else {
            $locale = WEBconstants::shortLanguageToLong(substr(app('request')->server('HTTP_ACCEPT_LANGUAGE'), 0, 2));
        }

        // LaravelGettext::setLocale($locale);
        //$this->lang->setEnvLang($locale);
    }
}