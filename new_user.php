<?php

require_once 'admin_only.php';
require_once 'config.php';

$errors = [];
$success = '';

$firstname = '';
$lastname = '';
$email = '';
$role = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if ($firstname === '') {
        $errors[] = 'First name is required.';
    }

    if ($lastname === '') {
        $errors[] = 'Last name is required.';
    }

    if ($email === '') {
        $errors[] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format.';
    }

    if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', $password)) {
        $errors[] = 'Password must be at least 8 characters long and include a lowercase letter, a capital letter and a number.';
    }

    if (!in_array($role, ['Admin', 'Member'])) {
        $errors[] = 'Invalid role selected.';
    }

    if (empty($errors)) {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param('s', $email);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $errors[] = "A user with that email already exists.";
        }
        $check->close();
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (firstname, lastname, email, password, Role, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("sssss", $firstname, $lastname, $email, $hash, $role);

        if ($stmt->execute()) {
            $success = "New user created successfully.";
            $firstname = '';
            $lastname = '';
            $email = '';
            $role = '';
        } else {
            $errors[] = "Error creating user: " . $stmt->error;
        }
        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Create New User</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <main>
            <h1>New User</h1>
            <?php if (!empty($errors)): ?>
                <div class="error" role="alert">
                    <ul>
                        <?php foreach ($errors as $e): ?>
                            <li><?= htmlspecialchars($e); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php elseif ($success): ?>
                <div class="success" role="alert">
                    <?= htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <form action=""new_user.php" method="post">
                <label for="firstname">First Name:</label>
                <input type="text" id="firstname" name="firstname" value="<?= htmlspecialchars($firstname); ?>" required>

                <label for="lastname">Last Name:</label>
                <input type="text" id="lastname" name="lastname" value="<?= htmlspecialchars($lastname); ?>" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email); ?>" required>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>

                <label for="role">Role:</label>
                <select id="role" name="role" required>
                    <option value="">Select Role</option>
                    <option value="Admin" <?= $role === 'Admin' ? 'selected' : ''; ?>>Admin</option>
                    <option value="Member" <?= $role === 'Member' ? 'selected' : ''; ?>>Member</option>
                </select>

                <button type="submit">Save</button>
            </form>
        </main>
    </body>
</html>