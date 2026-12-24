<?php require_once 'auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dolphin CRM</title>
    <link rel="stylesheet" href="css/contacts.css">
    <script src="js/app.js" defer></script>
    <script src="js/new_contact.js" defer></script>
</head>
<body>
    <header>🐬 Dolphin CRM</header>
    <nav>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>!</p>
        <button data-page="contacts.php">Home</button>
        <button data-page="new_contact.php">New Contact</button>
        <a href="users.php">Users</a>
        <a href="logout.php">Logout</a>
    </nav>
    <main id="content"></main>
</body>
</html>
