<?php

$EM_CONF['newsletter_subscribe'] = [
    'title' => 'Newsletter Subscribe',
    'description' => 'subscribe and unsubscribe to tt_address, generate static Link to unsubscribe (to use in Newsletter), remove unvalidated subscriptions with scheduler task',
    'category' => 'plugin',
    'author' => 'Gregor Agnes',
    'author_email' => 'ga@zwo3.de',
    'author_company' => 'Gregor Agnes & Markus Cousin GbR',
    'state' => 'stable',
    'clearCacheOnLoad' => 0,
    'version' => '8.0.1',
    'constraints' => [
        'depends' => [
            'typo3' => '13.4.0-14.3.99',
            'tt_address' => '9.0.1-10.99.99',
        ],
        'conflicts' => [
        ],
        'suggests' => [
        ],
    ],
];