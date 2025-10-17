<?php
include 'db_config.php';

$name = $_POST['name'];
$contact = $_POST['contact_number'];
$email = $_POST['email'];
$purpose = $_POST['purpose'];
$category = $_POST['category'];

if (!preg_match('/^[0-9]{11}$/', $contact)) {
    echo "<script>alert('Contact number must be exactly 11 digits!'); window.history.back();</script>";
    exit();
}

$stmt = $conn->prepare("INSERT INTO visitors (name, contact_number, email, purpose, category) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $name, $contact, $email, $purpose, $category);

if ($stmt->execute()) {
    echo "<script>alert('Submitted successfully!'); window.location.href='visitor_form.php';</script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
