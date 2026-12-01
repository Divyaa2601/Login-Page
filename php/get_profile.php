<?php

header('Content-Type: application/json');

require_once __DIR__ . '/mongo.php';
require_once __DIR__ . '/redis.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);

    exit;
}


$sessionToken = trim(
    $_POST['session_token'] ?? ''
);


if ($sessionToken === '') {

    echo json_encode([
        'success' => false,
        'message' => 'Session token is required'
    ]);

    exit;
}


try {

    $redis = getRedisConnection();


    $sessionData = $redis->get(
        'session:' . $sessionToken
    );


    if (!$sessionData) {

        echo json_encode([
            'success' => false,
            'message' => 'Invalid or expired session'
        ]);

        exit;
    }


    $session = json_decode(
        $sessionData,
        true
    );


    if (
        !is_array($session) ||
        !isset($session['user_id'])
    ) {

        echo json_encode([
            'success' => false,
            'message' => 'Invalid session data'
        ]);

        exit;
    }


    $userId = (int) $session['user_id'];


    if ($userId <= 0) {

        echo json_encode([
            'success' => false,
            'message' => 'Invalid session'
        ]);

        exit;
    }


    $database = getMongoDBConnection();

    $profiles = $database->profiles;


    $profile = $profiles->findOne([
        'user_id' => $userId
    ]);


    if (!$profile) {

        echo json_encode([
            'success' => true,
            'profile' => null
        ]);

        exit;
    }


    echo json_encode([

        'success' => true,

        'profile' => [

            'age' => $profile['age'] ?? '',

            'dob' => $profile['dob'] ?? '',

            'contact' => $profile['contact'] ?? ''

        ]

    ]);


} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Failed to load profile'
    ]);

}