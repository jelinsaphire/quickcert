<?php
$file = 'd:/Sql/htdocs/company app/index.php';
$content = file_get_contents($file);

// 1. Fix the welcome banner HTML and text
$oldWelcome = <<<'HTML'
    <div class="welcome-banner" style="display:flex; align-items:center; gap:24px;">\n      ${company.company_logo ? `<div style="width:80px;height:80px;border-radius:16px;background:#fff;padding:8px;box-shadow:0 8px 24px rgba(0,0,0,0.2);"><img src="${company.company_logo}" style="width:100%;height:100%;object-fit:contain;"></div>` : ''}\n      <div>
      <h2>👋 Welcome back, ${company.username || 'Admin'}!</h2>
      <p>${company.company_name || 'Company'} — Management Portal • ${totalDocs} total documents generated</p>
    </div>
HTML;

$newWelcome = <<<'HTML'
    <div class="welcome-banner" style="display:flex; align-items:center; gap:24px;">\n      ${company.company_logo ? `<div style="width:80px;height:80px;border-radius:16px;background:#fff;padding:8px;box-shadow:0 8px 24px rgba(0,0,0,0.2);"><img src="${company.company_logo}" style="width:100%;height:100%;object-fit:contain;"></div>` : ''}\n      <div>
      <h2>Welcome back, ${company.username || 'Admin'}!</h2>
      <p>${company.company_name || 'Company'} — Management Portal</p>
      </div>
    </div>
HTML;

$content = str_replace($oldWelcome, $newWelcome, $content);

// 2. Change stats-grid CSS to horizontal scroll
$oldStatsCSS = <<<'CSS'
.stats-grid{
  display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:20px;margin-bottom:32px;
}
.stat-card{
  background:var(--bg2);border:1px solid var(--border);
  border-radius:var(--radius);padding:26px 28px;
  position:relative;overflow:hidden;cursor:pointer;
  transition:var(--transition);box-shadow:var(--shadow);
}
CSS;

$newStatsCSS = <<<'CSS'
.stats-grid{
  display:flex;
  gap:20px;margin-bottom:32px;
  overflow-x:auto;
  padding-bottom:12px;
}
.stats-grid::-webkit-scrollbar { height: 8px; }
.stats-grid::-webkit-scrollbar-thumb { background: var(--border2); border-radius: 10px; }
.stat-card{
  min-width:260px;flex-shrink:0;
  background:var(--bg2);border:1px solid var(--border);
  border-radius:var(--radius);padding:26px 28px;
  position:relative;overflow:hidden;cursor:pointer;
  transition:var(--transition);box-shadow:var(--shadow);
}
CSS;

$content = str_replace($oldStatsCSS, $newStatsCSS, $content);

// 3. Remove the Summary card and Company settings button
// Let's use regex to find and remove the summary card HTML in renderDashboard
$patternSummaryCard = '/<div class="overview-card">\s*<div class="oc-header">📊 Summary<\/div>\s*<div class="oc-body">.*?<\/div>\s*<\/div>/s';
$content = preg_replace($patternSummaryCard, '', $content);

// Let's use regex to remove the Company Settings button from the Quick Actions card
$patternSettingsBtn = '/<button class="btn btn-ghost" onclick="navigate\(\'settings\'\)" style="width:100%;justify-content:center">⚙️ Company Settings<\/button>/s';
$content = preg_replace($patternSettingsBtn, '', $content);

file_put_contents($file, $content);
echo "Dashboard UI fixes applied successfully.\n";
?>
