<?php
session_start();
require_once "dbh.inc.php";

// Check if user is center_admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'center_admin') {
    header("Location: login.php");
    exit;
}

// Fetch all reservations (Global Access requested by user)
$search_id = $_GET['search_id'] ?? null;

if ($search_id) {
    $sql = "SELECT r.*, r.user_id, u.name as user_name, v.name as vaccine_name, c.name as center_name 
            FROM reservation r 
            JOIN users u ON r.user_id = u.id 
            JOIN vaccine v ON r.vaccine_id = v.id 
            LEFT JOIN vaccination_center c ON r.vaccine_center_id = c.id
            WHERE r.id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$search_id]);
} else {
    $sql = "SELECT r.*, r.user_id, u.name as user_name, v.name as vaccine_name, c.name as center_name 
            FROM reservation r 
            JOIN users u ON r.user_id = u.id 
            JOIN vaccine v ON r.vaccine_id = v.id 
            LEFT JOIN vaccination_center c ON r.vaccine_center_id = c.id
            ORDER BY r.first_dose_date ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
}
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Center Admin Dashboard</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #f4f4f4; }
        .action-btn { padding: 5px 10px; cursor: pointer; }
    </style>
</head>
<body>

<h3>Dashboard: All Reservations</h3>
<p>Welcome, <?= htmlspecialchars($_SESSION['name']) ?> | <a href="logout.php">Logout</a></p>



<!-- Search Form -->
<form method="GET" style="margin-bottom: 20px; padding: 10px; background: #e9ecef; border-radius: 5px;">
    <label>Search Reservation ID:</label>
    <input type="number" name="search_id" placeholder="Enter Reservation ID" value="<?= htmlspecialchars($_GET['search_id'] ?? '') ?>">
    <button type="submit">Search</button>
    <?php if(isset($_GET['search_id'])): ?>
        <a href="center_admin_dashboard.php" style="margin-left: 10px;">Clear</a>
    <?php endif; ?>
</form>

<?php if (isset($_GET['search_id']) && empty($reservations)): ?>
    <p style="color: red; font-weight: bold;">Reservation not found.</p>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Center</th>
            <th>User</th>
            <th>Vaccine</th>
            <th>First Dose</th>
            <th>Second Dose</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($reservations as $r): ?>
        <tr>
            <td><?= $r['id'] ?></td>
            <td><?= htmlspecialchars($r['center_name']) ?></td>
            <td><?= htmlspecialchars($r['user_name']) ?></td>
            <td><?= htmlspecialchars($r['vaccine_name']) ?></td>
            <td><?= $r['first_dose_date'] ?></td>
            <td><?= $r['second_dose_date'] ?></td>
            <td>
                <form action="update_reservation.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="reservation_id" value="<?= $r['id'] ?>">
                    
                    <select name="new_status" style="padding: 5px; width: 100%;">
                        <option value="pending" <?= $r['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="first_dose_done" <?= $r['status'] == 'first_dose_done' ? 'selected' : '' ?>>1st Dose Done</option>
                        <option value="completed" <?= $r['status'] == 'completed' ? 'selected' : '' ?>>Completed (2nd Dose)</option>
                        <option value="cancelled" <?= $r['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>

                    <div style="margin-top: 5px;">
                        <input type="file" name="certificate" accept=".pdf" style="font-size: 12px;">
                        <button type="submit" name="action" value="update_status" style="background: #007bff; color: white; border: none; padding: 3px 8px; border-radius: 4px; cursor: pointer; margin-left: 5px;">Update</button>
                    </div>
                </form>
            </td>
            <td>
                <a href="view_user_details.php?user_id=<?= $r['user_id'] ?>" style="background: #17a2b8; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 14px; display: inline-block; margin-bottom: 5px;">View User</a>
                
                <?php if ($r['status'] == 'completed' && !empty($r['certification_pdf'])): ?>
                    <br><a href="<?= $r['certification_pdf'] ?>" target="_blank" style="color: green; font-weight: bold;">[View Cert]</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
