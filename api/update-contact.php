<?php

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please log in.']);
    exit;
}

// Changing data must come from a POST request, never a plain link.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

require_once __DIR__ . '/../includes/database.php';

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$action = $_POST['action'] ?? '';

if (!$id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid contact.']);
    exit;
}


if ($action === 'assign') {
    $sql = 'UPDATE contacts SET assigned_to = :user_id, updated_at = NOW() WHERE id = :id';
    $params = ['user_id' => (int) $_SESSION['user_id'], 'id' => $id];
    $message = 'Contact assigned to you.';
} elseif ($action === 'switch') {
    // CASE flips the type: Sales Lead becomes Support, Support becomes Sales Lead.
    $sql = "UPDATE contacts
            SET type = CASE WHEN type = 'Sales Lead' THEN 'Support' ELSE 'Sales Lead' END,
                updated_at = NOW()
            WHERE id = :id";
    $params = ['id' => $id];
    $message = 'Contact type updated.';
} else {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid action.']);
    exit;
}

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not update this contact.']);
    exit;
}

// rowCount() is 0 when no contact has that id.
if ($stmt->rowCount() === 0) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'That contact does not exist.']);
    exit;
}

echo json_encode(['success' => true, 'message' => $message]);