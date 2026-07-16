<?php
$file = 'd:/Sql/htdocs/company app/api/handler.php';
$content = file_get_contents($file);

// 1. Skip JSON parse for upload_letterhead
$content = str_replace(
    "if (\$action !== 'upload_logo') {",
    "if (\$action !== 'upload_logo' && \$action !== 'upload_letterhead') {",
    $content
);

// 2. Add letterhead_image to SELECT query in 'me'
$content = preg_replace(
    "/SELECT id, username, company_name, company_tagline, company_address, company_phone, company_email, company_website, company_logo FROM admins/",
    "SELECT id, username, company_name, company_tagline, company_address, company_phone, company_email, company_website, company_logo, letterhead_image FROM admins",
    $content
);

// 3. Add letterhead upload handlers
$letterheadHandlers = <<<'PHP'

// ── LETTERHEAD UPLOAD ──────────────────────────────────────

if ($action === 'upload_letterhead') {
    if (empty($_SESSION['admin_id'])) jsonResponse(['error' => 'Not logged in'], 401);
    
    if (!isset($_FILES['letterhead']) || $_FILES['letterhead']['error'] !== UPLOAD_ERR_OK) {
        jsonResponse(['error' => 'No file uploaded or upload error'], 400);
    }
    
    $file = $_FILES['letterhead'];
    $allowedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/gif', 'image/svg+xml', 'image/webp'];
    
    if (!in_array($file['type'], $allowedTypes)) {
        jsonResponse(['error' => 'Invalid file type. Allowed: PNG, JPG, GIF, SVG, WEBP'], 400);
    }
    
    // Max 5MB
    if ($file['size'] > 5 * 1024 * 1024) {
        jsonResponse(['error' => 'File too large. Maximum 5MB allowed.'], 400);
    }
    
    $uploadsDir = __DIR__ . '/../uploads';
    if (!is_dir($uploadsDir)) {
        mkdir($uploadsDir, 0755, true);
    }
    
    // Generate unique filename
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION) ?: 'png';
    $filename = 'letterhead_' . $_SESSION['admin_id'] . '_' . time() . '.' . $ext;
    $filepath = $uploadsDir . '/' . $filename;
    
    // Delete old letterhead if exists
    $db = getDB();
    $stmt = $db->prepare("SELECT letterhead_image FROM admins WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $oldImg = $stmt->fetch()['letterhead_image'] ?? null;
    if ($oldImg) {
        $oldPath = $uploadsDir . '/' . basename($oldImg);
        if (file_exists($oldPath)) unlink($oldPath);
    }
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        $imgUrl = 'uploads/' . $filename;
        $db->prepare("UPDATE admins SET letterhead_image = ? WHERE id = ?")
           ->execute([$imgUrl, $_SESSION['admin_id']]);
        jsonResponse(['success' => true, 'letterhead_url' => $imgUrl]);
    } else {
        jsonResponse(['error' => 'Failed to save file'], 500);
    }
}

if ($action === 'remove_letterhead') {
    if (empty($_SESSION['admin_id'])) jsonResponse(['error' => 'Not logged in'], 401);
    $db = getDB();
    
    // Delete file
    $stmt = $db->prepare("SELECT letterhead_image FROM admins WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $img = $stmt->fetch()['letterhead_image'] ?? null;
    if ($img) {
        $path = __DIR__ . '/../' . $img;
        if (file_exists($path)) unlink($path);
    }
    
    $db->prepare("UPDATE admins SET letterhead_image = NULL WHERE id = ?")
       ->execute([$_SESSION['admin_id']]);
    jsonResponse(['success' => true]);
}
PHP;

// Find position to insert (after remove_logo block ends, before "Require login for all below")
$content = preg_replace(
    "/if \(\\$action === 'remove_logo'\) \{.*?jsonResponse\(\['success' => true\]\);\n\}/s",
    "$0\n" . $letterheadHandlers,
    $content,
    1
);

file_put_contents($file, $content);
echo "handler.php updated successfully.\n";
?>
