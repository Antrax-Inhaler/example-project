<?php

namespace App\Utils;

use Cyberma\LayerFrame\Utils\StringUtils as LFStringUtils;


class StringUtils extends LFStringUtils
{
    /**
     * @param string $string
     * @param string $identifier
     * @param $seed
     * @return string
     */
    public static function encryptString (string $string, string $identifier = '#WebGraphics', $seed = '123$567a912Ab56n') : string
    {
        return base64_encode(openssl_encrypt('#' . $string,
            'AES-128-CFB',
            sha1($identifier, true), 0,
            $seed));
    }


    public static function last3Digits(int $number) : string
    {
        if($number < 10) {
            return '00' . $number;
        }
        elseif($number >= 10 && $number < 100) {
            return '0' . $number;
        }
        else {
            return substr((string)$number, -3);
        }
    }


    /**
     * @param $string
     * @return bool|string
     */
    public static function decryptString (string $string, string $identifier = '#YWG', $seed = '123$567a912Ab56n')
    {
        $decoded =  openssl_decrypt(base64_decode($string),
            'AES-128-CFB',
            sha1('Example-Project.net #1', true), 0,
            '123$567a912Ab56n');

        if (substr($decoded, 0, 1) === '#') {
            return substr($decoded, 1);
        }
        else {
            return false;  //wrong hash
        }
    }


    public static function removeDoubleSlashes(string $str) : string
    {
        $str = preg_replace('/\/+/', '/', $str);
        $str = str_replace(':/', '://', $str);

        return $str;
    }
}
