<?php
/**
 * Copy this file to config.php and update the values for your local setup.
 * Never commit config.php or place real credentials in this file.
 */

return [
    'app' => [
        'name' => 'Instabam',
        'base_url' => 'http://localhost/Instabam',
        'environment' => 'local',
        'debug' => true,
    ],

    'database' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'instabam',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],

    'mail' => [
        'host' => 'smtp.gmail.com',
        'port' => 465,
        'username' => 'yourgmail@gmail.com',
        'password' => 'your_gmail_app_password',
        'from_email' => 'yourgmail@gmail.com',
        'from_name' => 'Instabam',
    ],
];
