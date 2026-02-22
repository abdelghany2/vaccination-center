<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    require_once "dbh.inc.php";

    // Find user
    $query = "SELECT * FROM users WHERE email = :email";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(":email", $email);
    $stmt->execute();

    if ($stmt->rowCount() == 0) {
        echo "User not found!";
        exit;
    }

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verify password
    if (password_verify($password, $user['password'])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["name"] = $user["name"];

        // Check user role
        require_once "admin_helper.inc.php";
        $role = admin($user["id"]);
        $_SESSION["role"] = $role;

        if ($role === 'admin') {
            header("Location: admin_dashboard.php");
        } elseif ($role === 'center_admin') {
            header("Location: center_admin_dashboard.php");
        } else {
            header("Location: reservation.php");
        }
        exit();
    } else {
        echo "Wrong password!";
    }
}