<?php

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'You must be logged in.']);
    exit;
}

require_once __DIR__ . '/../config/connect.php';

$contactID = filter_input(INPUT_GET, 'contactID', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$contactID) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid contact.']);
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT notes.id, notes.comment, notes.created_at, users.firstname, users.lastname
         FROM notes
         JOIN users ON notes.created_by = users.id
         WHERE notes.contact_id = :contact_id
         ORDER BY notes.created_at ASC, notes.id ASC');

    $stmt->execute(['contact_id' => $contactID]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not load notes.']);
    exit;
}

$notes = [];
foreach ($rows as $row) {
    $notes[] = [
        'id'         => (int) $row['id'],
        'author'     => $row['firstname'] . ' ' . $row['lastname'],
        'comment'    => $row['comment'],
        // e.g. "November 10, 2026 at 4pm", like the wireframe
        'created_at' => date('F j, Y \a\t ga', strtotime($row['created_at'])),
    ];
}

echo json_encode(['success' => true, 'notes' => $notes]);