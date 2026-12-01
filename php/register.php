<?php

header('Content-Type: application/json');

require_once __DIR__ . '/db.php';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);

    exit;
}


/*
 * Get registration details.
 */

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';


/*
 * Validate required fields.
 */

if (
    $name === '' ||
    $email === '' ||
    $password === ''
) {

    echo json_encode([
        'success' => false,
        'message' => 'All fields are required'
    ]);

    exit;
}


/*
 * Validate email.
 */

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    echo json_encode([
        'success' => false,
        'message' => 'Invalid email address'
    ]);

    exit;
}


/*
 * Validate password.
 */

if (
    strlen($password) < 8 ||
    !preg_match('/[A-Z]/', $password) ||
    !preg_match('/[a-z]/', $password) ||
    !preg_match('/[0-9]/', $password) ||
    !preg_match('/[^A-Za-z0-9]/', $password)
) {
    echo json_encode([
        'success' => false,
        'message' => 'Password must be at least 8 characters and contain one uppercase letter, one lowercase letter, one number, and one special character.'
    ]);
    exit;
}


try {

    /*
     * Connect to MySQL.
     */

    $pdo = getMySQLConnection();


    /*
     * Check whether email already exists.
     * Prepared Statement is used.
     */

    $checkQuery = "
        SELECT id
        FROM users
        WHERE email = :email
    ";

    $checkStatement = $pdo->prepare(
        $checkQuery
    );

    $checkStatement->execute([
        ':email' => $email
    ]);


    if ($checkStatement->fetch()) {

        echo json_encode([
            'success' => false,
            'message' => 'Email already registered'
        ]);

        exit;
    }


    /*
     * Hash password before storing it.
     */

    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );


    /*
     * Insert new user.
     * Prepared Statement is used.
     */

    $insertQuery = "
        INSERT INTO users
        (name, email, password)
        VALUES
        (:name, :email, :password)
    ";

    $insertStatement = $pdo->prepare(
        $insertQuery
    );

    $insertStatement->execute([

        ':name' => $name,

        ':email' => $email,

        ':password' => $hashedPassword

    ]);


    /*
     * Registration successful.
     */

    echo json_encode([

        'success' => true,

        'message' => 'Registration successful'

    ]);


} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([

        'success' => false,

        'message' => 'Registration failed'

    ]);

}