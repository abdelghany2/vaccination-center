<?php
session_start();
require_once "dbh.inc.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$message = "";

// Handle Form Submissions
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_center'])) {
    $name = trim($_POST['name']);
    $address = trim($_POST['address']);
    $type = $_POST['type'];
    $city_id = $_POST['city_id'];

    if (!empty($name) && !empty($address) && !empty($city_id)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO vaccination_center (name, address, type, city_id) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $address, $type, $city_id]);
            header("Location: manage_centers.php");
            exit;
        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
        }
    } else {
        $message = "Please fill all fields.";
    }
}

// Fetch cities for dropdown
$cities = $pdo->query("SELECT * FROM city")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Vaccination Center</title>
    <style>body { font-family: sans-serif; padding: 20px; }</style>
</head>
<body>
    <h3>Add New Vaccination Center</h3>
    <a href="manage_centers.php">Back to List</a>
    <br><br>

    <?php if ($message): ?>
        <p style="color: red; font-weight: bold;"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST" style="background: #f9f9f9; padding: 15px; border: 1px solid #ddd; max-width: 500px;">
        <label>Center Name:</label><br>
        <input type="text" name="name" required style="width: 100%; padding: 8px; margin: 5px 0 15px;"><br>

        <label>Address:</label><br>
        <input type="text" name="address" required style="width: 100%; padding: 8px; margin: 5px 0 15px;"><br>

        <label>Type:</label><br>
        <input type="radio" name="type" value="Hospital" checked> Hospital
        <input type="radio" name="type" value="Health Center" style="margin-left: 15px;"> Health Center
        <br><br>

        <label>City:</label><br>
        <select name="city_id" required style="width: 100%; padding: 8px; margin: 5px 0 15px;">
            <option value="">-- Choose City --</option>
            <?php foreach ($cities as $c): ?>
                <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
            <?php endforeach; ?>
        </select><br>

        <button type="submit" name="add_center" style="background: #28a745; color: white; padding: 10px; border: none; cursor: pointer;">Add Center</button>
    </form>
</body>
</html>
