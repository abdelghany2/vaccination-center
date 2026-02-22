<?php
session_start();
require_once "dbh.inc.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_city'])) {
    $name = trim($_POST['name']);
    if (!empty($name)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO city (name) VALUES (:name)");
            $stmt->execute([':name' => $name]);
            // Redirect to manage page on success
            header("Location: manage_cities.php");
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
    <title>Add City</title>
    <style>body { font-family: sans-serif; padding: 20px; }</style>
</head>
<body>
    <h3>Add New City</h3>
    <a href="manage_cities.php">Back to List</a>
    <br><br>

    <?php if ($message): ?>
        <p style="color: red; font-weight: bold;"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST" style="background: #f9f9f9; padding: 15px; border: 1px solid #ddd; max-width: 400px;">
        <label>City Name:</label><br>
        <input type="text" name="name" required style="width: 100%; padding: 8px; margin: 10px 0;"><br>
        <button type="submit" name="add_city" style="background: #28a745; color: white; padding: 10px; border: none; cursor: pointer;">Add City</button>
    </form>
</body>
</html>
