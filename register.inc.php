<?php
require_once "dbh.inc.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name  = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $city_id = $_POST["city_id"];
    $national_id = $_POST["national_id"];

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password, city_id, national_id)
            VALUES (:name, :email, :password, :city_id, :national_id)";

    $stmt = $pdo->prepare($sql);

    $stmt->bindParam(":name", $name);
    $stmt->bindParam(":email", $email);
    $stmt->bindParam(":password", $hashedPassword);
    $stmt->bindParam(":city_id", $city_id);
    $stmt->bindParam(":national_id", $national_id);

    if ($stmt->execute()) {
        header("Location: login.php?success=1");
        exit;
    } else {
        echo "Registration failed.";
    }
}
?>

<form method="POST">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    City ID: <input type="number" name="city_id" required><br><br>
    National ID: <input type="text" name="national_id" required><br><br>
    <button type="submit">Register</button>
</form>

