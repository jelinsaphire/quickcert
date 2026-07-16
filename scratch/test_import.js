const finalCerts = [];
for (let i = 0; i < 50; i++) {
  finalCerts.push({
    cert_type: 'iv',
    recipient_name: 'Test ' + i,
    position: 'Software Development',
    department: 'Software Development',
    start_date: '2026-06-01',
    end_date: '2026-06-30',
    issue_date: '2026-06-01',
    duration: '1 Day',
    performance: 'Excellent'
  });
}

fetch('http://localhost:8000/api/handler.php?action=save_certificates_bulk', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json'
  },
  body: JSON.stringify({ certificates: finalCerts })
}).then(res => res.text()).then(text => console.log("Response:", text)).catch(err => console.error(err));
