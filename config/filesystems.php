<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default filesystem disk that should be used
    | by the framework. The "local" disk, as well as a variety of cloud
    | based disks are available to your application for file storage.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Below you may configure as many filesystem disks as necessary, and you
    | may even configure multiple disks for the same driver. Examples for
    | most supported storage drivers are configured here for reference.
    |
    | Supported drivers: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        'direct_public' => [
            'driver' => 'local',
            'root' => (file_exists('/home/cnnelcmz/public_html') ? '/home/cnnelcmz/public_html' : public_path()) . '/pmb-brosur',
            'url' => rtrim(env('APP_URL', 'http://localhost'), '/').'/pmb-brosur',
            'visibility' => 'public',
        ],

        'direct_informasi_pmb' => [
            'driver' => 'local',
            'root' => (file_exists('/home/cnnelcmz/public_html') ? '/home/cnnelcmz/public_html' : public_path()) . '/informasi-pmb',
            'url' => rtrim(env('APP_URL', 'http://localhost'), '/').'/informasi-pmb',
            'visibility' => 'public',
        ],

        'direct_instagram' => [
            'driver' => 'local',
            'root' => (file_exists('/home/cnnelcmz/public_html') ? '/home/cnnelcmz/public_html' : public_path()) . '/instagram-posts',
            'url' => rtrim(env('APP_URL', 'http://localhost'), '/').'/instagram-posts',
            'visibility' => 'public',
        ],

        'direct_blog' => [
            'driver' => 'local',
            'root' => (file_exists('/home/cnnelcmz/public_html') ? '/home/cnnelcmz/public_html' : public_path()) . '/blog-images',
            'url' => rtrim(env('APP_URL', 'http://localhost'), '/').'/blog-images',
            'visibility' => 'public',
        ],

        'direct_qris_test' => [
            'driver' => 'local',
            'root' => (file_exists('/home/cnnelcmz/public_html') ? '/home/cnnelcmz/public_html' : public_path()) . '/qris-test-proofs',
            'url' => rtrim(env('APP_URL', 'http://localhost'), '/').'/qris-test-proofs',
            'visibility' => 'public',
        ],

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
            'report' => false,
        ],

        'public' => [
            'driver' => 'local',
            'root' => public_path('storage'),
            'url' => rtrim(env('APP_URL', 'http://localhost'), '/').'/storage',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
            'report' => false,
        ],

        'google' => [
            'driver' => 'google',
            'clientId' => env('GOOGLE_DRIVE_CLIENT_ID'),
            'clientSecret' => env('GOOGLE_DRIVE_CLIENT_SECRET'),
            'refreshToken' => env('GOOGLE_DRIVE_REFRESH_TOKEN'),
            'folder' => env('GOOGLE_DRIVE_FOLDER_ID'),
            'teamDriveId' => env('GOOGLE_DRIVE_TEAM_DRIVE_ID'),
        ],

        'google_keuangan' => [
            'driver' => 'google',
            'clientId' => env('GOOGLE_DRIVE_KEUANGAN_CLIENT_ID') ?: env('GOOGLE_DRIVE_CLIENT_ID'),
            'clientSecret' => env('GOOGLE_DRIVE_KEUANGAN_CLIENT_SECRET') ?: env('GOOGLE_DRIVE_CLIENT_SECRET'),
            'refreshToken' => env('GOOGLE_DRIVE_KEUANGAN_REFRESH_TOKEN') ?: env('GOOGLE_DRIVE_REFRESH_TOKEN'),
            'folder' => env('GOOGLE_DRIVE_KEUANGAN_FOLDER_ID', '1hs8XSf-FSvyRwKKzOYp1DZGlb1AYKAuo'),
            'teamDriveId' => env('GOOGLE_DRIVE_KEUANGAN_TEAM_DRIVE_ID'),
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    |
    | Here you may configure the symbolic links that will be created when the
    | `storage:link` Artisan command is executed. The array keys should be
    | the locations of the links and the values should be their targets.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
