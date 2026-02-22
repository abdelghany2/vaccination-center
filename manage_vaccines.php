<?php
session_start();
require_once "dbh.inc.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$message = "";

// Handle Delete
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_vaccine'])) {
    $id = $_POST['id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM vaccine WHERE id = ?");
        $stmt->execute([$id]);
        $message = "Vaccine deleted successfully!";
    } catch (PDOException $e) {
        $message = "Error deleting vaccine: " . $e->getMessage();
    }
}

// Fetch vaccines or search by ID
$search_id = $_GET['search_id'] ?? null;
if ($search_id) {
    $stmt = $pdo->prepare("SELECT * FROM vaccine WHERE id = ?");
    $stmt->execute([$search_id]);
    $vaccines = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $vaccines = $pdo->query("SELECT * FROM vaccine")->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Vaccines</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn-add { background: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; }
    </style>
</head>
<body>
    <h3>Manage Vaccines</h3>
    <a href="admin_dashboard.php">Back to Dashboard</a>
    <br><br>

    <?php if ($message): ?>
        <p style="color: green; font-weight: bold;"><?= $message ?></p>
    <?php endif; ?>

    <div style="display: flex; justify-content: space-between; align-items: center;">
        <a href="add_vaccine.php" class="btn-add">+ Add New Vaccine</a>

        <!-- Search Form -->
        <form method="GET" style="padding: 10px; background: #e9ecef; border-radius: 5px;">
            <label>Search by ID:</label>
            <input type="number" name="search_id" placeholder="Enter Vaccine ID" value="<?= htmlspecialchars($_GET['search_id'] ?? '') ?>">
            <button type="submit">Search</button>
            <?php if(isset($_GET['search_id'])): ?>
                <a href="manage_vaccines.php" style="margin-left: 10px;">Clear</a>
            <?php endif; ?>
        </form>
    </div>

    <?php if (isset($_GET['search_id']) && empty($vaccines)): ?>
        <p style="color: red; font-weight: bold;">Vaccine not found.</p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Gap Days</th>
                <th>Precautions</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($vaccines as $v): ?>
            <tr>
                <td><?= $v['id'] ?></td>
                <td><?= htmlspecialchars($v['name']) ?></td>
                <td><?= htmlspecialchars($v['time_gap'] ?? '0') ?></td>
                <td><?= htmlspecialchars($v['precautions'] ?? '-') ?></td>
                <td>
                    <a href="edit_vaccine.php?id=<?= $v['id'] ?>">Edit</a>
                    |
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                        <input type="hidden" name="id" value="<?= $v['id'] ?>">
                        <button type="submit" name="delete_vaccine" style="color: red; border: none; background: none; cursor: pointer;">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
