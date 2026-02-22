<?php
session_start();
header('Content-Type: application/json');
require_once "dbh.inc.php";

// Check authentication
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'center_admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    $reservation_id = $_POST['reservation_id'] ?? 0;
    $new_status = $_POST['status'] ?? 'completed';

    if (!$reservation_id) {
        throw new Exception('Reservation ID is required');
    }

    // Verify reservation exists
    $stmt = $pdo->prepare("SELECT * FROM reservation WHERE id = ?");
    $stmt->execute([$reservation_id]);
    $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$reservation) {
        throw new Exception('Reservation not found');
    }

    $certification_pdf = $reservation['certification_pdf']; // Keep existing if not uploading new one

    // Handle file upload if present
    if (isset($_FILES['certificate']) && $_FILES['certificate']['error'] === 0) {
        $target_dir = "uploads/certificates/";

        // Create directory if it doesn't exist
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_extension = strtolower(pathinfo($_FILES["certificate"]["name"], PATHINFO_EXTENSION));

        // Validate file type
        $allowed_extensions = ['pdf', 'jpg', 'jpeg', 'png'];
        if (!in_array($file_extension, $allowed_extensions)) {
            throw new Exception('Only PDF, JPG, and PNG files are allowed');
        }

        // Validate file size (max 5MB)
        if ($_FILES["certificate"]["size"] > 5 * 1024 * 1024) {
            throw new Exception('File size must be less than 5MB');
        }

        // Generate unique filename
        $file_name = 'cert_' . $reservation_id . '_' . time() . '.' . $file_extension;
        $target_file = $target_dir . $file_name;

        // Move uploaded file
        if (move_uploaded_file($_FILES["certificate"]["tmp_name"], $target_file)) {
            // Delete old certificate if exists
            if ($reservation['certification_pdf'] && file_exists($reservation['certification_pdf'])) {
                unlink($reservation['certification_pdf']);
            }

            $certification_pdf = $target_file;
        } else {
            throw new Exception('Error uploading file');
        }
    }

    // Update reservation
    if ($new_status === 'completed' && !$certification_pdf) {
        throw new Exception('Certificate is required when marking as completed');
    }

    $stmt = $pdo->prepare("UPDATE reservation SET status = ?, certification_pdf = ? WHERE id = ?");
    $stmt->execute([$new_status, $certification_pdf, $reservation_id]);

    echo json_encode([
        'success' => true,
        'message' => 'Reservation updated successfully',
        'certificate_url' => $certification_pdf
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}