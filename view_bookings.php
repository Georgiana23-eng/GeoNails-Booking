<?php
include 'db_connect.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get all appointments
$sql = "SELECT * FROM appointments ORDER BY date, time";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>All Bookings</title>
  <link rel="stylesheet" href="style_view.css">
</head>
<body style="background: url(5.jpg); background-size: 100vh;">
<body>
  <div class="confirm-box">
    <h2> All Appointments</h2>

    <?php if ($result->num_rows > 0): ?>
      <table class="booking-table">
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Service</th>
          <th>Date</th>
          <th>Time</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id']; ?></td>
            <td><?= $row['name']; ?></td>
            <td><?= $row['email']; ?></td>
            <td><?= $row['service']; ?></td>
            <td><?= $row['date']; ?></td>
            <td><?= $row['time']; ?></td>
          </tr>
        <?php endwhile; ?>
      </table>
    <?php else: ?>
      <p>No bookings found.</p>
    <?php endif; ?>

    <a href="booking.php">➕ Add New Booking</a>
  </div>
</body>
</html>