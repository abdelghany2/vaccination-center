<?php
session_start();
require_once "dbh.inc.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'center_admin') {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $reservation_id = $_POST['reservation_id'];
    $action = $_POST['action'];

    if ($action == 'update_status') {
        $new_status = $_POST['new_status'];
        
        if ($new_status == 'completed') {
            // Handle File Upload required for completion
            if (isset($_FILES['certificate']) && $_FILES['certificate']['error'] == 0) {
                $target_dir = "uploads/";
                if (!file_exists($target_dir)) {
                    mkdir($target_dir, 0777, true);
                }
                
                $file_name = time() . "_" . basename($_FILES["certificate"]["name"]);
                $target_file = $target_dir . $file_name;
                $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

                if ($file_type != "pdf") {
                    echo "Only PDF files are allowed.";
                    exit;
                }

                if (move_uploaded_file($_FILES["certificate"]["tmp_name"], $target_file)) {
                    $stmt = $pdo->prepare("UPDATE reservation SET status = ?, certification_pdf = ? WHERE id = ?");
                    $stmt->execute(['completed', $target_file, $reservation_id]);
                } else {
                    echo "Error uploading file.";
                    exit;
                }
            } else {
                // Check if already has a certificate (if updating from completed back to completed?)
                // For safety, warn if missing, unless we query first. 
                // Let's assume user must re-upload if setting to completed again or for first time.
                // Or better: If they don't upload, maybe we shouldn't update?
                // But the user might just be correcting something else.
                // Let's require it if it's not strictly an update. 
                // For simplicity: Require upload if setting to completed.
                echo "<script>alert('Please upload a generic certificate when setting status to Completed.'); window.history.back();</script>";
                exit;
            }
        } else {
            // Just update status
            $stmt = $pdo->prepare("UPDATE reservation SET status = ? WHERE id = ?");
            $stmt->execute([$new_status, $reservation_id]);
        }
    }

    header("Location: center_admin_dashboard.php");
    exit;
}
