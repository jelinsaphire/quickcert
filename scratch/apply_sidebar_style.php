<?php
$file = 'd:/Sql/htdocs/company app/index.php';
$content = file_get_contents($file);

// 1. Add Material Icons
$fontLink = '<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">' . "\n" . '<link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">';
$content = preg_replace('/<link href="https:\/\/fonts\.googleapis\.com\/css2\?family=Inter[^>]*>/', $fontLink, $content);

// 2. Sidebar CSS Replacement
$cssOld = <<<'CSS'
.sidebar{
  width:var(--sidebar-w);min-width:var(--sidebar-w);height:100vh;
  background:linear-gradient(180deg, #1e1b4b 0%, #312e81 40%, #3730a3 100%);
  display:flex;flex-direction:column;overflow-y:auto;
  transition:var(--transition);position:relative;z-index:100;
  box-shadow:4px 0 24px rgba(0,0,0,0.1);
}
.sidebar-header{
  padding:28px 24px 24px;
  border-bottom:1px solid rgba(255,255,255,0.1);
}
.sidebar-brand{
  display:flex;align-items:center;gap:14px;
}
.brand-icon{
  width:46px;height:46px;min-width:46px;
  background:linear-gradient(135deg,#818cf8,#c084fc);
  border-radius:14px;display:flex;align-items:center;justify-content:center;
  font-size:22px;box-shadow:0 4px 16px rgba(129,140,248,0.4);
}
.brand-text .name{font-weight:700;font-size:1.1rem;color:#fff;line-height:1.2;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:180px}
.brand-text .tagline{font-size:0.78rem;color:rgba(255,255,255,0.5);margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:180px}

.sidebar-nav{flex:1;padding:20px 14px}
.nav-section{margin-bottom:8px}
.nav-label{
  font-size:0.7rem;font-weight:700;color:rgba(255,255,255,0.35);
  text-transform:uppercase;letter-spacing:1.2px;
  padding:0 12px;margin-bottom:8px;margin-top:18px;
}
.nav-item{
  display:flex;align-items:center;gap:12px;
  padding:12px 14px;border-radius:12px;cursor:pointer;
  transition:var(--transition);position:relative;
  color:rgba(255,255,255,0.65);font-size:0.95rem;font-weight:500;
  margin-bottom:3px;
}
.nav-item:hover{background:rgba(255,255,255,0.08);color:#fff}
.nav-item.active{background:rgba(255,255,255,0.15);color:#fff;font-weight:600}
.nav-item.active::before{
  content:'';position:absolute;left:0;top:50%;transform:translateY(-50%);
  width:3px;height:55%;background:linear-gradient(to bottom,#818cf8,#c084fc);border-radius:0 3px 3px 0;
}
.nav-item .nav-icon{font-size:18px;min-width:24px;text-align:center}
.nav-item .nav-chevron{margin-left:auto;font-size:12px;transition:var(--transition);opacity:0.5}
.nav-item.open .nav-chevron{transform:rotate(90deg)}

.nav-sub{
  overflow:hidden;max-height:0;transition:max-height 0.35s ease;
  padding-left:24px;
}
.nav-sub.open{max-height:450px}
.nav-sub-item{
  display:flex;align-items:center;gap:10px;
  padding:9px 14px;border-radius:10px;cursor:pointer;
  transition:var(--transition);color:rgba(255,255,255,0.45);
  font-size:0.88rem;font-weight:500;margin-bottom:2px;
  border-left:2px solid transparent;
}
.nav-sub-item:hover{color:#fff;background:rgba(255,255,255,0.06)}
.nav-sub-item.active{color:#c4b5fd;border-left-color:#818cf8;background:rgba(129,140,248,0.1)}
.nav-sub-item .dot{
  width:6px;height:6px;border-radius:50%;background:currentColor;flex-shrink:0;
}

.sidebar-footer{
  padding:18px 14px;border-top:1px solid rgba(255,255,255,0.08);
}
.user-card{
  display:flex;align-items:center;gap:12px;padding:12px;
  border-radius:12px;cursor:pointer;transition:var(--transition);
}
.user-card:hover{background:rgba(255,255,255,0.08)}
.user-avatar{
  width:40px;height:40px;background:linear-gradient(135deg,#818cf8,#c084fc);
  border-radius:12px;display:flex;align-items:center;justify-content:center;
  font-size:16px;font-weight:700;flex-shrink:0;color:#fff;
}
.user-info .uname{font-size:0.9rem;font-weight:600;color:#fff}
.user-info .urole{font-size:0.75rem;color:rgba(255,255,255,0.4)}
.logout-btn{
  margin-left:auto;background:none;border:none;
  color:rgba(255,255,255,0.35);cursor:pointer;font-size:16px;
  transition:var(--transition);padding:6px;border-radius:8px;
}
.logout-btn:hover{color:#fca5a5;background:rgba(239,68,68,0.15)}
CSS;

$cssNew = <<<'CSS'
.sidebar{
  width:var(--sidebar-w);min-width:var(--sidebar-w);height:100vh;
  background:#ffffff;
  border-right:1px solid var(--border);
  display:flex;flex-direction:column;overflow-y:auto;
  transition:var(--transition);position:relative;z-index:100;
  box-shadow:4px 0 24px rgba(0,0,0,0.03);
}
.sidebar-header{
  padding:28px 24px 24px;
  border-bottom:1px solid var(--border);
}
.sidebar-brand{
  display:flex;align-items:center;gap:14px;
}
.brand-icon{
  width:46px;height:46px;min-width:46px;
  background:linear-gradient(135deg,#818cf8,#c084fc);
  border-radius:14px;display:flex;align-items:center;justify-content:center;
  font-size:22px;color:#fff;box-shadow:0 4px 16px rgba(129,140,248,0.4);
}
.brand-text .name{font-weight:800;font-size:1.15rem;color:var(--text);line-height:1.2;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:180px}
.brand-text .tagline{font-size:0.82rem;color:var(--text3);margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:180px;font-weight:500}

.sidebar-nav{flex:1;padding:20px 14px}
.nav-section{margin-bottom:8px}
.nav-label{
  font-size:0.75rem;font-weight:800;color:var(--text3);
  text-transform:uppercase;letter-spacing:1.2px;
  padding:0 12px;margin-bottom:8px;margin-top:18px;
}
.nav-item{
  display:flex;align-items:center;gap:12px;
  padding:12px 14px;border-radius:12px;cursor:pointer;
  transition:var(--transition);position:relative;
  color:var(--text2);font-size:1.05rem;font-weight:600;
  margin-bottom:3px;
}
.nav-item:hover{background:var(--surface);color:var(--accent)}
.nav-item.active{background:var(--accent-light);color:var(--accent);font-weight:700}
.nav-item.active::before{
  content:'';position:absolute;left:0;top:50%;transform:translateY(-50%);
  width:4px;height:55%;background:var(--accent);border-radius:0 4px 4px 0;
}
.nav-item .nav-icon{font-size:22px;min-width:24px;text-align:center;display:flex;align-items:center;justify-content:center}
.nav-item .nav-chevron{margin-left:auto;font-size:16px;transition:var(--transition);color:var(--text3)}
.nav-item.open .nav-chevron{transform:rotate(90deg)}

.nav-sub{
  overflow:hidden;max-height:0;transition:max-height 0.35s ease;
  padding-left:24px;
}
.nav-sub.open{max-height:450px}
.nav-sub-item{
  display:flex;align-items:center;gap:10px;
  padding:10px 14px;border-radius:10px;cursor:pointer;
  transition:var(--transition);color:var(--text2);
  font-size:0.95rem;font-weight:500;margin-bottom:2px;
  border-left:2px solid transparent;
}
.nav-sub-item:hover{color:var(--accent);background:var(--surface)}
.nav-sub-item.active{color:var(--accent);border-left-color:var(--accent);background:var(--accent-light);font-weight:600}
.nav-sub-item .dot{
  width:6px;height:6px;border-radius:50%;background:currentColor;flex-shrink:0;
}

.sidebar-footer{
  padding:18px 14px;border-top:1px solid var(--border);
}
.user-card{
  display:flex;align-items:center;gap:12px;padding:12px;
  border-radius:12px;cursor:pointer;transition:var(--transition);
}
.user-card:hover{background:var(--surface)}
.user-avatar{
  width:40px;height:40px;background:linear-gradient(135deg,#818cf8,#c084fc);
  border-radius:12px;display:flex;align-items:center;justify-content:center;
  font-size:16px;font-weight:700;flex-shrink:0;color:#fff;
}
.user-info .uname{font-size:0.95rem;font-weight:700;color:var(--text)}
.user-info .urole{font-size:0.8rem;color:var(--text3);font-weight:500}
.logout-btn{
  margin-left:auto;background:none;border:none;
  color:var(--text3);cursor:pointer;font-size:20px;
  transition:var(--transition);padding:6px;border-radius:8px;display:flex;align-items:center;justify-content:center;
}
.logout-btn:hover{color:var(--red);background:var(--red-light)}
CSS;

$content = str_replace($cssOld, $cssNew, $content);

// 3. HTML Icons Replacement
$htmlIconsOld = [
    '<span class="nav-icon">📊</span> Dashboard',
    '<span class="nav-icon">🎓</span> Certificates',
    '<span class="nav-icon">📄</span> Letters',
    '<span class="nav-icon">📈</span> Reports',
    '<span class="nav-icon">⚙️</span> Company Settings',
    '<span class="nav-chevron">›</span>'
];

$htmlIconsNew = [
    '<span class="nav-icon material-icons-outlined">dashboard</span> Dashboard',
    '<span class="nav-icon material-icons-outlined">school</span> Certificates',
    '<span class="nav-icon material-icons-outlined">description</span> Letters',
    '<span class="nav-icon material-icons-outlined">analytics</span> Reports',
    '<span class="nav-icon material-icons-outlined">settings</span> Company Settings',
    '<span class="nav-chevron material-icons-outlined">chevron_right</span>'
];

$content = str_replace($htmlIconsOld, $htmlIconsNew, $content);

file_put_contents($file, $content);
echo "Sidebar styles and icons applied successfully.\n";
?>
