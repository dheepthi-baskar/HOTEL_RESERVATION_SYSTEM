<?php
include 'config.php'; // Ensure database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $experience = $_POST['experience'];
    $comments = $_POST['comments'];

    // Debugging: Print data before inserting
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";

    // Insert feedback into the database
    $stmt = $conn->prepare("INSERT INTO feedback (name, email, experience, comments) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $experience, $comments);

    if ($stmt->execute()) {
        echo "<script>alert('Thank you for your feedback!'); window.location.href='home.html';</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "');</script>";
    }

    $stmt->close();
    $conn->close();
}
?>



