<?php
session_start();
header('Content-Type: application/json');
require_once "dbh.inc.php";

// Get the request method and action
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// CORS headers for development (remove in production)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

try {
    switch ($action) {

        // ==================== AUTHENTICATION ====================

        case 'login':
            if ($method !== 'POST') {
                throw new Exception('Method not allowed');
            }

            $data = json_decode(file_get_contents('php://input'), true);
            $email = trim($data['email'] ?? '');
            $password = $data['password'] ?? '';

            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user || !password_verify($password, $user['password'])) {
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Invalid email or password']);
                exit;
            }

            // Determine role
            require_once "admin_helper.inc.php";
            $role = admin($user['id']);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $role;

            echo json_encode([
                'success' => true,
                'user' => [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => $role,
                    'vaccination_center_id' => $user['vaccination_center_id']
                ]
            ]);
            break;

        case 'register':
            if ($method !== 'POST') {
                throw new Exception('Method not allowed');
            }

            $data = json_decode(file_get_contents('php://input'), true);
            $name = trim($data['name'] ?? '');
            $email = trim($data['email'] ?? '');
            $password = $data['password'] ?? '';
            $phone = trim($data['phone'] ?? '');
            $national_id = trim($data['national_id'] ?? '');
            $age = (int) ($data['age'] ?? 0);

            // Check if email exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->rowCount() > 0) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'Email already exists']);
                exit;
            }

            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, phone_no, national_id, age, role) VALUES (?, ?, ?, ?, ?, ?, 'user')");
            $stmt->execute([$name, $email, $hashed, $phone, $national_id, $age]);

            echo json_encode(['success' => true, 'message' => 'Registration successful']);
            break;

        case 'logout':
            session_unset();
            session_destroy();
            echo json_encode(['success' => true]);
            break;

        case 'check-auth':
            if (isset($_SESSION['user_id'])) {
                $stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE id = ?");
                $stmt->execute([$_SESSION['user_id']]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);

                echo json_encode([
                    'authenticated' => true,
                    'user' => $user,
                    'role' => $_SESSION['role'] ?? 'user'
                ]);
            } else {
                echo json_encode(['authenticated' => false]);
            }
            break;

        // ==================== CITIES ====================

        case 'get-cities':
            $stmt = $pdo->query("SELECT * FROM city ORDER BY name");
            $cities = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $cities]);
            break;

        case 'get-city':
            $id = $_GET['id'] ?? 0;
            $stmt = $pdo->prepare("SELECT * FROM city WHERE id = ?");
            $stmt->execute([$id]);
            $city = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $city]);
            break;

        case 'create-city':
            checkAuth('admin');
            $data = json_decode(file_get_contents('php://input'), true);
            $name = trim($data['name'] ?? '');

            $stmt = $pdo->prepare("INSERT INTO city (name) VALUES (?)");
            $stmt->execute([$name]);
            echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
            break;

        case 'update-city':
            checkAuth('admin');
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $data['id'] ?? 0;
            $name = trim($data['name'] ?? '');

            $stmt = $pdo->prepare("UPDATE city SET name = ? WHERE id = ?");
            $stmt->execute([$name, $id]);
            echo json_encode(['success' => true]);
            break;

        case 'delete-city':
            checkAuth('admin');
            $id = $_GET['id'] ?? 0;
            $stmt = $pdo->prepare("DELETE FROM city WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true]);
            break;

        // ==================== VACCINATION CENTERS ====================

        case 'get-centers':
            $city_id = $_GET['city_id'] ?? null;
            if ($city_id) {
                $stmt = $pdo->prepare("SELECT vc.*, c.name as city_name FROM vaccination_center vc JOIN city c ON vc.city_id = c.id WHERE vc.city_id = ? ORDER BY vc.name");
                $stmt->execute([$city_id]);
            } else {
                $stmt = $pdo->query("SELECT vc.*, c.name as city_name FROM vaccination_center vc JOIN city c ON vc.city_id = c.id ORDER BY vc.name");
            }
            $centers = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $centers]);
            break;

        case 'get-center':
            $id = $_GET['id'] ?? 0;
            $stmt = $pdo->prepare("SELECT vc.*, c.name as city_name FROM vaccination_center vc JOIN city c ON vc.city_id = c.id WHERE vc.id = ?");
            $stmt->execute([$id]);
            $center = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $center]);
            break;

        case 'create-center':
            checkAuth('admin');
            $data = json_decode(file_get_contents('php://input'), true);
            $name = trim($data['name'] ?? '');
            $address = trim($data['address'] ?? '');
            $city_id = $data['city_id'] ?? 0;
            $phone = trim($data['phone'] ?? '');
            $email = trim($data['email'] ?? '');
            $type = $data['type'] ?? 'government';

            $stmt = $pdo->prepare("INSERT INTO vaccination_center (name, address, city_id, phone, email, type) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $address, $city_id, $phone, $email, $type]);
            echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
            break;

        case 'update-center':
            checkAuth('admin');
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $data['id'] ?? 0;
            $name = trim($data['name'] ?? '');
            $address = trim($data['address'] ?? '');
            $city_id = $data['city_id'] ?? 0;
            $phone = trim($data['phone'] ?? '');
            $email = trim($data['email'] ?? '');
            $type = $data['type'] ?? 'government';

            $stmt = $pdo->prepare("UPDATE vaccination_center SET name = ?, address = ?, city_id = ?, phone = ?, email = ?, type = ? WHERE id = ?");
            $stmt->execute([$name, $address, $city_id, $phone, $email, $type, $id]);
            echo json_encode(['success' => true]);
            break;

        case 'delete-center':
            checkAuth('admin');
            $id = $_GET['id'] ?? 0;
            $stmt = $pdo->prepare("DELETE FROM vaccination_center WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true]);
            break;

        // ==================== VACCINES ====================

        case 'get-vaccines':
            $stmt = $pdo->query("SELECT * FROM vaccine ORDER BY name");
            $vaccines = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $vaccines]);
            break;

        case 'get-vaccine':
            $id = $_GET['id'] ?? 0;
            $stmt = $pdo->prepare("SELECT * FROM vaccine WHERE id = ?");
            $stmt->execute([$id]);
            $vaccine = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $vaccine]);
            break;

        case 'create-vaccine':
            checkAuth('admin');
            $data = json_decode(file_get_contents('php://input'), true);
            $name = trim($data['name'] ?? '');
            $time_gap = (int) ($data['time_gap'] ?? 0);
            $precautions = trim($data['precautions'] ?? '');

            $stmt = $pdo->prepare("INSERT INTO vaccine (name, time_gap, precautions) VALUES (?, ?, ?)");
            $stmt->execute([$name, $time_gap, $precautions]);
            echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
            break;

        case 'update-vaccine':
            checkAuth('admin');
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $data['id'] ?? 0;
            $name = trim($data['name'] ?? '');
            $time_gap = (int) ($data['time_gap'] ?? 0);
            $precautions = trim($data['precautions'] ?? '');

            $stmt = $pdo->prepare("UPDATE vaccine SET name = ?, time_gap = ?, precautions = ? WHERE id = ?");
            $stmt->execute([$name, $time_gap, $precautions, $id]);
            echo json_encode(['success' => true]);
            break;

        case 'delete-vaccine':
            checkAuth('admin');
            $id = $_GET['id'] ?? 0;
            $stmt = $pdo->prepare("DELETE FROM vaccine WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true]);
            break;

        // ==================== USERS ====================

        case 'get-users':
            checkAuth('admin');
            $stmt = $pdo->query("SELECT id, name, email, phone_no, national_id, age, role FROM users ORDER BY id DESC");
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $users]);
            break;

        case 'get-user':
            $id = $_GET['id'] ?? $_SESSION['user_id'];
            $stmt = $pdo->prepare("SELECT id, name, email, phone_no, national_id, age FROM users WHERE id = ?");
            $stmt->execute([$id]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode(['success' => true, 'data' => $user]);
            break;

        case 'update-profile':
            checkAuth();
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $_SESSION['user_id'];
            $name = trim($data['name'] ?? '');
            $phone = trim($data['phone'] ?? '');
            $national_id = trim($data['national_id'] ?? '');
            $age = (int) ($data['age'] ?? 0);

            $stmt = $pdo->prepare("UPDATE users SET name = ?, phone_no = ?, national_id = ?, age = ? WHERE id = ?");
            $stmt->execute([$name, $phone, $national_id, $age, $id]);
            echo json_encode(['success' => true]);
            break;

        // ==================== RESERVATIONS ====================

        case 'get-reservations':
            checkAuth();
            $user_id = $_SESSION['role'] === 'user' ? $_SESSION['user_id'] : ($_GET['user_id'] ?? null);

            if ($user_id) {
                $stmt = $pdo->prepare("
                    SELECT r.*, u.name as user_name, v.name as vaccine_name, vc.name as center_name,
                           DATE(r.first_dose_date) as reservation_date,
                           TIME(r.first_dose_date) as reservation_time,
                           1 as dose_number
                    FROM reservation r
                    JOIN users u ON r.user_id = u.id
                    JOIN vaccine v ON r.vaccine_id = v.id
                    LEFT JOIN vaccination_center vc ON r.vaccine_center_id = vc.id
                    WHERE r.user_id = ?
                    ORDER BY r.first_dose_date DESC
                ");
                $stmt->execute([$user_id]);
            } else {
                // For center admin - get all reservations
                $stmt = $pdo->query("
                    SELECT r.*, u.name as user_name, v.name as vaccine_name, vc.name as center_name,
                           DATE(r.first_dose_date) as reservation_date,
                           TIME(r.first_dose_date) as reservation_time,
                           1 as dose_number
                    FROM reservation r
                    JOIN users u ON r.user_id = u.id
                    JOIN vaccine v ON r.vaccine_id = v.id
                    LEFT JOIN vaccination_center vc ON r.vaccine_center_id = vc.id
                    ORDER BY r.first_dose_date DESC
                ");
            }

            $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Add certificate_uploaded flag
            foreach ($reservations as &$res) {
                $res['certificate_uploaded'] = !empty($res['certification_pdf']);
            }

            echo json_encode(['success' => true, 'data' => $reservations]);
            break;

        case 'get-reservation':
            checkAuth();
            $id = $_GET['id'] ?? 0;
            $stmt = $pdo->prepare("
                SELECT r.*, u.name as user_name, v.name as vaccine_name, vc.name as center_name,
                       DATE(r.first_dose_date) as reservation_date,
                       TIME(r.first_dose_date) as reservation_time,
                       1 as dose_number
                FROM reservation r
                JOIN users u ON r.user_id = u.id
                JOIN vaccine v ON r.vaccine_id = v.id
                LEFT JOIN vaccination_center vc ON r.vaccine_center_id = vc.id
                WHERE r.id = ?
            ");
            $stmt->execute([$id]);
            $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($reservation) {
                $reservation['certificate_uploaded'] = !empty($reservation['certification_pdf']);
            }

            echo json_encode(['success' => true, 'data' => $reservation]);
            break;

        case 'create-reservation':
            checkAuth('user');
            $data = json_decode(file_get_contents('php://input'), true);
            $user_id = $_SESSION['user_id'];
            $center_id = $data['center_id'] ?? 0;
            $vaccine_id = $data['vaccine_id'] ?? 0;
            $dose_date = $data['reservation_date'] ?? '';
            $dose_time = $data['reservation_time'] ?? '';

            $first_dose_datetime = $dose_date . ' ' . $dose_time;

            $stmt = $pdo->prepare("INSERT INTO reservation (user_id, vaccine_center_id, vaccine_id, first_dose_date, status) VALUES (?, ?, ?, ?, 'pending')");
            $stmt->execute([$user_id, $center_id, $vaccine_id, $first_dose_datetime]);

            echo json_encode(['success' => true, 'id' => $pdo->lastInsertId(), 'reservation_number' => $pdo->lastInsertId()]);
            break;

        case 'update-reservation-status':
            checkAuth('center_admin');
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $data['id'] ?? 0;
            $status = $data['status'] ?? '';

            $stmt = $pdo->prepare("UPDATE reservation SET status = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
            echo json_encode(['success' => true]);
            break;

        case 'cancel-reservation':
            checkAuth();
            $id = $_GET['id'] ?? 0;

            // Check if user owns this reservation or is admin
            if ($_SESSION['role'] === 'user') {
                $stmt = $pdo->prepare("SELECT user_id FROM reservation WHERE id = ?");
                $stmt->execute([$id]);
                $res = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($res['user_id'] != $_SESSION['user_id']) {
                    throw new Exception('Unauthorized');
                }
            }

            $stmt = $pdo->prepare("UPDATE reservation SET status = 'cancelled' WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true]);
            break;

        // ==================== DASHBOARD STATS ====================

        case 'get-stats':
            checkAuth('admin');

            $stats = [];

            $stmt = $pdo->query("SELECT COUNT(*) as count FROM vaccination_center");
            $stats['centers'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

            $stmt = $pdo->query("SELECT COUNT(*) as count FROM vaccine");
            $stats['vaccines'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

            $stmt = $pdo->query("SELECT COUNT(*) as count FROM city");
            $stats['cities'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

            $stmt = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'");
            $stats['users'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

            echo json_encode(['success' => true, 'data' => $stats]);
            break;

        default:
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Action not found']);
            break;
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

function checkAuth($required_role = null)
{
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    if ($required_role && $_SESSION['role'] !== $required_role && $_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Forbidden']);
        exit;
    }
}