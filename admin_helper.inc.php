<?php

require_once "dbh.inc.php";

/**
 * Checks the role of a user given their ID.
 * Returns 'user', 'admin', or 'center_admin'.
 * 
 * @param int $userId
 * @return string
 */
function admin($userId) {
    global $pdo; // Use the global PDO connection from dbh.inc.php

    if (!$userId) return 'user';

    try {
        // Fetch both role and is_admin to support both methods
        $stmt = $pdo->prepare("SELECT role, is_admin, is_center_admin FROM users WHERE id = :id");
        $stmt->bindParam(":id", $userId);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // User requested strict "is_admin = 1" check for Admin
            if ($row['is_admin'] == 1) {
                return 'admin';
            }
            
            // Fallback to role enum if is_admin is not 1 (e.g. for center_admin)
            if ($row['is_center_admin'] == 1) {
                return 'center_admin';
            }
            
            if ($row['role'] === 'center_admin') {
                return 'center_admin';
            }
            
            return 'user';
        }
    } catch (PDOException $e) {
        // Log error if needed, for now just return safe default
    }

    return 'user'; // Default to normal user if something goes wrong
}
