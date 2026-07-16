<?php
// ============================================================
// config.php - Database Configuration
// Edit DB_HOST, DB_NAME, DB_USER, DB_PASS as per your server
// ============================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'company');
define('DB_USER', 'root');         // Change to your MySQL username
define('DB_PASS', '');             // Change to your MySQL password
define('DB_CHARSET', 'utf8mb4');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET, DB_USER, DB_PASS);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            http_response_code(500);
            die(json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]));
        }

        // Seed categories
        $count = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
        if ($count == 0) {
            $categories = [
                ['Intern Certificate', 'certificate', 'intern'],
                ['Course Completion', 'certificate', 'employee'],
                ['IV Certificate', 'certificate', 'iv'],
                ['Internship Offer Letter', 'letter', 'internship'],
                ['Relieving Letter', 'letter', 'relieving'],
                ['Experience Letter', 'letter', 'experience'],
                ['Bonafide Letter', 'letter', 'bonafide'],
                ['Employee Offer Letter', 'letter', 'employee-offer'],
                ['Completion Letter', 'letter', 'completion'],
                ['Pay Slip', 'letter', 'payslip']
            ];
            $insertCat = $pdo->prepare('INSERT INTO categories (category_name, category_type, slug) VALUES (?, ?, ?)');
            foreach ($categories as $cat) {
                $insertCat->execute($cat);
            }
        }
        
        // Seed Admin & Settings
        $adminCount = $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
        if ($adminCount == 0) {
            $defaultPassword = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO admins (username, password) VALUES (?, ?)');
            $stmt->execute(['admin', $defaultPassword]);
            $adminId = $pdo->lastInsertId();
            
            $stmt2 = $pdo->prepare('INSERT INTO company_settings (admin_id, company_name, company_address, company_phone, company_email, company_website, company_tagline) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt2->execute([
                $adminId,
                'Roriri Software Solutions',
                'RORIRI IT PARK, Nallanathapuram, Kalakad, Tirunelveli - 627502',
                '+91 73389 41579, +91 96770 18421',
                'services@roririsoft.com',
                'www.roririsoft.com',
                'Excellence in Every Step'
            ]);
        }
    }
    return $pdo;
}

// Session start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requireLogin() {
    if (empty($_SESSION['admin_id'])) {
        $db = getDB();
        $firstAdmin = $db->query("SELECT id FROM admins LIMIT 1")->fetch();
        if ($firstAdmin) {
            $_SESSION['admin_id'] = $firstAdmin['id'];
            return;
        }
        header('Location: /index.php');
        exit;
    }
}

function getCompanyInfo() {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT a.id, a.username, cs.* 
        FROM admins a 
        LEFT JOIN company_settings cs ON a.id = cs.admin_id 
        WHERE a.id = ?
    ");
    $stmt->execute([$_SESSION['admin_id']]);
    return $stmt->fetch();
}

function jsonResponse($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}
?>
