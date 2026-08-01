<?php

return [

    [
        'key' => 'dashboard',
        'icon' => 'fas fa-tachometer-alt',
        'route' => 'dashboard',
    ],

    [
        'key' => 'users',
        'icon' => 'fas fa-users',
        'children' => [

            [
                'key' => 'user_list',
                'route' => 'dashboard',
                'icon' => 'far fa-circle',
            ],

            [
                'key' => 'user_create',
                'route' => 'user.create',
                'icon' => 'far fa-circle',
            ],

        ],
    ],

];