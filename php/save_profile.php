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

$age = trim(
    $_POST['age'] ?? ''
);

$dob = trim(
    $_POST['dob'] ?? ''
);

$contact = trim(
    $_POST['contact'] ?? ''
);


if (
    $sessionToken === '' ||
    $age === '' ||
    $dob === '' ||
    $contact === ''
) {

    echo json_encode([
        'success' => false,
        'message' => 'All fields are required'
    ]);

    exit;
}


/*
 * Validate age.
 */

if (
    !filter_var($age, FILTER_VALIDATE_INT) ||
    (int) $age < 1 ||
    (int) $age > 120
) {

    echo json_encode([
        'success' => false,
        'message' => 'Please enter a valid age'
    ]);

    exit;
}


/*
 * Validate date.
 */

$date = DateTime::createFromFormat(
    'Y-m-d',
    $dob
);


if (
    !$date ||
    $date->format('Y-m-d') !== $dob
) {

    echo json_encode([
        'success' => false,
        'message' => 'Please enter a valid date of birth'
    ]);

    exit;
}


/*
 * Date cannot be in the future.
 */

$today = new DateTime();

if ($date > $today) {

    echo json_encode([
        'success' => false,
        'message' => 'Date of birth cannot be in the future'
    ]);

    exit;
}


/*
 * Validate contact number.
 */

if (!preg_match('/^[0-9]{10}$/', $contact)) {

    echo json_encode([
        'success' => false,
        'message' => 'Contact number must contain 10 digits'
    ]);

    exit;
}


try {

    /*
     * Validate Redis session.
     */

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


    /*
     * Save profile in MongoDB.
     */

    $database = getMongoDBConnection();

    $profiles = $database->profiles;


    $profiles->updateOne(

        [
            'user_id' => $userId
        ],

        [
            '$set' => [

                'age' => (int) $age,

                'dob' => $dob,

                'contact' => $contact

            ]
        ],

        [
            'upsert' => true
        ]

    );


    echo json_encode([

        'success' => true,

        'message' => 'Profile saved successfully'

    ]);


} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([

        'success' => false,

        'message' => 'Failed to save profile'

    ]);

}