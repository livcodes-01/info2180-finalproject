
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

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Invalid request method."
    ]);

    exit;
}

// Retrieve form values.

$title = trim($_POST['title'] ?? '');
$firstname = trim($_POST['firstname'] ?? '');
$lastname = trim($_POST['lastname'] ?? '');
$email = trim($_POST['email'] ?? '');
$telephone = trim($_POST['telephone'] ?? '');
$company = trim($_POST['company'] ?? '');
$type = trim($_POST['type'] ?? '');

$assigned_to = filter_var(
    $_POST['assigned_to'] ?? null,
    FILTER_VALIDATE_INT
);

$created_by = $_SESSION['user_id'];

// Allowed values.

$allowedTitles = ['Mr', 'Mrs', 'Ms', 'Dr', 'Prof'];

$allowedTypes = ['Sales Lead', 'Support'];

// Required field validation.

if (
    $title === '' ||
    $firstname === '' ||
    $lastname === '' ||
    $email === '' ||
    $telephone === '' ||
    $company === '' ||
    $type === '' ||
    $assigned_to === false ||
    $assigned_to === null ||
    $assigned_to < 1
) {
    http_response_code(422);

    echo json_encode([
        "success" => false,
        "message" => "All fields are required."
    ]);

    exit;
}

// Validate title.

if (!in_array($title, $allowedTitles, true)) {

    http_response_code(422);

    echo json_encode([
        "success" => false,
        "message" => "Invalid title."
    ]);

    exit;
}

// Validate contact type.

if (!in_array($type, $allowedTypes, true)) {

    http_response_code(422);

    echo json_encode([
        "success" => false,
        "message" => "Invalid contact type."
    ]);

    exit;
}

// Validate email.

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    http_response_code(422);

    echo json_encode([
        "success" => false,
        "message" => "Please enter a valid email address."
    ]);

    exit;
}

// Validate names.

if (
    !preg_match("/^[\p{L}][\p{L}\s'-]*$/u", $firstname) ||
    !preg_match("/^[\p{L}][\p{L}\s'-]*$/u", $lastname)
) {

    http_response_code(422);

    echo json_encode([
        "success" => false,
        "message" => "Please enter valid names."
    ]);

    exit;
}

// Validate telephone.

if (!preg_match('/^\+?[0-9\s().-]{7,30}$/', $telephone)) {

    http_response_code(422);

    echo json_encode([
        "success" => false,
        "message" => "Please enter a valid telephone number."
    ]);

    exit;
}

// Validate company.

if (strlen($company) > 255) {

    http_response_code(422);

    echo json_encode([
        "success" => false,
        "message" => "Company name is too long."
    ]);

    exit;
}

try {

    // Check whether assigned user exists.

    $userCheck = $pdo->prepare(
        "SELECT id FROM users WHERE id = ?"
    );

    $userCheck->execute([$assigned_to]);

    if (!$userCheck->fetch()) {

        http_response_code(422);

        echo json_encode([
            "success" => false,
            "message" => "Selected user does not exist."
        ]);

        exit;
    }

    // Check whether the contact email is already used.

    $emailCheck = $pdo->prepare("SELECT id FROM contacts WHERE email = ?");
    $emailCheck->execute([$email]);

    if ($emailCheck->fetch()) {
        http_response_code(422);
        echo json_encode([
            "success" => false,
            "message" => "A contact with that email already exists."
        ]);
        exit;
    }
    
    // Insert contact.

    $sql = "
        INSERT INTO contacts (
            title,
            firstname,
            lastname,
            email,
            telephone,
            company,
            type,
            assigned_to,
            created_by,
            created_at,
            updated_at
        )

        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $title,
        $firstname,
        $lastname,
        $email,
        $telephone,
        $company,
        $type,
        $assigned_to,
        $created_by
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Contact added successfully!",
        "contact_id" => $pdo->lastInsertId()
    ]);

} catch (PDOException $e) {

    error_log($e->getMessage());
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Unable to save contact."
    ]);
}
