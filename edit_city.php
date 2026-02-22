<?php
session_start();
require_once "dbh.inc.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: add_city.php");
    exit;
}

$message = "";

// Handle Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    if (!empty($name)) {
        try {
            $stmt = $pdo->prepare("UPDATE city SET name = ? WHERE id = ?");
            $stmt->execute([$name, $id]);
            header("Location: add_city.php"); // Redirect back to list
            exit;
        } catch (PDOException $e) {
            $message = "Error updating city: " . $e->getMessage();
        }
    } else {
        $message = "Name cannot be empty.";
    }
}

// Fetch current data
$stmt = $pdo->prepare("SELECT * FROM city WHERE id = ?");
$stmt->execute([$id]);
$city = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$city) {
    die("City not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit City</title>
</head>
<body>
    <h3>Edit City</h3>
    <a href="add_city.php">Back to List</a>
    <br><br>

    <?php if ($message): ?> <p style="color: red;"><?= $message ?></p> <?php endif; ?>

    <form method="POST">
        <label>City Name:</label><br>
        <input type="text" name="name" value="<?= htmlspecialchars($city['name']) ?>" required><br><br>
        <button type="submit">Update City</button>
    </form>
</body>
</html>
