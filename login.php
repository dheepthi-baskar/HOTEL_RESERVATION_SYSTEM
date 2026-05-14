<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Fetch user ID and role only (without fullname)
    $stmt = $conn->prepare("SELECT id, email, role FROM users WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($user_id, $email, $role);
    $stmt->fetch();
    $stmt->close();

    if ($user_id) {
        // Store session data (without fullname)
        $_SESSION["user_id"] = $user_id;
        $_SESSION["email"] = $email;
        $_SESSION["role"] = $role;

        // Redirect based on role
        switch ($role) {
            case 'admin':
                header("Location: admin_dashboard.php");
                break;
            case 'staff':
                header("Location: admin_dashboard.php");
                break;
            default:
                header("Location: home.html"); // Regular users
        }
        exit();
    } else {
        echo "<script>alert('Invalid email or password!'); window.history.back();</script>";
    }
}
?>

