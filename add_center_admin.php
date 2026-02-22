<?php
session_start();
require_once "dbh.inc.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_admin'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $phone = trim($_POST['phone']);
    $national_id = trim($_POST['national_id']);
    $vaccination_center_id = $_POST['vaccination_center_id'];

    if (!empty($name) && !empty($email) && !empty($password) && !empty($vaccination_center_id)) {
        try {
            // Check email
            $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $check->execute([$email]);
            if ($check->rowCount() > 0) {
                $message = "Error: Email already exists.";
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password, phone_no, national_id, role, is_center_admin, vaccination_center_id) VALUES (?, ?, ?, ?, ?, 'center_admin', 1, ?)");
                $stmt->execute([$name, $email, $hashed, $phone, $national_id, $vaccination_center_id]);
                
                header("Location: manage_center_admins.php");
                exit;
            }
        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
        }
    } else {
        $message = "Please fill all required fields.";
    }
}

// Fetch centers for dropdown
$centers = $pdo->query("SELECT id, name FROM vaccination_center")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Center Admin</title>
    <style>body { font-family: sans-serif; padding: 20px; }</style>
</head>
<body>
    <h3>Add Center Admin</h3>
    <a href="manage_center_admins.php">Back to List</a>
    <br><br>

    <?php if ($message): ?>
        <p style="color: red; font-weight: bold;"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST" style="background: #f9f9f9; padding: 15px; border: 1px solid #ddd; max-width: 500px;">
        <label>Full Name:</label><br>
        <input type="text" name="name" required style="width: 100%; padding: 8px; margin: 5px 0 15px;"><br>

        <label>Email:</label><br>
        <input type="email" name="email" required style="width: 100%; padding: 8px; margin: 5px 0 15px;"><br>

        <label>Phone:</label><br>
        <input type="text" name="phone" required style="width: 100%; padding: 8px; margin: 5px 0 15px;"><br>

        <label>National ID:</label><br>
        <input type="text" name="national_id" required style="width: 100%; padding: 8px; margin: 5px 0 15px;"><br>

        <label>Password:</label><br>
        <input type="password" name="password" required style="width: 100%; padding: 8px; margin: 5px 0 15px;"><br>
        
        <label>Assign to Center:</label><br>
        <select name="vaccination_center_id" required style="width: 100%; padding: 8px; margin: 5px 0 15px;">
            <option value="">-- Choose Center --</option>
            <?php foreach ($centers as $center): ?>
                <option value="<?= $center['id'] ?>"><?= $center['name'] ?></option>
            <?php endforeach; ?>
        </select><br>

        <button type="submit" name="create_admin" style="background: #28a745; color: white; padding: 10px; border: none; cursor: pointer;">Create Admin User</button>
    </form>
</body>
</html>
