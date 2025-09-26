<?php
return [
    'mode'=> 'default',// 'simple',

    'MENU_CONF'       => [
        'uploadImage' => [
            'server'           => '/admin/wangeditor/uploadImage',
            'fieldName'        => 'image',
            'maxNumberOfFiles' => 10,
            'allowedFileTypes' => ['image/*'],
            'headers'          => ['X-CSRF-TOKEN' => ''],
            'withCredentials'  => false,
            'maxFileSize'      => 10 * 1024 * 1024, // 默认 10M
        ],
        'uploadVideo' => [
            'server'           => '/admin/wangeditor/uploadVideo',
            'fieldName'        => 'video',
            'maxNumberOfFiles' => 5, // 默认 5
            'allowedFileTypes' => ['video/*'],
            'headers'          => ['X-CSRF-TOKEN' => ''],
            'withCredentials'  => false,
            'maxFileSize'      => 10 * 1024 * 1024, // 10M
        ], 
    ],
];