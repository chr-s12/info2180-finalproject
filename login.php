<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === ''|| $password === '') {
    $_SESSION['login_error'] = 'Please fill in all fields.';
    header('Location: index.php');
    exit();
}

$stmt = $conn->prepare('SELECT id, firstname, lastname, password, Role FROM users WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['name'] = $user['firstname'].' '.$user['lastname'];
    $_SESSION['role'] = $user['Role'];

    header('Location: dashboard.php');
    exit();
}

$_SESSION['login_error'] = 'Invalid email or password.';
header('Location: index.php');
exit();

?>