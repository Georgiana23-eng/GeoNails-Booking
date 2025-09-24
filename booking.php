<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Book an Appointment</title>
  <link rel="stylesheet" href="style_booking.css">
</head>
<body style="background: url(3.jpg); background-size: 220vh;">
<body>
  <div class="card">
    <h2>Book an Appointment</h2>
    <form action="save_booking.php" method="POST">
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="email" name="email" placeholder="Your Email" required>

      <select name="service" required>
        <option value="">-- Select Service --</option>
        <option value="Gel Nails">Gel Nails</option>
        <option value="Infill">Infill</option>
        <option value="Nail Art">Nail Art</option>
      </select>

      <input type="date" name="date" required>
      <input type="time" name="time" required>

      <button type="submit" name="submit">Book Now</button>
    </form>
  </div>
</body>
</html>

