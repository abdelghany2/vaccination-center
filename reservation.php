<?php
session_start();
require_once "dbh.inc.php"; // Include database connection

// Redirect to login if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$message = ''; // Message to show reservation status

/* -------------------- STEP 1: Fetch all cities -------------------- */
// Get all cities from city table to populate the dropdown
try {
    $cities = $pdo->query("SELECT * FROM city")->fetchAll();
} catch (PDOException $e) {
    $cities = [];
}

/* -------------------- STEP 2: Initialize variables -------------------- */
$centers = [];  // Array to store vaccination centers for the selected city
$city_id = null; // Current selected city id

/* -------------------- STEP 3: Handle Next button after selecting city -------------------- */
if (isset($_POST['select_city'])) {
    $city_id = $_POST['city_id']; // Get selected city id from form

    // Fetch vaccination centers in the selected city
    $stmt = $pdo->prepare("SELECT * FROM vaccination_center WHERE city_id = ?");
    $stmt->execute([$city_id]);
    $centers = $stmt->fetchAll();
}

/* -------------------- STEP 4: Handle Back button -------------------- */
if (isset($_POST['back_to_city'])) {
    $city_id = null; // Reset city selection to show city dropdown again
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Vaccination Reservation</title>
</head>
<body>

    <div style="background: #f0f0f0; padding: 10px; margin-bottom: 20px;">
        <p>Logged in as: <strong><?= htmlspecialchars($_SESSION['name']) ?></strong> (Role: <?= htmlspecialchars($_SESSION['role'] ?? 'unknown') ?>)</p>
        
        <a href="profile.php" style="margin-right: 15px; font-weight: bold; text-decoration: none;">My Profile</a>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="admin_dashboard.php" style="color: red; font-weight: bold; margin-right: 15px;">Go to Admin Dashboard</a>
        <?php endif; ?>
        
        <a href="logout.php" style="float: right;">Logout</a>
        <div style="clear: both;"></div>
    </div>

<h2>Vaccination Reservation</h2>
<p style="color:green;"><?= $message ?></p>

<!-- STEP 1: City Selection Form -->
<?php if (!isset($city_id)): ?>
<form method="POST">
    <!-- City dropdown -->
    <label>Select City:</label>
    <select name="city_id" required>
        <option value="">-- choose city --</option>
        <?php foreach ($cities as $city): ?>
            <option value="<?= $city['id'] ?>"><?= $city['name'] ?></option>
        <?php endforeach; ?>
    </select>
    <br><br>
    <!-- Next button -->
    <button type="submit" name="select_city">Next</button>
</form>
<?php endif; ?>

<!-- STEP 2: Centers Selection Form (only shows if a city is selected) -->
<?php if (!empty($centers)): ?>
<hr>
<h3>Vaccination Centers in <?= $cities[array_search($city_id, array_column($cities, 'id'))]['name'] ?>:</h3>
<form method="POST">
    <!-- Keep the selected city id so we know which city was chosen -->
    <input type="hidden" name="city_id" value="<?= $city_id ?>">

    <!-- Centers dropdown -->
    <label>Select Center:</label>
    <select name="center_id">
        <option value="">-- choose center  --</option>
        <?php foreach ($centers as $center): ?>
            <option value="<?= $center['id'] ?>">
                <?= $center['name'] ?> (<?= $center['type'] ?>) - <?= $center['address'] ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <!-- Buttons -->
    <button type="submit" name="back_to_city">Back</button> <!-- Goes back to city selection -->
    <button type="submit" name="select_center" formaction="select_center.php">Next</button> <!-- Goes to next step -->
</form>
<?php endif; ?>

</body>
</html>
