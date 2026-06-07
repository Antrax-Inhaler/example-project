<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default filesystem disk that should be used
    | by the framework. The "local" disk, as well as a variety of cloud
    | based disks are available to your application. Just Store away!
    |
    */

    'default' => env('FILESYSTEM_DRIVER', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Default Cloud Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Many applications Store files both locally and in the cloud. For this
    | reason, you may specify a default "cloud" driver here. This driver
    | will be bound as the Cloud disk implementation in the container.
    |
    */

    'cloud' => env('FILESYSTEM_CLOUD', 's3'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Here you may configure as many filesystem "disks" as you wish, and you
    | may even configure multiple disks of the same driver. Defaults have
    | been setup for each driver as an example of the required options.
    |
    | Supported Drivers: "local", "ftp", "s3", "rackspace"
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL', 'https://www.example-project.net').'/storage',
            'visibility' => 'public',
        ],


        'galleryPublic' => [
            'driver' => 'local',
            'root' => base_path() . '/' . env('PUBLIC_CDN_FOLDER', 'public-cdn'),
            'url' => env('PUBLIC_CDN', 'https://cdn.example-project.net'),
            'visibility' => 'public',
        ],

        'galleryPrivate' => [
            'driver' => 'local',
            'root' => base_path() . '/' . env('PRIVATE_CDN_FOLDER', 'private-cdn') . '/gallery files',
            'visibility' => 'private',
        ],


        'filesPrivate' => [
            'driver' => 'local',
            'root' => base_path() . '/' . env('PRIVATE_CDN_FOLDER', 'private-cdn') . '/users files',
            'visibility' => 'private',
        ],

        'filesAdmin' => [
            'driver' => 'local',
            'root' => base_path() . '/' . env('PRIVATE_CDN_FOLDER', 'private-cdn') . '/admin files',
            'visibility' => 'private',
        ],

        'adminInvoicesFiles' => [
            'driver' => 'local',
            'root' => base_path() . '/' . env('PRIVATE_CDN_FOLDER', 'private-cdn') . '/admin files/invoices',
            'visibility' => 'private',
        ],

        'userPublic' => [
            'driver' => 'local',
            'root' => base_path() . '/' . env('PUBLIC_CDN_FOLDER', 'public-cdn') . '/user',
            'url' => env('PUBLIC_CDN', 'https://cdn.example-project.net'),
            'visibility' => 'public',
        ],

        'designerPublic' => [
            'driver' => 'local',
            'root' => base_path() . '/' . env('PUBLIC_CDN_FOLDER', 'public-cdn') . '/designer',
            'url' => env('PUBLIC_CDN', 'https://cdn.example-project.net'),
            'visibility' => 'public',
        ],

        'aiGeneratedPrivate' => [
            'driver' => 'local',
            'root' => base_path() . '/' . env('PRIVATE_CDN_FOLDER', 'public-cdn') . '/ai generated',
            'visibility' => 'private',
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
        ],

    ],

];
