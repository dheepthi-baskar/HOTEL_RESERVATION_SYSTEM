<?php
session_start();
include 'config.php'; 
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Profile created successfully!'); window.location.href='login.html';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
            text-align: center;
            padding: 40px;
        }
        .profile-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.2);
            max-width: 400px;
            margin: auto;
        }
        .profile-container h2 {
            color: #0071c2;
        }
        .logout-btn {
            background-color: red;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .logout-btn:hover {
            background-color: darkred;
        }
    </style>
</head>
<body>

<div class="profile-container">
    <h2>Welcome, <?php echo $_SESSION['fullName']; ?>!</h2>
    <p><strong>Email:</strong> <?php echo $_SESSION['email']; ?></p>
    <p><strong>Phone:</strong> <?php echo $_SESSION['phone']; ?></p>
    <p><strong>Username:</strong> <?php echo $_SESSION['username']; ?></p>
    <p><strong>Date of Birth:</strong> <?php echo $_SESSION['dob']; ?></p>
    <p><strong>Gender:</strong> <?php echo $_SESSION['gender']; ?></p>
    <p><strong>Role:</strong> <?php echo ucfirst($_SESSION['role']); ?></p> <!-- Added Role -->

    <form action="logout.php" method="POST">
        <button type="submit" class="logout-btn">Logout</button>
    </form>
</div>

</body>
</html>
