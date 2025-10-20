<?php

// Step 1: Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // header("Location: ../index.php");
    echo "<script>
            window.location.href = 'index.php';
            </script>";
    exit();
}

// Step 2: Connect to database
require_once 'connection.php';

// Step 3: Validate that user exists in DB (prevent tampering)
$stmt = $conn->prepare("SELECT db_username, role FROM login WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows !== 1) {
    // Invalid session, force logout
    session_unset();
    session_destroy();
    // header("Location: ../index.php");
    echo "<script>
    window.location.href = 'index.php';
    </script>";
    exit();
}

$stmt->bind_result($db_username, $role);
$stmt->fetch();

// Step 4: Update session username from DB (fresh copy)
$_SESSION['username'] = $db_username;
$_SESSION['role'] = $role;

$stmt->close();

?>
