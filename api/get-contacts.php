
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

$user_id = $_SESSION['user_id'];
$filter = $_GET['filter'] ?? 'all';

try {

    $sql = "
        SELECT
            c.id,
            c.title,
            c.firstname,
            c.lastname,
            c.email,
            c.company,
            c.type,
            c.assigned_to,
            u.firstname AS assigned_firstname,
            u.lastname AS assigned_lastname

        FROM contacts c

        LEFT JOIN users u
        ON c.assigned_to = u.id
    ";

    $params = [];

    if ($filter === 'Sales Lead') {

        $sql .= " WHERE c.type = ?";
        $params[] = 'Sales Lead';

    } elseif ($filter === 'Support') {

        $sql .= " WHERE c.type = ?";
        $params[] = 'Support';

    } elseif ($filter === 'assigned') {

        $sql .= " WHERE c.assigned_to = ?";
        $params[] = $user_id;

    } elseif ($filter !== 'all') {

        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Invalid filter."
        ]);

        exit;
    }

    $sql .= " ORDER BY c.created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $contacts = $stmt->fetchAll();

    echo json_encode([
        "success" => true,
        "contacts" => $contacts
    ]);

} catch (PDOException $e) {

    error_log($e->getMessage());
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to retrieve contacts."
    ]);
}
