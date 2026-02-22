<?php
require_once "dbh.inc.php";

try {
    $pdo->exec("ALTER TABLE vaccine ADD COLUMN precautions TEXT DEFAULT NULL");
    echo "Added 'precautions' column.<br>";
} catch (PDOException $e) {
    echo "Column 'precautions' might already exist or error: " . $e->getMessage() . "<br>";
}

try {
    $pdo->exec("ALTER TABLE vaccine ADD COLUMN time_gap INT DEFAULT 0");
    echo "Added 'time_gap' column.<br>";
} catch (PDOException $e) {
    echo "Column 'time_gap' might already exist or error: " . $e->getMessage() . "<br>";
}
?>
