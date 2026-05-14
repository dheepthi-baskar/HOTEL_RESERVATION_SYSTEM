<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $booking_id = $_POST['booking_id'];

    // Check if the user is admin, staff, or regular user
    if (isset($_SESSION['role']) && ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'staff')) {
        // Admin/Staff canceling a booking
        $stmt = $conn->prepare("UPDATE bookings SET payment_status = 'canceled' WHERE id = ?");
    } else {
        // Regular user canceling their booking
        $stmt = $conn->prepare("UPDATE bookings SET payment_status = 'user_canceled' WHERE id = ? AND email = ?");
        $stmt->bind_param("is", $booking_id, $_SESSION['email']);
    }

    // Execute query
    if ($stmt->execute()) {
        echo "<script>alert('Booking canceled successfully!'); window.location.href='dashboard.php';</script>";
    } else {
        echo "<script>alert('Error canceling booking: " . $stmt->error . "'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
