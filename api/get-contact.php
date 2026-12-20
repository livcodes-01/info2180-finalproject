<?php

session_start();
header('Content-Type: application/json');

// Only logged-in users can view contacts.
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please log in.']);
    exit;
}

require_once __DIR__ . '/../includes/database.php';


$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid contact.']);
    exit;
}

try {
    // Two JOINs to the users table: one for who created the contact,
    // one for who it is assigned to. "creator" and "assignee" are nicknames
    // so MySQL can tell the two copies of the users table apart.
    $stmt = $pdo->prepare(
        'SELECT contacts.*,
                creator.firstname  AS creator_firstname,
                creator.lastname   AS creator_lastname,
                assignee.firstname AS assignee_firstname,
                assignee.lastname  AS assignee_lastname
         FROM contacts
         LEFT JOIN users AS creator  ON contacts.created_by  = creator.id
         LEFT JOIN users AS assignee ON contacts.assigned_to = assignee.id
         WHERE contacts.id = :id'
    );
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not load this contact.']);
    exit;
}

if (!$row) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'That contact does not exist.']);
    exit;
}

echo json_encode([
    'success' => true,
    'contact' => [
        'id'                => (int) $row['id'],
        'title'             => $row['title'],
        'firstname'         => $row['firstname'],
        'lastname'          => $row['lastname'],
        'email'             => $row['email'],
        'telephone'         => $row['telephone'],
        'company'           => $row['company'],
        'type'              => $row['type'],
        'assigned_name'     => trim($row['assignee_firstname'] . ' ' . $row['assignee_lastname']),
        'assigned_to_me'    => (int) $row['assigned_to'] === (int) $_SESSION['user_id'],
        'created_by_name'   => trim($row['creator_firstname'] . ' ' . $row['creator_lastname']),
        'created_at'        => date('F j, Y', strtotime($row['created_at'])),
        'updated_at'        => date('F j, Y', strtotime($row['updated_at'])),
    ],
]);