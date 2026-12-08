<?php

return [
    'user' => 'Gebruiker',
    'users' => 'Gebruikers',

    'email' => 'E-mailadres',
    'password' => 'Wachtwoord',
    'roles_label' => 'Rollen',
    'no_roles' => 'Geen rollen',
    'login_method' => 'Inlogmethode',
    'microsoft' => 'Microsoft',
    'you' => 'Dit ben jij',

    'sections' => [
        'account' => 'Account',
        'roles' => 'Rollen',
    ],

    'roles' => [
        'admin' => 'Administrator',
        'editor' => 'Editor',
    ],

    'role_descriptions' => [
        'admin' => 'Kan alles beheren, inclusief gebruikers en bedrijfsgegevens, en kan items verwijderen.',
        'editor' => 'Kan content aanmaken en bewerken, maar niets verwijderen.',
    ],

    'filters' => [
        'microsoft' => 'Logt in met Microsoft',
    ],

    'helpers' => [
        'password' => 'De gebruiker wijzigt het wachtwoord zelf via "Wachtwoord vergeten" op de inlogpagina.',
        'microsoft_login' => 'Logt in met Microsoft, het wachtwoord wordt bij Microsoft beheerd.',
        'roles' => 'Een gebruiker zonder rollen kan niet inloggen in het CMS.',
        'roles_microsoft' => 'Wordt bij elke login overgenomen uit Microsoft Entra ID.',
    ],
];
