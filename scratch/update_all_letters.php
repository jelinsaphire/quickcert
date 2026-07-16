<?php
$file = 'd:/Sql/htdocs/company app/index.php';
$content = file_get_contents($file);

// Replace printLetter completely
$printLetterRegex = '/function printLetter\(r\) \{.*?\nfunction showPrint\(title, html\) \{/s';

$newPrintLetterAndShowPrint = <<<'JS'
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

JS;

$content = preg_replace($printLetterRegex, $newPrintLetterAndShowPrint, $content);

file_put_contents($file, $content);
echo "All letters updated with correct template and letterhead wrapper!\n";
?>
