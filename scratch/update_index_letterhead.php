<?php
$file = 'd:/Sql/htdocs/company app/index.php';
$content = file_get_contents($file);

// 1. Add Letterhead to Settings HTML
$settingsLogoHTML = <<<'HTML'
      <div class="form-field">
        <label>Company Logo</label>
        <div style="display:flex; align-items:center; gap:16px;">
          <div id="settingsLogoPreview" style="width:60px; height:60px; border-radius:12px; background:var(--surface2); display:flex; align-items:center; justify-content:center; overflow:hidden;">
            <span style="color:var(--text3);font-size:24px;">🏢</span>
          </div>
          <input type="file" id="sLogoFile" accept="image/*" style="flex:1;">
          <button class="btn btn-danger btn-sm" onclick="removeLogo()" type="button" id="removeLogoBtn" style="display:none;"><span class="material-icons-outlined">delete</span></button>
        </div>
      </div>
HTML;

$settingsLetterheadHTML = <<<'HTML'
      <div class="form-field">
        <label>Company Logo</label>
        <div style="display:flex; align-items:center; gap:16px;">
          <div id="settingsLogoPreview" style="width:60px; height:60px; border-radius:12px; background:var(--surface2); display:flex; align-items:center; justify-content:center; overflow:hidden;">
            <span style="color:var(--text3);font-size:24px;">🏢</span>
          </div>
          <input type="file" id="sLogoFile" accept="image/*" style="flex:1;">
          <button class="btn btn-danger btn-sm" onclick="removeLogo()" type="button" id="removeLogoBtn" style="display:none;"><span class="material-icons-outlined">delete</span></button>
        </div>
      </div>
      <div class="form-field">
        <label>Letterpad Background</label>
        <div style="display:flex; align-items:center; gap:16px;">
          <div id="settingsLetterheadPreview" style="width:60px; height:80px; border-radius:8px; background:var(--surface2); display:flex; align-items:center; justify-content:center; overflow:hidden; border:1px dashed var(--border2);">
            <span class="material-icons-outlined" style="color:var(--text3);">description</span>
          </div>
          <input type="file" id="sLetterheadFile" accept="image/*" style="flex:1;">
          <button class="btn btn-danger btn-sm" onclick="removeLetterhead()" type="button" id="removeLetterheadBtn" style="display:none;"><span class="material-icons-outlined">delete</span></button>
        </div>
        <small style="color:var(--text3); display:block; margin-top:4px;">Upload an A4 sized image (e.g., your letterhead design) to be used as the background for all printed documents.</small>
      </div>
HTML;
$content = str_replace($settingsLogoHTML, $settingsLetterheadHTML, $content);

// 2. Add letterhead preview logic to updateSidebarInfo
$updateSidebarJS = <<<'JS'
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
JS;

$updateSidebarNewJS = <<<'JS'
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

  // Update letterhead
  const letterheadPath = company.letterhead_image ? company.letterhead_image + '?t=' + new Date().getTime() : '';
  if (letterheadPath) {
    $('settingsLetterheadPreview').innerHTML = `<img src="${letterheadPath}" style="width:100%; height:100%; object-fit:cover;">`;
    $('removeLetterheadBtn').style.display = 'block';
  } else {
    $('settingsLetterheadPreview').innerHTML = '<span class="material-icons-outlined" style="color:var(--text3);">description</span>';
    $('removeLetterheadBtn').style.display = 'none';
  }
JS;
$content = str_replace($updateSidebarJS, $updateSidebarNewJS, $content);

// 3. Update saveSettingsPage and add removeLetterhead
$saveSettingsRegex = '/async function saveSettingsPage\(\) \{.*?\n  const body = \{/s';
preg_match($saveSettingsRegex, $content, $m);
if (!empty($m)) {
    $saveReplacement = <<<'JS'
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
      const res = await fetch(`${API}?action=upload_logo`, { method: 'POST', body: formData, credentials: 'include' });
      const data = await res.json();
      if (data.success) company.company_logo = data.logo_url;
      else { toast('Logo upload failed: ' + data.error, 'error'); btn.disabled = false; btn.innerHTML = '💾 Save Settings'; return; }
    } catch (e) { toast('Logo upload error', 'error'); btn.disabled = false; btn.innerHTML = '💾 Save Settings'; return; }
  }

  // Upload letterhead if selected
  const letterheadFile = $('sLetterheadFile').files[0];
  if (letterheadFile) {
    const formData = new FormData();
    formData.append('letterhead', letterheadFile);
    try {
      const res = await fetch(`${API}?action=upload_letterhead`, { method: 'POST', body: formData, credentials: 'include' });
      const data = await res.json();
      if (data.success) company.letterhead_image = data.letterhead_url;
      else { toast('Letterhead upload failed: ' + data.error, 'error'); btn.disabled = false; btn.innerHTML = '💾 Save Settings'; return; }
    } catch (e) { toast('Letterhead upload error', 'error'); btn.disabled = false; btn.innerHTML = '💾 Save Settings'; return; }
  }

  const body = {
JS;
    $content = str_replace($m[0], $saveReplacement, $content);
}

// Inject removeLetterhead right after removeLogo()
$removeLogoRegex = '/async function removeLogo\(\) \{.*?\n\}/s';
preg_match($removeLogoRegex, $content, $m);
if (!empty($m)) {
    $removeLetterheadJS = <<<'JS'

async function removeLetterhead() {
  if(!confirm("Are you sure you want to remove the letterpad background?")) return;
  const r = await fetch(`${API}?action=remove_letterhead`, { method: 'POST', credentials: 'include' });
  const data = await r.json();
  if (data.success) {
    company.letterhead_image = null;
    updateSidebarInfo();
    toast('Letterpad background removed!');
  } else {
    toast('Failed to remove letterpad background', 'error');
  }
}
JS;
    $content = str_replace($m[0], $m[0] . $removeLetterheadJS, $content);
}

// 4. Update Print CSS and print functions
// Since the letterpad background must wrap the whole page:
$printAreaCSS = <<<'CSS'
  #printArea{position:fixed!important;inset:0!important;z-index:99999!important}
CSS;
$printAreaCSSNew = <<<'CSS'
  #printArea{position:fixed!important;inset:0!important;z-index:99999!important;background-color:#fff;}
  .print-page { position:relative; width:100%; height:100vh; overflow:hidden; }
  .print-bg { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; z-index:-1; }
  .print-content { position:relative; z-index:1; padding:150px 80px 100px; height:100%; box-sizing:border-box; }
CSS;
$content = str_replace($printAreaCSS, $printAreaCSSNew, $content);

// 5. Update Internship Letter HTML Template
$internshipGeneratorOld = <<<'JS'
  if (type==='internship') {
    html = `
      <div style="font-family:'Times New Roman',serif; max-width:800px; margin:0 auto; padding:60px 40px; color:#000;">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:40px;border-bottom:2px solid #000;padding-bottom:20px;">
          <div>
            ${company.company_logo ? `<img src="${company.company_logo}" style="max-height:80px; max-width:200px; object-fit:contain; margin-bottom:15px;">` : ''}
            <div style="font-size:24px;font-weight:bold;text-transform:uppercase;">${company.company_name||'Company Name'}</div>
            <div style="font-size:14px;color:#444;">${company.company_tagline||''}</div>
          </div>
          <div style="text-align:right;font-size:14px;line-height:1.5;">
            <div>${company.company_address||''}</div>
            <div>${company.company_phone||''}</div>
            <div>${company.company_email||''}</div>
          </div>
        </div>

        <div style="text-align:center;font-size:22px;font-weight:bold;margin-bottom:40px;text-transform:uppercase;text-decoration:underline;">
          Internship Offer Letter
        </div>

        <div style="display:flex;justify-content:space-between;margin-bottom:30px;font-size:16px;">
          <div><strong>To:</strong> ${name}</div>
          <div><strong>Date:</strong> ${issueDate}</div>
        </div>

        <div style="font-size:16px;line-height:1.8;margin-bottom:40px;text-align:justify;">
          Dear <strong>${name}</strong>,<br><br>
          We are thrilled to offer you an internship position as a <strong>${position}</strong> at ${company.company_name||'our company'}. 
          Your skills and background align perfectly with our goals, and we are excited to have you join the team.<br><br>
          This internship will commence on <strong>${startDate}</strong> and will run for a duration of <strong>${duration}</strong>.
          During this period, you will have the opportunity to work closely with our team and gain practical experience.
          <br><br>
          ${extraNotes ? `Additional Information:<br>${extraNotes}<br><br>` : ''}
          We look forward to a mutually beneficial association and are confident that this internship will be a valuable step in your career.
        </div>

        <div style="margin-top:60px;">
          <div style="margin-bottom:10px;">Sincerely,</div>
          <div style="width:200px;border-bottom:1px solid #000;height:40px;margin-bottom:10px;"></div>
          <div style="font-weight:bold;">${company.username||'Authorized Signatory'}</div>
          <div>${company.company_name||'Company Name'}</div>
        </div>
      </div>
    `;
  }
JS;

$internshipGeneratorNew = <<<'JS'
  if (type==='internship') {
    // Generate the exact requested letter structure
    let letterheadBg = company.letterhead_image ? `<img src="${company.letterhead_image}" class="print-bg">` : '';
    let logoHeader = company.letterhead_image ? '' : `
      <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:40px;border-bottom:2px solid #000;padding-bottom:20px;">
        <div>
          ${company.company_logo ? `<img src="${company.company_logo}" style="max-height:80px; max-width:200px; object-fit:contain; margin-bottom:15px;">` : ''}
          <div style="font-size:24px;font-weight:bold;text-transform:uppercase;">${company.company_name||'Company Name'}</div>
          <div style="font-size:14px;color:#444;">${company.company_tagline||''}</div>
        </div>
      </div>
    `;

    html = `
      <div class="print-page">
        ${letterheadBg}
        <div class="print-content" style="font-family:'Times New Roman',serif; max-width:800px; margin:0 auto; color:#000;">
          ${logoHeader}
          <div style="text-align:center;font-size:20px;font-weight:bold;margin-bottom:40px;">
            Internship Offer Letter
          </div>

          <div style="font-size:16px;line-height:1.6;margin-bottom:30px;">
            <strong>Date:</strong> ${issueDate}
          </div>

          <div style="font-size:16px;line-height:1.6;margin-bottom:25px;text-align:justify;">
            <strong>Dear ${name},</strong><br><br>
            We are pleased to offer you an <strong>Internship opportunity</strong> at <strong>${company.company_name||'RORIRI Software Solutions'}</strong>. We appreciate your enthusiasm and potential and believe this internship will provide you with valuable industry experience.
          </div>

          <div style="font-size:16px;line-height:1.6;margin-bottom:25px;">
            <strong>Internship Details:</strong>
            <ul style="margin-top:10px;padding-left:25px;list-style-type:disc;">
              <li style="margin-bottom:6px;"><strong>Position:</strong> ${position}</li>
              <li style="margin-bottom:6px;"><strong>Start Date:</strong> ${startDate}</li>
              <li style="margin-bottom:6px;"><strong>Duration:</strong> ${duration}</li>
              <li style="margin-bottom:6px;"><strong>Location:</strong> Roriri Software Solution Pvt.Ltd, Nallanathapuram, Kalakad</li>
              <li style="margin-bottom:6px;"><strong>Stipend:</strong> Unpaid Internship</li>
            </ul>
          </div>

          <div style="font-size:16px;line-height:1.6;margin-bottom:25px;">
            <strong>Internship Terms & Future Opportunities:</strong>
            <ul style="margin-top:10px;padding-left:25px;list-style-type:disc;">
              <li style="margin-bottom:6px;">During the internship, you will work on <strong>${position}</strong>.</li>
              <li style="margin-bottom:6px;">Your <strong>performance will be evaluated</strong> during the internship period.</li>
              <li style="margin-bottom:6px;">Upon successful completion of the internship, based on your performance and company requirements, we may offer you a <strong>full-time position</strong> with a fixed salary.</li>
            </ul>
          </div>

          <div style="font-size:16px;line-height:1.6;margin-bottom:30px;">
            We are excited to have you as part of our team and look forward to seeing your contributions.<br><br>
            <strong>Congratulations once again, and welcome to Roriri Software Solution Pvt.Ltd,</strong>
          </div>

          <div style="margin-top:40px;font-size:16px;line-height:1.5;">
            <strong>Best regards,</strong><br><br><br><br>
            <strong>Ragupathi</strong><br>
            <strong>Chief Executive Officer (CEO)</strong><br>
            Roriri Software Solutions
          </div>
        </div>
      </div>
    `;
  }
JS;

$content = str_replace($internshipGeneratorOld, $internshipGeneratorNew, $content);

// 6. Wrap all other letters and certificates in the print-bg and print-content wrapper too, if letterhead is active.
// Let's create a regex to wrap the existing templates. Actually, it might be safer to inject this directly in printCert and printLetter at the top level!
// In `printCert()`:
// `$('printArea').innerHTML = html;`
// `$('printArea').style.display = 'block';`
$printAreaAssignRegex = "/\\$\\('printArea'\\)\.innerHTML = html;/s";
$printAreaWrapper = <<<'JS'
  let bgImg = company.letterhead_image ? `<img src="${company.letterhead_image}" class="print-bg">` : '';
  if (company.letterhead_image && type !== 'internship') { // internship already has it wrapped
    html = `<div class="print-page">${bgImg}<div class="print-content" style="padding-top:120px; padding-bottom:80px;">${html}</div></div>`;
  } else if (type !== 'internship') {
    html = `<div class="print-page"><div class="print-content" style="padding:40px;">${html}</div></div>`;
  }
  $('printArea').innerHTML = html;
JS;
// This replaces `$('printArea').innerHTML = html;` in BOTH printCert and printLetter.
// But wait, `type !== 'internship'` uses `type`. `printCert` does not define `type`. `printCert` only defines `html`. Wait, `printCert` takes `(cert)` as param, and `type = cert.cert_type`. Oh wait, `printCert` doesn't define `type`. It defines `let c = cert;`.
// Let's modify printCert and printLetter separately using specific string replacements.

file_put_contents($file, $content);
echo "index.php updated with letterhead upload and internship template.\n";
?>
