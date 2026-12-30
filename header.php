<?php
/*file for header and side bar shown in project description*/
$isAdmin = ($_SESSION['role'] ?? '') === 'Admin';
?>
<div class="topbar">
    <span>🐬 Dolphin CRM</span>
</div>

<div class="layout">
    <aside class="sidebar">
        <a href="index.php"><i class="fa-solid fa-house"></i> Home</a>
        <a href="new_contact.php"><i class="fa-regular fa-circle-user"></i> New Contact</a>
        <?php if ($isAdmin): ?>
            <a href="users.php"><i class="fa-solid fa-user-group"></i> Users</a>
        <?php endif; ?>
        <hr>
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </aside>

    <main class="content">