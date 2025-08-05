<?php
require 'dbcon.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action   = $_POST['action'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $email    = $_POST['email'] ?? '';

    if ($action === 'Register') {
        // Register
        if (!empty($username) && !empty($email) && !empty($password)) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            try {
                $stmt->execute([$username, $email, $hashedPassword]);
                echo "<script>alert('✅ Registered successfully.');</script>";
            } catch (PDOException $e) {
                echo "<script>alert('❌ Registration error: " . $e->getMessage() . "');</script>";
            }
        } else {
            echo "<script>alert('❌ All fields are required.');</script>";
        }
    } else {
        // Login
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            echo "<script>alert('✅ Login successful. Welcome, " . htmlspecialchars($user['username']) . "!');</script>";
        } else {
            echo "<script>alert('❌ Invalid username or password.');</script>";
        }
    }
} else {
    echo "<script>alert('❌ Invalid request method.');</script>";
}
?>
