<?php
$file = 'd:/Sql/htdocs/company app/index.php';
$content = file_get_contents($file);

// 1. Sidebar Brand
$content = preg_replace(
    '/<div class="brand-icon">🏢<\/div>/',
    '<div class="brand-icon" id="sidebarLogoContainer">
          <img src="" id="sidebarLogoImg" style="max-width:100%; max-height:100%; display:none; border-radius:14px; object-fit:contain;">
          <span id="sidebarLogoText">🏢</span>
        </div>',
    $content
);

// 2. Settings Modal UI
$settingsHTML = <<<'HTML'
      <div class="form-field">
        <label>Company Logo</label>
        <div style="display:flex; align-items:center; gap:16px;">
          <div id="settingsLogoPreview" style="width:60px; height:60px; border-radius:12px; background:var(--surface2); display:flex; align-items:center; justify-content:center; overflow:hidden;">
            <span style="color:var(--text3);font-size:24px;">🏢</span>
          </div>
          <input type="file" id="sLogoFile" accept="image/*" style="flex:1;">
          <button class="btn btn-danger btn-sm" onclick="removeLogo()" type="button" id="removeLogoBtn" style="display:none;">Remove</button>
        </div>
      </div>
      <div class="form-field">
        <label>Company Name</label>
HTML;
$content = preg_replace(
    '/<div class="form-field">\s*<label>Company Name<\/label>/',
    $settingsHTML,
    $content
);

// 3. updateSidebarInfo JS
$updateSidebarJS = <<<'JS'
function updateSidebarInfo() {
  $('sideCompanyName').textContent = company.company_name || 'Company';
  $('sideTagline').textContent = company.company_tagline || 'Management Portal';
  $('sideUsername').textContent = company.username || 'Admin';
  $('userAvatar').textContent = (company.username||'A')[0].toUpperCase();
  
  // Update logos
  const logoPath = company.company_logo ? company.company_logo + '?t=' + new Date().getTime() : '';
  if (logoPath) {
    $('sidebarLogoImg').src = logoPath;
    $('sidebarLogoImg').style.display = 'block';
    $('sidebarLogoText').style.display = 'none';
    
    $('settingsLogoPreview').innerHTML = `<img src="${logoPath}" style="width:100%; height:100%; object-fit:contain;">`;
    $('removeLogoBtn').style.display = 'block';
  } else {
    $('sidebarLogoImg').src = '';
    $('sidebarLogoImg').style.display = 'none';
    $('sidebarLogoText').style.display = 'block';
    
    $('settingsLogoPreview').innerHTML = '<span style="color:var(--text3);font-size:24px;">🏢</span>';
    $('removeLogoBtn').style.display = 'none';
  }
}
JS;
$content = preg_replace(
    '/function updateSidebarInfo\(\) \{.*?\}/s',
    $updateSidebarJS,
    $content
);

// 4. saveSettingsPage JS
$saveSettingsJS = <<<'JS'
async function saveSettingsPage() {
  const btn = event.currentTarget;
  btn.disabled = true;
  btn.innerHTML = '<span class="loading"><span></span><span></span><span></span></span> Saving...';
  
  // Upload logo first if selected
  const logoFile = $('sLogoFile').files[0];
  if (logoFile) {
    const formData = new FormData();
    formData.append('logo', logoFile);
    
    try {
      const res = await fetch(`${API}?action=upload_logo`, {
        method: 'POST',
        body: formData,
        credentials: 'include'
      });
      const data = await res.json();
      if (data.success) {
        company.company_logo = data.logo_url;
      } else {
        toast('Logo upload failed: ' + data.error, 'error');
        btn.disabled = false;
        btn.innerHTML = '💾 Save Settings';
        return;
      }
    } catch (e) {
      toast('Logo upload error', 'error');
      btn.disabled = false;
      btn.innerHTML = '💾 Save Settings';
      return;
    }
  }

  const body = {
    company_name: $('sCompanyNamePage').value,
    company_tagline: $('sTaglinePage').value,
    company_phone: $('sPhonePage').value,
    company_email: $('sEmailPage').value,
    company_website: $('sWebsitePage').value,
    company_address: $('sAddressPage').value,
  };
  const r = await api('update_company','POST',body);
  if (r.success) {
    Object.assign(company, body);
    updateSidebarInfo();
    $('sLogoFile').value = '';
    toast('Company settings saved!');
  } else toast('Error saving','error');
  
  btn.disabled = false;
  btn.innerHTML = '💾 Save Settings';
}

async function removeLogo() {
  if(!confirm("Are you sure you want to remove the logo?")) return;
  const r = await fetch(`${API}?action=remove_logo`, { method: 'POST', credentials: 'include' });
  const data = await r.json();
  if (data.success) {
    company.company_logo = null;
    updateSidebarInfo();
    toast('Logo removed!');
  } else {
    toast('Failed to remove logo', 'error');
  }
}
JS;
$content = preg_replace(
    '/async function saveSettingsPage\(\) \{.*?\}/s',
    $saveSettingsJS,
    $content
);

// 5. Dashboard Welcome Banner Logo (Optional, can be added if it makes sense)
// Not modifying dashboard structure directly, sidebar logo is enough for now, but let's add it to the banner.
// Let's modify renderDashboard to include the logo if present
$renderDashboardOld = '<div class="welcome-banner">';
$renderDashboardNew = '<div class="welcome-banner" style="display:flex; align-items:center; gap:24px;">\n      ${company.company_logo ? `<div style="width:80px;height:80px;border-radius:16px;background:#fff;padding:8px;box-shadow:0 8px 24px rgba(0,0,0,0.2);"><img src="${company.company_logo}" style="width:100%;height:100%;object-fit:contain;"></div>` : \'\'}\n      <div>';
$content = str_replace($renderDashboardOld, $renderDashboardNew, $content);
$content = str_replace('</p>\n    </div>', '</p>\n      </div>\n    </div>', $content);

// 6. Certificate Template Logo
$certLogoOld = '<div class="cert-org-name">${company.company_name||\'Company Name\'}</div>';
$certLogoNew = '${company.company_logo ? `<div style="text-align:center; margin-bottom:15px;"><img src="${company.company_logo}" style="max-height:80px; max-width:200px; object-fit:contain;"></div>` : \'\'}\n  <div class="cert-org-name">${company.company_name||\'Company Name\'}</div>';
$content = str_replace($certLogoOld, $certLogoNew, $content);

// 7. Letter Template Logo
$letterLogoOld = '<div class="letter-logo-box">${(company.company_name||\'C\')[0]}</div>';
$letterLogoNew = '${company.company_logo ? `<div style="width:80px; height:80px; display:flex; justify-content:flex-end;"><img src="${company.company_logo}" style="max-width:100%; max-height:100%; object-fit:contain;"></div>` : `<div class="letter-logo-box">${(company.company_name||\'C\')[0]}</div>`}';
$content = str_replace($letterLogoOld, $letterLogoNew, $content);


file_put_contents($file, $content);
echo "Modifications applied successfully.\n";
?>
