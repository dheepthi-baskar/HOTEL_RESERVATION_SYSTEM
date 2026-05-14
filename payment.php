<?php
session_start();
include 'config.php'; // Ensure database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email']; 
    $cardholder = $_POST['cardholder'];
    $payment_method = $_POST['method'];
    $card_number = $_POST['card_number'] ?? null; 
    $expiry = $_POST['expiry'] ?? null; 
    $cvv = $_POST['cvv'] ?? null; 
    $upi_id = $_POST['upi_id'] ?? null;
    $room = $_POST['room'];
    $amount = $_POST['amount'];
    $checkin_date = $_POST['checkin_date'];
    $checkout_date = $_POST['checkout_date'];

    // Generate a unique transaction ID
    $transaction_id = "TXN" . uniqid();

    // Generate a confirmation code (Only for Admin View)
    $confirmation_code = "CONF" . rand(1000, 9999);

    // Step 1: Insert Payment Data
    $stmt = $conn->prepare("INSERT INTO payments (email, cardholder, payment_method, card_number, expiry, cvv, upi_id, transaction_id, amount, room, checkin_date, checkout_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssssss", $email, $cardholder, $payment_method, $card_number, $expiry, $cvv, $upi_id, $transaction_id, $amount, $room, $checkin_date, $checkout_date);

    if ($stmt->execute()) {
        $stmt->close();

        // Step 2: Insert Booking Data with Confirmation Code
        $stmt = $conn->prepare("INSERT INTO bookings (email, room, checkin_date, checkout_date, payment_status, confirmation_code) VALUES (?, ?, ?, ?, 'paid', ?)");
        $stmt->bind_param("sssss", $email, $room, $checkin_date, $checkout_date, $confirmation_code);
        
        if ($stmt->execute()) {
            // Redirect to confirmation page with booking details
            echo "<script>
                alert('Payment Successful! Booking Confirmed.');
                window.location.href='confirmation.html?room=" . urlencode($room) . "&amount=" . urlencode($amount) . "&checkin_date=" . urlencode($checkin_date) . "&checkout_date=" . urlencode($checkout_date) . "&transaction_id=" . urlencode($transaction_id) . "&email=" . urlencode($email) . "';
            </script>";
        } else {
            echo "<script>alert('Booking Failed. Try Again!'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Payment Failed. Try Again!'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
