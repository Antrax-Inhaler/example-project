<?php

use App\Settings\WEBconstants;
use Symfony\Component\VarDumper\VarDumper;

/**
 *
 * GetText has an issue right now, so we bypass its _() function
 *
 * @param $string
 * @return mixed
 */
if (!function_exists('_')) {
    function _($string) {
        return $string;
    }
}

function _i($string) {
    return $string;
}

function staticContent ($link)
{

    if(config('app.env', 'local') === 'local') {
        return config('app.url')  . '/' . $link;
    }

    return config('app.static_url')  . '/' . $link . '?v=' . config('app.version');
}

function staticImages ($image)
{

    return config('app.static_url') . '/images/' . $image;
}

function getDesignerPhoto($image)
{
    return config('app.static_url') . '/designers/' . $image;
}

function webLink ($tail = '')
{

    return config('app.url') . '/' . $tail;
}

function authorLink ($slug)
{

    return 'author/' .$slug;
}

function galleryURL ()
{
    return 'gallery files/';
}

function getPublicFolder ()
{
    return config('app.public_cdn_folder');
}

function getImageLink($image)
{
    return webLink() . 'image/' . $image->author_username . '/' . $image->folder . $image->file_link;
}

function getImageFile($image)
{
    return getPublicGallery() . galleryURL() . $image->author_username . '/published/' . $image->folder . $image->thumb_file;
}

function authorAvatarLink ($avatarFile)
{
    return 'img-people/' . $avatarFile;
}

function getPublicGallery ($file ='')
{
    return config('app.public_cdn') . $file;
}

function getPublicGalleryFolder ($file ='')
{
    return config('app.public_cdn_folder') . '/gallery files/' . $file;
}

function getPrivateGalleryFolder ()
{
    return config('app.private_cdn_folder') . 'gallery files/';
}

function getRelativeGalleryFolder ($file = '')
{

    return '../' . config('app.public_cdn_folder') .'/gallery files/' . $file;
}

function getVotingScale ()
{
    return WEBconstants::getVotingScale();
}

function getVotingScaleTitles ($rank = 0)
{
    return WEBconstants::getVotingScaleTitles($rank);
}


function classActivePath($path)
{
    $path = explode('/', $path);
    $segment = 1;
    foreach($path as $p) {
        if((request()->segment($segment) == $p) == false) {
         return '';
        }
            $segment++;
        }
    return 'currentPageItem';
}


function dataStreamLang () {
    return resolve('IDataStreamSettings')->getDataStreamLanguage();
}

//function locale() {
//    return LaravelGettext::getLocale();
//}


function dnd(...$args)
{
    $dumper = new VarDumper();
    foreach ($args as $x) {
        $dumper->dump($x);
    }
}


function ebr ($text)
{
    echo ($text);
    echo('<br />');

}


function notEmpty ($var)
{
    if (empty($var)) {
        return '';
    }
     else {
        return $var;
    }

}


function getAssetFileFromManifest($fileName)
{
    $manifest = json_decode(file_get_contents( base_path() . '/' . getPublicFolder () . '/manifest.json'), true);

    return array_key_exists($fileName, $manifest)
        ? $manifest[$fileName]
        : $fileName;
}


function loginRootForDEBUG()
{
    if(config('app.env') === 'production') {
        return;
    }

    $userRepository = resolve(\App\Modules\User\Contracts\Repositories\IUserRepository::class);

    $root = $userRepository->getById(3);

    if(empty($root)) {
        throw new Exception('ROOT not found for loginRootForDebug');
    }

    Auth::login($root);
}
