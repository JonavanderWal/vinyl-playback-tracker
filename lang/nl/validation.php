<?php

/*
 * Nederlandse meldingen voor de controles op de schermen voor accounts en het profiel.
 * De formulieren voor platen en fragmenten hebben hun eigen meldingen (app/Http/Requests).
 * Staat een regel hier niet in, dan gebruikt Laravel de Engelse melding.
 */
return [
    'confirmed' => 'De twee velden voor :attribute zijn niet gelijk.',
    'current_password' => 'Het wachtwoord klopt niet.',
    'email' => 'Vul een geldig e-mailadres in.',
    'lowercase' => 'Gebruik alleen kleine letters voor :attribute.',
    'max' => [
        'string' => 'Gebruik maximaal :max tekens voor :attribute.',
    ],
    'min' => [
        'string' => 'Gebruik minimaal :min tekens voor :attribute.',
    ],
    'required' => 'Vul dit veld in: :attribute.',
    'string' => 'Vul een tekst in voor :attribute.',

    'custom' => [
        'email' => [
            'unique' => 'Dit e-mailadres is al in gebruik.',
        ],
        'password' => [
            'confirmed' => 'De wachtwoorden zijn niet gelijk.',
        ],
    ],

    'attributes' => [
        'name' => 'naam',
        'email' => 'e-mailadres',
        'password' => 'wachtwoord',
        'current_password' => 'huidig wachtwoord',
        'password_confirmation' => 'wachtwoord herhalen',
    ],
];
