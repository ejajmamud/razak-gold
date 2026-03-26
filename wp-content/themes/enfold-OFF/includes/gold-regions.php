<?php
return [

    'KL' => [
        'label'     => 'Kuala Lumpur',
        'currency'  => 'MYR',
        'markup'    => 1.00,
        'buy_pct'   => -0.05,
        'sell_pct'  => 0.06,
        'fixed'     => 0
    ],

    'PG' => [
        'label'     => 'Penang',
        'currency'  => 'MYR',
        'markup'    => 1.01,   // higher demand
        'buy_pct'   => -0.045,
        'sell_pct'  => 0.065,
        'fixed'     => 3       // logistics
    ],

    'JH' => [
        'label'     => 'Johor',
        'currency'  => 'MYR',
        'markup'    => 1.008,
        'buy_pct'   => -0.048,
        'sell_pct'  => 0.062,
        'fixed'     => 2
    ],

    'SW' => [
        'label'     => 'Sarawak',
        'currency'  => 'MYR',
        'markup'    => 1.02,   // freight & handling
        'buy_pct'   => -0.04,
        'sell_pct'  => 0.07,
        'fixed'     => 5
    ]

];
