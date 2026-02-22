<?php
session_start();
require_once "dbh.inc.php";

// Redirect to login if user not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Check if required POST data exists
if (!isset($_POST['city_id'], $_POST['center_id'], $_POST['vaccine_id'], $_POST['dose_date'])) {
    die("Incomplete reservation data. Please go back and try again.");
}

// Get values from POST
$user_id = $_SESSION['user_id'];             // Logged-in user
$center_id = $_POST['center_id'];            // Selected vaccination center
$vaccine_id = $_POST['vaccine_id'];          // Selected vaccine
$dose_date = $_POST['dose_date'];            // Selected date

// Insert reservation into database
try {
    $stmt = $pdo->prepare("
        INSERT INTO reservation (user_id, vaccine_center_id, vaccine_id, first_dose_date)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$user_id, $center_id, $vaccine_id, $dose_date]);

    $message = "Reservation successfully made!";
} catch (PDOException $e) {
    die("Error saving reservation: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reservation Confirmation</title>
</head>
<body>

<h2>Reservation Confirmation</h2>
<p style="color:green;"><?= $message ?></p>

<!-- Option to go back to reservation page -->
<form method="POST" action="reservation.php">
    <button type="submit">Make Another Reservation</button>
</form>

</body>
</html>
