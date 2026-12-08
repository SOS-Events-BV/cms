<?php

return [
    'user' => 'User',
    'users' => 'Users',

    'email' => 'Email address',
    'password' => 'Password',
    'roles_label' => 'Roles',
    'no_roles' => 'No roles',
    'login_method' => 'Login method',
    'microsoft' => 'Microsoft',
    'you' => 'This is you',

    'sections' => [
        'account' => 'Account',
        'roles' => 'Roles',
    ],

    'roles' => [
        'admin' => 'Administrator',
        'editor' => 'Editor',
    ],

    'role_descriptions' => [
        'admin' => 'Can manage everything, including users and company details, and can delete items.',
        'editor' => 'Can create and edit content, but cannot delete anything.',
    ],

    'filters' => [
        'microsoft' => 'Logs in with Microsoft',
    ],

    'helpers' => [
        'password' => 'The user changes their own password via "Forgot password" on the login page.',
        'microsoft_login' => 'Logs in with Microsoft, the password is managed at Microsoft.',
        'roles' => 'A user without roles cannot log in to the CMS.',
        'roles_microsoft' => 'Synced from Microsoft Entra ID on every login.',
    ],
];
