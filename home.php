<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please log in to view your profile.'); window.location.href='login.html';</script>";
    exit();
}
?>

<!-- Profile Section -->
<div class="profile-container">
    <h2>My Profile</h2>
    <p><strong>Name:</strong> <?php echo isset($_SESSION['fullname']) ? $_SESSION['fullname'] : 'Not Set'; ?></p>
    <p><strong>Email:</strong> <?php echo isset($_SESSION['email']) ? $_SESSION['email'] : 'Not Set'; ?></p>
    <p><strong>Phone:</strong> <?php echo isset($_SESSION['phone']) ? $_SESSION['phone'] : 'Not Set'; ?></p>
    <p><strong>Username:</strong> <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'Not Set'; ?></p>
    <p><strong>Date of Birth:</strong> <?php echo isset($_SESSION['dob']) ? $_SESSION['dob'] : 'Not Set'; ?></p>
    <p><strong>Gender:</strong> <?php echo isset($_SESSION['gender']) ? $_SESSION['gender'] : 'Not Set'; ?></p>
    <p><strong>Role:</strong> <?php echo isset($_SESSION['role']) ? ucfirst($_SESSION['role']) : 'Not Set'; ?></p> <!-- Capitalize Role -->
</div>
