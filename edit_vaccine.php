<?php
session_start();
require_once "dbh.inc.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: manage_vaccines.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $time_gap = (int)$_POST['time_gap'];
    $precautions = trim($_POST['precautions']);

    if (!empty($name)) {
        try {
            $stmt = $pdo->prepare("UPDATE vaccine SET name = ?, time_gap = ?, precautions = ? WHERE id = ?");
            $stmt->execute([$name, $time_gap, $precautions, $id]);
            header("Location: manage_vaccines.php");
            exit;
        } catch (PDOException $e) {
            $message = "Error updating vaccine: " . $e->getMessage();
        }
    } else {
        $message = "Name cannot be empty.";
    }
}

// Fetch current data
$stmt = $pdo->prepare("SELECT * FROM vaccine WHERE id = ?");
$stmt->execute([$id]);
$vaccine = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$vaccine) {
    die("Vaccine not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Vaccine</title>
    <style>body { font-family: sans-serif; padding: 20px; }</style>
</head>
<body>
    <h3>Edit Vaccine</h3>
    <a href="manage_vaccines.php">Back to List</a>
    <br><br>

    <?php if ($message): ?> <p style="color: red;"><?= $message ?></p> <?php endif; ?>

    <form method="POST" style="background: #f9f9f9; padding: 15px; border: 1px solid #ddd; max-width: 500px;">
        <label>Vaccine Name:</label><br>
        <input type="text" name="name" value="<?= htmlspecialchars($vaccine['name']) ?>" required style="width: 100%; padding: 8px; margin: 5px 0 15px;"><br>

        <label>Gap Days (Days between doses):</label><br>
        <input type="number" name="time_gap" value="<?= htmlspecialchars($vaccine['time_gap'] ?? 0) ?>" min="0" required style="width: 100%; padding: 8px; margin: 5px 0 15px;"><br>

        <label>Precautions:</label><br>
        <textarea name="precautions" rows="4" style="width: 100%; padding: 8px; margin: 5px 0 15px;"><?= htmlspecialchars($vaccine['precautions'] ?? '') ?></textarea><br>

        <button type="submit" style="background: #007bff; color: white; padding: 10px; border: none; cursor: pointer;">Update Vaccine</button>
    </form>
</body>
</html>
