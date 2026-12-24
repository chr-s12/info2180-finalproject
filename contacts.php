<?php
require_once 'auth.php';
require_once 'config.php';

$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$sql = 'SELECT id, title, firstname, lastname, email, company, type FROM contacts';
$value = null;

if ($filter === 'sales') {
    $sql .= ' WHERE type = ?';
    $value = 'Sales Lead';
} elseif ($filter === 'support') {
    $sql .= ' WHERE type = ?';
    $value = 'Support';
} elseif ($filter === 'mine') {
    $sql .= ' WHERE assigned_to = ?';
    $value = $_SESSION['user_id'];
}
$sql .= ' ORDER BY created_at DESC';

$stmt = $conn->prepare($sql);
if ($value !== null) {
    $stmt->bind_param('s', $value);
}
$stmt->execute();
$contacts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Escape text before printing it into HTML
function e($text) {
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

$filters = ['all' => 'All Contacts', 'sales' => 'Sales Leads', 'support' => 'Support', 'mine' => 'Assigned to me'];
?>
<div class="page-head">
    <h1>Dashboard</h1>
    <button class="primary" data-page="new_contact.php">+ Add New Contact</button>
</div>

<div class="filters">
    Filter by:
    <?php foreach ($filters as $key => $label): ?>
        <button class="<?= $filter === $key ? 'active' : '' ?>"
                data-page="contacts.php?filter=<?= $key ?>"><?= $label ?></button>
    <?php endforeach; ?>
</div>

<div class="table-wrap">
<table>
    <tr><th>Name</th><th>Email</th><th>Company</th><th>Type</th><th></th></tr>
    <?php foreach ($contacts as $c): ?>
        <?php $link = 'view_contact.php?id=' . (int) $c['id']; ?>
        <tr>
            <td><a href="#" data-page="<?= $link ?>"><?= e($c['title'] . ' ' . $c['firstname'] . ' ' . $c['lastname']) ?></a></td>
            <td><?= e($c['email']) ?></td>
            <td><?= e($c['company']) ?></td>
            <td><span class="badge <?= $c['type'] === 'Support' ? 'support' : 'sales' ?>"><?= e($c['type']) ?></span></td>
            <td><a href="#" data-page="<?= $link ?>">View</a></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$contacts): ?>
        <tr><td colspan="5">No contacts to show.</td></tr>
    <?php endif; ?>
</table>
</div>
