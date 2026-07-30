<?php

return [

    /*
    |--------------------------------------------------------------------------
    | View Paths
    |--------------------------------------------------------------------------
    |
    | Folder tempat Laravel mencari file Blade.
    |
    */

    'paths' => [
        resource_path('views'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Compiled View Path
    |--------------------------------------------------------------------------
    |
    | Lokasi penyimpanan hasil kompilasi Blade.
    |
    */

    'compiled' => env(
    'VIEW_COMPILED_PATH',
    storage_path('framework/views')
),

];