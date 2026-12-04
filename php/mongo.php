<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../vendor/autoload.php';

use MongoDB\Client;

function getMongoDBConnection()
{
    if (empty(MONGO_URI)) {
        throw new Exception('MongoDB URI is not configured');
    }

    $client = new Client(MONGO_URI);

    return $client->selectDatabase(MONGO_DATABASE);
}