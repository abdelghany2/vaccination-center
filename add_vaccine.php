<?php
session_start();
require_once "dbh.inc.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_vaccine'])) {
    $name = trim($_POST['name']);
    $time_gap = (int)$_POST['time_gap'];
    $precautions = trim($_POST['precautions']);

    if (!empty($name)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO vaccine (name, time_gap, precautions) VALUES (:name, :time_gap, :precautions)");
            $stmt->execute([
                ':name' => $name,
                ':time_gap' => $time_gap,
                ':precautions' => $precautions
            ]);
            header("Location: manage_vaccines.php");
            exit;
        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
        }
    } else {
        $message = "Please enter a name.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Vaccine</title>
    <style>body { font-family: sans-serif; padding: 20px; }</style>
</head>
<body>
    <h3>Add New Vaccine</h3>
    <a href="manage_vaccines.php">Back to List</a>
    <br><br>

    <?php if ($message): ?>
        <p style="color: red; font-weight: bold;"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST" style="background: #f9f9f9; padding: 15px; border: 1px solid #ddd; max-width: 500px;">
        <label>Vaccine Name:</label><br>
        <input type="text" name="name" required style="width: 100%; padding: 8px; margin: 5px 0 15px;"><br>

        <label>Gap Days (Days between doses):</label><br>
        <input type="number" name="time_gap" value="21" min="0" required style="width: 100%; padding: 8px; margin: 5px 0 15px;"><br>

        <label>Precautions:</label><br>
        <textarea name="precautions" rows="4" style="width: 100%; padding: 8px; margin: 5px 0 15px;"></textarea><br>

        <button type="submit" name="add_vaccine" style="background: #28a745; color: white; padding: 10px; border: none; cursor: pointer;">Add Vaccine</button>
    </form>
</body>
</html>
