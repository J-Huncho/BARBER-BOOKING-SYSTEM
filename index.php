<?php
require_once 'db.php';
require_login();
session_start();
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Book Appointment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Book Appointment</h2>
<p>Logged in as <?php echo htmlspecialchars($_SESSION['username']); ?> | <a href="logout.php">Logout</a>
<?php if ($_SESSION['is_admin']) echo ' | <a href="admin.php">Admin Panel</a>'; ?>
</p>

<form action="save_booking.php" method="POST">
    <label>Your Name</label>
    <input type="text" name="customer_name" required>

    <label>Contact Number</label>
    <input type="text" name="contact" required>

    <label>Select Service</label>
    <select name="service_id" required>
        <option value="">-- Choose --</option>
        <?php
        $res = $conn->query("SELECT * FROM services");
        while ($r = $res->fetch_assoc()) {
            echo "<option value='{$r['service_id']}'>".htmlspecialchars($r['service_name'])." - ₱".htmlspecialchars($r['price'])."</option>";
        }
        ?>
    </select>

    <label>Select Barber</label>
    <select name="barber_id" required>
        <option value="">-- Choose Barber --</option>
        <?php
        $res = $conn->query("SELECT * FROM barbers");
        while ($r = $res->fetch_assoc()) {
            echo "<option value='{$r['barber_id']}'>".htmlspecialchars($r['barber_name'])."</option>";
        }
        ?>
    </select>

    <label>Date</label>
    <input type="date" name="date" required>

    <label>Time</label>
    <input type="time" name="time" required>

    <button type="submit">Submit Booking</button>
</form>
</body>
</html>
