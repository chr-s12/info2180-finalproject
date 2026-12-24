<?php
require_once 'auth.php';
require_once 'config.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

// 1. Read and sanitize
$fields = ['title', 'firstname', 'lastname', 'email', 'telephone', 'company', 'type', 'assigned_to'];
$data = [];
foreach ($fields as $field) {
    $value = isset($_POST[$field]) ? $_POST[$field] : '';
    $data[$field] = trim(strip_tags($value));
}

// 2. Validate
$errors = [];
foreach ($data as $field => $value) {
    if ($value === '') {
        $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
    }
}
if (!in_array($data['title'], ['Mr', 'Mrs', 'Ms', 'Dr', 'Prof'])) {
    $errors[] = 'Choose a valid title.';
}
if (!in_array($data['type'], ['Sales Lead', 'Support'])) {
    $errors[] = 'Choose a valid type.';
}
if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Enter a valid email address.';
}
if ($data['telephone'] !== '' && !preg_match('/^[0-9+\-() ]{7,20}$/', $data['telephone'])) {
    $errors[] = 'Enter a valid telephone number.';
}
$check = $conn->prepare('SELECT id FROM users WHERE id = ?');
$check->bind_param('i', $data['assigned_to']);
$check->execute();
if (!$check->get_result()->fetch_assoc()) {
    $errors[] = 'Choose a valid user to assign.';
}

if ($errors) {
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit;
}

// 3. Insert with a prepared statement
$stmt = $conn->prepare(
    'INSERT INTO contacts (title, firstname, lastname, email, telephone, company, type,
                           assigned_to, created_by, created_at, updated_at)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())'
);
// s = string, i = integer, one letter for each ?
$stmt->bind_param('sssssssii',
    $data['title'], $data['firstname'], $data['lastname'], $data['email'],
    $data['telephone'], $data['company'], $data['type'],
    $data['assigned_to'], $_SESSION['user_id']
);

if (!$stmt->execute()) {
    echo json_encode(['success' => false, 'message' => 'Could not save the contact.']);
    exit;
}

echo json_encode(['success' => true, 'message' => 'Contact added successfully.']);
