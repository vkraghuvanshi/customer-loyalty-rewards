<?php
// Configure these values for your local MySQL installation. Do not commit real credentials.
return [
    'db_host' => getenv('DB_HOST') ?: '127.0.0.1',
    'db_name' => getenv('DB_NAME') ?: 'customer_loyalty',
    'db_user' => getenv('DB_USER') ?: 'root',
    'db_pass' => getenv('DB_PASS') ?: '',
    'app_name' => 'BoxBonus Rewards',
];
