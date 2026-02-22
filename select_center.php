<?php
session_start();
require_once "dbh.inc.php";

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$city_id = $_POST['city_id'] ?? null;
$center_id = $_POST['center_id'] ?? null;

if (isset($_POST['back_to_center'])) {
    header("Location: reservation.php");
    exit;
}

// Fetch vaccines
$vaccines = $pdo->query("SELECT * FROM vaccine")->fetchAll();

// Handle selected date to generate slots
$selected_date = $_POST['selected_date'] ?? null;
$booked_slots = [];

if ($selected_date && $center_id) {
    // Fetch reservations for that center and date
    $stmt = $pdo->prepare("SELECT first_dose_date, TIME(first_dose_date) as time_reserved FROM reservation WHERE vaccine_center_id = ? AND DATE(first_dose_date) = ?");
    $stmt->execute([$center_id, $selected_date]);
    $booked_slots = $stmt->fetchAll(PDO::FETCH_COLUMN, 1);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Select Vaccine and Time</title>
    <style>
        .slot {
            display: inline-block;
            padding: 10px;
            margin: 5px;
            cursor: pointer;
            border-radius: 5px;
        }
        .available { background-color: lightgreen; }
        .unavailable { background-color: lightcoral; cursor: not-allowed; }
        .selected { background-color: yellow; }
    </style>
</head>
<body>

<h2>Select Vaccine and Time</h2>

<form method="POST">
    <input type="hidden" name="city_id" value="<?= $city_id ?>">
    <input type="hidden" name="center_id" value="<?= $center_id ?>">
    
    <!-- Vaccine selection -->
    <label>Select Vaccine:</label>
    <select name="vaccine_id" required>
        <option value="">-- choose vaccine --</option>
        <?php foreach ($vaccines as $vaccine): ?>
            <option value="<?= $vaccine['id'] ?>"><?= $vaccine['name'] ?></option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <!-- Date selection -->
    <label>Select Date:</label>
    <input type="date" name="selected_date" value="<?= $selected_date ?>" required>
    <button type="submit">Show Slots</button>
</form>

<?php if ($selected_date): ?>
<h3>Available Time Slots for <?= $selected_date ?></h3>
<form method="POST" action="save_reservation.php">
    <input type="hidden" name="city_id" value="<?= $city_id ?>">
    <input type="hidden" name="center_id" value="<?= $center_id ?>">
    <input type="hidden" name="vaccine_id" value="<?= $_POST['vaccine_id'] ?? '' ?>">
    <input type="hidden" name="dose_date" id="dose_date">

    <div>
        <?php
        $start_time = strtotime("09:00");
        $end_time = strtotime("15:00");
        for ($time = $start_time; $time < $end_time; $time += 20 * 60) {
            $slot = date("H:i", $time);
            $full_datetime = $selected_date . " " . $slot;
            $is_booked = in_array($slot, $booked_slots);
            $class = $is_booked ? 'unavailable' : 'available';
            echo "<div class='slot $class' data-time='$full_datetime'>$slot</div>";
        }
        ?>
    </div>

    <br>
    <button type="submit">Reserve Selected Time</button>
</form>

<script>
const slots = document.querySelectorAll('.slot');
const doseInput = document.getElementById('dose_date');
slots.forEach(slot => {
    slot.addEventListener('click', function() {
        if(slot.classList.contains('unavailable')) return; // cannot select
        // remove selected class from all
        slots.forEach(s => s.classList.remove('selected'));
        // mark this as selected
        slot.classList.add('selected');
        // set hidden input
        doseInput.value = slot.dataset.time;
    });
});
</script>
<?php endif; ?>

<br>
<form method="POST" action="reservation.php">
    <button type="submit">Back</button>
</form>

</body>
</html>
