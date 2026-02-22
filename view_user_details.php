<?php
session_start();
require_once "dbh.inc.php";

// Check permissions
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'center_admin')) {
    header("Location: login.php");
    exit;
}

$user_id = $_GET['user_id'] ?? null;

if (!$user_id) {
    die("User ID is required.");
}

// Fetch User Details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found.");
}

// Fetch User Reservations
$stmt = $pdo->prepare("
    SELECT r.*, v.name as vaccine_name, c.name as center_name 
    FROM reservation r 
    JOIN vaccine v ON r.vaccine_id = v.id 
    LEFT JOIN vaccination_center c ON r.vaccine_center_id = c.id
    WHERE r.user_id = ?
    ORDER BY r.first_dose_date DESC
");
$stmt->execute([$user_id]);
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Details</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .section { background: #f9f9f9; padding: 15px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <h3>User Details</h3>
    <button onclick="history.back()">Go Back</button>
    <br><br>

    <div class="section">
        <h4>Profile Information</h4>
        <p><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($user['phone_no']) ?></p>
        <p><strong>National ID:</strong> <?= htmlspecialchars($user['national_id']) ?></p>
        <p><strong>Role:</strong> <?= htmlspecialchars($user['role'] ?? 'user') ?></p>
    </div>

    <div class="section">
        <h4>Reservation History</h4>
        <?php if (count($reservations) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Center</th>
                        <th>Vaccine</th>
                        <th>First Dose</th>
                        <th>Second Dose</th>
                        <th>Status</th>
                        <th>Certificate</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $r): ?>
                    <tr>
                        <td><?= $r['id'] ?></td>
                        <td><?= htmlspecialchars($r['center_name']) ?></td>
                        <td><?= htmlspecialchars($r['vaccine_name']) ?></td>
                        <td><?= $r['first_dose_date'] ?></td>
                        <td><?= $r['second_dose_date'] ?></td>
                        <td><?= $r['status'] ?></td>
                        <td>
                            <?php if (!empty($r['certification_pdf'])): ?>
                                <a href="<?= $r['certification_pdf'] ?>" target="_blank">View PDF</a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No reservations found for this user.</p>
        <?php endif; ?>
    </div>

</body>
</html>
