<?php
include 'db.php';

$name = $_POST['name'];
$phone = $_POST['phone'];
$start = $_POST['start_location'];
$dest = $_POST['destination'];
$date = $_POST['journey_date'];
$bus_type = $_POST['bus_type'];
$seat = $_POST['seat_number'];

// Save data into database
$conn->query("INSERT INTO users (name, phone) VALUES ('$name','$phone')");
$user_id = $conn->insert_id;

$conn->query("INSERT INTO bookings (user_id, start_location, destination, journey_date, bus_type, seat_number)
VALUES ('$user_id', '$start', '$dest', '$date', '$bus_type', '$seat')");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Booking Confirmed</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="text-align:center;">
    <h2>🎫 Ticket Confirmed</h2>
    <h3>Passenger: <?php echo $name; ?></h3>
    <p><b>Phone:</b> <?php echo $phone; ?></p>
    <p><b>Route:</b> <?php echo $start; ?> → <?php echo $dest; ?></p>
    <p><b>Date:</b> <?php echo $date; ?></p>
    <p><b>Bus Type:</b> <?php echo $bus_type; ?></p>
    <p><b>Seat No:</b> <?php echo $seat; ?></p>
    <hr>
    <p style="color:gray;">Thank you for booking with Night Service Sleeper Bus!</p>
</div>
</body>
</html>
