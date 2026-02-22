<?php
session_start();
require_once "dbh.inc.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = "";
$error = "";

// Fetch current user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Handle Profile Update
    if (isset($_POST['update_profile'])) {
        $name = trim($_POST['name']);
        $phone = trim($_POST['phone']);
        $national_id = trim($_POST['national_id']);
        
        if (!empty($name) && !empty($phone) && !empty($national_id)) {
            try {
                $update = $pdo->prepare("UPDATE users SET name = ?, phone_no = ?, national_id = ? WHERE id = ?");
                $update->execute([$name, $phone, $national_id, $user_id]);
                
                // Update session name if changed
                $_SESSION['name'] = $name;
                $message = "Profile updated successfully!";
                
                // Refresh user data
                $stmt->execute([$user_id]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
            } catch (PDOException $e) {
                $error = "Error updating profile: " . $e->getMessage();
            }
        } else {
            $error = "All fields are required.";
        }
    }

    // Handle Password Change
    if (isset($_POST['change_password'])) {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        if (!empty($current_password) && !empty($new_password) && !empty($confirm_password)) {
            if (password_verify($current_password, $user['password'])) {
                if ($new_password === $confirm_password) {
                    $new_hashed = password_hash($new_password, PASSWORD_DEFAULT);
                    $update_pass = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $update_pass->execute([$new_hashed, $user_id]);
                    $message = "Password changed successfully!";
                    
                    // Refresh user data (password hash)
                    $stmt->execute([$user_id]);
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);
                } else {
                    $error = "New passwords do not match.";
                }
            } else {
                $error = "Incorrect current password.";
            }
        } else {
            $error = "All password fields are required.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .container { max-width: 600px; margin: auto; }
        .section { background: #f9f9f9; padding: 20px; margin-bottom: 20px; border-radius: 5px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; }
        button { margin-top: 15px; padding: 10px 15px; cursor: pointer; background: #007bff; color: white; border: none; border-radius: 5px; }
        .msg { color: green; font-weight: bold; }
        .err { color: red; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <h2>My Profile</h2>
    <a href="reservation.php">Back to Home</a>
    <br><br>

    <?php if ($message): ?> <p class="msg"><?= $message ?></p> <?php endif; ?>
    <?php if ($error): ?> <p class="err"><?= $error ?></p> <?php endif; ?>

    <!-- Update Info Section -->
    <div class="section">
        <h3>Update Information</h3>
        <form method="POST">
            <label>Full Name:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>

            <label>Email (Cannot be changed):</label>
            <input type="text" value="<?= htmlspecialchars($user['email']) ?>" disabled style="background: #e9e9e9;">

            <label>Phone Number:</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($user['phone_no']) ?>" required>

            <label>National ID:</label>
            <input type="text" name="national_id" value="<?= htmlspecialchars($user['national_id']) ?>" required>

            <button type="submit" name="update_profile">Save Changes</button>
        </form>
    </div>

    <!-- Change Password Section -->
    <div class="section">
        <h3>Change Password</h3>
        <form method="POST">
            <label>Current Password:</label>
            <input type="password" name="current_password" required>

            <label>New Password:</label>
            <input type="password" name="new_password" required>

            <label>Confirm New Password:</label>
            <input type="password" name="confirm_password" required>

            <button type="submit" name="change_password" style="background: #28a745;">Change Password</button>
        </form>
    </div>
</div>

</body>
</html>
