<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $booking_ref = trim($_POST['booking_ref']);

    // Check if booking reference exists
    $stmt = $conn->prepare("SELECT email FROM bookings WHERE confirmation_code = ?");
    $stmt->bind_param("s", $booking_ref);
    $stmt->execute();
    $stmt->bind_result($email);
    $stmt->fetch();
    $stmt->close();

    if ($email) {
        // Invalidate any previously unused keys for this booking
        $stmt = $conn->prepare("UPDATE emergency_keys SET is_used = 1 WHERE booking_ref = ? AND is_used = 0");
        $stmt->bind_param("s", $booking_ref);
        $stmt->execute();
        $stmt->close();

        // Generate a secure 6-digit key
        $emergency_key = rand(100000, 999999);

        // Key expires in 10 minutes
        $expires_at = date('Y-m-d H:i:s', strtotime('+10 minutes'));

        // Store the new key
        $stmt = $conn->prepare("INSERT INTO emergency_keys (booking_ref, email, key_code, issued_at, expires_at, is_used) VALUES (?, ?, ?, NOW(), ?, 0)");
        $stmt->bind_param("ssss", $booking_ref, $email, $emergency_key, $expires_at);
        $stmt->execute();
        $stmt->close();

        echo "<script>
            alert('Your Emergency Key: $emergency_key\n\nThis key is valid for 10 minutes and can only be used once.');
            window.location.href='home.html';
        </script>";
    } else {
        echo "<script>alert('Invalid Booking Reference!'); window.history.back();</script>";
    }

    $conn->close();
}
?>
