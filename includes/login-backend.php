<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Debug: Check if we can connect to database
try {
    include '../../admin/connections.php';
    if (!isset($conn) || !$conn) {
        throw new Exception("Database connection failed");
    }
} catch (Exception $e) {
    header("Location: ../login.php?error=" . urlencode("Database connection error: " . $e->getMessage()));
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get input values safely
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        header("Location: ../login.php?error=" . urlencode("Username and password are required."));
        exit();
    }

    // Debug: Check if table exists and has data
    $checkTable = $conn->query("SHOW TABLES LIKE 'reservationaccount_tb'");
    if ($checkTable->num_rows === 0) {
        header("Location: ../login.php?error=" . urlencode("Database table 'reservationaccount_tb' does not exist"));
        exit();
    }
    
    $countQuery = $conn->query("SELECT COUNT(*) as total FROM reservationaccount_tb");
    $countResult = $countQuery->fetch_assoc();
    if ($countResult['total'] == 0) {
        header("Location: ../login.php?error=" . urlencode("No accounts found in database. Please create accounts first."));
        exit();
    }

    // Prepare SQL to avoid SQL Injection - check both username and email
    $stmt = $conn->prepare("SELECT pk, reservationAccount_username, reservationAccount_email, reservationAccount_password, reservationAccount_department FROM reservationaccount_tb WHERE reservationAccount_username = ? OR reservationAccount_email = ?");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Check if password matches (currently stored as plain text in DB)
        if ($password === $user['reservationAccount_password']) {
            // Store session data
            $_SESSION['user_id'] = $user['pk'];
            $_SESSION['username'] = $user['reservationAccount_username']; // Always store the username, not the email
            $_SESSION['department'] = $user['reservationAccount_department'];

            // Redirect to reservation portal (all reservation accounts have access)
            header("Location: ../reservation.php");
            exit();
        } else {
            header("Location: ../login.php?error=" . urlencode("Incorrect password."));
            exit();
        }
    } else {
        header("Location: ../login.php?error=" . urlencode("User not found."));
        exit();
    }

    $stmt->close();
    $conn->close();
} else {
    // Only show error for non-POST requests, not for initial page load
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        header("Location: ../login.php?error=" . urlencode("Invalid request method."));
        exit();
    }
}
?>
