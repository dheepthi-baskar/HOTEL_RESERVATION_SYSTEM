<?php
include 'config.php';

// Define CSV filename
$filename = "transaction_report_" . date('Y-m-d') . ".csv";

// Set headers to force download
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=$filename");

// Open output stream
$output = fopen("php://output", "w");

// Add column headers
fputcsv($output, ["Transaction Type", "Booking ID", "Email", "Room", "Check-in", "Checkout", "Amount", "Status", "Confirmation Code"]);

// Fetch payments
$query = "SELECT 'Payment' AS type, booking_id, email, room, checkin_date, checkout_date, amount, 'Paid' AS status, '' AS confirmation_code FROM payments";
$result = $conn->query($query);
while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

// Fetch bookings
$query = "SELECT 'Booking' AS type, id AS booking_id, email, room, checkin_date, checkout_date, '' AS amount, payment_status, confirmation_code FROM bookings";
$result = $conn->query($query);
while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

// Fetch cancellations
$query = "SELECT 'Cancellation' AS type, id AS booking_id, email, room, checkin_date, checkout_date, '' AS amount, 'Canceled' AS status, confirmation_code FROM bookings WHERE payment_status = 'canceled'";
$result = $conn->query($query);
while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

// Close connection and output stream
fclose($output);
$conn->close();
exit();
?>
