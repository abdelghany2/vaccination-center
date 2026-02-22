<?php
session_start();
require_once "dbh.inc.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$message = "";

// Handle Delete
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_city'])) {
    $id = $_POST['id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM city WHERE id = ?");
        $stmt->execute([$id]);
        $message = "City deleted successfully!";
    } catch (PDOException $e) {
        $message = "Error deleting city (it might be in use): " . $e->getMessage();
    }
}

// Fetch cities or search by ID
$search_id = $_GET['search_id'] ?? null;
if ($search_id) {
    $stmt = $pdo->prepare("SELECT * FROM city WHERE id = ?");
    $stmt->execute([$search_id]);
    $cities = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $cities = $pdo->query("SELECT * FROM city")->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Cities</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn-add { background: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; }
    </style>
</head>
<body>
    <h3>Manage Cities</h3>
    <a href="admin_dashboard.php">Back to Dashboard</a>
    <br><br>

    <?php if ($message): ?>
        <p style="color: green; font-weight: bold;"><?= $message ?></p>
    <?php endif; ?>

    <div style="display: flex; justify-content: space-between; align-items: center;">
        <a href="add_city.php" class="btn-add">+ Add New City</a>

        <!-- Search Form -->
        <form method="GET" style="padding: 10px; background: #e9ecef; border-radius: 5px;">
            <label>Search by ID:</label>
            <input type="number" name="search_id" placeholder="Enter City ID" value="<?= htmlspecialchars($_GET['search_id'] ?? '') ?>">
            <button type="submit">Search</button>
            <?php if(isset($_GET['search_id'])): ?>
                <a href="manage_cities.php" style="margin-left: 10px;">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <?php if (isset($_GET['search_id']) && empty($cities)): ?>
        <p style="color: red; font-weight: bold;">City not found.</p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cities as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= htmlspecialchars($c['name']) ?></td>
                <td>
                    <a href="edit_city.php?id=<?= $c['id'] ?>">Edit</a>
                    |
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                        <input type="hidden" name="id" value="<?= $c['id'] ?>">
                        <button type="submit" name="delete_city" style="color: red; border: none; background: none; cursor: pointer;">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
