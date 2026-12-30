<?php

session_start();
require 'db.php';


//Temporary user for local testing
$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'Admin';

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


/*Swtich type PHP*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    header('Content-Type: application/json');

    $action = $_POST['action'] ?? '';

    if ($action === 'switch') {

        $newType = $contact['type'] === 'Sales Lead'
            ? 'Support'
            : 'Sales Lead';

        $stmt = $pdo->prepare("
            UPDATE contacts
            SET type = :type, updated_at = NOW()
            WHERE id = :id
        ");

        $stmt->execute([
            ':type' => $newType,
            ':id' => $id
        ]);

        echo json_encode([
            'success' => true,
            'type' => $newType,
            'updated_at' => date('F j, Y')
        ]);

        exit;
    }


    /*Assign block PHP*/
    if ($action === 'assign') {

    $userId = $_SESSION['user_id'];

    $stmt = $pdo->prepare("
        UPDATE contacts
        SET assigned_to = :user_id, updated_at = NOW()
        WHERE id = :id
    ");

    $stmt->execute([
        ':user_id' => $userId,
        ':id' => $id
    ]);

    $stmt = $pdo->prepare("
        SELECT CONCAT(firstname, ' ', lastname) AS name
        FROM users
        WHERE id = :user_id
    ");

    $stmt->execute([':user_id' => $userId]);
    $user = $stmt->fetch();

    echo json_encode([
        'success' => true,
        'assigned_to' => $user['name'],
        'updated_at' => date('F j, Y')
    ]);

    exit;
}

    /*Add Note PHP*/
if ($action === 'add_note') {

    $comment = trim($_POST['comment'] ?? '');
    $userId = $_SESSION['user_id'];

    if ($comment === '') {
        echo json_encode([
            'success' => false,
            'message' => 'Note cannot be empty.'
        ]);
        exit;
    }

    $pdo->beginTransaction();

    try {
        $stmt = $pdo->prepare("
            INSERT INTO notes (contact_id, comment, created_by, created_at)
            VALUES (:contact_id, :comment, :user_id, NOW())
        ");

        $stmt->execute([
            ':contact_id' => $id,
            ':comment' => $comment,
            ':user_id' => $userId
        ]);

        $stmt = $pdo->prepare("
            UPDATE contacts
            SET updated_at = NOW()
            WHERE id = :id
        ");

        $stmt->execute([':id' => $id]);

        $pdo->commit();

    } catch (PDOException $e) {
        $pdo->rollBack();

        echo json_encode([
            'success' => false,
            'message' => 'Unable to save note.'
        ]);
        exit;
    }

    $stmt = $pdo->prepare("
        SELECT CONCAT(firstname, ' ', lastname) AS name
        FROM users
        WHERE id = :user_id
    ");

    $stmt->execute([':user_id' => $userId]);
    $user = $stmt->fetch();

    echo json_encode([
        'success' => true,
        'author' => $user['name'],
        'comment' => $comment,
        'created_at' => date('F j, Y \a\t g:ia'),
        'updated_at' => date('F j, Y')
    ]);

    exit;
}


    http_response_code(400);

    echo json_encode([
        'success' => false,
        'message' => 'Invalid or missing action.'
    ]);

    exit;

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

     <!-- Stylesheet for header & footer -->
     <link rel="stylesheet" href="layout.css">

     <!-- Stylesheet for contact.php -->
    <link rel ="stylesheet" type = "text/css" href = "contact.css?v=3">
    <meta charset="UTF-8">
    <title>Contact Details</title>
</head>

<body>
    <?php include 'header.php'; //Include header code ?>
    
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
                        Updated on <span id = "updated-at"><?= date('F j, Y', strtotime($contact['updated_at'])) ?></span>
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
                <p>Type: <span id = "contact-type"><?= htmlspecialchars($contact['type']) ?></span></p>
                <p>Assigned To: <span id = "assigned-to"><?= htmlspecialchars($contact['assigned_to_name']) ?></span></p>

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
            <?php include 'footer.php'; //Include footer file ?>  
            <script src="contact.js?v=<?= filemtime(__DIR__ . '/contact.js') ?>"></script>
</body>
</html>