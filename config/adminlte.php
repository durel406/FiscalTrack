<?php

return [
    'google_fonts' => [
        'allowed' => false,
    ],
    'menu' => [
        ['header' => 'FiscalTrack'],
        [
            'text' => 'Tableau de bord',
            'url'  => 'dashboard',
            'icon' => 'fas fa-tachometer-alt',
        ],
        [
            'text' => 'Documents (GED)',
            'url'  => 'documents',
            'icon' => 'fas fa-folder-open',
        ],
        [
            'text' => 'Contribuables',
            'url'  => 'contribuables',
            'icon' => 'fas fa-users',
        ],
        [
            'text' => 'Déclarations',
            'url'  => 'declarations',
            'icon' => 'fas fa-file-invoice',
        ],
    ],
];