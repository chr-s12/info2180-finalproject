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

//Notes section
$noteStmt = $pdo->prepare("
    SELECT n.comment, n.created_at,
           CONCAT(u.firstname, ' ', u.lastname) AS author
    FROM notes n
    LEFT JOIN users u ON n.created_by = u.id
    WHERE n.contact_id = :id
    ORDER BY n.created_at DESC
");
$noteStmt->execute([':id' => $id]);
$notes = $noteStmt->fetchAll();




//HTML to display the contact details
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Font Awesome Icons -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel ="stylesheet" type = "text/css" href = "contact.css?v=3">
    <meta charset="UTF-8">
    <title>Contact Details</title>
</head>

<body>
    
    <div class = "contact-section">

        <div class = "contact-header">

            <div class = "contact-profile">

                <i class="fa-solid fa-circle-user" aria-hidden="true"></i>
                
                <div>
                    <h1>
                        <?= htmlspecialchars($contact['title'] . ' ' . $contact['firstname'] . ' ' . $contact['lastname']) ?>
                    </h1>
                    <p>
                        Created on <?= date('F j, Y', strtotime($contact['created_at'])) ?>
                        by <?= htmlspecialchars($contact['created_by_name']) ?><br>
                        Updated on <?= date('F j, Y', strtotime($contact['updated_at'])) ?>
                    </p>
                </div>


            </div>
            <div class = "contact-actions">
                <button type = "button" class = "assign-btn" id="assign-btn"> <i class="fa-solid fa-hand" aria-hidden="true"></i>
                    Assign to me
                </button>
                
                <button type = "button" class = "switch-btn" id = "switch-btn"> <i class="fa-solid fa-right-left" aria-hidden="true"></i>
                    Switch to <?= $contact['type'] === 'Sales Lead' ? 'Support' : 'Sales Lead' ?>
                </button>

            </div>
            

        </div>
            
            <div class = "contact-details">
                <p>Email: <?= htmlspecialchars($contact['email']) ?></p>
                <p>Telephone: <?= htmlspecialchars($contact['telephone']) ?></p>
                <p>Company: <?= htmlspecialchars($contact['company']) ?></p>
                <p>Type: <?= htmlspecialchars($contact['type']) ?></p>
                <p>Assigned To: <?= htmlspecialchars($contact['assigned_to_name']) ?></p>

            </div>
    </div>
    
<!-- To print notes  -->
 <div class = "notes-section">
    
        <h2> <i class="fa-solid fa-pen-to-square" aria-hidden="true"></i> Notes</h2>
        <?php if (!$notes): ?>
            <p>No notes yet.</p>
        <?php endif; ?>
        <?php foreach ($notes as $note): ?>
            <div class = "note">
                <strong><?= htmlspecialchars($note['author']) ?></strong>
                <p><?= nl2br(htmlspecialchars($note['comment'])) ?></p>
                <small><?= date('F j, Y \a\t g:ia', strtotime($note['created_at'])) ?></small>
            </div>
        <?php endforeach; ?>

        <form class = "note-form" method = "POST">
            <label for = "comment">Add a note about <?= htmlspecialchars($contact['firstname'] . ' ' . $contact['lastname']) ?>:</label>

            <textarea id = "comment" name = "comment" placeholder = "Enter details here" rows = "5" required></textarea> 
            <button type = "submit">Add note</button>
            </form>
    </div>

</body>
</html>