<?php

require_once __DIR__ . '/../vendor/autoload.php';

use MongoDB\Client;

function getMongoDBConnection()
{
    $client = new Client(
        "mongodb://127.0.0.1:27017"
    );

    return $client->selectDatabase(
        "signup_login_profile"
    );
}