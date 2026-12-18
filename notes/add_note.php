<?php

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'You must be logged in.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

require_once __DIR__ . '/../config/connect.php';

$contactID = filter_input(INPUT_POST, 'contactID', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$contactID) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid contact.']);
    exit;
}

$comment = trim(strip_tags($_POST['comment'] ?? ''));

if ($comment === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please type a note before saving.']);
    exit;
}

if (mb_strlen($comment) > 2000) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Notes can be at most 2000 characters.']);
    exit;
}

$userID = (int) $_SESSION['user_id'];

try {
    $check = $pdo->prepare('SELECT id FROM contacts WHERE id = :id');
    $check->execute(['id' => $contactID]);
    if (!$check->fetch()) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'That contact does not exist.']);
        exit;
    }

    $pdo->beginTransaction();

    $insert = $pdo->prepare(
        'INSERT INTO notes (contact_id, comment, created_by, created_at)
         VALUES (:contact_id, :comment, :created_by, NOW())'
    );
    $insert->execute([
        'contact_id' => $contactID,
        'comment'    => $comment,
        'created_by' => $userID,
    ]);
    $noteID = (int) $pdo->lastInsertId();

    $update = $pdo->prepare('UPDATE contacts SET updated_at = NOW() WHERE id = :id');
    $update->execute(['id' => $contactID]);

    $pdo->commit();

    $stmt = $pdo->prepare(
        'SELECT notes.id, notes.comment, notes.created_at,
                users.firstname, users.lastname, contacts.updated_at
         FROM notes
         JOIN users ON notes.created_by = users.id
         JOIN contacts ON notes.contact_id = contacts.id
         WHERE notes.id = :id'
    );
    $stmt->execute(['id' => $noteID]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not save the note. Please try again.']);
    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Note added.',
    'note'    => [
        'id'         => (int) $row['id'],
        'author'     => $row['firstname'] . ' ' . $row['lastname'],
        'comment'    => $row['comment'],
        'created_at' => date('F j, Y \a\t ga', strtotime($row['created_at'])),
    ],
    // e.g. "December 17, 2026", so the contact page can update its "Updated on" line
    'contact_updated_at' => date('F j, Y', strtotime($row['updated_at'])),
]);   