<?php
session_start();
require_once "dbh.inc.php";

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .menu { display: flex; flex-wrap: wrap; gap: 20px; }
        .card { 
            border: 1px solid #ccc; 
            padding: 20px; 
            width: 200px; 
            text-align: center; 
            border-radius: 8px;
            background: #f9f9f9;
            box-shadow: 2px 2px 5px rgba(0,0,0,0.1);
        }
        .card a { text-decoration: none; color: #333; font-weight: bold; font-size: 18px; display: block; }
        .card:hover { background: #e0e0e0; }
    </style>
</head>
<body>

    <h2>Welcome, Admin!</h2>
    <p>Manage your vaccination system here.</p>

    <div class="menu">
        <div class="card">
            <a href="manage_cities.php">Manage Cities</a>
        </div>
        <div class="card">
            <a href="manage_users.php">Manage Users</a>
        </div>
        <div class="card">
            <a href="manage_vaccines.php">Manage Vaccines</a>
        </div>
        <div class="card">
            <a href="manage_centers.php">Manage Vaccination Centers</a>
        </div>
        <div class="card">
            <a href="manage_center_admins.php">Manage Center Admins</a>
        </div>
        <div class="card" style="background: #ffebee;">
            <a href="logout.php" style="color: red;">Logout</a>
        </div>
    </div>

</body>
</html>
