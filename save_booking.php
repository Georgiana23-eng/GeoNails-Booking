<?php
include 'db_connect.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['submit'])) {
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $service = $_POST['service'];
    $date    = $_POST['date'];
    $time    = $_POST['time'];

    $sql = "INSERT INTO appointments (name, email, service, date, time) 
            VALUES ('$name', '$email', '$service', '$date', '$time')";

    if ($conn->query($sql) === TRUE) {
        echo "
        <!DOCTYPE html>
        <html>
        <head>
          <meta charset='UTF-8'>
          <title>Booking Confirmed</title>
          <link rel='stylesheet' href='style_save.css'>
        </head>
        <body>
          <div class='confirm-box'>
            <h2>✅ Booking Confirmed!</h2>
            <p>Thank you, <b>$name</b>.</p>
            <p>Your appointment for <b>$service</b></p>
            <p>Date: <b>$date</b> at <b>$time</b></p>
            <p>You’ll get a confirmation message shortly.</p>
            <a href='booking.php'>Book Another Appointment</a>
          </div>
        </body>
        </html>
        ";
    } else {
        echo "❌ Error: " . $conn->error;
    }
} else {
    echo "⚠ Form not submitted. Please use the booking form.";
}
?>