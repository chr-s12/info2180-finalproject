<?php
require_once 'auth.php';
require_once 'config.php';

$users = $conn->query('SELECT id, firstname, lastname FROM users ORDER BY firstname')
              ->fetch_all(MYSQLI_ASSOC);
?>
<h1>New Contact</h1>
<p id="message" role="status"></p>

<form id="contact-form" novalidate>
    <label class="full">Title
        <select name="title">
            <option>Mr</option><option>Mrs</option><option>Ms</option>
            <option>Dr</option><option>Prof</option>
        </select>
    </label>
    <label>First Name <input name="firstname" maxlength="50"></label>
    <label>Last Name <input name="lastname" maxlength="50"></label>
    <label>Email <input type="email" name="email" maxlength="100"></label>
    <label>Telephone <input name="telephone" maxlength="20"></label>
    <label>Company <input name="company" maxlength="100"></label>
    <label>Type
        <select name="type">
            <option>Sales Lead</option><option>Support</option>
        </select>
    </label>
    <label>Assigned To
        <select name="assigned_to">
            <?php foreach ($users as $u): ?>
                <option value="<?= (int) $u['id'] ?>"><?= htmlspecialchars($u['firstname'] . ' ' . $u['lastname']) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <button type="submit" class="primary full">Save</button>
</form>
