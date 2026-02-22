<?php
session_start();
require_once "dbh.inc.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_admin'])) {
    $id = $_POST['id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        $message = "Admin user deleted successfully!";
    } catch (PDOException $e) {
        $message = "Error deleting user: " . $e->getMessage();
    }
}

// Fetch Center Admins list or search
$search_id = $_GET['search_id'] ?? null;
if ($search_id) {
    $sql = "SELECT u.id, u.name, u.email, c.name as center_name 
            FROM users u 
            LEFT JOIN vaccination_center c ON u.vaccination_center_id = c.id
            WHERE u.id = ? AND (u.role = 'center_admin' OR u.is_center_admin = 1)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$search_id]);
    $admins_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $sql = "SELECT u.id, u.name, u.email, c.name as center_name 
            FROM users u 
            LEFT JOIN vaccination_center c ON u.vaccination_center_id = c.id
            WHERE u.role = 'center_admin' OR u.is_center_admin = 1
            ORDER BY u.id DESC";
    $admins_list = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Center Admins</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn-add { background: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; }
    </style>
</head>
<body>
    <h3>Manage Center Admins</h3>
    <a href="admin_dashboard.php">Back to Dashboard</a>
    <br><br>

    <?php if ($message): ?>
        <p style="color: green; font-weight: bold;"><?= $message ?></p>
    <?php endif; ?>

    <div style="display: flex; justify-content: space-between; align-items: center;">
        <a href="add_center_admin.php" class="btn-add">+ Add Center Admin</a>

        <!-- Search Form -->
        <form method="GET" style="padding: 10px; background: #e9ecef; border-radius: 5px;">
            <label>Search by ID:</label>
            <input type="number" name="search_id" placeholder="Enter Admin ID" value="<?= htmlspecialchars($_GET['search_id'] ?? '') ?>">
            <button type="submit">Search</button>
            <?php if(isset($_GET['search_id'])): ?>
                <a href="manage_center_admins.php" style="margin-left: 10px;">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <?php if (isset($_GET['search_id']) && empty($admins_list)): ?>
        <p style="color: red; font-weight: bold;">Center Admin not found.</p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Assigned Center</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($admins_list as $a): ?>
            <tr>
                <td><?= $a['id'] ?></td>
                <td><?= htmlspecialchars($a['name']) ?></td>
                <td><?= htmlspecialchars($a['email']) ?></td>
                <td><?= htmlspecialchars($a['center_name'] ?? 'Not Assigned') ?></td>
                <td>
                    <a href="edit_center_admin.php?id=<?= $a['id'] ?>">Edit</a>
                    |
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                        <input type="hidden" name="id" value="<?= $a['id'] ?>">
                        <button type="submit" name="delete_admin" style="color: red; border: none; background: none; cursor: pointer;">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
