
<?php

session_start();
header("Content-Type: application/json");

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);

    echo json_encode([
        "success" => false,
        "message" => "Please log in."
    ]);

    exit;
}

require_once "../includes/database.php";

try {

    $sql = "
        SELECT id, firstname, lastname
        FROM users
        ORDER BY firstname, lastname
    ";

    $stmt = $pdo->query($sql);

    echo json_encode([
        "success" => true,
        "users" => $stmt->fetchAll()
    ]);

} catch (PDOException $e) {

    error_log($e->getMessage());
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve users."
    ]);
}
