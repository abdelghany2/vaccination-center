<?php
session_start();
require_once "dbh.inc.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: add_center_admin.php");
    exit;
}

$message = "";

// Handle Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']); // Allow email update? Usually risky, but OK for admin.
    $phone = trim($_POST['phone']);
    $national_id = trim($_POST['national_id']);
    $vaccination_center_id = $_POST['vaccination_center_id'];
    $new_password = $_POST['new_password'];

    if (!empty($name) && !empty($email) && !empty($vaccination_center_id)) {
        try {
            // Update basic info
            $sql = "UPDATE users SET name = ?, email = ?, phone_no = ?, national_id = ?, vaccination_center_id = ? WHERE id = ?";
            $params = [$name, $email, $phone, $national_id, $vaccination_center_id, $id];
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);

            // Update password if provided
            if (!empty($new_password)) {
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->execute([$hashed, $id]);
            }

            header("Location: add_center_admin.php");
            exit;
        } catch (PDOException $e) {
            $message = "Error updating admin: " . $e->getMessage();
        }
    } else {
        $message = "Required fields cannot be empty.";
    }
}

// Fetch current admin
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$admin) {
    die("User not found.");
}

// Fetch centers for dropdown
$centers = $pdo->query("SELECT id, name FROM vaccination_center")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Center Admin</title>
</head>
<body>
    <h3>Edit Center Admin</h3>
    <a href="add_center_admin.php">Back to List</a>
    <br><br>

    <?php if ($message): ?> <p style="color: red;"><?= $message ?></p> <?php endif; ?>

    <form method="POST">
        <label>Full Name:</label><br>
        <input type="text" name="name" value="<?= htmlspecialchars($admin['name']) ?>" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?= htmlspecialchars($admin['email']) ?>" required><br><br>

        <label>Phone:</label><br>
        <input type="text" name="phone" value="<?= htmlspecialchars($admin['phone_no']) ?>"><br><br>

        <label>National ID:</label><br>
        <input type="text" name="national_id" value="<?= htmlspecialchars($admin['national_id']) ?>"><br><br>
        
        <label>Assign to Center:</label><br>
        <select name="vaccination_center_id" required>
            <option value="">-- Choose Center --</option>
            <?php foreach ($centers as $center): ?>
                <option value="<?= $center['id'] ?>" <?= $center['id'] == $admin['vaccination_center_id'] ? 'selected' : '' ?>><?= $center['name'] ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <hr>
        <label>Reset Password (leave blank to keep current):</label><br>
        <input type="password" name="new_password" placeholder="New Password"><br><br>

        <button type="submit">Update Admin</button>
    </form>
</body>
</html>
