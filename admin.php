<?php
require_once 'db.php';
require_login();
session_start();

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    http_response_code(403);
    echo "Access denied. You must be an admin.";
    exit;
}

// fetch bookings joined with service and barber
$sql = "SELECT b.booking_id, b.customer_name, b.contact, s.service_name, s.price, br.barber_name, b.date, b.time, b.created_at
        FROM bookings b
        JOIN services s ON b.service_id = s.service_id
        JOIN barbers br ON b.barber_id = br.barber_id
        ORDER BY b.date DESC, b.time DESC";
$res = $conn->query($sql);
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin - Bookings</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Admin Panel - All Bookings</h2>
<p><a href="index.php">Back to Booking</a> | Logged in as <?php echo htmlspecialchars($_SESSION['username']); ?> | <a href="logout.php">Logout</a></p>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Customer</th>
        <th>Contact</th>
        <th>Service</th>
        <th>Barber</th>
        <th>Date</th>
        <th>Time</th>
        <th>Booked At</th>
    </tr>
    <?php while ($row = $res->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['booking_id']; ?></td>
        <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
        <td><?php echo htmlspecialchars($row['contact']); ?></td>
        <td><?php echo htmlspecialchars($row['service_name']); ?> (₱<?php echo htmlspecialchars($row['price']); ?>)</td>
        <td><?php echo htmlspecialchars($row['barber_name']); ?></td>
        <td><?php echo htmlspecialchars($row['date']); ?></td>
        <td><?php echo htmlspecialchars($row['time']); ?></td>
        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
