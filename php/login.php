<?php

header('Content-Type: application/json');

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/redis.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);

    exit;
}


$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';


if ($email === '' || $password === '') {

    echo json_encode([
        'success' => false,
        'message' => 'Email and password are required'
    ]);

    exit;
}


try {

    $pdo = getMySQLConnection();


    $query = "
        SELECT id, name, email, password
        FROM users
        WHERE email = :email
    ";


    $statement = $pdo->prepare($query);


    $statement->execute([
        ':email' => $email
    ]);


    $user = $statement->fetch(PDO::FETCH_ASSOC);


    if (!$user) {

        echo json_encode([
            'success' => false,
            'message' => 'User not found'
        ]);

        exit;
    }


    if (!password_verify($password, $user['password'])) {

        echo json_encode([
            'success' => false,
            'message' => 'Incorrect password'
        ]);

        exit;
    }


    /*
     * Connect to Redis
     */

    $redis = getRedisConnection();


    /*
     * Generate secure session token
     */

    $sessionToken = bin2hex(
        random_bytes(32)
    );


    /*
     * Session data
     */

    $sessionData = [

        'user_id' => (int) $user['id'],

        'name' => $user['name'],
        
        'email' => $user['email']

    ];


    /*
     * Store session in Redis
     *
     * Session expires after 1 hour
     */

    $redis->setex(

        'session:' . $sessionToken,

        3600,

        json_encode($sessionData)

    );


    /*
     * Send login response
     */

    echo json_encode([

        'success' => true,

        'message' => 'Login successful',

        'session_token' => $sessionToken,

        'user' => [

            'id' => $user['id'],

            'name' => $user['name'],

            'email' => $user['email']

        ]

    ]);


} catch (Throwable $e) {

    error_log("Login Error: " . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Login failed. Please check server configuration.'
    ]);

}