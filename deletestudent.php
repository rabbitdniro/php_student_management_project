<?php

require_once __DIR__ . '/utilities/StudentManager.php';

// Check if the student ID is provided
if (isset($_GET['id'])) {
    $studentId = $_GET['id'];
    $studentManager = new StudentManager();
    $studentManager->delete($studentId);
}

// Redirect back to the main page after deletion
header('Location: index.php');
exit();


?>