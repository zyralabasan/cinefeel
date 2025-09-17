<?php
require_once '../includes/config.php';

// Function to display the login form
function displayLoginForm() {
    echo '<form method="POST" action="login.php">';
    echo '<div class="mb-3">';
    echo '<label for="username" class="form-label">Username</label>';
    echo '<input type="text" class="form-control" id="username" name="username" required>';
    echo '</div>';
    echo '<div class="mb-3">';
    echo '<label for="password" class="form-label">Password</label>';
    echo '<input type="password" class="form-control" id="password" name="password" required>';
    echo '</div>';
    echo '<button type="submit" class="btn btn-primary">Login</button>';
    echo '</form>';
}

// Function to handle login submission
function handleLogin() {
    global $pdo; // Access the PDO instance from config.php

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = sanitize($_POST['username']);
        $password = $_POST['password'];

        // Validate credentials (this is a simple example, consider using prepared statements)
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Start session and set user data
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: index.php"); // Redirect to the main page
            exit();
        } else {
            echo '<div class="alert alert-danger">Invalid username or password.</div>';
        }
    }
}

// Call the handleLogin function if the form is submitted
handleLogin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CineFeel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Login to Admin Panel</h2>
    <?php displayLoginForm(); ?>
</div>
</body>
