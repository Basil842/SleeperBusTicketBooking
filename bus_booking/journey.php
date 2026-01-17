<?php
$name = $_POST['name'];
$phone = $_POST['phone'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Night Bus Booking - Journey Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Journey Details</h2>
    <form action="seat.php" method="POST">
        <input type="hidden" name="name" value="<?php echo $name; ?>">
        <input type="hidden" name="phone" value="<?php echo $phone; ?>">

        <label>Starting Location:</label>
        <input type="text" name="start_location" placeholder="From where?" required>

        <label>Destination:</label>
        <input type="text" name="destination" placeholder="To where?" required>

        <label>Date of Journey:</label>
        <input type="date" name="journey_date" required>

        <button type="submit">Next</button>
    </form>
</div>
</body>
</html>
