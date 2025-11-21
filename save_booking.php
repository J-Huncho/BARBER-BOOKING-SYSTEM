<?php
require_once 'db.php';
require_login();
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$customer_name = trim($_POST['customer_name'] ?? '');
$contact = trim($_POST['contact'] ?? '');
$service_id = intval($_POST['service_id'] ?? 0);
$barber_id = intval($_POST['barber_id'] ?? 0);
$date = $_POST['date'] ?? '';
$time = $_POST['time'] ?? '';

if ($customer_name=='' || $contact=='' || !$service_id || !$barber_id || $date=='' || $time=='') {
    echo "<script>alert('All fields are required'); window.location='index.php';</script>";
    exit;
}

// Prevent double-booking: same barber, same date & time
$check = $conn->prepare("SELECT booking_id FROM bookings WHERE barber_id = ? AND date = ? AND time = ?");
$check->bind_param("iss", $barber_id, $date, $time);
$check->execute();
$check->store_result();
if ($check->num_rows > 0) {
    echo "<script>alert('This barber is already booked at that time. Choose a different time or barber.'); window.location='index.php';</script>";
    exit;
}

$stmt = $conn->prepare("INSERT INTO bookings (customer_name, contact, service_id, barber_id, date, time) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssiiis", $customer_name, $contact, $service_id, $barber_id, $date, $time);

if ($stmt->execute()) {
    echo "<script>alert('Booking successful!'); window.location='index.php';</script>";
} else {
    echo "Error: " . $stmt->error;
}
