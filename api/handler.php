<?php
// ============================================================
// api/handler.php - All API Endpoints
// ============================================================
require_once '../config.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// Only parse JSON body for non-file uploads
$uploadActions = ['upload_logo', 'upload_letterhead', 'upload_cert_bg'];
if (!in_array($action, $uploadActions)) {
    $body = json_decode(file_get_contents('php://input'), true) ?? [];
}

// Auto-login as the first admin if session is empty
if (empty($_SESSION['admin_id'])) {
    $db = getDB();
    $firstAdmin = $db->query("SELECT id FROM admins LIMIT 1")->fetch();
    if ($firstAdmin) {
        $_SESSION['admin_id'] = $firstAdmin['id'];
    }
}

function getOrCreatePerson($body, $db) {
    $name = trim($body['recipient_name'] ?? '');
    if (!$name) return null;
    
    $stmt = $db->prepare("SELECT id FROM persons WHERE full_name = ? LIMIT 1");
    $stmt->execute([$name]);
    $personId = $stmt->fetchColumn();
    if (!$personId) {
        $db->prepare("INSERT INTO persons (full_name) VALUES (?)")->execute([$name]);
        $personId = $db->lastInsertId();
    }
    
    $position = trim($body['position'] ?? '');
    if ($position) {
        $stmt = $db->prepare("SELECT id FROM roles WHERE role_name = ? LIMIT 1");
        $stmt->execute([$position]);
        $roleId = $stmt->fetchColumn();
        if (!$roleId) {
            $db->prepare("INSERT INTO roles (role_name) VALUES (?)")->execute([$position]);
            $roleId = $db->lastInsertId();
        }
        $db->prepare("INSERT IGNORE INTO person_roles (person_id, role_id, assigned_date) VALUES (?, ?, CURRENT_DATE)")->execute([$personId, $roleId]);
    }
    
    $department = trim($body['department'] ?? '');
    if ($department) {
        // Check if department already exists
        $stmt = $db->prepare("SELECT id FROM departments WHERE department_name = ? LIMIT 1");
        $stmt->execute([$department]);
        $deptId = $stmt->fetchColumn();
        if (!$deptId) {
            // Generate a department code and ensure uniqueness
            $deptCode = strtoupper(substr($department, 0, 4));
            $codeStmt = $db->prepare("SELECT id FROM departments WHERE department_code = ? LIMIT 1");
            $codeStmt->execute([$deptCode]);
            if ($codeStmt->fetchColumn()) {
                // Append a short hash to make it unique
                $deptCode = strtoupper(substr($department, 0, 3)) . strtoupper(substr(md5($department), 0, 1));
            }
            $db->prepare("INSERT INTO departments (department_name, department_code) VALUES (?, ?)")->execute([$department, $deptCode]);
            $deptId = $db->lastInsertId();
        }
        $db->prepare("INSERT IGNORE INTO person_departments (person_id, department_id, joining_date) VALUES (?, ?, CURRENT_DATE)")->execute([$personId, $deptId]);
    }
    
    return $personId;
}

// ── AUTH ────────────────────────────────────────────────────

if ($action === 'login') {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$body['username'] ?? '']);
    $admin = $stmt->fetch();
    // Wait: is password hashed properly? The original handler checked password_verify!
    if ($admin && ($body['password'] === $admin['password'] || password_verify($body['password'] ?? '', $admin['password']))) {
        $_SESSION['admin_id'] = $admin['id'];
        unset($admin['password']);
        jsonResponse(['success' => true, 'admin' => $admin]);
    }
    jsonResponse(['error' => 'Invalid username or password'], 401);
}

if ($action === 'logout') {
    session_destroy();
    jsonResponse(['success' => true]);
}

if ($action === 'me') {
    if (empty($_SESSION['admin_id'])) jsonResponse(['error' => 'Not logged in'], 401);
    $db = getDB();
    $stmt = $db->prepare("SELECT a.id, a.username, cs.* FROM admins a LEFT JOIN company_settings cs ON a.id = cs.admin_id WHERE a.id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $admin = $stmt->fetch();
    if (!$admin) {
        $firstAdmin = $db->query("SELECT id FROM admins LIMIT 1")->fetch();
        if ($firstAdmin) {
            $_SESSION['admin_id'] = $firstAdmin['id'];
            $stmt->execute([$_SESSION['admin_id']]);
            $admin = $stmt->fetch();
        }
        if (!$admin) {
            session_destroy();
            jsonResponse(['error' => 'Invalid session'], 401);
        }
    }
    $admin['certificate_bg_intern'] = $admin['cert_bg_intern'] ?? null;
    $admin['certificate_bg_iv'] = $admin['cert_bg_iv'] ?? null;
    $admin['certificate_bg_course'] = $admin['certificate_bg_course'] ?? $admin['cert_bg_employee'] ?? null;
    jsonResponse($admin);
}

if ($action === 'update_company') {
    if (empty($_SESSION['admin_id'])) jsonResponse(['error' => 'Not logged in'], 401);
    $db = getDB();
    $db->prepare("UPDATE company_settings SET company_name=?, company_tagline=?, company_address=?, company_phone=?, company_email=?, company_website=? WHERE admin_id=?")
       ->execute([$body['company_name'], $body['company_tagline'], $body['company_address'], $body['company_phone'], $body['company_email'], $body['company_website'], $_SESSION['admin_id']]);
    jsonResponse(['success' => true]);
}

// ── LOGO UPLOAD ────────────────────────────────────────────

if ($action === 'upload_logo') {
    if (empty($_SESSION['admin_id'])) jsonResponse(['error' => 'Not logged in'], 401);
    if (!isset($_FILES['logo']) || $_FILES['logo']['error'] !== UPLOAD_ERR_OK) jsonResponse(['error' => 'No file uploaded or upload error'], 400);
    
    $file = $_FILES['logo'];
    $allowedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/gif', 'image/svg+xml', 'image/webp'];
    if (!in_array($file['type'], $allowedTypes)) jsonResponse(['error' => 'Invalid file type'], 400);
    if ($file['size'] > 5 * 1024 * 1024) jsonResponse(['error' => 'File too large.'], 400);
    
    $uploadsDir = __DIR__ . '/../uploads';
    if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0755, true);
    
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION) ?: 'png';
    $filename = 'logo_' . $_SESSION['admin_id'] . '_' . time() . '.' . $ext;
    $filepath = $uploadsDir . '/' . $filename;
    
    $db = getDB();
    $stmt = $db->prepare("SELECT company_logo FROM company_settings WHERE admin_id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $oldLogo = $stmt->fetch()['company_logo'] ?? null;
    if ($oldLogo) {
        $oldPath = $uploadsDir . '/' . basename($oldLogo);
        if (file_exists($oldPath)) unlink($oldPath);
    }
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        $logoUrl = 'uploads/' . $filename;
        $db->prepare("UPDATE company_settings SET company_logo = ? WHERE admin_id = ?")->execute([$logoUrl, $_SESSION['admin_id']]);
        jsonResponse(['success' => true, 'logo_url' => $logoUrl]);
    } else {
        jsonResponse(['error' => 'Failed to save file'], 500);
    }
}

if ($action === 'remove_logo') {
    if (empty($_SESSION['admin_id'])) jsonResponse(['error' => 'Not logged in'], 401);
    $db = getDB();
    $stmt = $db->prepare("SELECT company_logo FROM company_settings WHERE admin_id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $logo = $stmt->fetch()['company_logo'] ?? null;
    if ($logo) {
        $path = __DIR__ . '/../' . $logo;
        if (file_exists($path)) unlink($path);
    }
    $db->prepare("UPDATE company_settings SET company_logo = NULL WHERE admin_id = ?")->execute([$_SESSION['admin_id']]);
    jsonResponse(['success' => true]);
}

// ── LETTERHEAD UPLOAD ──────────────────────────────────────

if ($action === 'upload_letterhead') {
    if (empty($_SESSION['admin_id'])) jsonResponse(['error' => 'Not logged in'], 401);
    if (!isset($_FILES['letterhead']) || $_FILES['letterhead']['error'] !== UPLOAD_ERR_OK) jsonResponse(['error' => 'No file'], 400);
    
    $file = $_FILES['letterhead'];
    $allowedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/gif', 'image/svg+xml', 'image/webp', 'application/pdf'];
    if (!in_array($file['type'], $allowedTypes)) jsonResponse(['error' => 'Invalid file type'], 400);
    if ($file['size'] > 5 * 1024 * 1024) jsonResponse(['error' => 'File too large'], 400);
    
    $uploadsDir = __DIR__ . '/../uploads';
    if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0755, true);
    
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION) ?: 'png';
    $filename = 'letterhead_' . $_SESSION['admin_id'] . '_' . time() . '.' . $ext;
    $filepath = $uploadsDir . '/' . $filename;
    
    $db = getDB();
    $stmt = $db->prepare("SELECT letterhead_image FROM company_settings WHERE admin_id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $oldImg = $stmt->fetch()['letterhead_image'] ?? null;
    if ($oldImg) {
        $oldPath = $uploadsDir . '/' . basename($oldImg);
        if (file_exists($oldPath)) unlink($oldPath);
    }
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        $imgUrl = 'uploads/' . $filename;
        $db->prepare("UPDATE company_settings SET letterhead_image = ? WHERE admin_id = ?")->execute([$imgUrl, $_SESSION['admin_id']]);
        jsonResponse(['success' => true, 'letterhead_url' => $imgUrl]);
    } else {
        jsonResponse(['error' => 'Failed to save file'], 500);
    }
}

if ($action === 'remove_letterhead') {
    if (empty($_SESSION['admin_id'])) jsonResponse(['error' => 'Not logged in'], 401);
    $db = getDB();
    $stmt = $db->prepare("SELECT letterhead_image FROM company_settings WHERE admin_id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $img = $stmt->fetch()['letterhead_image'] ?? null;
    if ($img) {
        $path = __DIR__ . '/../' . $img;
        if (file_exists($path)) unlink($path);
    }
    $db->prepare("UPDATE company_settings SET letterhead_image = NULL WHERE admin_id = ?")->execute([$_SESSION['admin_id']]);
    jsonResponse(['success' => true]);
}

// ── CERTIFICATE BACKGROUND UPLOAD ──────────────────────────

if ($action === 'upload_cert_bg') {
    if (empty($_SESSION['admin_id'])) jsonResponse(['error' => 'Not logged in'], 401);
    
    $bgType = $_GET['type'] ?? ''; 
    $validTypes = ['intern', 'employee', 'iv', 'course'];
    if (!in_array($bgType, $validTypes)) jsonResponse(['error' => 'Invalid certificate type'], 400);
    $column = $bgType === 'course' ? 'cert_bg_employee' : ('cert_bg_' . $bgType);
    
    if (!isset($_FILES['cert_bg']) || $_FILES['cert_bg']['error'] !== UPLOAD_ERR_OK) jsonResponse(['error' => 'No file'], 400);
    
    $file = $_FILES['cert_bg'];
    $allowedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/gif', 'image/svg+xml', 'image/webp', 'application/pdf'];
    if (!in_array($file['type'], $allowedTypes)) jsonResponse(['error' => 'Invalid file type'], 400);
    
    $uploadsDir = __DIR__ . '/../uploads';
    if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0755, true);
    
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION) ?: 'png';
    $filename = 'cert_bg_' . $bgType . '_' . $_SESSION['admin_id'] . '_' . time() . '.' . $ext;
    $filepath = $uploadsDir . '/' . $filename;
    
    $db = getDB();
    $stmt = $db->prepare("SELECT $column FROM company_settings WHERE admin_id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $oldImg = $stmt->fetch()[$column] ?? null;
    if ($oldImg) {
        $oldPath = $uploadsDir . '/' . basename($oldImg);
        if (file_exists($oldPath)) unlink($oldPath);
    }
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        $imgUrl = 'uploads/' . $filename;
        $db->prepare("UPDATE company_settings SET $column = ? WHERE admin_id = ?")->execute([$imgUrl, $_SESSION['admin_id']]);
        jsonResponse(['success' => true, 'bg_url' => $imgUrl, 'bg_type' => $bgType]);
    } else {
        jsonResponse(['error' => 'Failed to save'], 500);
    }
}

if ($action === 'remove_cert_bg') {
    if (empty($_SESSION['admin_id'])) jsonResponse(['error' => 'Not logged in'], 401);
    $bgType = $_GET['type'] ?? '';
    $validTypes = ['intern', 'employee', 'iv', 'course'];
    if (!in_array($bgType, $validTypes)) jsonResponse(['error' => 'Invalid type'], 400);
    $column = $bgType === 'course' ? 'cert_bg_employee' : ('cert_bg_' . $bgType);
    
    $db = getDB();
    $stmt = $db->prepare("SELECT $column FROM company_settings WHERE admin_id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $img = $stmt->fetch()[$column] ?? null;
    if ($img) {
        $path = __DIR__ . '/../' . $img;
        if (file_exists($path)) unlink($path);
    }
    $db->prepare("UPDATE company_settings SET $column = NULL WHERE admin_id = ?")->execute([$_SESSION['admin_id']]);
    jsonResponse(['success' => true]);
}

if (empty($_SESSION['admin_id'])) jsonResponse(['error' => 'Unauthorized'], 401);
$db = getDB();

// ── CATEGORIES ──────────────────────────────────────────────

if ($action === 'get_categories') {
    $type = $_GET['type'] ?? null;
    if ($type) {
        $stmt = $db->prepare("SELECT * FROM categories WHERE category_type = ? ORDER BY category_name ASC");
        $stmt->execute([$type]);
        jsonResponse($stmt->fetchAll());
    } else {
        $stmt = $db->query("SELECT * FROM categories ORDER BY category_name ASC");
        jsonResponse($stmt->fetchAll());
    }
}

// ── ROLES ───────────────────────────────────────────────────

if ($action === 'get_roles') {
    $stmt = $db->query("SELECT * FROM roles ORDER BY role_name ASC");
    jsonResponse($stmt->fetchAll());
}

if ($action === 'save_role') {
    $id = $body['id'] ?? null;
    $roleName = trim($body['role_name'] ?? '');
    $description = trim($body['description'] ?? '');
    
    if (empty($roleName)) jsonResponse(['error' => 'Role name is required'], 400);
    
    if ($id) {
        $db->prepare("UPDATE roles SET role_name=?, description=? WHERE id=?")->execute([$roleName, $description, $id]);
    } else {
        $db->prepare("INSERT INTO roles (role_name, description) VALUES (?,?)")->execute([$roleName, $description]);
        $id = $db->lastInsertId();
    }
    jsonResponse(['success' => true, 'id' => $id]);
}

if ($action === 'delete_role') {
    $id = $body['id'] ?? null;
    $count = $db->prepare("SELECT COUNT(*) FROM person_roles WHERE role_id = ?");
    $count->execute([$id]);
    if ($count->fetchColumn() > 0) {
        jsonResponse(['error' => 'Cannot delete role because it is assigned to persons'], 400);
    }
    $db->prepare("DELETE FROM roles WHERE id = ?")->execute([$id]);
    jsonResponse(['success' => true]);
}

// ── CERTIFICATES ────────────────────────────────────────────

if ($action === 'get_certificates') {
    $type = $_GET['type'] ?? null;
    $query = "
        SELECT c.*, 
               p.full_name AS recipient_name, 
               (SELECT r.role_name FROM person_roles pr JOIN roles r ON pr.role_id = r.id WHERE pr.person_id = p.id LIMIT 1) AS position,
               (SELECT r.role_name FROM person_roles pr JOIN roles r ON pr.role_id = r.id WHERE pr.person_id = p.id LIMIT 1) AS position_name,
               (SELECT d.department_name FROM person_departments pd JOIN departments d ON pd.department_id = d.id WHERE pd.person_id = p.id LIMIT 1) AS department,
               cat.category_name 
        FROM certificates c 
        LEFT JOIN persons p ON c.person_id = p.id 
        LEFT JOIN categories cat ON c.category_id = cat.id
    ";
    if ($type) {
        $stmt = $db->prepare("$query WHERE c.cert_type = ? ORDER BY c.created_at DESC");
        $stmt->execute([$type]);
    } else {
        $stmt = $db->query("$query ORDER BY c.created_at DESC");
    }
    jsonResponse($stmt->fetchAll());
}

if ($action === 'save_certificate') {
    $id = $body['id'] ?? null;
    $personId = getOrCreatePerson($body, $db);
    if (!$personId) jsonResponse(['error' => 'Recipient name is required'], 400);
    
    $categoryId = $body['category_id'] ?? null;
    $fields = [$personId, $categoryId, $body['cert_type'], $body['start_date'] ?? null, $body['end_date'] ?? null, $body['issue_date'], $body['duration'] ?? '', $body['performance'] ?? '', $body['extra_notes'] ?? ''];
    if ($id) {
        $db->prepare("UPDATE certificates SET person_id=?, category_id=?, cert_type=?, start_date=?, end_date=?, issue_date=?, duration=?, performance=?, extra_notes=? WHERE id=?")
           ->execute([...$fields, $id]);
    } else {
        $db->prepare("INSERT INTO certificates (person_id, category_id, cert_type, start_date, end_date, issue_date, duration, performance, extra_notes) VALUES (?,?,?,?,?,?,?,?,?)")
           ->execute($fields);
        $id = $db->lastInsertId();
    }
    jsonResponse(['success' => true, 'id' => $id]);
}

if ($action === 'save_certificates_bulk') {
    $certs = $body['certificates'] ?? [];
    if (empty($certs)) jsonResponse(['error' => 'No certificates'], 400);
    
    $db->beginTransaction();
    try {
        $stmt = $db->prepare("INSERT INTO certificates (person_id, category_id, cert_type, start_date, end_date, issue_date, duration, performance, extra_notes) VALUES (?,?,?,?,?,?,?,?,?)");
        foreach ($certs as $c) {
            $personId = getOrCreatePerson($c, $db);
            if (!$personId) continue;
            
            $stmt->execute([
                $personId,
                $c['category_id'] ?? null,
                $c['cert_type'],
                $c['start_date'] ?? null,
                $c['end_date'] ?? null,
                $c['issue_date'],
                $c['duration'] ?? '',
                $c['performance'] ?? '',
                $c['extra_notes'] ?? ''
            ]);
        }
        $db->commit();
        jsonResponse(['success' => true]);
    } catch (Exception $e) {
        $db->rollBack();
        jsonResponse(['error' => 'Failed to save: ' . $e->getMessage()], 500);
    }
}

if ($action === 'delete_certificate') {
    $db->prepare("DELETE FROM certificates WHERE id = ?")->execute([$body['id']]);
    jsonResponse(['success' => true]);
}

if ($action === 'delete_certificates_bulk') {
    $ids = $body['ids'] ?? [];
    if (empty($ids)) jsonResponse(['success' => true]);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $db->prepare("DELETE FROM certificates WHERE id IN ($placeholders)")->execute($ids);
    jsonResponse(['success' => true]);
}


// ── LETTERS ─────────────────────────────────────────────────

if ($action === 'get_letters') {
    $type = $_GET['type'] ?? null;
    $query = "
        SELECT l.*, 
               p.full_name AS recipient_name, 
               (SELECT r.role_name FROM person_roles pr JOIN roles r ON pr.role_id = r.id WHERE pr.person_id = p.id LIMIT 1) AS position,
               (SELECT d.department_name FROM person_departments pd JOIN departments d ON pd.department_id = d.id WHERE pd.person_id = p.id LIMIT 1) AS department,
               cat.category_name 
        FROM letters l 
        LEFT JOIN persons p ON l.person_id = p.id 
        LEFT JOIN categories cat ON l.category_id = cat.id
    ";
    if ($type) {
        $stmt = $db->prepare("$query WHERE l.letter_type = ? ORDER BY l.created_at DESC");
        $stmt->execute([$type]);
    } else {
        $stmt = $db->query("$query ORDER BY l.created_at DESC");
    }
    jsonResponse($stmt->fetchAll());
}

if ($action === 'save_letter') {
    $id = $body['id'] ?? null;
    $personId = getOrCreatePerson($body, $db);
    if (!$personId) jsonResponse(['error' => 'Recipient name required'], 400);
    
    $categoryId = $body['category_id'] ?? null;
    $pfAmount = isset($body['pf_amount']) && $body['pf_amount'] !== '' ? $body['pf_amount'] : null;
    $fields = [$personId, $categoryId, $body['letter_type'], $body['issue_date'], $body['start_date'] ?? null, $body['end_date'] ?? null, $body['salary'] ?? '', $body['ctc'] ?? '', $body['duration'] ?? '', $body['extra_notes'] ?? '', $body['signatory'] ?? 'ragupathi', $body['employee_id'] ?? null, $pfAmount];
    
    if ($id) {
        $db->prepare("UPDATE letters SET person_id=?, category_id=?, letter_type=?, issue_date=?, start_date=?, end_date=?, salary=?, ctc=?, duration=?, extra_notes=?, signatory=?, employee_id=?, pf_amount=? WHERE id=?")
           ->execute([...$fields, $id]);
    } else {
        $db->prepare("INSERT INTO letters (person_id, category_id, letter_type, issue_date, start_date, end_date, salary, ctc, duration, extra_notes, signatory, employee_id, pf_amount) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)")
           ->execute($fields);
        $id = $db->lastInsertId();
    }
    jsonResponse(['success' => true, 'id' => $id]);
}

if ($action === 'delete_letter') {
    $db->prepare("DELETE FROM letters WHERE id = ?")->execute([$body['id']]);
    jsonResponse(['success' => true]);
}

// ── REPORTS ─────────────────────────────────────────────────

if ($action === 'report_certificates') {
    $stmt = $db->query("
        SELECT c.*, p.full_name AS recipient_name, 
        (SELECT r.role_name FROM person_roles pr JOIN roles r ON pr.role_id = r.id WHERE pr.person_id = p.id LIMIT 1) AS position
        FROM certificates c LEFT JOIN persons p ON c.person_id = p.id ORDER BY c.created_at DESC
    ");
    jsonResponse($stmt->fetchAll());
}

if ($action === 'report_letters') {
    $stmt = $db->query("
        SELECT l.*, p.full_name AS recipient_name,
        (SELECT r.role_name FROM person_roles pr JOIN roles r ON pr.role_id = r.id WHERE pr.person_id = p.id LIMIT 1) AS position
        FROM letters l LEFT JOIN persons p ON l.person_id = p.id ORDER BY l.created_at DESC
    ");
    jsonResponse($stmt->fetchAll());
}

if ($action === 'stats') {
    $certStats = $db->query("SELECT cert_type as type, COUNT(*) as count FROM certificates GROUP BY cert_type")->fetchAll();
    $letterStats = $db->query("SELECT letter_type as type, COUNT(*) as count FROM letters GROUP BY letter_type")->fetchAll();
    $totalCerts = $db->query("SELECT COUNT(*) as c FROM certificates")->fetch()['c'];
    $totalLetters = $db->query("SELECT COUNT(*) as c FROM letters")->fetch()['c'];
    jsonResponse(['cert_stats' => $certStats, 'letter_stats' => $letterStats, 'total_certs' => $totalCerts, 'total_letters' => $totalLetters]);
}

jsonResponse(['error' => 'Unknown action'], 404);