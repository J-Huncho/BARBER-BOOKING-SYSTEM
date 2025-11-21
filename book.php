<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Book Appointment</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Book Your Appointment</h2>

<form action="save_booking.php" method="POST">

    <label>Your Name</label>
    <input type="text" name="customer_name" required>

    <label>Contact Number</label>
    <input type="text" name="contact" required>

    <label>Select Service</label>
    <select name="service_id" required>
        <option value="">-- Choose --</option>
        <?php
        $result = $conn->query("SELECT * FROM services");
        while ($row = $result->fetch_assoc()) {
            echo "<option value='{$row['id']}'>{$row['service_name']} - ₱{$row['price']}</option>";
        }
        ?>
    </select>

    <label>Date</label>
    <input type="date" name="date" required>

    <label>Time</label>
    <input type="time" name="time" required>

    <button type="submit" class="btn">Submit Booking</button>

</form>

</body>
</html>
