<?php


require 'db.php';

// Get the contact id from the URL and validate it
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    die('Invalid contact.');
}

//Fetch the contact, creator and assignee names
$stmt = $pdo->prepare("
    SELECT c.*,
           CONCAT(cb.firstname, ' ', cb.lastname) AS created_by_name,
           CONCAT(a.firstname, ' ', a.lastname) AS assigned_to_name
    FROM contacts c
    LEFT JOIN users cb ON c.created_by = cb.id
    LEFT JOIN users a ON c.assigned_to = a.id
    WHERE c.id = :id
");
$stmt->execute([':id' => $id]);
$contact = $stmt->fetch();

if (!$contact) {
    die('Contact not found.');
}



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Details</title>
</head>



<body>
    
    <h1>
        <?= htmlspecialchars($contact['title'] . ' ' . $contact['firstname'] . ' ' . $contact['lastname']) ?>
    </h1>
    <p>
        Created on <?= date('F j, Y', strtotime($contact['created_at'])) ?>
        by <?= htmlspecialchars($contact['created_by_name']) ?><br>
        Updated on <?= date('F j, Y', strtotime($contact['updated_at'])) ?>
    </p>

    <p>Email: <?= htmlspecialchars($contact['email']) ?></p>
    <p>Telephone: <?= htmlspecialchars($contact['telephone']) ?></p>
    <p>Company: <?= htmlspecialchars($contact['company']) ?></p>
    <p>Type: <?= htmlspecialchars($contact['type']) ?></p>
    <p>Assigned To: <?= htmlspecialchars($contact['assigned_to_name']) ?></p>

    

</body>
</html>