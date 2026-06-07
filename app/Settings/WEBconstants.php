<?php

namespace App\Settings;


class WEBconstants
{

    public static function getMetaDefaults ($metaInfo)
    {
        $meta['title'] = 'Graphics, vectors, images, photos for your web and design. Cheap or Free!';
        $meta['description'] ='Graphics, vectors, images and stock photos for your web and design. A lot of free graphics and excellent prices for commercial use. Check this site!';
        $meta['author'] ='example-project.net';

        if(isset($meta[$metaInfo])) {
            return $meta[$metaInfo];
        }
        else {
            return '';
        }
    }


    public static function availablePlans_old()
    {
        return [
          'Monthly',
          'Yearly',
          'Extra coins',
          'Free'
        ];
    }


    public static function defaultGraphicsItemValues($key)
    {

        $settings = [
            'price' => 1,
            'licenses' => ['L1'],
            'available' => 1
        ];

        return $settings[$key];
    }


    public static function getDownloadLimits ($plan)
    {

        switch ($plan){
            case 'Monthly' :
                return 100;
                break;
            case 'Yearly' :
                return 200;

            case 'Free' :
            default :
                return 50;
                break;
        }
    }


    public static function passwordTokenValidity()
    {
        return 60; //minutes
    }


    public static function getDefaultUserConversions ($settings)
    {

        switch ($settings) {

            case 'dateFormat' :
                return 'Y-m-d H:i:s';
                break;

        }
        return null;
    }


    public static function allowedDateFormats ()
    {
        return [
            'Y-m-d H:i:s',
            'Y-m-d h:i:s',
            'm/d/Y h:i:s',
            'd.m.Y H:i:s'
        ];
    }


    public static function allowedSearchMethods()
    {
        return ['like', '<', '>', '=', 'selected', 'location'];
    }


    public static function allowedSearchOperaotrs()
    {
        return ['and', 'or'];
    }


    public static function supportedLanguages ()
    {
        return ['en_US', 'cs_CZ'];
    }


    public static function shortLanguageToLong ($lang)
    {
        $langs = [
            'en' => 'en_US',
            'cs' => 'cs_CZ'
        ];

        return array_key_exists($lang, $langs)
                ? $langs[$lang]
                : 'en_US';
    }


    public static function getApiHeaderValidationRules()
    {
        return [
            'lang' => 'sometimes|in:en_US,cs_CZ'
        ];
    }


    public static function httpLanguageToStandard ($lang)
    {
        $langs = [
            'en-US' => 'en_US',
            'cs-CZ' => 'cs_CZ'
        ];

        return array_key_exists($lang, $langs)
            ? $langs[$lang]
            : 'en_US';
    }


    public static function getPositionRelevance ($position = 0)
    {

        $pos = [1, 0.9, 0.8, 0.7, 0.6, 0.6, 0.5, 0.5, 0.4, 0.4];

        if ($position == -1) {
            return $pos;
        }
        elseif($position >= 0 && $position <= 10 ) {
            return $pos[$position];
        }
        else {
            return 0.2;
        }

    }


    public static function getRelevanceForSuggestedKeywords ()
    {

        return 10;
    }


    public static function minNegativeRelConsidered ()
    {
        return -5;   //images with relevance lower than this will not be considred for search results
    }


    public static function allLicenses ()
    {
        return ['L1', 'L2', 'L3'];
    }


    public static function getVotingScale ()
    {

        return [10, 6, 3, 1, -1, -6];

    }


    public static function getVotingScaleTitles ($rank = 0)
    {

        $a = [10 => 'Keyword fits perfectly for this image',
            6 => 'Keyword fits well for this image',
            3 => 'Keyword partially fits for this image',
            1 => 'Keyword slightly fits for this image',
            -1 => 'Keyword does not fit for this image well',
            -6 => 'Keyword does not fit for this image at all'];

        if ($rank == 0) {
            return $a;
        }
        return $a[$rank];
    }


    public static function getDesignersFolder()
    {
        return 'designers';
    }


    public static function getWatermarkFile ()
    {

        return base_path() . '/'. env('PUBLIC_CDN_FOLDER', 'public-cdn') . '/gallery-files/watermark1.png';
    }


    public static function getBlankImgFile ()
    {

        return base_path() . '/'. env('PUBLIC_CDN_FOLDER', 'public-cdn') . '/gallery-files/blank.png';
    }


    public static function getThumbFile ()
    {

        return base_path() . '/'. env('PUBLIC_CDN_FOLDER', 'public-cdn') . '/gallery-files/thumb missing.png';
    }


    public static function getThumbFileName ()
    {
        return 'thumb missing.png';
    }


    public static function getThumbWidth ()
    {   //thumbnail width in pixels

        return 450;
    }


    public static function lowImpactWords ()
    {

        return [
            'on' => 0.6,
            'the' => 0.2,
            'of' => 0.4,
            'off' => 0.3,
            'at' => 0.6,
            'by' => 0.4,
            'as' => 0.5,
            'in' => 0.8,
            'for' => 0.4,
            'to' => 0.1,
            'with' => 0.8,
        ];
    }


    public static function allowedFileFormats ()
    {
        return ['application/pdf', 'application/postscript', 'application/x-shockwave-flash', 'image/vnd.adobe.photoshop',
            'image/gif', 'image/jpeg', 'image/png', 'image/x-xcf', 'image/bmp', 'image/x-windows-bmp', 'image/tiff', 'image/x-tiff',
           'video/avi', 'video/msvideo', 'video/x-msvideo', 'video/mpeg', 'video/x-mpeg', 'image/x-icon',
           'application/x-rar-compressed',  'application/octet-stream',  /*rar*/
            'application/zip', 'application/x-zip-compressed', 'multipart/x-zip',  /* zip */

         /*.doc*/      'application/msword', 'Application/vnd.ms-word',

        /*docx*/   'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        /*.dotx*/     'application/vnd.openxmlformats-officedocument.wordprocessingml.template',

        /*.xls*/      'application/vnd.ms-excel',

        /*.xlsx*/     'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        /*.xltx*/     'application/vnd.openxmlformats-officedocument.spreadsheetml.template',

        /*.ppt*/      'application/vnd.ms-powerpoint',

        /*.pptx*/     'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        /*.potx*/     'application/vnd.openxmlformats-officedocument.presentationml.template',
        /*.ppsx*/     'application/vnd.openxmlformats-officedocument.presentationml.slideshow',
        ];
    }


    public static function getRootEmail ()
    {
        return 'info@cyberma.net';
    }


    public static function getPermissions ($permission = null)
    {

        $permissions = ["addUsers", "deleteUsers", "uploadImages",
            "uploadImagesForOthers", "seeAllProfiles", "root",
            "changeUsernames", "approveSuggestions", "voteSuggestions",
            "addNews", "seeIPN", "copyFilesToOtherUser", "copyFiles", "deleteFiles",
            "moveFiles", "copyFolders", "moveFolder", "deleteFolders", "createFolders",
            "importGraphics", "renameFiles", "renameFolders", "canAddNews", "canEditNews"];

        return empty($permissions[$permission]) ? $permissions : $permissions[$permission];
    }



    public static function getNewsPriorites ()
    {
        return [
            'info' => 'Info',
            'warning' => 'Warning',
            'critical' => 'Critical',
            'discount' => 'Discount',
            'event' => 'Event',
        ];
    }
}
