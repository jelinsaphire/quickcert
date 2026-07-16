<?php
$file = 'd:/Sql/htdocs/company app/index.php';
$content = file_get_contents($file);

// 1. Sidebar menu
$content = str_replace(
    '<div class="nav-sub-item" onclick="navigate(\'cert-employee\')"><span class="dot"></span> Employee Certificate</div>',
    '<div class="nav-sub-item" onclick="navigate(\'cert-employee\')"><span class="dot"></span> Course Completion</div>',
    $content
);

// 2. Page titles
$content = str_replace(
    "'cert-employee':'Employee Certificates',",
    "'cert-employee':'Course Completion',",
    $content
);

// 3. Stats card
$content = preg_replace(
    '/<div class="sc-label">Employee Certificates<\/div>/',
    '<div class="sc-label">Course Completion</div>',
    $content,
    1 // Replace only the first occurrence which is in the dashboard
);

// 4. CERT_LABELS mapping
$content = str_replace(
    "const CERT_LABELS = {intern:'Intern',employee:'Employee',iv:'Industrial Visit'};",
    "const CERT_LABELS = {intern:'Intern',employee:'Course Completion',iv:'Industrial Visit'};",
    $content
);

// 5. printCert typeLabel
$content = str_replace(
    "const typeLabel = {intern:'Internship',employee:'Employment',iv:'Industrial Visit'}[r.cert_type]||r.cert_type;",
    "const typeLabel = {intern:'Internship',employee:'Course Completion',iv:'Industrial Visit'}[r.cert_type]||r.cert_type;",
    $content
);

// 6. printCert body text
$oldBody = "has successfully \${r.cert_type==='iv'?'completed an Industrial Visit':'completed their '+typeLabel} at <strong>\${company.company_name||'our organization'}</strong>";
$newBody = "has successfully \${r.cert_type==='iv'?'completed an Industrial Visit':r.cert_type==='employee'?'completed their course':'completed their '+typeLabel} at <strong>\${company.company_name||'our organization'}</strong>";
$content = str_replace($oldBody, $newBody, $content);

file_put_contents($file, $content);
echo "Updated Employee Certificate to Course Completion successfully.\n";
?>
