<?php
session_start();
include 'config.php'; // Ensure database connection is included

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = strtolower(trim($_POST['email'])); // Standardize case and remove spaces
    $room_type = strtolower(trim($_POST['room'])); 

    // Connect to database
    $conn = new mysqli("localhost", "root", "", "user_profiles"); // Replace 'your_database' with actual DB name

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Check if booking exists
    $stmt = $conn->prepare("SELECT id FROM bookings WHERE LOWER(email) = ? AND LOWER(room) = ?");
    $stmt->bind_param("ss", $email, $room_type);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id);
    $stmt->fetch();
    $stmt->close();

    if ($id) {
        // Update status to 'canceled' in bookings table
        $stmt = $conn->prepare("UPDATE bookings SET payment_status = 'canceled' WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        echo "<script>alert('Your booking has been successfully canceled!'); window.location.href='home.html';</script>";
    } else {
        echo "<script>alert('No matching booking found. Please check your details.'); window.history.back();</script>";
    }

    $conn->close();
}
?>
