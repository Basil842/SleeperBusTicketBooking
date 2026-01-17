<?php
$name = $_POST['name'];
$phone = $_POST['phone'];
$start = $_POST['start_location'];
$dest = $_POST['destination'];
$date = $_POST['journey_date'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Select Seat - Night Bus Booking</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function selectSeat(seat){
            // remove previous selection
            document.querySelectorAll('.seat').forEach(s => s.classList.remove('selected'));
            seat.classList.add('selected');
            document.getElementById('seat_number').value = seat.innerText;
        }
    </script>
</head>
<body>
<div class="container">
    <h2>Select Bus Type & Seat</h2>
    <form action="ticket.php" method="POST">
        <input type="hidden" name="name" value="<?php echo $name; ?>">
        <input type="hidden" name="phone" value="<?php echo $phone; ?>">
        <input type="hidden" name="start_location" value="<?php echo $start; ?>">
        <input type="hidden" name="destination" value="<?php echo $dest; ?>">
        <input type="hidden" name="journey_date" value="<?php echo $date; ?>">
        <input type="hidden" name="seat_number" id="seat_number">

        <label>Bus Type:</label>
        <select name="bus_type" required>
            <option value="">-- Select Type --</option>
            <option value="Sleeper">Sleeper</option>
            <option value="AC Sleeper">AC Sleeper</option>
        </select>

        <label>Select Your Seat:</label>
        <div style="text-align:center;">
            <?php
            // 12 seats layout (4 x 3)
            for ($i=1; $i<=12; $i++) {
                echo "<div class='seat' onclick='selectSeat(this)'>$i</div>";
                if ($i % 4 == 0) echo "<br>";
            }
            ?>
        </div>

        <br>
        <button type="submit">Book Ticket</button>
    </form>
</div>
</body>
</html>
