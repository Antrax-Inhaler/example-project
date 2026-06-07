<?php

namespace App\Utils;

use Exception;


class GeoFunctions
{
    /**
     * @param string $currency
     * @return string
     */
    public static function currencySign ($currency)
    {
        if ($currency == 'EUR')
            return '&euro;';
        else
            return '&#36;';  //dollar $ sign
    }

    /**
     * @return array
     */
    public static function getCurrencies()
    {
        $currencies = array('EUR', 'USD');

        return $currencies;
    }

    /**
     * @param string $code
     * @return array|string
     */
    public static function getCountries ($code = '')
    {
        $countries = array ( 'AF' => 'Afghanistan', 'AX' => 'Aland Islands', 'AL' => 'Albania', 'DZ' => 'Algeria', 'AS' => 'American Samoa',
            'AD' => 'Andorra', 'AO' => 'Angola', 'AI' => 'Anguilla', 'AQ' => 'Antarctica', 'AG' => 'Antigua And Barbuda', 'AR' => 'Argentina',
            'AM' => 'Armenia', 'AW' => 'Aruba', 'AU' => 'Australia', 'AT' => 'Austria', 'AZ' => 'Azerbaijan', 'BS' => 'Bahamas', 'BH' => 'Bahrain',
            'BD' => 'Bangladesh', 'BB' => 'Barbados', 'BY' => 'Belarus', 'BE' => 'Belgium', 'BZ' => 'Belize', 'BJ' => 'Benin', 'BM' => 'Bermuda',
            'BT' => 'Bhutan', 'BO' => 'Bolivia', 'BA' => 'Bosnia And Herzegovina', 'BW' => 'Botswana', 'BV' => 'Bouvet Island', 'BR' => 'Brazil',
            'IO' => 'British Indian Ocean Territory', 'BN' => 'Brunei Darussalam', 'BG' => 'Bulgaria', 'BF' => 'Burkina Faso', 'BI' => 'Burundi',
            'KH' => 'Cambodia', 'CM' => 'Cameroon', 'CA' => 'Canada', 'CV' => 'Cape Verde', 'KY' => 'Cayman Islands', 'CF' => 'Central African Republic',
            'TD' => 'Chad', 'CL' => 'Chile', 'CN' => 'China', 'CX' => 'Christmas Island', 'CC' => 'Cocos (Keeling) Islands', 'CO' => 'Colombia',
            'KM' => 'Comoros', 'CG' => 'Congo', 'CD' => 'Congo, Democratic Republic', 'CK' => 'Cook Islands', 'CR' => 'Costa Rica',
            'CI' => 'Cote D\'Ivoire', 'HR' => 'Croatia', 'CU' => 'Cuba', 'CY' => 'Cyprus', 'CZ' => 'Czech Republic', 'DK' => 'Denmark',
            'DJ' => 'Djibouti', 'DM' => 'Dominica', 'DO' => 'Dominican Republic', 'EC' => 'Ecuador', 'EG' => 'Egypt', 'SV' => 'El Salvador',
            'GQ' => 'Equatorial Guinea', 'ER' => 'Eritrea', 'EE' => 'Estonia', 'ET' => 'Ethiopia', 'FK' => 'Falkland Islands (Malvinas)',
            'FO' => 'Faroe Islands', 'FJ' => 'Fiji', 'FI' => 'Finland', 'FR' => 'France', 'GF' => 'French Guiana', 'PF' => 'French Polynesia',
            'TF' => 'French Southern Territories', 'GA' => 'Gabon', 'GM' => 'Gambia', 'GE' => 'Georgia', 'DE' => 'Germany', 'GH' => 'Ghana',
            'GI' => 'Gibraltar', 'GR' => 'Greece', 'GL' => 'Greenland', 'GD' => 'Grenada', 'GP' => 'Guadeloupe', 'GU' => 'Guam', 'GT' => 'Guatemala',
            'GG' => 'Guernsey', 'GN' => 'Guinea', 'GW' => 'Guinea-Bissau', 'GY' => 'Guyana', 'HT' => 'Haiti', 'HM' => 'Heard Island & Mcdonald Islands',
            'VA' => 'Holy See (Vatican City State)', 'HN' => 'Honduras', 'HK' => 'Hong Kong', 'HU' => 'Hungary', 'IS' => 'Iceland', 'IN' => 'India',
            'ID' => 'Indonesia', 'IR' => 'Iran, Islamic Republic Of', 'IQ' => 'Iraq', 'IE' => 'Ireland', 'IM' => 'Isle Of Man', 'IL' => 'Israel',
            'IT' => 'Italy', 'JM' => 'Jamaica', 'JP' => 'Japan', 'JE' => 'Jersey', 'JO' => 'Jordan', 'KZ' => 'Kazakhstan', 'KE' => 'Kenya',
            'KI' => 'Kiribati', 'KR' => 'Korea', 'KW' => 'Kuwait', 'KG' => 'Kyrgyzstan', 'LA' => 'Lao People\'s Democratic Republic', 'LV' => 'Latvia',
            'LB' => 'Lebanon', 'LS' => 'Lesotho', 'LR' => 'Liberia', 'LY' => 'Libyan Arab Jamahiriya', 'LI' => 'Liechtenstein', 'LT' => 'Lithuania',
            'LU' => 'Luxembourg', 'MO' => 'Macao', 'MK' => 'Macedonia', 'MG' => 'Madagascar', 'MW' => 'Malawi', 'MY' => 'Malaysia', 'MV' => 'Maldives',
            'ML' => 'Mali', 'MT' => 'Malta', 'MH' => 'Marshall Islands', 'MQ' => 'Martinique', 'MR' => 'Mauritania', 'MU' => 'Mauritius', 'YT' => 'Mayotte',
            'MX' => 'Mexico', 'FM' => 'Micronesia, Federated States Of', 'MD' => 'Moldova', 'MC' => 'Monaco', 'MN' => 'Mongolia', 'ME' => 'Montenegro',
            'MS' => 'Montserrat', 'MA' => 'Morocco', 'MZ' => 'Mozambique', 'MM' => 'Myanmar', 'NA' => 'Namibia', 'NR' => 'Nauru', 'NP' => 'Nepal',
            'NL' => 'Netherlands', 'AN' => 'Netherlands Antilles', 'NC' => 'New Caledonia', 'NZ' => 'New Zealand', 'NI' => 'Nicaragua', 'NE' => 'Niger',
            'NG' => 'Nigeria', 'NU' => 'Niue', 'NF' => 'Norfolk Island', 'MP' => 'Northern Mariana Islands', 'NO' => 'Norway', 'OM' => 'Oman',
            'PK' => 'Pakistan', 'PW' => 'Palau', 'PS' => 'Palestinian Territory, Occupied', 'PA' => 'Panama', 'PG' => 'Papua New Guinea', 'PY' => 'Paraguay',
            'PE' => 'Peru', 'PH' => 'Philippines', 'PN' => 'Pitcairn', 'PL' => 'Poland', 'PT' => 'Portugal', 'PR' => 'Puerto Rico', 'QA' => 'Qatar',
            'RE' => 'Reunion', 'RO' => 'Romania', 'RU' => 'Russian Federation', 'RW' => 'Rwanda', 'BL' => 'Saint Barthelemy', 'SH' => 'Saint Helena',
            'KN' => 'Saint Kitts And Nevis', 'LC' => 'Saint Lucia', 'MF' => 'Saint Martin', 'PM' => 'Saint Pierre And Miquelon',
            'VC' => 'Saint Vincent And Grenadines', 'WS' => 'Samoa', 'SM' => 'San Marino', 'ST' => 'Sao Tome And Principe', 'SA' => 'Saudi Arabia',
            'SN' => 'Senegal', 'RS' => 'Serbia', 'SC' => 'Seychelles', 'SL' => 'Sierra Leone', 'SG' => 'Singapore', 'SK' => 'Slovakia', 'SI' => 'Slovenia',
            'SB' => 'Solomon Islands', 'SO' => 'Somalia', 'ZA' => 'South Africa', 'GS' => 'South Georgia And Sandwich Isl.', 'ES' => 'Spain',
            'LK' => 'Sri Lanka', 'SD' => 'Sudan', 'SR' => 'Suriname', 'SJ' => 'Svalbard And Jan Mayen', 'SZ' => 'Swaziland', 'SE' => 'Sweden',
            'CH' => 'Switzerland', 'SY' => 'Syrian Arab Republic', 'TW' => 'Taiwan', 'TJ' => 'Tajikistan', 'TZ' => 'Tanzania', 'TH' => 'Thailand',
            'TL' => 'Timor-Leste', 'TG' => 'Togo', 'TK' => 'Tokelau', 'TO' => 'Tonga', 'TT' => 'Trinidad And Tobago', 'TN' => 'Tunisia', 'TR' => 'Turkey',
            'TM' => 'Turkmenistan', 'TC' => 'Turks And Caicos Islands', 'TV' => 'Tuvalu', 'UG' => 'Uganda', 'UA' => 'Ukraine', 'AE' => 'United Arab Emirates',
            'GB' => 'United Kingdom', 'US' => 'United States', 'UM' => 'United States Outlying Islands', 'UY' => 'Uruguay', 'UZ' => 'Uzbekistan',
            'VU' => 'Vanuatu', 'VE' => 'Venezuela', 'VN' => 'Viet Nam', 'VG' => 'Virgin Islands, British', 'VI' => 'Virgin Islands, U.S.',
            'WF' => 'Wallis And Futuna', 'EH' => 'Western Sahara', 'YE' => 'Yemen', 'ZM' => 'Zambia', 'ZW' => 'Zimbabwe', );

        if ($code == '') {
            return $countries;
        }

        // Return the name if known, or the code itself — never throw
        return $countries[$code] ?? $code;
    }

    /**
     * Check whether a country code exists in our known list.
     * Safe to call with any string — never throws.
     */
    public static function isValidCountry(string $code): bool
    {
        return array_key_exists(strtoupper($code), self::getCountries());
    }

    /**
     * @return array
     */
    public static function getAllLanguages ()
    {
        return [
            'cs_CZ' => 'Čeština',
            'en_US' => 'English',
        ];
    }

    /**
     * @param string $locale
     * @return string
     */
    public static function getLanguageName ($locale)
    {
        switch ($locale) {

            case 'cs_CZ' :
            case 'cs' :
                return 'Čeština';

            default :
                return 'English';
        }

    }

    /**
     * Returns true when $countryCode is a known EU member.
     * Unknown / unlisted codes return false silently — no error.
     *
     * @param string $countryCode
     * @return bool
     */
    public static function isEUcountry ($countryCode): bool
    {
        $euCountryCodes = array(
            'AT', 'BE', 'BG', 'HR', 'CY', 'CZ', 'DE', 'DK', 'EE',
            'ES', 'FI', 'FR', 'HU', 'IE', 'IT', 'LT', 'LU', 'LV',
            'MT', 'NL', 'PL', 'PT', 'RO', 'SE', 'SI', 'SK',
            // GR replaces the erroneous 'EL' code used in the old list
            'GR',
        );

        // Unknown code → not EU, no error
        if (!self::isValidCountry($countryCode)) {
            return false;
        }

        return in_array(strtoupper($countryCode), $euCountryCodes, true);
    }

    /**
     * @param int $priceWithoutVat
     * @param int $vatRate
     * @return float|int
     */
    public static function calculatePriceWithVat(int $priceWithoutVat, int $vatRate = 0)
    {
        return round($priceWithoutVat * ($vatRate/1000 + 1) * 100)/100;
    }

    /**
     * Returns the VAT rate for a known EU country (as per stored integer format, e.g. 210 = 21%).
     * Returns 0 for non-EU or unknown codes — never throws.
     *
     * @param string $countryCode
     * @return int
     */
    public static function getVATRate ($countryCode) : int
    {
        $vatRates = array(
            'AT' => 200, // Austria
            'BE' => 210, // Belgium
            'BG' => 200, // Bulgaria
            'HR' => 250, // Croatia
            'CY' => 190, // Cyprus
            'CZ' => 210, // Czech Republic
            'DK' => 250, // Denmark
            'EE' => 200, // Estonia
            'FI' => 240, // Finland
            'FR' => 200, // France
            'DE' => 190, // Germany
            'GB' => 210, // GB
            'GR' => 240, // Greece  (was stored as 'EL' in old version — fixed)
            'HU' => 270, // Hungary
            'IE' => 230, // Ireland
            'IT' => 220, // Italy
            'LV' => 210, // Latvia
            'LT' => 210, // Lithuania
            'LU' => 170, // Luxembourg
            'MT' => 180, // Malta
            'NL' => 210, // Netherlands
            'PL' => 230, // Poland
            'PT' => 230, // Portugal
            'RO' => 190, // Romania
            'SK' => 200, // Slovakia
            'SI' => 220, // Slovenia
            'ES' => 210, // Spain
            'SE' => 250, // Sweden
        );

        // Unknown or non-EU code → 0, no error
        return $vatRates[strtoupper($countryCode)] ?? 0;
    }

    /**
     * @param string $ip
     * @return array
     */
    public static function getUserLocation ($ip)
    {
        try {
            $location = geoip()->getLocation($ip);

            return [
                'region' => $location['city'],
                'country' => $location['iso_code'],
            ];
        }
        catch(Exception $e) {

            return [
                'region' => '--',
                'country' => '--'
            ];
        }
    }

    /**
     * @param string $ip
     * @return string
     */
    public static function anonymizeIP ($ip)
    {
        return long2ip(ip2long($ip) & 0xFFFFFF00);
    }
}