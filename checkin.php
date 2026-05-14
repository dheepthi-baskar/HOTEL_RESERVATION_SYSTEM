<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $checkin_date = $_POST['checkin_date'];

    // Search for a matching booking record
    $stmt = $conn->prepare("SELECT room, payment_status FROM bookings WHERE email = ? AND checkin_date = ?");
    $stmt->bind_param("ss", $email, $checkin_date);
    $stmt->execute();
    $stmt->bind_result($room, $payment_status);
    $stmt->fetch();
    $stmt->close();

    if ($room) {
        // Redirect with booking details
        header("Location: checkin-confirmation.html?room=" . urlencode($room) . "&payment_status=" . urlencode($payment_status) . "&checkin_success=true");
        exit();
    } else {
        echo "<script>alert('No booking found for this email and date!'); window.history.back();</script>";
    }

    $conn->close();
}
?>
