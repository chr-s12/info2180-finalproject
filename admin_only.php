<?php

require_once 'auth.php';

if (($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo"<p>Access denied. You do not have permission to view this page.</p>";
    echo'<p><a href="dashboard.php">Return to Dashboard</a></p>';
    exit();
}