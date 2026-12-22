<?php

return [
    'GET' => [
        '/' => ['MenuController', 'index'],
        '/anmeldung' => ['AuthController', 'showLogin'],
        '/wunschgericht' => ['SuggestionController', 'show'],
    ],
    'POST' => [
        '/anmeldung' => ['AuthController', 'login'],
        '/abmeldung' => ['AuthController', 'logout'],
        '/wunschgericht' => ['SuggestionController', 'store'],
    ],
];
