<?php
include 'config.php'; // Database connection

// Get POST data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullName = $_POST['fullName'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Secure password hashing
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];

    // Prepare SQL statement
    $sql = "INSERT INTO profiles (fullName, email, phone, username, password, dob, gender) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $fullName, $email, $phone, $username, $password, $dob, $gender);

    if ($stmt->execute()) {
        echo json_encode(["message" => "Profile saved successfully"]);
    } else {
        echo json_encode(["message" => "Error saving profile"]);
    }

    $stmt->close();
    $conn->close();
}
?>
