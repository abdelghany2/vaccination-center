<?php
session_start();
require_once "dbh.inc.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$message = "";

// Handle Delete
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_center'])) {
    $id = $_POST['id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM vaccination_center WHERE id = ?");
        $stmt->execute([$id]);
        $message = "Center deleted successfully!";
    } catch (PDOException $e) {
        $message = "Error deleting center: " . $e->getMessage();
    }
}

// Fetch centers list with city names or search by ID
$search_id = $_GET['search_id'] ?? null;
if ($search_id) {
    $sql = "SELECT vc.*, c.name as city_name 
            FROM vaccination_center vc 
            JOIN city c ON vc.city_id = c.id
            WHERE vc.id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$search_id]);
    $centers_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $sql = "SELECT vc.*, c.name as city_name 
            FROM vaccination_center vc 
            JOIN city c ON vc.city_id = c.id
            ORDER BY vc.id DESC";
    $centers_list = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Vaccination Centers</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn-add { background: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; }
    </style>
</head>
<body>
    <h3>Manage Vaccination Centers</h3>
    <a href="admin_dashboard.php">Back to Dashboard</a>
    <br><br>

    <?php if ($message): ?>
        <p style="color: green; font-weight: bold;"><?= $message ?></p>
    <?php endif; ?>

    <div style="display: flex; justify-content: space-between; align-items: center;">
        <a href="add_center.php" class="btn-add">+ Add New Center</a>

        <!-- Search Form -->
        <form method="GET" style="padding: 10px; background: #e9ecef; border-radius: 5px;">
            <label>Search by ID:</label>
            <input type="number" name="search_id" placeholder="Enter Center ID" value="<?= htmlspecialchars($_GET['search_id'] ?? '') ?>">
            <button type="submit">Search</button>
            <?php if(isset($_GET['search_id'])): ?>
                <a href="manage_centers.php" style="margin-left: 10px;">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <?php if (isset($_GET['search_id']) && empty($centers_list)): ?>
        <p style="color: red; font-weight: bold;">Center not found.</p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>City</th>
                <th>Address</th>
                <th>Type</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($centers_list as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= htmlspecialchars($c['name']) ?></td>
                <td><?= htmlspecialchars($c['city_name']) ?></td>
                <td><?= htmlspecialchars($c['address']) ?></td>
                <td><?= htmlspecialchars($c['type']) ?></td>
                <td>
                    <a href="edit_center.php?id=<?= $c['id'] ?>">Edit</a>
                    |
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                        <input type="hidden" name="id" value="<?= $c['id'] ?>">
                        <button type="submit" name="delete_center" style="color: red; border: none; background: none; cursor: pointer;">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
