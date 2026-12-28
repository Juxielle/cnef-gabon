<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Langues publiques
    |--------------------------------------------------------------------------
    | Pour ajouter une langue, ajoutez-la ici puis créez son catalogue dans
    | lang/{code}/site.php. Le sélecteur et la validation seront automatiques.
    */
    'default' => 'fr',

    'automatic' => env('TRANSLATION_ENABLED', true) && is_file(storage_path('app/private/translation/translate-fr_en-1_9/model/model.bin')),
    'python' => env('TRANSLATION_PYTHON', PHP_OS_FAMILY === 'Windows' ? 'python' : 'python3'),

    'supported' => [
        'fr' => [
            'label' => 'Français',
            'short' => 'FR',
        ],
        'en' => [
            'label' => 'English',
            'short' => 'EN',
        ],
    ],
];
