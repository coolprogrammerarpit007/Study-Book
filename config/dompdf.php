

<?php

return [

    'show_warnings' => false,

    // IMPORTANT
    'public_path' => public_path(),

    'convert_entities' => true,

    'options' => [

        'font_dir'   => storage_path('fonts'),
        'font_cache' => storage_path('fonts'),
        'temp_dir'   => storage_path('app/tmp'),

        // IMPORTANT
        'chroot' => [
            base_path(),
            storage_path(),
            public_path(),
        ],

        'allowed_protocols' => [
            'file://'  => ['rules' => []],
            'http://'  => ['rules' => []],
            'https://' => ['rules' => []],
            'data://'  => ['rules' => []],
        ],

        'pdf_backend' => 'CPDF',

        'default_media_type' => 'print',
        'default_paper_size' => 'a4',
        'default_paper_orientation' => 'portrait',

        'default_font' => 'serif',

        // VERY IMPORTANT FOR IMAGE-PDF
        'dpi' => 150,

        'enable_php' => false,
        'enable_javascript' => false,

        // USE ONLY THIS FLAG
        'isRemoteEnabled' => true,

        // REMOVE legacy flag
        // 'enable_remote' => false,

        'allowed_remote_hosts' => null,

        'enable_font_subsetting' => true,

        'font_height_ratio' => 1.1,

        'enable_html5_parser' => true,
    ],
];
