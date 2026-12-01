<?php

header('Content-Type: application/json');

require_once __DIR__ . '/redis.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);

    exit;
}


/*
 * Get session token.
 */

$sessionToken = $_POST['session_token'] ?? '';


if ($sessionToken === '') {

    echo json_encode([
        'success' => false,
        'message' => 'Session token is required'
    ]);

    exit;
}


try {

    /*
     * Connect to Redis.
     */

    $redis = getRedisConnection();


    /*
     * Delete the session from Redis.
     */

    $redis->del(
        'session:' . $sessionToken
    );


    echo json_encode([

        'success' => true,

        'message' => 'Logout successful'

    ]);


} catch (Exception $e) {

    echo json_encode([

        'success' => false,

        'message' => 'Logout failed'

    ]);

}