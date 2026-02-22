<?php
session_start();
require_once "dbh.inc.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: add_center.php");
    exit;
}

$message = "";

// Handle Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    $type = $_POST['type'];
    $city_id = $_POST['city_id'];

    if (!empty($name) && !empty($address) && !empty($city_id)) {
        try {
            $stmt = $pdo->prepare("UPDATE vaccination_center SET name = ?, address = ?, type = ?, city_id = ? WHERE id = ?");
            $stmt->execute([$name, $address, $type, $city_id, $id]);
            header("Location: add_center.php");
            exit;
        } catch (PDOException $e) {
            $message = "Error updating center: " . $e->getMessage();
        }
    } else {
        $message = "All fields are required.";
    }
}

// Fetch current center
$stmt = $pdo->prepare("SELECT * FROM vaccination_center WHERE id = ?");
$stmt->execute([$id]);
$center = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$center) {
    die("Center not found.");
}

// Fetch cities for dropdown
$cities = $pdo->query("SELECT * FROM city")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Vaccination Center</title>
</head>
<body>
    <h3>Edit Vaccination Center</h3>
    <a href="add_center.php">Back to List</a>
    <br><br>

    <?php if ($message): ?> <p style="color: red;"><?= $message ?></p> <?php endif; ?>

    <form method="POST">
        <label>Center Name:</label><br>
        <input type="text" name="name" value="<?= htmlspecialchars($center['name']) ?>" required><br><br>

        <label>Address:</label><br>
        <input type="text" name="address" value="<?= htmlspecialchars($center['address']) ?>" required><br><br>

        <label>Type:</label><br>
        <input type="radio" name="type" value="Hospital" <?= $center['type'] == 'Hospital' ? 'checked' : '' ?>> Hospital
        <input type="radio" name="type" value="Health Center" <?= $center['type'] == 'Health Center' ? 'checked' : '' ?>> Health Center
        <br><br>

        <label>City:</label><br>
        <select name="city_id" required>
            <option value="">-- Choose City --</option>
            <?php foreach ($cities as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $c['id'] == $center['city_id'] ? 'selected' : '' ?>><?= $c['name'] ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <button type="submit">Update Center</button>
    </form>
</body>
</html>
