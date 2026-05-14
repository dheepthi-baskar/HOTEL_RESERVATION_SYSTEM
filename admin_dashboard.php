<?php
session_start();
include 'config.php';

// Restrict access only to admins and staff
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'staff' && $_SESSION['role'] !== 'admin')) {
    echo "<script>alert('Access Denied!'); window.location.href='home.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin & Staff Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
            padding: 20px;
        }
        .dashboard {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.2);
        }
        h2 {
            color: #0071c2;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #0071c2;
            color: white;
        }
        .logout-btn {
      width: 100%;
      background-color: #0071c2;
      color: white;
      border: none;
      padding: 14px;
      font-size: 16px;
      margin-top: 25px;
      border-radius: 6px;
      cursor: pointer;
    }

    .logout-btn:hover {
      background-color: #005fa3;
    }
    </style>
</head>
<body>

<div class="dashboard">
    <h2>Welcome, <?php echo ucfirst($_SESSION['role']); ?>!</h2>

    <h3>📌 Booking Details</h3>
<?php
$query = "SELECT * FROM bookings ORDER BY checkin_date DESC";
$result = $conn->query($query);

echo "<table><tr><th>ID</th><th>Email</th><th>Room</th><th>Check-in</th><th>Checkout</th><th>Status</th><th>Confirmation Code</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['email']}</td>
        <td>{$row['room']}</td>
        <td>{$row['checkin_date']}</td>
        <td>{$row['checkout_date']}</td>
        <td>{$row['payment_status']}</td>
        <td>{$row['confirmation_code']}</td>
    </tr>";
}
echo "</table>";
?>

    <h3>💰 Payments</h3>
    <?php
    $query = "SELECT * FROM payments ORDER BY transaction_id DESC";
    $result = $conn->query($query);
    echo "<table><tr><th>Transaction ID</th><th>Email</th><th>Amount</th><th>Room</th><th>Check-in</th><th>Checkout</th><th>Cancel Booking</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['transaction_id']}</td><td>{$row['email']}</td><td>{$row['amount']}</td><td>{$row['room']}</td><td>{$row['checkin_date']}</td><td>{$row['checkout_date']}</td>
        <td>
                <form action='cancel_booking.php' method='POST'>
                    <input type='hidden' name='booking_id' value='{$row['id']}'>
                    <button type='submit' class='cancel-btn'>Cancel</button>
                </form>
            </td>
            </tr>";
    }
    echo "</table>";
    ?>

    <h3>❌ Canceled Bookings</h3>
    <?php
    $query = "SELECT * FROM bookings WHERE payment_status = 'canceled'";
    $result = $conn->query($query);
    echo "<table><tr><th>ID</th><th>Email</th><th>Room</th><th>Check-in</th><th>Checkout</th><th>Status</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['id']}</td><td>{$row['email']}</td><td>{$row['room']}</td><td>{$row['checkin_date']}</td><td>{$row['checkout_date']}</td><td>{$row['payment_status']}</td></tr>";
    }
    echo "</table>";
    ?>
    
    <form action="logout.php" method="POST">
        <button class="logout-btn" type="submit">Logout</button>
    </form>

    <form action="download-report.php" method="POST">
    <button class="logout-btn" type="submit">Download Transactions Report</button>
</form>
</div>

</body>
</html>

