<?php
session_start();
require_once "dbh.inc.php";

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$message = "";

// Handle Delete User
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_user'])) {
    $user_id = $_POST['user_id'];
    
    // Prevent deleting yourself
    if ($user_id == $_SESSION['user_id']) {
        $message = "Error: You cannot delete your own account.";
    } else {
        try {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $message = "User deleted successfully!";
        } catch (PDOException $e) {
            $message = "Error deleting user (they might have reservations): " . $e->getMessage();
        }
    }
}

// Fetch all users or search by ID
$search_id = $_GET['search_id'] ?? null;
try {
    if ($search_id) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$search_id]);
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    die("Error fetching users: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn-delete { color: red; cursor: pointer; border: none; background: none; font-weight: bold; }
        .back-link { font-weight: bold; text-decoration: none; font-size: 16px; margin-bottom: 20px; display: inline-block; }
    </style>
</head>
<body>

    <h3>Manage Users</h3>
    <a href="admin_dashboard.php" class="back-link">Back to Dashboard</a>

    <?php if ($message): ?>
        <p style="color: green; font-weight: bold;"><?= $message ?></p>
    <?php endif; ?>

    

    <!-- Search Form -->
    <form method="GET" style="margin-bottom: 20px; padding: 10px; background: #e9ecef; border-radius: 5px;">
        <label>Search by ID:</label>
        <input type="number" name="search_id" placeholder="Enter User ID" value="<?= htmlspecialchars($_GET['search_id'] ?? '') ?>">
        <button type="submit">Search</button>
        <?php if(isset($_GET['search_id'])): ?>
            <a href="manage_users.php" style="margin-left: 10px;">Clear</a>
        <?php endif; ?>
    </form>

    <?php if (isset($_GET['search_id']) && empty($users)): ?>
        <p style="color: red; font-weight: bold;">User not found.</p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Phone</th>
                <th>National ID</th>
                <th>Assigned Center</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?= $user['id'] ?></td>
                <td><?= htmlspecialchars($user['name']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= htmlspecialchars($user['role'] ?? 'user') ?></td>
                <td><?= htmlspecialchars($user['phone_no']) ?></td>
                <td><?= htmlspecialchars($user['national_id']) ?></td>
                <td><?= $user['vaccination_center_id'] ? $user['vaccination_center_id'] : '-' ?></td>
                <td>
                    <?php if ($user['role'] !== 'admin' && $user['id'] != $_SESSION['user_id']): ?>
                    <form method="POST" onsubmit="return confirm('Are you sure you want to delete this user? This cannot be undone.');">
                        <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                        <button type="submit" name="delete_user" class="btn-delete">Delete</button>
                    </form>
                    <?php else: ?>
                        <span style="color: grey;">(Protected)</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>
