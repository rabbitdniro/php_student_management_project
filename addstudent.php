<?php

// Include the StudentManager class
require_once __DIR__ . '/utilities/StudentManager.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $status = htmlspecialchars(trim($_POST['status']));

    if (empty($name) || empty($email) || empty($phone) || empty($status)) {
        header('Location: create.php');
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: create.php');
        exit();
    }

    $studentManager = new StudentManager();

    $studentManager->create([
        'id' => uniqid(),
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'status' => $status
    ]);

    header('Location: index.php');
    exit();
}


?>