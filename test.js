
// ══════════════════════════════════════════════════════════
// GLOBALS
// ══════════════════════════════════════════════════════════
const API = 'api/handler.php';
let currentPage = 'dashboard';
let company = {};
let deleteCallback = null;

// ══════════════════════════════════════════════════════════
// UTILITIES
// ══════════════════════════════════════════════════════════
const $ = id => document.getElementById(id);
const fmt = d => d ? new Date(d).toLocaleDateString('en-IN',{day:'2-digit',month:'short',year:'numeric'}) : '—';
const fmtFull = d => d ? new Date(d).toLocaleDateString('en-IN',{day:'2-digit',month:'long',year:'numeric'}) : '';

function toast(msg, type='success') {
  const t = document.createElement('div');
  const icon = type==='success'?'✅':type==='error'?'❌':'ℹ️';
  t.className = `toast toast-${type}`;
  t.innerHTML = `<span>${icon}</span>${msg}`;
  $('toastContainer').appendChild(t);
  setTimeout(()=>t.remove(), 3500);
}

async function api(action, method='GET', body=null) {
  const opts = { method, credentials:'include', headers:{'Content-Type':'application/json'} };
  if (body) opts.body = JSON.stringify(body);
  const url = `${API}?action=${action}`;
  const res = await fetch(url, opts);
  return res.json();
}

function openModal(id) { $(id).classList.add('open') }
function closeModal(id) { $(id).classList.remove('open') }

function confirmDelete(callback) {
  deleteCallback = callback;
  openModal('deleteModal');
  $('confirmDeleteBtn').onclick = () => { closeModal('deleteModal'); callback(); };
}

// Date display
$('topDate').textContent = new Date().toLocaleDateString('en-IN',{weekday:'long',day:'2-digit',month:'long',year:'numeric'});

// ══════════════════════════════════════════════════════════
// AUTH — Direct Dashboard (auto-login)
// ══════════════════════════════════════════════════════════
async function doLogout() {
  await api('logout','POST');
  location.reload();
}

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

  // Update letterhead
  const letterheadPath = company.letterhead_image ? company.letterhead_image + '?t=' + new Date().getTime() : '';
  if (letterheadPath) {
    $('settingsLetterheadPreview').innerHTML = `<img src="${letterheadPath}" style="width:100%; height:100%; object-fit:cover;">`;
    $('removeLetterheadBtn').style.display = 'block';
  } else {
    $('settingsLetterheadPreview').innerHTML = '<span class="material-icons-outlined" style="color:var(--text3);">description</span>';
    $('removeLetterheadBtn').style.display = 'none';
  }
}

// Auto-load on start
async function initApp() {
  const r = await api('me');
  if (r && r.id) {
    company = r;
    updateSidebarInfo();
  }
  navigate('dashboard');
}
initApp();

// ══════════════════════════════════════════════════════════
// NAVIGATION
// ══════════════════════════════════════════════════════════
function toggleNav(key) {
  const sub = $(`sub-${key}`);
  const nav = $(`nav-${key}`);
  const isOpen = sub.classList.contains('open');
  document.querySelectorAll('.nav-sub').forEach(s=>s.classList.remove('open'));
  document.querySelectorAll('.nav-item').forEach(n=>n.classList.remove('open'));
  if (!isOpen) { sub.classList.add('open'); nav.classList.add('open'); }
}

function toggleSidebar() {
  $('sidebar').classList.toggle('open');
}

const PAGE_TITLES = {
  'dashboard':'Dashboard',
  'cert-intern':'Intern Certificates',
  'cert-employee':'Course Completion',
  'cert-iv':'IV Certificates',
  'letter-internship':'Internship Letters',
  'letter-offer':'Offer Letters',
  'letter-relieving':'Relieving Letters',
  'letter-experience':'Experience Letters',
  'letter-bonafide':'Bonafide Letters',
  'letter-employee-offer':'Employee Offer Letters',
  'letter-completion':'Completion Letters',
  'letter-payslip':'Pay Slip (Previous 3 Months)',
  'report-certificates':'Certificate Reports',
  'report-letters':'Letter Reports',
  'settings':'Company Settings',
};

function navigate(page) {
  currentPage = page;
  $('pageTitle').textContent = PAGE_TITLES[page] || page;
  document.querySelectorAll('.nav-item,.nav-sub-item').forEach(n=>n.classList.remove('active'));

  // Highlight active
  document.querySelectorAll('.nav-sub-item').forEach(n => {
    if(n.getAttribute('onclick')===`navigate('${page}')`) n.classList.add('active');
  });
  document.querySelectorAll('.nav-item').forEach(n => {
    if(n.getAttribute('onclick')===`navigate('${page}')`) n.classList.add('active');
  });

  const c = $('pageContent');
  c.innerHTML = '<div class="loading" style="margin:80px auto;width:fit-content"><span></span><span></span><span></span></div>';

  if (page==='dashboard') renderDashboard();
  else if (page.startsWith('cert-')) renderCertificates(page.replace('cert-',''));
  else if (page.startsWith('letter-')) renderLetters(page.replace('letter-',''));
  else if (page==='report-certificates') renderReportCerts();
  else if (page==='report-letters') renderReportLetters();
  else if (page==='settings') renderSettings();
}

// ══════════════════════════════════════════════════════════
// DASHBOARD
// ══════════════════════════════════════════════════════════
async function renderDashboard() {
  const stats = await api('stats');
  const certMap = {}, letterMap = {};
  (stats.cert_stats||[]).forEach(x=>certMap[x.type]=x.count);
  (stats.letter_stats||[]).forEach(x=>letterMap[x.type]=x.count);

  const totalDocs = (stats.total_certs||0)+(stats.total_letters||0);

  $('pageContent').innerHTML = `
    <div class="welcome-banner" style="display:flex; align-items:center; gap:24px;">\n      ${company.company_logo ? `<div style="width:80px;height:80px;border-radius:16px;background:#fff;padding:8px;box-shadow:0 8px 24px rgba(0,0,0,0.2);"><img src="${company.company_logo}" style="width:100%;height:100%;object-fit:contain;"></div>` : ''}\n      <div>
      <h2>Welcome back, ${company.username || 'Admin'}!</h2>
      <p>${company.company_name || 'Company'} — Management Portal</p>
      </div>
    </div>

    <div class="stats-grid">
      <div class="stat-card blue" onclick="navigate('cert-intern')">
        <div class="sc-icon">🎓</div>
        <div class="sc-label">Intern Certificates</div>
        <div class="sc-value">${certMap.intern||0}</div>
        <div class="sc-sub">Click to manage</div>
      </div>
      <div class="stat-card gold" onclick="navigate('cert-employee')">
        <div class="sc-icon">🏆</div>
        <div class="sc-label">Course Completion</div>
        <div class="sc-value">${certMap.employee||0}</div>
        <div class="sc-sub">Click to manage</div>
      </div>
      <div class="stat-card purple" onclick="navigate('cert-iv')">
        <div class="sc-icon">🔍</div>
        <div class="sc-label">IV Certificates</div>
        <div class="sc-value">${certMap.iv||0}</div>
        <div class="sc-sub">Click to manage</div>
      </div>
      <div class="stat-card green" onclick="navigate('letter-internship')">
        <div class="sc-icon">📝</div>
        <div class="sc-label">Internship Letters</div>
        <div class="sc-value">${letterMap.internship||0}</div>
        <div class="sc-sub">Click to manage</div>
      </div>
      <div class="stat-card teal" onclick="navigate('letter-offer')">
        <div class="sc-icon">📨</div>
        <div class="sc-label">Offer Letters</div>
        <div class="sc-value">${letterMap.offer||0}</div>
        <div class="sc-sub">Click to manage</div>
      </div>
      <div class="stat-card red" onclick="navigate('letter-relieving')">
        <div class="sc-icon">📋</div>
        <div class="sc-label">Relieving Letters</div>
        <div class="sc-value">${letterMap.relieving||0}</div>
        <div class="sc-sub">Click to manage</div>
      </div>
      <div class="stat-card rose" onclick="navigate('letter-experience')">
        <div class="sc-icon">⭐</div>
        <div class="sc-label">Experience Letters</div>
        <div class="sc-value">${letterMap.experience||0}</div>
        <div class="sc-sub">Click to manage</div>
      </div>
      <div class="stat-card purple" onclick="navigate('letter-payslip')">
        <div class="sc-icon">💰</div>
        <div class="sc-label">Pay Slips</div>
        <div class="sc-value">${letterMap.payslip||0}</div>
        <div class="sc-sub">Click to manage</div>
      </div>
    </div>


  `;
}

// ══════════════════════════════════════════════════════════
// CERTIFICATES
// ══════════════════════════════════════════════════════════
const CERT_LABELS = {intern:'Intern',employee:'Course Completion',iv:'Industrial Visit'};
const CERT_COLORS = {intern:'blue',employee:'gold',iv:'purple'};

async function renderCertificates(type) {
  const data = await api(`get_certificates&type=${type}`);
  const label = CERT_LABELS[type];
  const color = CERT_COLORS[type];

  $('pageContent').innerHTML = `
    <div class="table-card">
      <div class="table-header">
        <h3>${label} Certificates <span class="badge badge-${color}" style="margin-left:10px">${data.length} records</span></h3>
        <div class="table-toolbar">
          <div class="search-box">
            <span>🔍</span>
            <input type="text" id="certSearch" placeholder="Search by name..." oninput="filterTable('certTable',this.value)">
          </div>
          <button class="btn btn-export btn-sm" onclick="exportExcel('certTable','${label}_Certificates')">📊 Excel</button>
          <button class="btn btn-primary" onclick="openCertModal('${type}')">➕ New Certificate</button>
        </div>
      </div>
      <div style="overflow-x:auto">
      <table id="certTable">
        <thead><tr>
          <th>#</th><th>Recipient Name</th><th>Position</th><th>Department</th>
          <th>Duration</th><th>Issue Date</th><th>Performance</th><th>Actions</th>
        </tr></thead>
        <tbody>
          ${data.length===0?`<tr><td colspan="8"><div class="empty-state"><div class="empty-icon">📭</div><p>No ${label} certificates yet. Click "New Certificate" to create one.</p></div></td></tr>`
          :data.map((r,i)=>`
            <tr>
              <td><span style="color:var(--text3);font-size:0.82rem;font-family:'JetBrains Mono',monospace">${String(i+1).padStart(3,'0')}</span></td>
              <td><strong>${r.recipient_name}</strong></td>
              <td><span class="badge badge-${color}">${r.position}</span></td>
              <td>${r.department||'—'}</td>
              <td>${r.duration||'—'}</td>
              <td>${fmt(r.issue_date)}</td>
              <td>${r.performance?`<span class="badge badge-green">${r.performance}</span>`:'—'}</td>
              <td>
                <div class="table-actions">
                  <button class="btn btn-ghost btn-sm" onclick="printCert(${JSON.stringify(r).replace(/"/g,'&quot;')})">🖨️ Print</button>
                  <button class="btn btn-ghost btn-sm" onclick="editCert(${JSON.stringify(r).replace(/"/g,'&quot;')})">✏️ Edit</button>
                  <button class="btn btn-danger btn-sm" onclick="deleteCert(${r.id},'${type}')">🗑️</button>
                </div>
              </td>
            </tr>`).join('')}
        </tbody>
      </table>
      </div>
    </div>
  `;
}

function filterTable(tableId, query) {
  const rows = document.querySelectorAll(`#${tableId} tbody tr`);
  const q = query.toLowerCase();
  rows.forEach(r => {
    r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
}

function openCertModal(type, data=null) {
  $('certModalTitle').textContent = data ? 'Edit Certificate' : `New ${CERT_LABELS[type]||type} Certificate`;
  $('certTypeHidden').value = type;
  $('certId').value = data?.id||'';
  $('certName').value = data?.recipient_name||'';
  $('certPosition').value = data?.position||'';
  $('certDepartment').value = data?.department||'';
  $('certIssueDate').value = data?.issue_date||new Date().toISOString().split('T')[0];
  $('certStartDate').value = data?.start_date||'';
  $('certEndDate').value = data?.end_date||'';
  $('certDuration').value = data?.duration||'';
  $('certPerformance').value = data?.performance||'';
  $('certNotes').value = data?.extra_notes||'';
  openModal('certModal');
}

function editCert(r) { openCertModal(r.cert_type, r); }

async function saveCertificate() {
  const name = $('certName').value.trim();
  const pos = $('certPosition').value.trim();
  const date = $('certIssueDate').value;
  if (!name||!pos||!date) { toast('Please fill required fields','error'); return; }
  const body = {
    id: $('certId').value||null,
    cert_type: $('certTypeHidden').value,
    recipient_name: name, position: pos,
    department: $('certDepartment').value,
    issue_date: date,
    start_date: $('certStartDate').value||null,
    end_date: $('certEndDate').value||null,
    duration: $('certDuration').value,
    performance: $('certPerformance').value,
    extra_notes: $('certNotes').value,
  };
  const r = await api('save_certificate','POST',body);
  if (r.success) {
    toast('Certificate saved!');
    closeModal('certModal');
    navigate(currentPage);
  } else toast(r.error||'Error saving','error');
}

async function deleteCert(id, type) {
  confirmDelete(async()=>{
    const r = await api('delete_certificate','POST',{id});
    if (r.success) { toast('Deleted!'); navigate(currentPage); }
    else toast('Error deleting','error');
  });
}

// ══════════════════════════════════════════════════════════
// LETTERS
// ══════════════════════════════════════════════════════════
const LETTER_LABELS = {
  internship: 'Internship',
  offer: 'Offer',
  relieving: 'Relieving',
  experience: 'Experience',
  bonafide: 'Bonafide',
  'employee-offer': 'Employee Offer',
  completion: 'Completion',
  payslip: 'Pay Slip'
};
const LETTER_COLORS = {
  internship: 'blue',
  offer: 'gold',
  relieving: 'red',
  experience: 'purple',
  bonafide: 'teal',
  'employee-offer': 'green',
  completion: 'rose',
  payslip: 'gold'
};

async function renderLetters(type) {
  const data = await api(`get_letters&type=${type}`);
  const label = LETTER_LABELS[type];
  const color = LETTER_COLORS[type];

  $('pageContent').innerHTML = `
    <div class="table-card">
      <div class="table-header">
        <h3>${label} Letters <span class="badge badge-${color}" style="margin-left:10px">${data.length} records</span></h3>
        <div class="table-toolbar">
          <div class="search-box">
            <span>🔍</span>
            <input type="text" id="letterSearch" placeholder="Search by name..." oninput="filterTable('letterTable',this.value)">
          </div>
          <button class="btn btn-export btn-sm" onclick="exportExcel('letterTable','${label}_Letters')">📊 Excel</button>
          <button class="btn btn-primary" onclick="openLetterModal('${type}')">➕ New Letter</button>
        </div>
      </div>
      <div style="overflow-x:auto">
      <table id="letterTable">
        <thead><tr>
          <th>#</th><th>Recipient Name</th><th>Position</th><th>Department</th>
          <th>Issue Date</th><th>Duration</th><th>Actions</th>
        </tr></thead>
        <tbody>
          ${data.length===0?`<tr><td colspan="7"><div class="empty-state"><div class="empty-icon">📭</div><p>No ${label} letters yet. Click "New Letter" to create one.</p></div></td></tr>`
          :data.map((r,i)=>`
            <tr>
              <td><span style="color:var(--text3);font-size:0.82rem;font-family:'JetBrains Mono',monospace">${String(i+1).padStart(3,'0')}</span></td>
              <td><strong>${r.recipient_name}</strong></td>
              <td><span class="badge badge-${color}">${r.position}</span></td>
              <td>${r.department||'—'}</td>
              <td>${fmt(r.issue_date)}</td>
              <td>${r.duration||'—'}</td>
              <td>
                <div class="table-actions">
                  <button class="btn btn-ghost btn-sm" onclick="printLetter(${JSON.stringify(r).replace(/"/g,'&quot;')})">🖨️ Print</button>
                  <button class="btn btn-ghost btn-sm" onclick="editLetter(${JSON.stringify(r).replace(/"/g,'&quot;')})">✏️ Edit</button>
                  <button class="btn btn-danger btn-sm" onclick="deleteLetter(${r.id},'${type}')">🗑️</button>
                </div>
              </td>
            </tr>`).join('')}
        </tbody>
      </table>
      </div>
    </div>
  `;
}

function openLetterModal(type, data=null) {
  $('letterModalTitle').textContent = data ? 'Edit Letter' : `New ${LETTER_LABELS[type]||type} Letter`;
  $('letterTypeHidden').value = type;
  $('letterId').value = data?.id||'';
  $('letterName').value = data?.recipient_name||'';
  $('letterPosition').value = data?.position||'';
  $('letterDepartment').value = data?.department||'';
  $('letterIssueDate').value = data?.issue_date||new Date().toISOString().split('T')[0];
  $('letterStartDate').value = data?.start_date||'';
  $('letterEndDate').value = data?.end_date||'';
  $('letterSalary').value = data?.salary||'';
  $('letterCTC').value = data?.ctc||'';
  $('letterDuration').value = data?.duration||'';
  $('letterNotes').value = data?.extra_notes||'';
  $('letterSignatory').value = data?.signatory||'ragupathi';
  $('salaryFieldRow').style.display = (type==='salary'||type==='employee'||type==='employee-offer'||type==='offer'||type==='payslip') ? '' : 'none';
  openModal('letterModal');
}

function editLetter(r) { openLetterModal(r.letter_type, r); }

async function saveLetter() {
  const name = $('letterName').value.trim();
  const pos = $('letterPosition').value.trim();
  const date = $('letterIssueDate').value;
  if (!name||!pos||!date) { toast('Please fill required fields','error'); return; }
  const body = {
    id: $('letterId').value||null,
    letter_type: $('letterTypeHidden').value,
    recipient_name: name, position: pos,
    department: $('letterDepartment').value,
    issue_date: date,
    start_date: $('letterStartDate').value||null,
    end_date: $('letterEndDate').value||null,
    salary: $('letterSalary').value,
    ctc: $('letterCTC').value,
    duration: $('letterDuration').value,
    extra_notes: $('letterNotes').value,
  };
  const r = await api('save_letter','POST',body);
  if (r.success) {
    toast('Letter saved!');
    closeModal('letterModal');
    navigate(currentPage);
  } else toast(r.error||'Error saving','error');
}

async function deleteLetter(id, type) {
  confirmDelete(async()=>{
    const r = await api('delete_letter','POST',{id});
    if (r.success) { toast('Deleted!'); navigate(currentPage); }
    else toast('Error deleting','error');
  });
}

// ══════════════════════════════════════════════════════════
// PRINT FUNCTIONS
// ══════════════════════════════════════════════════════════
function printCert(r) {
  const typeLabel = {intern:'Internship',employee:'Course Completion',iv:'Industrial Visit'}[r.cert_type]||r.cert_type;
  const html = `
<div class="cert-template">
  <div class="cert-border-outer"></div>
  <div class="cert-border-inner"></div>
  <div class="cert-corner tl"></div><div class="cert-corner tr"></div>
  <div class="cert-corner bl"></div><div class="cert-corner br"></div>
  ${company.company_logo ? `<div style="text-align:center; margin-bottom:15px;"><img src="${company.company_logo}" style="max-height:80px; max-width:200px; object-fit:contain;"></div>` : ''}\n  <div class="cert-org-name">${company.company_name||'Company Name'}</div>
  <div class="cert-org-sub">${company.company_address||''}</div>
  <div class="cert-of-label">Certificate of</div>
  <div class="cert-title">${typeLabel}</div>
  <div class="cert-body">
    This is to certify that
    <div class="cert-name">${r.recipient_name}</div>
    has successfully ${r.cert_type==='iv'?'completed an Industrial Visit':r.cert_type==='employee'?'completed their course':'completed their '+typeLabel} at <strong>${company.company_name||'our organization'}</strong>
    ${r.position?`in the capacity of <strong>${r.position}</strong>`:''}
    ${r.department?`in the <strong>${r.department}</strong> department`:''}
    ${r.start_date&&r.end_date?`<br>from <strong>${fmtFull(r.start_date)}</strong> to <strong>${fmtFull(r.end_date)}</strong>`:''}
    ${r.duration?`<br>for a period of <strong>${r.duration}</strong>`:''}
    ${r.performance?`<br><br>Performance has been rated as <strong style="color:#1a3a6e">${r.performance}</strong>.`:''}
    ${r.extra_notes?`<br><br>${r.extra_notes}`:''}
  </div>
  <div class="cert-footer">
    <div style="font-size:0.78rem;color:#777">
      <div>Date: <strong>${fmtFull(r.issue_date)}</strong></div>
      ${company.company_phone?`<div>${company.company_phone}</div>`:''}
    </div>
    <div class="cert-sig">
      <div class="sig-line"></div>
      <div class="sig-label">Authorized Signatory</div>
      <div style="font-size:0.75rem;color:#888;margin-top:2px">${company.company_name||''}</div>
    </div>
  </div>
</div>`;
  showPrint('Certificate — '+r.recipient_name, html);
}

function printLetter(r) {
  const typeLabel = {
    internship: 'Internship Offer',
    offer: 'Offer',
    relieving: 'Relieving',
    experience: 'Experience',
    bonafide: 'Bonafide',
    'employee-offer': 'Employee Offer',
    completion: 'Completion',
    payslip: 'Pay Slip'
  }[r.letter_type] || r.letter_type;
  const refNo = `REF/${new Date().getFullYear()}/${String(r.id).padStart(4,'0')}`;

  let html = '';

  if (r.letter_type === 'internship') {
    // Exact requested format for Internship Letter
    let sigName = 'Ragupathi';
    let sigTitle = 'Chief Executive Officer (CEO)';
    let sigCompany = 'Roriri Software Solutions';
    if (r.signatory === 'gideon') {
      sigName = 'Gideon James Samuel';
      sigTitle = 'Director,';
      sigCompany = 'Roriri Software Solutions.';
    }

    html = `
      <div style="font-family:'Times New Roman',serif; color:#000;">
        <div style="text-align:center;font-size:20px;font-weight:bold;margin-bottom:40px;">
          Internship Offer Letter
        </div>

        <div style="font-size:16px;line-height:1.6;margin-bottom:30px;">
          <strong>Date:</strong> ${fmtFull(r.issue_date)}
        </div>

        <div style="font-size:16px;line-height:1.6;margin-bottom:25px;text-align:justify;">
          <strong>Dear ${r.recipient_name} ,</strong><br><br>
          We are pleased to offer you an <strong>Internship opportunity</strong> at <strong>RORIRI Software Solutions</strong> . We appreciate your enthusiasm and potential and believe this internship will provide you with valuable industry experience.
        </div>

        <div style="font-size:16px;line-height:1.6;margin-bottom:25px;">
          <strong>Internship Details:</strong>
          <ul style="margin-top:10px;padding-left:25px;list-style-type:disc;">
            <li style="margin-bottom:6px;"><strong>Position:</strong> ${r.position}</li>
            <li style="margin-bottom:6px;"><strong>Start Date:</strong> ${fmtFull(r.start_date)}</li>
            <li style="margin-bottom:6px;"><strong>Duration:</strong> ${r.duration || '3 Month'}</li>
            <li style="margin-bottom:6px;"><strong>Location:</strong> Roriri Software Solution Pvt.Ltd, Nallanathapuram, Kalakad</li>
            <li style="margin-bottom:6px;"><strong>Stipend:</strong> Unpaid Internship</li>
          </ul>
        </div>

        <div style="font-size:16px;line-height:1.6;margin-bottom:25px;">
          <strong>Internship Terms & Future Opportunities:</strong>
          <ul style="margin-top:10px;padding-left:25px;list-style-type:disc;">
            <li style="margin-bottom:6px;">During the internship, you will work on <strong>${r.position}</strong>.</li>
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
          <strong>${sigName}</strong><br>
          <strong>${sigTitle}</strong><br>
          <strong>${sigCompany}</strong>
        </div>
      </div>
    `;
  } else {
    // All other letters
    let bodyContent = '';
    if (r.letter_type === 'offer') {
      bodyContent = `<p>Dear <span class="highlight">${r.recipient_name}</span>,</p>
      <p>We are pleased to offer you the position of <span class="highlight">${r.position}</span>${r.department ? ` in the <span class="highlight">${r.department}</span> Department` : ''} at <span class="highlight">${company.company_name || 'our organization'}</span>.</p>
      ${r.start_date ? `<p>Your employment will commence on <span class="highlight">${fmtFull(r.start_date)}</span>.</p>` : ''}
      ${r.salary ? `<p>We are pleased to offer you a monthly salary of <span class="highlight">${r.salary}</span>${r.ctc ? ` (CTC: <span class="highlight">${r.ctc}</span> per annum)` : ''}.</p>` : ''}
      <p>Please review and sign this offer letter to signify your acceptance of the terms of employment.</p>
      ${r.extra_notes ? `<p>${r.extra_notes}</p>` : ''}`;
    } else if (r.letter_type === 'relieving') {
      bodyContent = `<p>Dear <span class="highlight">${r.recipient_name}</span>,</p>
      <p>This is to confirm that you have been relieved of your duties as <span class="highlight">${r.position}</span>${r.department ? ` in the <span class="highlight">${r.department}</span> Department` : ''} at <span class="highlight">${company.company_name || 'our organization'}</span>.</p>
      ${r.start_date && r.end_date ? `<p>Your tenure with the organization was from <span class="highlight">${fmtFull(r.start_date)}</span> to <span class="highlight">${fmtFull(r.end_date)}</span>.</p>` : ''}
      <p>We confirm that all company assets have been returned and your final settlement has been completed successfully.</p>
      <p>We appreciate your contributions during your time with us and wish you the best in your future endeavors.</p>
      ${r.extra_notes ? `<p>${r.extra_notes}</p>` : ''}`;
    } else if (r.letter_type === 'experience') {
      bodyContent = `<p>Dear <span class="highlight">${r.recipient_name}</span>,</p>
      <p>This is to certify that <span class="highlight">${r.recipient_name}</span> was employed with <span class="highlight">${company.company_name || 'our organization'}</span> as a <span class="highlight">${r.position}</span>${r.department ? ` in the <span class="highlight">${r.department}</span> Department` : ''}.</p>
      ${r.start_date && r.end_date ? `<p>The period of employment was from <span class="highlight">${fmtFull(r.start_date)}</span> to <span class="highlight">${fmtFull(r.end_date)}</span>.</p>` : ''}
      <p>During their tenure, they have demonstrated great dedication, technical competency, and professional behavior. They leave us of their own accord.</p>
      <p>We wish them all the success in their future career.</p>
      ${r.extra_notes ? `<p>${r.extra_notes}</p>` : ''}`;
    } else if (r.letter_type === 'bonafide') {
      bodyContent = `<p><strong>TO WHOMSOEVER IT MAY CONCERN</strong></p>
      <p>This is to certify that <span class="highlight">${r.recipient_name}</span> is a bonafide employee of <span class="highlight">${company.company_name || 'our organization'}</span>, working as a <span class="highlight">${r.position}</span>${r.department ? ` in the <span class="highlight">${r.department}</span> Department` : ''}.</p>
      ${r.start_date ? `<p>They have been working with us since <span class="highlight">${fmtFull(r.start_date)}</span>.</p>` : ''}
      <p>According to our company records, their conduct and character have been consistently good.</p>
      <p>This certificate is issued upon the request of the employee for official purposes.</p>
      ${r.extra_notes ? `<p>${r.extra_notes}</p>` : ''}`;
    } else if (r.letter_type === 'employee-offer') {
      bodyContent = `<p>Dear <span class="highlight">${r.recipient_name}</span>,</p>
      <p>We are delighted to offer you employment as <span class="highlight">${r.position}</span>${r.department ? ` in the <span class="highlight">${r.department}</span> Department` : ''} with <span class="highlight">${company.company_name || 'our company'}</span>.</p>
      ${r.start_date ? `<p>Your joining date is scheduled to be <span class="highlight">${fmtFull(r.start_date)}</span>.</p>` : ''}
      ${r.salary ? `<p>Your monthly gross salary will be <span class="highlight">${r.salary}</span> with an annual CTC of <span class="highlight">${r.ctc || 'N/A'}</span>.</p>` : ''}
      <p>We believe your skills and experience will be a valuable addition to our team. Welcome aboard!</p>
      ${r.extra_notes ? `<p>${r.extra_notes}</p>` : ''}`;
    } else if (r.letter_type === 'completion') {
      bodyContent = `<p>Dear <span class="highlight">${r.recipient_name}</span>,</p>
      <p>This is to certify that <span class="highlight">${r.recipient_name}</span> has successfully completed their tenure as <span class="highlight">${r.position}</span>${r.department ? ` in the <span class="highlight">${r.department}</span> Department` : ''} at <span class="highlight">${company.company_name || 'our organization'}</span>.
      ${r.start_date && r.end_date ? `The period of service was from <span class="highlight">${fmtFull(r.start_date)}</span> to <span class="highlight">${fmtFull(r.end_date)}</span>.` : ''}
      ${r.duration ? `Total duration: <span class="highlight">${r.duration}</span>.` : ''}</p>
      <p>During this period, ${r.recipient_name} has demonstrated professionalism and dedication. We wish them the very best in their future endeavours.</p>
      ${r.extra_notes ? `<p>${r.extra_notes}</p>` : ''}`;
    } else if (r.letter_type === 'payslip') {
      const grossSalVal = r.salary ? parseFloat(r.salary.replace(/[^0-9.]/g, '')) || 0 : 0;
      const basicSalVal = Math.round(grossSalVal / 1.5);
      const hraVal = Math.round(basicSalVal * 0.4);
      const specialVal = grossSalVal - basicSalVal - hraVal;

      const formattedBasic = grossSalVal > 0 ? '₹' + basicSalVal.toLocaleString('en-IN') : r.salary || '—';
      const hra = grossSalVal > 0 ? '₹' + hraVal.toLocaleString('en-IN') : '—';
      const allowances = grossSalVal > 0 ? '₹' + specialVal.toLocaleString('en-IN') : '—';
      
      let pfAmountVal = Math.round(basicSalVal * 0.05);
      if (r.pf_amount && !isNaN(parseFloat(r.pf_amount))) {
        pfAmountVal = parseFloat(r.pf_amount);
      }
      const totalDeductions = grossSalVal > 0 || pfAmountVal > 0 ? '₹' + pfAmountVal.toLocaleString('en-IN') : '—';
      const netPay = grossSalVal > 0 ? '₹' + (grossSalVal - pfAmountVal).toLocaleString('en-IN') : '—';
      
      bodyContent = `<p>Dear <span class="highlight">${r.recipient_name}</span>,</p>
      <p>This is the official Pay Slip summary for the previous three (3) months prior to <span class="highlight">${fmtFull(r.issue_date)}</span> as <span class="highlight">${r.position}</span>${r.department ? ` in the <span class="highlight">${r.department}</span> Department` : ''} at <span class="highlight">${company.company_name || 'our organization'}</span>.</p>
      
      <table style="width:100%; border-collapse:collapse; margin:20px 0; font-size:0.88rem; border:1px solid #1a3a6e;">
        <thead>
          <tr style="background:#1a3a6e; color:#fff;">
            <th style="padding:10px; border:1px solid #1a3a6e; text-align:left;">Earnings Description</th>
            <th style="padding:10px; border:1px solid #1a3a6e; text-align:right;">Amount (Monthly)</th>
            <th style="padding:10px; border:1px solid #1a3a6e; text-align:left;">Deductions</th>
            <th style="padding:10px; border:1px solid #1a3a6e; text-align:right;">Amount (Monthly)</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td style="padding:10px; border:1px solid #ddd;">Basic Salary</td>
            <td style="padding:10px; border:1px solid #ddd; text-align:right;">${formattedBasic}</td>
            <td style="padding:10px; border:1px solid #ddd;">PF / Professional Tax</td>
            <td style="padding:10px; border:1px solid #ddd; text-align:right;">${totalDeductions}</td>
          </tr>
          <tr>
            <td style="padding:10px; border:1px solid #ddd;">House Rent Allowance (HRA)</td>
            <td style="padding:10px; border:1px solid #ddd; text-align:right;">${hra}</td>
            <td style="padding:10px; border:1px solid #ddd;">Other Deductions</td>
            <td style="padding:10px; border:1px solid #ddd; text-align:right;">₹0</td>
          </tr>
          <tr>
            <td style="padding:10px; border:1px solid #ddd;">Special Allowances</td>
            <td style="padding:10px; border:1px solid #ddd; text-align:right;">${allowances}</td>
            <td style="padding:10px; border:1px solid #ddd; font-weight:bold;">Total Deductions</td>
            <td style="padding:10px; border:1px solid #ddd; text-align:right; font-weight:bold;">${totalDeductions}</td>
          </tr>
          <tr style="background:#f4f6f9; font-weight:bold;">
            <td style="padding:10px; border:1px solid #1a3a6e;">Gross Earnings</td>
            <td style="padding:10px; border:1px solid #1a3a6e; text-align:right;">${netPay}</td>
            <td style="padding:10px; border:1px solid #1a3a6e;">Net Take-Home Pay</td>
            <td style="padding:10px; border:1px solid #1a3a6e; text-align:right; color:#1a3a6e;">${netPay}</td>
          </tr>
        </tbody>
      </table>
      <p style="font-size:0.82rem; color:#555; font-style:italic;">* The above salary has been successfully credited to your bank account of record for the past 3 consecutive months.</p>
      ${r.extra_notes ? `<p>${r.extra_notes}</p>` : ''}`;
    }

    html = `
  <div class="letter-template">
    <div class="letter-watermark"><span>${company.company_name||'COMPANY'}</span></div>
    <div class="letter-content-wrap">
      <div class="letter-header">
        <div class="letter-company-info">
          <h2>${company.company_name||'Company Name'}</h2>
          <p>${company.company_tagline||''}</p>
          <p style="margin-top:4px;font-size:0.75rem">${company.company_address||''}</p>
          <p style="font-size:0.75rem">${company.company_phone||''} ${company.company_email?'| '+company.company_email:''}</p>
        </div>
        ${company.company_logo ? `<div style="width:80px; height:80px; display:flex; justify-content:flex-end;"><img src="${company.company_logo}" style="max-width:100%; max-height:100%; object-fit:contain;"></div>` : `<div class="letter-logo-box">${(company.company_name||'C')[0]}</div>`}
      </div>
      <div class="letter-ref">
        <div>Ref No: <strong>${refNo}</strong></div>
        <div>Date: <strong>${fmtFull(r.issue_date)}</strong></div>
      </div>
      <div class="letter-subject">${typeLabel.toUpperCase()} LETTER — ${r.recipient_name.toUpperCase()}</div>
      <div class="letter-body">${bodyContent}</div>
      <div class="letter-closing">
        <p>Yours Sincerely,</p>
        <div class="sig-area">
          <div class="sig-name">${company.company_name||'Company'}</div>
          <div style="color:#555;font-size:0.82rem">HR Department</div>
          ${company.company_phone?`<div style="color:#555;font-size:0.82rem">${company.company_phone}</div>`:''}
        </div>
      </div>
    </div>
    <div class="letter-seal">OFFICIAL<br>DOCUMENT<br>${new Date().getFullYear()}</div>
  </div>`;
  }
  showPrint(`${typeLabel} Letter — ${r.recipient_name}`, html);
}

function showPrint(title, html) {
  // Wrap with letterhead if it exists
  if (company.letterhead_image) {
    // If it has a letterhead, we hide the default headers in letters and certs to prevent overlapping
    html = `
      <div class="print-page">
        <img src="${company.letterhead_image}?t=${new Date().getTime()}" class="print-bg">
        <div class="print-content" style="padding: 130px 80px 100px;">
          <style>
            .letter-header { display: none !important; }
            .letter-watermark { display: none !important; }
            .cert-org-name, .cert-org-sub, .cert-border-outer, .cert-border-inner, .cert-corner { display: none !important; }
          </style>
          ${html}
        </div>
      </div>
    `;
  } else {
    // Default fallback wrapper
    html = `
      <div class="print-page">
        <div class="print-content" style="padding: 40px;">
          ${html}
        </div>
      </div>
    `;
  }

  $('printModalTitle').textContent = title;
  $('printContent').innerHTML = html;
  openModal('printModal');
}

function doPrint() {
  const area = $('printArea');
  area.innerHTML = $('printContent').innerHTML;
  area.style.display = 'block';
  window.print();
  setTimeout(()=>{ area.style.display='none'; area.innerHTML=''; }, 1000);
}

// ══════════════════════════════════════════════════════════
// EXPORT PDF (uses html2pdf.js)
// ══════════════════════════════════════════════════════════
function exportPDF() {
  const content = $('printContent');
  const title = $('printModalTitle').textContent || 'Document';
  const opt = {
    margin: 0,
    filename: title.replace(/[^a-zA-Z0-9]/g, '_') + '.pdf',
    image: { type: 'jpeg', quality: 0.98 },
    html2canvas: { scale: 2, useCORS: true },
    jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
  };
  html2pdf().set(opt).from(content).save().then(() => {
    toast('PDF exported successfully!');
  });
}

// ══════════════════════════════════════════════════════════
// EXPORT EXCEL (uses SheetJS/xlsx)
// ══════════════════════════════════════════════════════════
function exportExcel(tableId, filename) {
  const table = document.getElementById(tableId);
  if (!table) { toast('No data to export', 'error'); return; }
  
  // Get headers (skip last column = Actions)
  const headers = [];
  const ths = table.querySelectorAll('thead th');
  ths.forEach((th, i) => {
    if (i < ths.length - 1) headers.push(th.textContent.trim());
  });
  
  // Get data rows
  const rows = [];
  table.querySelectorAll('tbody tr').forEach(tr => {
    if (tr.style.display === 'none') return;
    const cells = tr.querySelectorAll('td');
    if (cells.length <= 1) return; // skip empty state
    const row = [];
    cells.forEach((td, i) => {
      if (i < cells.length - 1) row.push(td.textContent.trim());
    });
    if (row.length) rows.push(row);
  });
  
  if (rows.length === 0) { toast('No records to export', 'error'); return; }
  
  const wsData = [headers, ...rows];
  const ws = XLSX.utils.aoa_to_sheet(wsData);
  
  // Auto-width columns
  const colWidths = headers.map((h, i) => {
    let maxLen = h.length;
    rows.forEach(r => { if (r[i] && r[i].length > maxLen) maxLen = r[i].length; });
    return { wch: maxLen + 4 };
  });
  ws['!cols'] = colWidths;
  
  const wb = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(wb, ws, 'Data');
  XLSX.writeFile(wb, (filename || 'Export') + '.xlsx');
  toast('Excel exported successfully!');
}

// ══════════════════════════════════════════════════════════
// REPORTS
// ══════════════════════════════════════════════════════════
async function renderReportCerts() {
  const data = await api('report_certificates');
  renderReportGrid('Certificate Records', data, [
    {k:'cert_type',l:'Type',r:r=>`<span class="badge badge-${CERT_COLORS[r.cert_type]||'blue'}">${CERT_LABELS[r.cert_type]||r.cert_type}</span>`},
    {k:'recipient_name',l:'Name',r:r=>`<strong>${r.recipient_name}</strong>`},
    {k:'position',l:'Position'},
    {k:'department',l:'Department',r:r=>r.department||'—'},
    {k:'issue_date',l:'Issue Date',r:r=>fmt(r.issue_date)},
    {k:'duration',l:'Duration',r:r=>r.duration||'—'},
    {k:'performance',l:'Performance',r:r=>r.performance?`<span class="badge badge-green">${r.performance}</span>`:'—'},
  ], 'certs', r=>printCert(r));
}

async function renderReportLetters() {
  const data = await api('report_letters');
  renderReportGrid('Letter Records', data, [
    {k:'letter_type',l:'Type',r:r=>`<span class="badge badge-${LETTER_COLORS[r.letter_type]||'blue'}">${LETTER_LABELS[r.letter_type]||r.letter_type}</span>`},
    {k:'recipient_name',l:'Name',r:r=>`<strong>${r.recipient_name}</strong>`},
    {k:'position',l:'Position'},
    {k:'department',l:'Department',r:r=>r.department||'—'},
    {k:'issue_date',l:'Issue Date',r:r=>fmt(r.issue_date)},
    {k:'duration',l:'Duration',r:r=>r.duration||'—'},
  ], 'letters', r=>printLetter(r));
}

function renderReportGrid(title, data, cols, key, onPrint) {
  const types = key==='certs'
    ? [{v:'',l:'All Types'},{v:'intern',l:'Intern'},{v:'employee',l:'Employee'},{v:'iv',l:'IV'}]
    : [{v:'',l:'All Types'},{v:'internship',l:'Internship'},{v:'offer',l:'Offer'},{v:'relieving',l:'Relieving'},{v:'experience',l:'Experience'},{v:'bonafide',l:'Bonafide'},{v:'employee-offer',l:'Employee Offer'},{v:'completion',l:'Completion'},{v:'payslip',l:'Pay Slip'}];

  $('pageContent').innerHTML = `
    <div class="table-card">
      <div class="table-header">
        <h3>${title} <span class="badge badge-blue" style="margin-left:10px" id="reportCount">${data.length} records</span></h3>
        <div class="table-toolbar">
          <div class="search-box">
            <span>🔍</span>
            <input type="text" id="reportSearch" placeholder="Search..." oninput="filterTable('reportTable',this.value)">
          </div>
          <button class="btn btn-export btn-sm" onclick="exportExcel('reportTable','${title.replace(/\s/g,'_')}')">📊 Excel</button>
        </div>
      </div>
      <div style="padding:14px 28px 0;display:flex;gap:10px;flex-wrap:wrap">
        ${types.map(t=>`<button class="filter-chip ${t.v===''?'active':''}" onclick="filterByType(this,'${t.v}','${key}')">${t.l}</button>`).join('')}
      </div>
      <div style="overflow-x:auto;margin-top:10px">
      <table id="reportTable">
        <thead><tr>
          <th>#</th>${cols.map(c=>`<th>${c.l}</th>`).join('')}<th>Action</th>
        </tr></thead>
        <tbody id="reportBody">
          ${renderReportRows(data, cols, onPrint)}
        </tbody>
      </table>
      </div>
    </div>
  `;
  window._reportAll = data;
  window._reportCols = cols;
  window._reportOnPrint = onPrint;
  window._reportKey = key;
}

function renderReportRows(data, cols, onPrint) {
  if (!data.length) return `<tr><td colspan="${cols.length+2}"><div class="empty-state"><div class="empty-icon">📭</div><p>No records found.</p></div></td></tr>`;
  return data.map((r,i)=>`<tr>
    <td><span style="color:var(--text3);font-size:0.82rem;font-family:'JetBrains Mono',monospace">${String(i+1).padStart(3,'0')}</span></td>
    ${cols.map(c=>`<td>${c.r?c.r(r):r[c.k]||'—'}</td>`).join('')}
    <td><button class="btn btn-ghost btn-sm" onclick="window._reportOnPrint(${JSON.stringify(r).replace(/"/g,'&quot;')})">🖨️ Reprint</button></td>
  </tr>`).join('');
}

function filterByType(btn, type, key) {
  document.querySelectorAll('.filter-chip').forEach(b=>b.classList.remove('active'));
  btn.classList.add('active');
  const all = window._reportAll || [];
  const filtered = type ? all.filter(r=>(r.cert_type||r.letter_type)===type) : all;
  $('reportBody').innerHTML = renderReportRows(filtered, window._reportCols, window._reportOnPrint);
  $('reportCount').textContent = filtered.length + ' records';
}

// ══════════════════════════════════════════════════════════
// SETTINGS
// ══════════════════════════════════════════════════════════
function renderSettings() {
  $('pageContent').innerHTML = `
    <div class="table-card" style="max-width:650px">
      <div class="table-header"><h3>⚙️ Company Settings</h3></div>
      <div style="padding:28px">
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
          <input type="text" id="sCompanyNamePage" value="${company.company_name||''}" placeholder="Your Company Pvt Ltd">
        </div>
        <div class="form-field">
          <label>Tagline</label>
          <input type="text" id="sTaglinePage" value="${company.company_tagline||''}" placeholder="Excellence in Every Step">
        </div>
        <div class="form-row">
          <div class="form-field">
            <label>Phone</label>
            <input type="text" id="sPhonePage" value="${company.company_phone||''}" placeholder="+91 98765 43210">
          </div>
          <div class="form-field">
            <label>Email</label>
            <input type="email" id="sEmailPage" value="${company.company_email||''}" placeholder="admin@company.com">
          </div>
        </div>
        <div class="form-field">
          <label>Website</label>
          <input type="text" id="sWebsitePage" value="${company.company_website||''}" placeholder="www.company.com">
        </div>
        <div class="form-field">
          <label>Full Address (appears on all documents)</label>
          <textarea id="sAddressPage" placeholder="Street, City, State - Pincode">${company.company_address||''}</textarea>
        </div>
        <button class="btn btn-primary" onclick="saveSettingsPage()" style="margin-top:10px">💾 Save Settings</button>
      </div>
    </div>
  `;
}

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

function openSettingsModal() { navigate('settings'); }
