<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CompanyOS — Management Portal</title>
  <!-- DNS Prefetch & Preconnect for speed -->
  <link rel="dns-prefetch" href="https://fonts.googleapis.com">
  <link rel="dns-prefetch" href="https://fonts.gstatic.com">
  <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
  <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap"
    rel="stylesheet">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Outlined" rel="stylesheet">
  <!-- Defer heavy libraries: loaded async so they don't block first paint -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" defer></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.min.js"></script>
  <script>
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.4.120/pdf.worker.min.js';
  </script>
  <style>
    /* ═══════════════════════════════════════════════════════════
   ROOT VARIABLES & RESET — LIGHT PREMIUM THEME
═══════════════════════════════════════════════════════════ */
    :root {
      --bg: #f0f4f8;
      --bg2: #ffffff;
      --bg3: #f7f9fc;
      --surface: #edf2f7;
      --surface2: #e2e8f0;
      --border: rgba(0, 0, 0, 0.08);
      --border2: rgba(0, 0, 0, 0.12);
      --accent: #4f46e5;
      --accent2: #6366f1;
      --accent3: #818cf8;
      --accent-light: rgba(79, 70, 229, 0.08);
      --gold: #d97706;
      --gold2: #f59e0b;
      --gold-light: rgba(217, 119, 6, 0.08);
      --green: #059669;
      --green2: #10b981;
      --green-light: rgba(5, 150, 105, 0.08);
      --red: #dc2626;
      --red2: #ef4444;
      --red-light: rgba(220, 38, 38, 0.08);
      --purple: #7c3aed;
      --purple2: #8b5cf6;
      --purple-light: rgba(124, 58, 237, 0.08);
      --teal: #0d9488;
      --teal2: #14b8a6;
      --teal-light: rgba(13, 148, 136, 0.08);
      --rose: #e11d48;
      --rose-light: rgba(225, 29, 72, 0.08);
      --text: #1e293b;
      --text2: #475569;
      --text3: #94a3b8;
      --shadow: 0 1px 3px rgba(0, 0, 0, 0.06), 0 1px 2px rgba(0, 0, 0, 0.04);
      --shadow2: 0 4px 16px rgba(0, 0, 0, 0.08), 0 2px 4px rgba(0, 0, 0, 0.04);
      --shadow3: 0 10px 40px rgba(0, 0, 0, 0.1);
      --radius: 16px;
      --radius2: 12px;
      --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
      --sidebar-w: 280px;
    }

    *,
    *::before,
    *::after {
      margin: 0;
      padding: 0;
      box-sizing: border-box
    }

    html {
      scroll-behavior: smooth
    }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
      overflow-x: hidden;
      font-size: 15px;
      line-height: 1.6
    }

    input,
    select,
    textarea,
    button {
      font-family: inherit
    }

    a {
      text-decoration: none;
      color: inherit
    }

    ul {
      list-style: none
    }

    img {
      max-width: 100%
    }

    /* ═══════════════════════════════════════════════════════════
   SCROLLBAR
═══════════════════════════════════════════════════════════ */
    ::-webkit-scrollbar {
      width: 6px;
      height: 6px
    }

    ::-webkit-scrollbar-track {
      background: transparent
    }

    ::-webkit-scrollbar-thumb {
      background: var(--surface2);
      border-radius: 10px
    }

    ::-webkit-scrollbar-thumb:hover {
      background: var(--text3)
    }

    /* ═══════════════════════════════════════════════════════════
   APP LAYOUT
═══════════════════════════════════════════════════════════ */
    #appShell {
      display: block
    }

    .app-layout {
      display: flex;
      height: 100vh;
      overflow: hidden
    }

    /* ═══════════════════════════════════════════════════════════
   SIDEBAR — Beautiful gradient sidebar
═══════════════════════════════════════════════════════════ */
    .sidebar {
      width: var(--sidebar-w);
      min-width: var(--sidebar-w);
      height: 100vh;
      background: #ffffff;
      border-right: 1px solid var(--border);
      display: flex;
      flex-direction: column;
      overflow-y: auto;
      transition: var(--transition);
      position: relative;
      z-index: 100;
      box-shadow: 4px 0 24px rgba(0, 0, 0, 0.03);
    }

    .sidebar-header {
      padding: 28px 24px 24px;
      border-bottom: 1px solid var(--border);
    }

    .sidebar-brand {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .brand-icon {
      width: 46px;
      height: 46px;
      min-width: 46px;
      background: linear-gradient(135deg, #818cf8, #c084fc);
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
      color: #fff;
      box-shadow: 0 4px 16px rgba(129, 140, 248, 0.4);
    }

    .brand-text .name {
      font-weight: 800;
      font-size: 1.15rem;
      color: var(--text);
      line-height: 1.2;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 180px
    }

    .brand-text .tagline {
      font-size: 0.82rem;
      color: var(--text3);
      margin-top: 2px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      max-width: 180px;
      font-weight: 500
    }

    .sidebar-nav {
      flex: 1;
      padding: 20px 14px
    }

    .nav-section {
      margin-bottom: 8px
    }

    .nav-label {
      font-size: 0.75rem;
      font-weight: 800;
      color: var(--text3);
      text-transform: uppercase;
      letter-spacing: 1.2px;
      padding: 0 12px;
      margin-bottom: 8px;
      margin-top: 18px;
    }

    .nav-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px 14px;
      border-radius: 12px;
      cursor: pointer;
      transition: var(--transition);
      position: relative;
      color: var(--text2);
      font-size: 1.05rem;
      font-weight: 600;
      margin-bottom: 3px;
    }

    .nav-item:hover {
      background: var(--surface);
      color: var(--accent)
    }

    .nav-item.active {
      background: var(--accent-light);
      color: var(--accent);
      font-weight: 700
    }

    .nav-item.active::before {
      content: '';
      position: absolute;
      left: 0;
      top: 50%;
      transform: translateY(-50%);
      width: 4px;
      height: 55%;
      background: var(--accent);
      border-radius: 0 4px 4px 0;
    }

    .nav-item .nav-icon {
      font-size: 22px;
      min-width: 24px;
      text-align: center;
      display: flex;
      align-items: center;
      justify-content: center
    }

    .nav-item .nav-chevron {
      margin-left: auto;
      font-size: 16px;
      transition: var(--transition);
      color: var(--text3)
    }

    .nav-item.open .nav-chevron {
      transform: rotate(90deg)
    }

    .nav-sub {
      overflow: hidden;
      max-height: 0;
      transition: max-height 0.35s ease;
      padding-left: 24px;
    }

    .nav-sub.open {
      max-height: 450px
    }

    .nav-sub-item {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 14px;
      border-radius: 10px;
      cursor: pointer;
      transition: var(--transition);
      color: var(--text2);
      font-size: 0.95rem;
      font-weight: 500;
      margin-bottom: 2px;
      border-left: 2px solid transparent;
    }

    .nav-sub-item:hover {
      color: var(--accent);
      background: var(--surface)
    }

    .nav-sub-item.active {
      color: var(--accent);
      border-left-color: var(--accent);
      background: var(--accent-light);
      font-weight: 600
    }

    .nav-sub-item .dot {
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: currentColor;
      flex-shrink: 0;
    }

    .sidebar-footer {
      padding: 18px 14px;
      border-top: 1px solid var(--border);
    }

    .user-card {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px;
      border-radius: 12px;
      cursor: pointer;
      transition: var(--transition);
    }

    .user-card:hover {
      background: var(--surface)
    }

    .user-avatar {
      width: 40px;
      height: 40px;
      background: linear-gradient(135deg, #818cf8, #c084fc);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      font-weight: 700;
      flex-shrink: 0;
      color: #fff;
    }

    .user-info .uname {
      font-size: 0.95rem;
      font-weight: 700;
      color: var(--text)
    }

    .user-info .urole {
      font-size: 0.8rem;
      color: var(--text3);
      font-weight: 500
    }

    .logout-btn {
      margin-left: auto;
      background: none;
      border: none;
      color: var(--text3);
      cursor: pointer;
      font-size: 20px;
      transition: var(--transition);
      padding: 6px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .logout-btn:hover {
      color: var(--red);
      background: var(--red-light)
    }

    /* ═══════════════════════════════════════════════════════════
   MAIN CONTENT
═══════════════════════════════════════════════════════════ */
    .main-content {
      flex: 1;
      overflow-y: auto;
      background: var(--bg);
      display: flex;
      flex-direction: column;
    }

    .top-bar {
      padding: 22px 36px;
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: var(--bg2);
      position: sticky;
      top: 0;
      z-index: 50;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }

    .top-bar h2 {
      font-size: 1.5rem;
      font-weight: 800;
      color: var(--text);
      letter-spacing: -0.3px
    }

    .top-bar-right {
      display: flex;
      align-items: center;
      gap: 14px
    }

    .page-content {
      padding: 36px;
      flex: 1
    }

    /* ═══════════════════════════════════════════════════════════
   BUTTONS
═══════════════════════════════════════════════════════════ */
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 11px 22px;
      border-radius: 11px;
      cursor: pointer;
      font-weight: 600;
      font-size: 0.9rem;
      transition: var(--transition);
      border: none;
      white-space: nowrap;
    }

    .btn-primary {
      background: var(--accent);
      color: #fff;
      box-shadow: 0 2px 8px rgba(79, 70, 229, 0.25)
    }

    .btn-primary:hover {
      background: var(--accent2);
      box-shadow: 0 4px 16px rgba(79, 70, 229, 0.35);
      transform: translateY(-1px)
    }

    .btn-danger {
      background: var(--red-light);
      color: var(--red);
      border: 1px solid rgba(220, 38, 38, 0.15)
    }

    .btn-danger:hover {
      background: rgba(220, 38, 38, 0.15)
    }

    .btn-ghost {
      background: var(--bg2);
      color: var(--text2);
      border: 1px solid var(--border2);
      box-shadow: var(--shadow)
    }

    .btn-ghost:hover {
      background: var(--surface);
      color: var(--text);
      border-color: var(--border2)
    }

    .btn-success {
      background: var(--green-light);
      color: var(--green);
      border: 1px solid rgba(5, 150, 105, 0.15)
    }

    .btn-success:hover {
      background: rgba(5, 150, 105, 0.15)
    }

    .btn-export {
      background: linear-gradient(135deg, #059669, #10b981);
      color: #fff;
      box-shadow: 0 2px 8px rgba(5, 150, 105, 0.25)
    }

    .btn-export:hover {
      box-shadow: 0 4px 16px rgba(5, 150, 105, 0.35);
      transform: translateY(-1px)
    }

    .btn-pdf {
      background: linear-gradient(135deg, #dc2626, #ef4444);
      color: #fff;
      box-shadow: 0 2px 8px rgba(220, 38, 38, 0.25)
    }

    .btn-pdf:hover {
      box-shadow: 0 4px 16px rgba(220, 38, 38, 0.35);
      transform: translateY(-1px)
    }

    .btn-sm {
      padding: 8px 14px;
      font-size: 0.82rem;
      border-radius: 9px
    }

    .btn:disabled {
      opacity: 0.5;
      cursor: not-allowed;
      transform: none !important
    }

    /* ═══════════════════════════════════════════════════════════
   DASHBOARD / STATS CARDS
═══════════════════════════════════════════════════════════ */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
      margin-bottom: 32px;
    }

    .stat-card {
      min-width: 260px;
      flex-shrink: 0;
      background: var(--bg2);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 26px 28px;
      position: relative;
      overflow: hidden;
      cursor: pointer;
      transition: var(--transition);
      box-shadow: var(--shadow);
    }

    .stat-card:hover {
      border-color: var(--border2);
      transform: translateY(-3px);
      box-shadow: var(--shadow2)
    }

    .stat-card .sc-label {
      font-size: 0.82rem;
      font-weight: 600;
      color: var(--text3);
      text-transform: uppercase;
      letter-spacing: 0.5px
    }

    .stat-card .sc-value {
      font-size: 2.6rem;
      font-weight: 800;
      margin: 8px 0 4px;
      line-height: 1
    }

    .stat-card .sc-sub {
      font-size: 0.85rem;
      color: var(--text3)
    }

    .stat-card .sc-icon {
      position: absolute;
      right: 20px;
      top: 20px;
      width: 50px;
      height: 50px;
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
    }

    .stat-card.blue .sc-icon {
      background: var(--accent-light)
    }

    .stat-card.gold .sc-icon {
      background: var(--gold-light)
    }

    .stat-card.green .sc-icon {
      background: var(--green-light)
    }

    .stat-card.purple .sc-icon {
      background: var(--purple-light)
    }

    .stat-card.teal .sc-icon {
      background: var(--teal-light)
    }

    .stat-card.red .sc-icon {
      background: var(--red-light)
    }

    .stat-card.rose .sc-icon {
      background: var(--rose-light)
    }

    .stat-card.blue {
      border-left: 4px solid var(--accent)
    }

    .stat-card.gold {
      border-left: 4px solid var(--gold)
    }

    .stat-card.green {
      border-left: 4px solid var(--green)
    }

    .stat-card.purple {
      border-left: 4px solid var(--purple)
    }

    .stat-card.teal {
      border-left: 4px solid var(--teal)
    }

    .stat-card.red {
      border-left: 4px solid var(--red)
    }

    .stat-card.rose {
      border-left: 4px solid var(--rose)
    }

    .stat-card.blue .sc-value {
      color: var(--accent)
    }

    .stat-card.gold .sc-value {
      color: var(--gold)
    }

    .stat-card.green .sc-value {
      color: var(--green)
    }

    .stat-card.purple .sc-value {
      color: var(--purple)
    }

    .stat-card.teal .sc-value {
      color: var(--teal)
    }

    .stat-card.red .sc-value {
      color: var(--red)
    }

    .stat-card.rose .sc-value {
      color: var(--rose)
    }

    /* ═══════════════════════════════════════════════════════════
   DATA TABLE
═══════════════════════════════════════════════════════════ */
    .table-card {
      background: var(--bg2);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      overflow: hidden;
      box-shadow: var(--shadow);
    }

    .table-header {
      padding: 22px 28px;
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 14px;
      flex-wrap: wrap;
    }

    .table-header h3 {
      font-size: 1.15rem;
      font-weight: 700;
      color: var(--text)
    }

    .table-toolbar {
      display: flex;
      gap: 10px;
      align-items: center;
      flex-wrap: wrap
    }

    .search-box {
      display: flex;
      align-items: center;
      gap: 8px;
      background: var(--bg3);
      border: 1.5px solid var(--border);
      border-radius: 11px;
      padding: 9px 16px;
      transition: var(--transition);
    }

    .search-box:focus-within {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1)
    }

    .search-box input {
      background: none;
      border: none;
      outline: none;
      color: var(--text);
      font-size: 0.9rem;
      width: 220px;
    }

    .search-box input::placeholder {
      color: var(--text3)
    }

    .search-box span {
      color: var(--text3);
      font-size: 16px
    }

    table {
      width: 100%;
      border-collapse: collapse
    }

    thead tr {
      background: var(--bg3)
    }

    th {
      padding: 14px 20px;
      text-align: left;
      font-size: 0.8rem;
      font-weight: 700;
      color: var(--text3);
      text-transform: uppercase;
      letter-spacing: 0.6px;
      border-bottom: 2px solid var(--border);
    }

    td {
      padding: 16px 20px;
      font-size: 0.92rem;
      border-bottom: 1px solid var(--border);
      vertical-align: middle;
      color: var(--text);
    }

    tr:last-child td {
      border-bottom: none
    }

    tbody tr {
      transition: var(--transition)
    }

    tbody tr:hover {
      background: var(--accent-light)
    }

    .badge {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 0.78rem;
      font-weight: 700;
      text-transform: capitalize;
    }

    .badge-blue {
      background: var(--accent-light);
      color: var(--accent)
    }

    .badge-gold {
      background: var(--gold-light);
      color: var(--gold)
    }

    .badge-green {
      background: var(--green-light);
      color: var(--green)
    }

    .badge-purple {
      background: var(--purple-light);
      color: var(--purple)
    }

    .badge-teal {
      background: var(--teal-light);
      color: var(--teal)
    }

    .badge-red {
      background: var(--red-light);
      color: var(--red)
    }

    .badge-rose {
      background: var(--rose-light);
      color: var(--rose)
    }

    .table-actions {
      display: flex;
      gap: 6px;
      align-items: center
    }

    .empty-state {
      text-align: center;
      padding: 70px 20px;
      color: var(--text3);
    }

    .empty-state .empty-icon {
      font-size: 56px;
      margin-bottom: 16px;
      opacity: 0.5
    }

    .empty-state p {
      font-size: 1rem
    }

    /* ═══════════════════════════════════════════════════════════
   MODAL
═══════════════════════════════════════════════════════════ */
    .modal-overlay {
      position: fixed;
      inset: 0;
      background: rgba(15, 23, 42, 0.5);
      backdrop-filter: blur(8px);
      z-index: 1000;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .modal-overlay.open {
      display: flex
    }

    .modal {
      background: var(--bg2);
      border: 1px solid var(--border);
      border-radius: 20px;
      width: 100%;
      max-width: 600px;
      max-height: 90vh;
      overflow-y: auto;
      box-shadow: var(--shadow3);
      animation: modalIn 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @keyframes modalIn {
      from {
        opacity: 0;
        transform: scale(0.95) translateY(10px)
      }

      to {
        opacity: 1;
        transform: scale(1) translateY(0)
      }
    }

    .modal-header {
      padding: 24px 28px 20px;
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      position: sticky;
      top: 0;
      background: var(--bg2);
      z-index: 1;
      border-radius: 20px 20px 0 0;
    }

    .modal-header h3 {
      font-size: 1.2rem;
      font-weight: 700
    }

    .modal-close {
      background: none;
      border: none;
      color: var(--text3);
      cursor: pointer;
      font-size: 20px;
      transition: var(--transition);
      width: 36px;
      height: 36px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .modal-close:hover {
      background: var(--surface);
      color: var(--text)
    }

    .modal-body {
      padding: 24px 28px
    }

    .modal-footer {
      padding: 18px 28px 24px;
      display: flex;
      gap: 12px;
      justify-content: flex-end;
      border-top: 1px solid var(--border);
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 18px
    }

    .form-field {
      margin-bottom: 18px
    }

    .form-field label {
      display: block;
      font-size: 0.82rem;
      font-weight: 600;
      color: var(--text2);
      margin-bottom: 8px;
      text-transform: uppercase;
      letter-spacing: 0.4px
    }

    .form-field input,
    .form-field select,
    .form-field textarea {
      width: 100%;
      padding: 12px 16px;
      background: var(--bg3);
      border: 1.5px solid var(--border2);
      border-radius: 11px;
      color: var(--text);
      font-size: 0.95rem;
      transition: var(--transition);
    }

    .form-field input:focus,
    .form-field select:focus,
    .form-field textarea:focus {
      outline: none;
      border-color: var(--accent);
      background: #fff;
      box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    .form-field select option {
      background: var(--bg2)
    }

    .form-field textarea {
      resize: vertical;
      min-height: 90px
    }

    .form-field.full {
      grid-column: 1/-1
    }

    /* ═══════════════════════════════════════════════════════════
   PRINT PREVIEW MODAL
═══════════════════════════════════════════════════════════ */
    .print-preview-area {
      background: #f1f5f9;
      display: flex;
      justify-content: center;
      padding: 24px;
      overflow-y: auto;
      max-height: 70vh;
      border-radius: 12px;
      border: 1px solid #e2e8f0;
    }

    .print-page {
      position: relative;
      width: 210mm;
      height: 297mm;
      background: #fff;
      box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
      box-sizing: border-box;
      flex-shrink: 0;
      overflow: hidden;
      display: flex;
      flex-direction: column;
    }

    .print-bg {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      z-index: 1;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
      image-rendering: -webkit-optimize-contrast;
    }

    .print-content {
      position: relative;
      z-index: 2;
      padding: 42mm 18mm 50mm 18mm;
      box-sizing: border-box;
      background: transparent;
      height: 100%;
      overflow: hidden;
    }

    /* ═══════════════════════════════════════════════════════════
   CERTIFICATE TEMPLATE (Print)
═══════════════════════════════════════════════════════════ */
    .cert-template {
      padding: 55px 65px;
      text-align: center;
      background: #fff;
      font-family: 'Times New Roman', serif;
      position: relative;
      min-height: 580px;
      margin: 0 auto;
    }

    .cert-border-outer {
      position: absolute;
      inset: 12px;
      border: 4px double #1a3a6e;
      border-radius: 4px;
      pointer-events: none;
    }

    .cert-border-inner {
      position: absolute;
      inset: 20px;
      border: 1.5px solid #c8a951;
      border-radius: 2px;
      pointer-events: none;
    }

    .cert-corner {
      position: absolute;
      width: 32px;
      height: 32px
    }

    .cert-corner.tl {
      top: 24px;
      left: 24px;
      border-top: 3px solid #c8a951;
      border-left: 3px solid #c8a951
    }

    .cert-corner.tr {
      top: 24px;
      right: 24px;
      border-top: 3px solid #c8a951;
      border-right: 3px solid #c8a951
    }

    .cert-corner.bl {
      bottom: 24px;
      left: 24px;
      border-bottom: 3px solid #c8a951;
      border-left: 3px solid #c8a951
    }

    .cert-corner.br {
      bottom: 24px;
      right: 24px;
      border-bottom: 3px solid #c8a951;
      border-right: 3px solid #c8a951
    }

    .cert-org-name {
      font-size: 1.7rem;
      font-weight: 700;
      color: #1a3a6e;
      letter-spacing: 2px;
      text-transform: uppercase;
      margin-bottom: 4px
    }

    .cert-org-sub {
      font-size: 0.85rem;
      color: #555;
      letter-spacing: 1px;
      margin-bottom: 22px;
      border-bottom: 1px solid #e0c880;
      padding-bottom: 14px
    }

    .cert-of-label {
      font-size: 0.8rem;
      color: #888;
      letter-spacing: 3px;
      text-transform: uppercase;
      margin-bottom: 6px
    }

    .cert-title {
      font-size: 2.6rem;
      color: #c8a951;
      font-style: italic;
      margin-bottom: 20px;
      letter-spacing: 1px
    }

    .cert-body {
      font-size: 0.95rem;
      color: #333;
      line-height: 1.8;
      max-width: 520px;
      margin: 0 auto 24px
    }

    .cert-name {
      font-size: 2rem;
      color: #1a3a6e;
      font-style: italic;
      border-bottom: 2px solid #c8a951;
      display: inline-block;
      padding-bottom: 4px;
      margin: 10px 0
    }

    .cert-footer {
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      margin-top: 36px;
      padding-top: 18px;
      border-top: 1px solid #e0c880;
      font-size: 0.82rem;
      color: #555;
    }

    .cert-sig {
      text-align: center
    }

    .cert-sig .sig-line {
      width: 150px;
      border-top: 1.5px solid #1a3a6e;
      margin: 32px auto 6px
    }

    .cert-sig .sig-label {
      font-size: 0.78rem;
      color: #555;
      font-weight: 700
    }

    /* ═══════════════════════════════════════════════════════════
   LETTER TEMPLATE (Print)
═══════════════════════════════════════════════════════════ */
    .letter-template {
      padding: 0;
      background: #fff;
      color: #111;
      font-family: 'Times New Roman', serif;
      font-size: 0.9rem;
      line-height: 1.6;
      height: 100%;
      position: relative;
      display: flex;
      flex-direction: column;
      overflow: hidden;
    }

    .letter-header {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      border-bottom: 2px solid #1a3a6e;
      padding: 10px 0 8px 0;
      margin-bottom: 10px;
      flex-shrink: 0;
    }

    .letter-company-info h2 {
      font-size: 1.1rem;
      color: #1a3a6e;
      font-weight: 700;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      margin: 0
    }

    .letter-company-info p {
      font-size: 0.65rem;
      color: #555;
      margin: 1px 0;
      line-height: 1.2
    }

    .letter-logo-box {
      width: 45px;
      height: 45px;
      background: #1a3a6e;
      border-radius: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-size: 18px;
      font-weight: 700;
      flex-shrink: 0;
    }

    .letter-ref {
      display: flex;
      justify-content: space-between;
      gap: 24px;
      font-size: 0.75rem;
      color: #333;
      margin-bottom: 8px;
      flex-shrink: 0;
    }

    .letter-ref div {
      font-weight: 600
    }

    .letter-subject {
      background: #f0f4ff;
      border-left: 3px solid #1a3a6e;
      padding: 6px 12px;
      margin: 8px 0;
      font-weight: 700;
      font-size: 0.85rem;
      color: #1a3a6e;
      flex-shrink: 0;
      text-align: center;
    }

    .letter-body {
      flex: 1;
      overflow-y: auto;
      margin-bottom: 8px
    }

    .letter-body p {
      margin-bottom: 8px;
      text-align: justify;
      font-size: 0.9rem
    }

    .letter-body .highlight {
      font-weight: 700;
      color: #1a3a6e
    }

    .letter-body table {
      font-size: 0.8rem;
      margin: 6px 0
    }

    .letter-closing {
      margin-top: auto;
      padding-top: 8px;
      flex-shrink: 0;
      min-height: 50px;
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
    }

    .letter-closing .sig-area {
      margin-top: 20px;
      font-size: 0.8rem
    }

    .letter-closing .sig-name {
      font-weight: 700;
      margin-top: 2px;
      font-size: 0.85rem
    }

    .letter-closing>div {
      font-size: 0.85rem;
      line-height: 1.4
    }

    .letter-watermark {
      position: absolute;
      inset: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      pointer-events: none;
      z-index: -1;
    }
    }

    .letter-watermark span {
      font-size: 6rem;
      font-weight: 900;
      color: rgba(26, 58, 110, 0.04);
      text-transform: uppercase;
      letter-spacing: 8px;
      transform: rotate(-35deg);
      white-space: nowrap;
    }

    .letter-content-wrap {
      position: relative;
      z-index: 1
    }

    .letter-seal {
      position: absolute;
      bottom: 12px;
      right: 18px;
      width: 70px;
      height: 70px;
      border-radius: 50%;
      border: 2px solid rgba(26, 58, 110, 0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      font-size: 0.5rem;
      color: rgba(26, 58, 110, 0.15);
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.3px;
      transform: rotate(-15deg);
      pointer-events: none;
    }
    }

    /* ═══════════════════════════════════════════════════════════
   REPORT GRID / FILTER CHIPS
═══════════════════════════════════════════════════════════ */
    .report-filters {
      display: flex;
      gap: 10px;
      align-items: center;
      flex-wrap: wrap;
      margin-bottom: 22px;
    }

    .filter-chip {
      padding: 8px 18px;
      border-radius: 24px;
      cursor: pointer;
      font-size: 0.85rem;
      font-weight: 600;
      transition: var(--transition);
      border: 1.5px solid var(--border2);
      color: var(--text2);
      background: var(--bg2);
    }

    .filter-chip.active {
      background: var(--accent);
      border-color: var(--accent);
      color: #fff;
      box-shadow: 0 2px 8px rgba(79, 70, 229, 0.25)
    }

    .filter-chip:hover:not(.active) {
      border-color: var(--accent);
      color: var(--accent);
      background: var(--accent-light)
    }

    /* ═══════════════════════════════════════════════════════════
   TOAST
═══════════════════════════════════════════════════════════ */
    #toastContainer {
      position: fixed;
      top: 24px;
      right: 24px;
      z-index: 9999;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .toast {
      padding: 14px 22px;
      border-radius: 14px;
      font-size: 0.9rem;
      font-weight: 600;
      box-shadow: var(--shadow3);
      animation: toastIn 0.3s ease;
      display: flex;
      align-items: center;
      gap: 10px;
      min-width: 280px;
    }

    .toast-success {
      background: #059669;
      color: #fff
    }

    .toast-error {
      background: #dc2626;
      color: #fff
    }

    .toast-info {
      background: var(--accent);
      color: #fff
    }

    @keyframes toastIn {
      from {
        opacity: 0;
        transform: translateX(30px)
      }

      to {
        opacity: 1;
        transform: translateX(0)
      }
    }

    /* ═══════════════════════════════════════════════════════════
   LOADING
═══════════════════════════════════════════════════════════ */
    .loading {
      display: inline-flex;
      gap: 5px;
      align-items: center;
      justify-content: center;
    }

    .loading span {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: var(--accent);
      animation: bounce 1s infinite;
    }

    .loading span:nth-child(2) {
      animation-delay: .15s
    }

    .loading span:nth-child(3) {
      animation-delay: .3s
    }

    @keyframes bounce {

      0%,
      100% {
        transform: translateY(0)
      }

      50% {
        transform: translateY(-8px)
      }
    }

    /* ═══════════════════════════════════════════════════════════
   WELCOME BANNER
═══════════════════════════════════════════════════════════ */
    .welcome-banner {
      background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #a855f7 100%);
      border-radius: var(--radius);
      padding: 36px 40px;
      margin-bottom: 32px;
      color: #fff;
      position: relative;
      overflow: hidden;
    }

    .welcome-banner::before {
      content: '';
      position: absolute;
      right: -40px;
      top: -40px;
      width: 200px;
      height: 200px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.08);
    }

    .welcome-banner::after {
      content: '';
      position: absolute;
      right: 40px;
      bottom: -60px;
      width: 150px;
      height: 150px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.05);
    }

    .welcome-banner h2 {
      font-size: 1.6rem;
      font-weight: 800;
      margin-bottom: 6px;
      position: relative;
      z-index: 1
    }

    .welcome-banner p {
      font-size: 1rem;
      opacity: 0.85;
      position: relative;
      z-index: 1
    }

    /* ═══════════════════════════════════════════════════════════
   QUICK ACTION CARDS
═══════════════════════════════════════════════════════════ */
    .quick-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 24px;
      margin-top: 8px
    }

    .overview-card {
      background: var(--bg2);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      overflow: hidden;
      box-shadow: var(--shadow);
    }

    .overview-card .oc-header {
      padding: 20px 24px;
      border-bottom: 1px solid var(--border);
      font-size: 1.05rem;
      font-weight: 700;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .overview-card .oc-body {
      padding: 24px
    }

    .overview-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 14px 0;
      border-bottom: 1px solid var(--border);
    }

    .overview-row:last-child {
      border-bottom: none
    }

    .overview-row .or-label {
      color: var(--text2);
      font-size: 0.95rem
    }

    .overview-row .or-value {
      font-weight: 700;
      font-size: 1.05rem
    }

    /* ═══════════════════════════════════════════════════════════
   PRINT STYLES
═══════════════════════════════════════════════════════════ */
    @media print {
      @page {
        size: A4;
        margin: 0;
      }

      body * {
        visibility: hidden !important
      }

      #printArea,
      #printArea * {
        visibility: visible !important
      }

      #printArea {
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: auto !important;
        z-index: 99999 !important;
        background-color: #fff;
        overflow: visible !important;
      }

      .print-page {
        position: relative !important;
        top: auto !important;
        left: auto !important;
        box-sizing: border-box !important;
        page-break-after: always !important;
        break-after: page !important;
        overflow: hidden !important;
        background: #fff;
      }

      .print-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100% !important;
        height: 100% !important;
        object-fit: fill !important;
        z-index: 1 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
      }

      .print-content {
        position: absolute;
        top: 0;
        left: 0;
        z-index: 2;
        padding: 0 !important;
        box-sizing: border-box !important;
        background: transparent !important;
        overflow: hidden;
      }

      .cert-template,
      .letter-template {
        page-break-after: always;
      }
    }

      /* Responsive styling for all mobile screens */
      @media(max-width: 992px) {
        :root {
          --sidebar-w: 240px;
        }
      }

      @media(max-width: 768px) {
        .app-layout {
          flex-direction: column;
          height: auto;
          overflow: visible;
        }

        .sidebar {
          position: fixed;
          left: -280px;
          top: 0;
          bottom: 0;
          height: 100vh;
          width: 280px;
          min-width: 280px;
          z-index: 1000;
          transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
          box-shadow: 4px 0 24px rgba(0,0,0,0.15);
        }

        .sidebar.open {
          left: 0;
        }

        .main-content {
          height: auto;
          min-height: 100vh;
          overflow: visible;
        }

        .top-bar {
          padding: 16px 20px;
          position: sticky;
          top: 0;
          display: flex;
          align-items: center;
          justify-content: space-between;
        }

        #menuBtn {
          display: inline-flex !important;
          align-items: center;
          justify-content: center;
          width: 40px;
          height: 40px;
          font-size: 20px;
        }

        .page-content {
          padding: 16px;
        }

        .stats-grid {
          grid-template-columns: 1fr;
          gap: 16px;
        }

        .stat-card {
          min-width: auto;
        }

        .quick-grid {
          grid-template-columns: 1fr;
          gap: 16px;
        }

        .form-row {
          grid-template-columns: 1fr;
          gap: 12px;
        }

        .table-header {
          flex-direction: column;
          align-items: stretch;
          gap: 12px;
          padding: 16px;
        }

        .table-toolbar {
          flex-direction: column;
          align-items: stretch;
          width: 100%;
        }

        .search-box {
          width: 100%;
        }

        .search-box input {
          width: 100%;
        }

        .table-toolbar .btn {
          width: 100%;
          justify-content: center;
        }

        table {
          display: block;
          width: 100%;
          overflow-x: auto;
          white-space: nowrap;
        }

        .modal {
          margin: 10px;
          max-height: 95vh;
        }

        .modal-body {
          padding: 16px;
        }

        .modal-footer {
          padding: 12px 16px;
          flex-direction: column-reverse;
          gap: 8px;
        }

        .modal-footer .btn {
          width: 100%;
          justify-content: center;
        }

        /* Overlay close assistance */
        .sidebar-overlay {
          position: fixed;
          inset: 0;
          background: rgba(0,0,0,0.4);
          z-index: 999;
          display: none;
        }

        .sidebar-overlay.open {
          display: block;
        }
      }
    }
  </style>
  <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
</head>

<body>

  <!-- ══ TOAST ══ -->
  <div id="toastContainer"></div>

  <!-- ══ PRINT AREA (hidden) ══ -->
  <div id="printArea" style="display:none;position:fixed;inset:0;z-index:99999;background:#fff"></div>

  <!-- ══════════════════════════════════════
     APP SHELL
══════════════════════════════════════ -->
  <div id="appShell">
    <div class="app-layout">

      <!-- SIDEBAR -->
      <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
          <div class="sidebar-brand">
            <div class="brand-icon" id="sidebarLogoContainer">
              <img src="" id="sidebarLogoImg"
                style="max-width:100%; max-height:100%; display:none; border-radius:14px; object-fit:contain;">
              <span id="sidebarLogoText">🏢</span>
            </div>
            <div class="brand-text">
              <div class="name" id="sideCompanyName">Company</div>
              <div class="tagline" id="sideTagline">Management Portal</div>
            </div>
          </div>
        </div>

        <nav class="sidebar-nav">
          <div class="nav-label">Overview</div>
          <div class="nav-item active" onclick="navigate('dashboard')">
            <span class="nav-icon material-icons-outlined">dashboard</span> Dashboard
          </div>

          <div class="nav-label">Documents</div>

          <!-- Certificates -->
          <div class="nav-item" id="nav-cert" onclick="toggleNav('cert')">
            <span class="nav-icon material-icons-outlined">school</span> Certificates
            <span class="nav-chevron material-icons-outlined">chevron_right</span>
          </div>
          <div class="nav-sub" id="sub-cert">
            <div class="nav-sub-item" onclick="navigate('cert-intern')"><span class="dot"></span> Intern Certificate
            </div>
            <div class="nav-sub-item" onclick="navigate('cert-employee')"><span class="dot"></span> Course Completion
            </div>
            <div class="nav-sub-item" onclick="navigate('cert-iv')"><span class="dot"></span> IV Certificate</div>
          </div>

          <!-- Letters -->
          <div class="nav-item" id="nav-letter" onclick="toggleNav('letter')">
            <span class="nav-icon material-icons-outlined">description</span> Letters
            <span class="nav-chevron material-icons-outlined">chevron_right</span>
          </div>
          <div class="nav-sub" id="sub-letter">
            <div class="nav-sub-item" onclick="navigate('letter-internship')"><span class="dot"></span> Internship Offer
              Letter</div>
            <div class="nav-sub-item" onclick="navigate('letter-relieving')"><span class="dot"></span> Relieving Letter
            </div>
            <div class="nav-sub-item" onclick="navigate('letter-experience')"><span class="dot"></span> Experience
              Letter</div>
            <div class="nav-sub-item" onclick="navigate('letter-bonafide')"><span class="dot"></span> Bonafide Letter
            </div>
            <div class="nav-sub-item" onclick="navigate('letter-employee-offer')"><span class="dot"></span> Employee
              Offer Letter</div>
            <div class="nav-sub-item" onclick="navigate('letter-completion')"><span class="dot"></span> Completion
              Letter</div>
            <div class="nav-sub-item" onclick="navigate('letter-payslip')"><span class="dot"></span> Pay Slip</div>
          </div>

          <div class="nav-label">Analytics</div>

          <!-- Reports -->
          <div class="nav-item" id="nav-report" onclick="toggleNav('report')">
            <span class="nav-icon material-icons-outlined">analytics</span> Reports
            <span class="nav-chevron material-icons-outlined">chevron_right</span>
          </div>
          <div class="nav-sub" id="sub-report">
            <div class="nav-sub-item" onclick="navigate('report-certificates')"><span class="dot"></span> Certificate
              Reports</div>
            <div class="nav-sub-item" onclick="navigate('report-letters')"><span class="dot"></span> Letter Reports
            </div>
          </div>

          <div class="nav-label">Settings</div>
          <div class="nav-item" onclick="navigate('roles')">
            <span class="nav-icon material-icons-outlined">manage_accounts</span> Roles Management
          </div>
          <div class="nav-item" onclick="navigate('settings')">
            <span class="nav-icon material-icons-outlined">settings</span> Company Settings
          </div>
        </nav>

        <div class="sidebar-footer">
          <div class="user-card">
            <div class="user-avatar" id="userAvatar">A</div>
            <div class="user-info">
              <div class="uname" id="sideUsername">Admin</div>
              <div class="urole">Administrator</div>
            </div>
            <button class="logout-btn" onclick="doLogout()" title="Logout" style="display:none"><span
                class="material-icons-outlined">logout</span></button>
          </div>
        </div>
      </aside>

      <!-- MAIN CONTENT -->
      <main class="main-content">
        <div class="top-bar">
          <div style="display:flex; align-items:center; gap:12px;">
            <div id="topbarLogoContainer" style="width:40px; height:40px; border-radius:8px; background:#fff; padding:4px; border:1px solid var(--border); display:none; align-items:center; justify-content:center; overflow:hidden;">
              <img id="topbarLogoImg" src="" style="max-width:100%; max-height:100%; object-fit:contain;">
            </div>
            <h2 id="pageTitle">Dashboard</h2>
          </div>
          <div class="top-bar-right">
            <button class="btn btn-ghost btn-sm" onclick="toggleSidebar()" style="display:none" id="menuBtn">☰</button>
            <span id="topDate" style="font-size:0.85rem;color:var(--text3);font-weight:500"></span>
          </div>
        </div>
        <div class="page-content" id="pageContent">
          <div class="loading" style="margin:80px auto;width:fit-content">
            <span></span><span></span><span></span>
          </div>
        </div>
      </main>

    </div>
  </div>

  <!-- ══════════════════════════════════════
     MODALS
══════════════════════════════════════ -->

  <!-- Certificate Modal -->
  <div class="modal-overlay" id="certModal">
    <div class="modal">
      <div class="modal-header">
        <h3 id="certModalTitle">New Certificate</h3>
        <button class="modal-close" onclick="closeModal('certModal')">✕</button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="certId">
        <input type="hidden" id="certTypeHidden">
        <div class="form-row">
          <div class="form-field">
            <label>Recipient Name *</label>
            <input type="text" id="certName" placeholder="Full Name">
          </div>
          <div class="form-field">
            <label>Category *</label>
            <select id="certCategory">
              <option value="">Loading categories...</option>
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-field">
            <label>Position / Role *</label>
            <select id="certRole">
              <option value="">Loading roles...</option>
            </select>
            <input type="hidden" id="certPosition">
          </div>
        </div>
        <div class="form-row">
          <div class="form-field">
            <label>Department</label>
            <input type="text" id="certDepartment" placeholder="e.g. Development">
          </div>
          <div class="form-field">
            <label>Issue Date *</label>
            <input type="date" id="certIssueDate">
          </div>
        </div>
        <div class="form-row">
          <div class="form-field">
            <label>Start Date</label>
            <input type="date" id="certStartDate">
          </div>
          <div class="form-field">
            <label>End Date</label>
            <input type="date" id="certEndDate">
          </div>
        </div>
        <div class="form-row">
          <div class="form-field">
            <label>Duration</label>
            <input type="text" id="certDuration" placeholder="e.g. 3 Months">
          </div>
          <div class="form-field">
            <label>Performance</label>
            <select id="certPerformance">
              <option value="">Select...</option>
              <option>Outstanding</option>
              <option>Excellent</option>
              <option>Very Good</option>
              <option>Good</option>
              <option>Satisfactory</option>
            </select>
          </div>
        </div>
        <div class="form-field">
          <label>Additional Notes</label>
          <textarea id="certNotes" placeholder="Any additional details..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-ghost" onclick="closeModal('certModal')">Cancel</button>
        <button class="btn btn-primary" onclick="saveCertificate()">💾 Save Certificate</button>
      </div>
    </div>
  </div>

  <!-- Letter Modal -->
  <div class="modal-overlay" id="letterModal">
    <div class="modal">
      <div class="modal-header">
        <h3 id="letterModalTitle">New Letter</h3>
        <button class="modal-close" onclick="closeModal('letterModal')">✕</button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="letterId">
        <input type="hidden" id="letterTypeHidden">
        <div class="form-row">
          <div class="form-field">
            <label>Recipient Name *</label>
            <input type="text" id="letterName" placeholder="Full Name">
          </div>
          <div class="form-field">
            <label>Category *</label>
            <select id="letterCategory">
              <option value="">Loading categories...</option>
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-field">
            <label>Position / Designation *</label>
            <input type="text" id="letterPosition" placeholder="e.g. Software Developer">
          </div>
        </div>
        <div class="form-row">
          <div class="form-field">
            <label>Department</label>
            <input type="text" id="letterDepartment" placeholder="e.g. Engineering">
          </div>
          <div class="form-field">
            <label>Issue Date *</label>
            <input type="date" id="letterIssueDate">
          </div>
        </div>
        <div class="form-row">
          <div class="form-field">
            <label>Start Date</label>
            <input type="date" id="letterStartDate">
          </div>
          <div class="form-field">
            <label>End Date</label>
            <input type="date" id="letterEndDate">
          </div>
        </div>
        <div class="form-row" id="salaryFieldRow" style="display:none">
          <div class="form-field">
            <label>Salary (Monthly)</label>
            <input type="text" id="letterSalary" placeholder="e.g. ₹25,000" oninput="autoCalculateCTC(this.value)">
          </div>
          <div class="form-field">
            <label>CTC (Annual)</label>
            <input type="text" id="letterCTC" placeholder="e.g. ₹3,00,000">
          </div>
        </div>
        <div class="form-row" id="pfFieldRow" style="display:none">
          <div class="form-field full">
            <label>Custom PF / Professional Tax (Optional)</label>
            <input type="number" id="letterPfAmount" placeholder="e.g. 1800">
          </div>
        </div>
        <div class="form-row" id="employeeIdFieldRow" style="display:none">
          <div class="form-field full">
            <label>Employee ID</label>
            <input type="text" id="letterEmployeeId" placeholder="e.g. EMP001">
          </div>
        </div>
        <div class="form-field">
          <label>Duration</label>
          <input type="text" id="letterDuration" placeholder="e.g. 6 Months">
        </div>
        <div class="form-field">
          <label>Additional Notes</label>
          <textarea id="letterNotes" placeholder="Any additional details..."></textarea>
        </div>
        <div class="form-field">
          <label>Authorized Signatory</label>
          <select id="letterSignatory">
            <option value="ragupathi">Ragupathi - Chief Executive Officer (CEO)</option>
            <option value="gideon">Gideon James Samuel - Director</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-ghost" onclick="closeModal('letterModal')">Cancel</button>
        <button class="btn btn-primary" onclick="saveLetter()">💾 Save Letter</button>
      </div>
    </div>
  </div>

  <!-- Print Preview Modal -->
  <div class="modal-overlay" id="printModal">
    <div class="modal print-modal" style="max-width:850px">
      <div class="modal-header">
        <h3 id="printModalTitle">Preview & Print</h3>
        <button class="modal-close" onclick="closeModal('printModal')">✕</button>
      </div>
      <div class="modal-body" style="padding:18px">
        <!-- Background Selection Toggle for Letters only -->
        <div id="printBgOptionContainer" style="margin-bottom: 12px; display: none; align-items: center; gap: 8px;">
          <span style="font-size: 0.9rem; font-weight: 600; color: var(--text2);">Letter Background:</span>
          <select id="printBgSelector" onchange="togglePrintBackground(this.value)" style="padding: 6px 12px; border-radius: 8px; border: 1px solid var(--border2); background: var(--bg2); color: var(--text); outline: none; font-size: 0.85rem;">
            <option value="with">With Background</option>
            <option value="without">Without Background</option>
          </select>
        </div>
        <div class="print-preview-area" id="printContent"></div>
      </div>
      <div class="modal-footer" style="flex-wrap: wrap; gap: 8px; justify-content: space-between; align-items: center;">
        <div style="display: flex; gap: 8px;">
          <button class="btn btn-ghost" onclick="closeModal('printModal')">Close</button>
          <button class="btn btn-success" onclick="shareWhatsApp()" style="background:#25d366; color:#fff; border:none;">💬 Share on WhatsApp</button>
          <button class="btn btn-primary" onclick="shareEmail()" style="background:#ea4335; color:#fff; border:none;">✉️ Share via Email</button>
        </div>
        <div style="display: flex; gap: 8px;">
          <button class="btn btn-pdf" onclick="exportPDF()">📥 Export PDF</button>
          <button class="btn btn-success" onclick="doPrint()">🖨️ Print Document</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Role Modal -->
  <div class="modal-overlay" id="roleModal">
    <div class="modal" style="max-width:500px">
      <div class="modal-header">
        <h3 id="roleModalTitle">New Role</h3>
        <button class="modal-close" onclick="closeModal('roleModal')">✕</button>
      </div>
      <div class="modal-body">
        <input type="hidden" id="roleId">
        <div class="form-field full">
          <label>Role Name *</label>
          <input type="text" id="roleName" placeholder="e.g. Software Engineer">
        </div>
        <div class="form-field full">
          <label>Description</label>
          <textarea id="roleDescription" placeholder="Role details..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-ghost" onclick="closeModal('roleModal')">Cancel</button>
        <button class="btn btn-primary" onclick="saveRole()">💾 Save Role</button>
      </div>
    </div>
  </div>

  <!-- Settings Modal -->
  <div class="modal-overlay" id="settingsModal">
    <div class="modal">
      <div class="modal-header">
        <h3>⚙️ Company Settings</h3>
        <button class="modal-close" onclick="closeModal('settingsModal')">✕</button>
      </div>
      <div class="modal-body">
        <div class="form-field">
          <label>Company Name *</label>
          <input type="text" id="sCompanyName" placeholder="Your Company Pvt Ltd">
        </div>
        <div class="form-field">
          <label>Tagline</label>
          <input type="text" id="sTagline" placeholder="Excellence in Every Step">
        </div>
        <div class="form-row">
          <div class="form-field">
            <label>Phone</label>
            <input type="text" id="sPhone" placeholder="+91 98765 43210">
          </div>
          <div class="form-field">
            <label>Email</label>
            <input type="email" id="sEmail" placeholder="admin@company.com">
          </div>
        </div>
        <div class="form-row">
          <div class="form-field">
            <label>Website</label>
            <input type="text" id="sWebsite" placeholder="www.company.com">
          </div>
        </div>
        <div class="form-field">
          <label>Full Address</label>
          <textarea id="sAddress" placeholder="Street, City, State - Pincode"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-ghost" onclick="closeModal('settingsModal')">Cancel</button>
        <button class="btn btn-primary" onclick="saveSettings()">💾 Save Settings</button>
      </div>
    </div>
  </div>

  <!-- Delete Confirm Modal -->
  <div class="modal-overlay" id="deleteModal">
    <div class="modal" style="max-width:420px">
      <div class="modal-header">
        <h3>🗑️ Confirm Delete</h3>
        <button class="modal-close" onclick="closeModal('deleteModal')">✕</button>
      </div>
      <div class="modal-body" style="text-align:center;padding:34px 28px">
        <div style="font-size:52px;margin-bottom:14px">⚠️</div>
        <p style="color:var(--text2);font-size:1rem">Are you sure you want to delete this record? This action cannot be
          undone.</p>
      </div>
      <div class="modal-footer" style="justify-content:center">
        <button class="btn btn-ghost" onclick="closeModal('deleteModal')">Cancel</button>
        <button class="btn btn-danger" id="confirmDeleteBtn">🗑️ Delete</button>
      </div>
    </div>
  </div>

  <!-- Bulk Import Modal -->
  <div class="modal-overlay" id="bulkImportModal">
    <div class="modal"
      style="max-width:900px; width:95%; max-height:90vh; display:flex; flex-direction:column; overflow:hidden;">
      <div class="modal-header">
        <h3 id="bulkImportModalTitle">📥 Bulk Import Certificates</h3>
        <button class="modal-close" onclick="closeBulkImportModal()">✕</button>
      </div>
      <div class="modal-body" style="padding: 24px; overflow-y: auto; flex:1;">
        <input type="hidden" id="bulkImportType">

        <!-- Step 1: Upload File -->
        <div id="bulkStepUpload" class="bulk-step">
          <div
            style="border: 2px dashed var(--accent3); border-radius: 12px; padding: 40px 20px; text-align: center; background: var(--bg3); cursor: pointer; transition: var(--transition);"
            onclick="$('bulkFile').click()" ondragover="event.preventDefault(); this.style.borderColor='var(--accent)'"
            onmouseleave="this.style.borderColor='var(--accent3)'"
            ondrop="event.preventDefault(); this.style.borderColor='var(--accent3)'; handleBulkFileDrop(event);">
            <div style="font-size: 48px; margin-bottom: 12px;">📊</div>
            <h4 style="font-size: 1.1rem; font-weight: 700; color: var(--text); margin-bottom: 6px;">Select or Drag &
              Drop Excel / CSV file</h4>
            <p style="font-size: 0.85rem; color: var(--text3); margin-bottom: 16px;">Files supported: .xlsx, .xls, .csv
            </p>
            <button class="btn btn-primary btn-sm" style="pointer-events:none;">Choose File</button>
            <input type="file" id="bulkFile" accept=".xlsx,.xls,.csv" style="display:none;"
              onchange="handleBulkFileSelect(event)">
          </div>

          <div
            style="margin-top: 24px; padding: 18px; background: var(--accent-light); border-radius: 12px; border-left: 4px solid var(--accent);">
            <h5 style="font-weight: 700; color: var(--accent); margin-bottom: 8px;">💡 Recommended Headers</h5>
            <p style="font-size: 0.85rem; line-height: 1.5; color: var(--text2);">
              For flawless import, use headers like: <strong>Name / Student Name</strong>, <strong>Role /
                Position</strong>, <strong>Department</strong>, <strong>Start Date</strong>, <strong>End Date</strong>,
              <strong>Issue Date</strong>, <strong>Duration</strong>, <strong>Performance</strong>.
              <br><small style="color:var(--text3);">Don't worry if your headers are different! Our smart mapper will
                let you map columns interactively in the next step.</small>
            </p>
          </div>
        </div>

        <!-- Step 2: Column Mapping -->
        <div id="bulkStepMapping" class="bulk-step" style="display:none;">
          <h4 style="font-weight:700; margin-bottom:12px; color:var(--text);">🔗 Map Excel Columns to Database Fields
          </h4>
          <p style="font-size:0.85rem; color:var(--text3); margin-bottom:20px;">We scanned your file headers. Please
            match them to the certificate fields below:</p>

          <div style="display:grid; grid-template-columns: repeat(2, 1fr); gap: 16px;" id="mappingFieldsContainer">
            <!-- Dynamic map selectors go here -->
          </div>

          <div style="margin-top:24px; display:flex; justify-content:space-between; align-items:center;">
            <button class="btn btn-ghost" onclick="showBulkStep('upload')">⬅️ Back</button>
            <button class="btn btn-primary" onclick="processBulkMapping()">Continue to Preview ➡️</button>
          </div>
        </div>

        <!-- Step 3: Preview and Edit Grid -->
        <div id="bulkStepPreview" class="bulk-step" style="display:none;">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
            <div>
              <h4 style="font-weight:700; color:var(--text);" id="bulkPreviewTitle">📋 Preview and Edit Imported Data
              </h4>
              <p style="font-size:0.85rem; color:var(--text3);">Double-click any cell to edit it, or delete incorrect
                rows before generating certificates.</p>
            </div>
            <span class="badge badge-blue" id="bulkPreviewCount">0 records found</span>
          </div>

          <div
            style="overflow-x:auto; border:1px solid var(--border); border-radius:12px; max-height:350px; background:var(--bg2);">
            <table id="bulkPreviewTable" style="min-width: 900px; border-collapse:collapse;">
              <thead>
                <!-- Dynamic headers with actions -->
              </thead>
              <tbody>
                <!-- Dynamic rows -->
              </tbody>
            </table>
          </div>

          <div style="margin-top:24px; display:flex; justify-content:space-between; align-items:center;">
            <button class="btn btn-ghost" onclick="showBulkStep('mapping')">⬅️ Back to Map</button>
            <button class="btn btn-primary" onclick="submitBulkCertificates()" id="btnSubmitBulk">💾 Generate & Save
              Certificates</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    // ══════════════════════════════════════════════════════════
    // GLOBALS
    // ══════════════════════════════════════════════════════════
    const API = 'api/handler.php';
    let currentPage = 'dashboard';
    let company = {};
    let deleteCallback = null;
    const _sessionTs = Date.now(); // Single timestamp for entire session (avoid re-downloading cached images)

    // ══════════════════════════════════════════════════════════
    // UTILITIES
    // ══════════════════════════════════════════════════════════
    const $ = id => document.getElementById(id);
    const fmt = d => d ? new Date(d).toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' }) : '—';
    const fmtFull = d => d ? new Date(d).toLocaleDateString('en-IN', { day: '2-digit', month: 'long', year: 'numeric' }) : '';

    function toast(msg, type = 'success') {
      const t = document.createElement('div');
      const icon = type === 'success' ? '✅' : type === 'error' ? '❌' : 'ℹ️';
      t.className = `toast toast-${type}`;
      t.innerHTML = `<span>${icon}</span>${msg}`;
      $('toastContainer').appendChild(t);
      setTimeout(() => t.remove(), 3500);
    }

    // ── API CACHE (30s TTL) ─────────────────────────────────
    const _apiCache = new Map();
    const API_CACHE_TTL = 30000; // 30 seconds

    function invalidateCache(prefix) {
      // Clear cache entries matching a prefix (e.g., 'get_certificates', 'get_letters')
      for (const [key] of _apiCache) {
        if (!prefix || key.startsWith(prefix)) _apiCache.delete(key);
      }
    }

    async function api(action, method = 'GET', body = null) {
      const opts = { method, credentials: 'include', headers: { 'Content-Type': 'application/json' } };
      if (body) opts.body = JSON.stringify(body);
      const url = `${API}?action=${action}`;

      // Use cache for GET requests only
      if (method === 'GET') {
        const cached = _apiCache.get(action);
        if (cached && (Date.now() - cached.ts) < API_CACHE_TTL) {
          return cached.data;
        }
      }

      const res = await fetch(url, opts);
      const data = await res.json();

      // Cache GET responses
      if (method === 'GET') {
        _apiCache.set(action, { data, ts: Date.now() });
      } else {
        // POST/PUT/DELETE: invalidate related caches
        invalidateCache();
      }

      return data;
    }

    // ── DEBOUNCE UTILITY ────────────────────────────────────
    function debounce(fn, delay = 150) {
      let timer;
      return (...args) => {
        clearTimeout(timer);
        timer = setTimeout(() => fn(...args), delay);
      };
    }

    function openModal(id) { $(id).classList.add('open') }
    function closeModal(id) { $(id).classList.remove('open') }

    function confirmDelete(callback) {
      deleteCallback = callback;
      openModal('deleteModal');
      $('confirmDeleteBtn').onclick = () => { closeModal('deleteModal'); callback(); };
    }

    // Date display
    $('topDate').textContent = new Date().toLocaleDateString('en-IN', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' });

    // ══════════════════════════════════════════════════════════
    // AUTH — Direct Dashboard (auto-login)
    // ══════════════════════════════════════════════════════════
    async function doLogout() {
      await api('logout', 'POST');
      location.reload();
    }

    function updateSidebarInfo() {
      $('sideCompanyName').textContent = company.company_name || 'Company';
      $('sideTagline').textContent = company.company_tagline || 'Management Portal';
      $('sideUsername').textContent = company.username || 'Admin';
      $('userAvatar').textContent = (company.username || 'A')[0].toUpperCase();

      // Update logos
      const logoPath = company.company_logo ? company.company_logo + '?t=' + new Date().getTime() : '';
      const logoPreview = $('settingsLogoPreview');
      const removeLogo = $('removeLogoBtn');
      if (logoPath) {
        $('sidebarLogoImg').src = logoPath;
        $('sidebarLogoImg').style.display = 'block';
        $('sidebarLogoText').style.display = 'none';
        
        // Update top-bar logo
        const topLogoContainer = $('topbarLogoContainer');
        const topLogoImg = $('topbarLogoImg');
        if (topLogoContainer && topLogoImg) {
          topLogoImg.src = logoPath;
          topLogoContainer.style.display = 'inline-flex';
        }

        if (logoPreview) {
          logoPreview.innerHTML = `<img src="${logoPath}" style="width:100%; height:100%; object-fit:contain;">`;
        }
        if (removeLogo) {
          removeLogo.style.display = 'block';
        }
      } else {
        $('sidebarLogoImg').src = '';
        $('sidebarLogoImg').style.display = 'none';
        $('sidebarLogoText').style.display = 'block';

        // Hide topbar logo
        const topLogoContainer = $('topbarLogoContainer');
        if (topLogoContainer) {
          topLogoContainer.style.display = 'none';
        }

        if (logoPreview) {
          logoPreview.innerHTML = '<span style="color:var(--text3);font-size:24px;">🏢</span>';
        }
        if (removeLogo) {
          removeLogo.style.display = 'none';
        }
      }

      // Update letterhead
      const letterheadPath = company.letterhead_image ? company.letterhead_image + '?t=' + new Date().getTime() : '';
      const letterheadPreview = $('settingsLetterheadPreview');
      const removeLetterhead = $('removeLetterheadBtn');
      if (letterheadPath) {
        if (letterheadPreview) {
          const lower = letterheadPath.toLowerCase();
          if (lower.endsWith('.pdf')) {
            letterheadPreview.innerHTML = `<object data="${letterheadPath}#toolbar=0&navpanes=0" type="application/pdf" style="width:100%; height:100%; border:none;"></object>`;
          } else {
            letterheadPreview.innerHTML = `<img src="${letterheadPath}" style="width:100%; height:100%; object-fit:cover;">`;
          }
        }
        if (removeLetterhead) {
          removeLetterhead.style.display = 'block';
        }
      } else {
        if (letterheadPreview) {
          letterheadPreview.innerHTML = '<span class="material-icons-outlined" style="color:var(--text3);">description</span>';
        }
        if (removeLetterhead) {
          removeLetterhead.style.display = 'none';
        }
      }

      // Certificate backgrounds previews
      const certInternPath = company.certificate_bg_intern ? company.certificate_bg_intern + '?t=' + new Date().getTime() : '';
      const certIVPath = company.certificate_bg_iv ? company.certificate_bg_iv + '?t=' + new Date().getTime() : '';
      const certCoursePath = company.certificate_bg_course ? company.certificate_bg_course + '?t=' + new Date().getTime() : '';
      const certInternPreview = $('settingsCertInternPreview');
      const certIVPreview = $('settingsCertIVPreview');
      const certCoursePreview = $('settingsCertCoursePreview');
      const removeCertIntern = $('removeCertInternBtn');
      const removeCertIV = $('removeCertIVBtn');
      const removeCertCourse = $('removeCertCourseBtn');
      if (certInternPreview) {
        certInternPreview.innerHTML = certInternPath ? `<img src="${certInternPath}" style="width:100%; height:100%; object-fit:cover;">` : '<span style="color:var(--text3)">Preview</span>';
        if (removeCertIntern) removeCertIntern.style.display = certInternPath ? 'block' : 'none';
      }
      if (certIVPreview) {
        certIVPreview.innerHTML = certIVPath ? `<img src="${certIVPath}" style="width:100%; height:100%; object-fit:cover;">` : '<span style="color:var(--text3)">Preview</span>';
        if (removeCertIV) removeCertIV.style.display = certIVPath ? 'block' : 'none';
      }
      if (certCoursePreview) {
        certCoursePreview.innerHTML = certCoursePath ? `<img src="${certCoursePath}" style="width:100%; height:100%; object-fit:cover;">` : '<span style="color:var(--text3)">Preview</span>';
        if (removeCertCourse) removeCertCourse.style.display = certCoursePath ? 'block' : 'none';
      }
    }

    // Auto-load on start — parallel fetch for speed
    async function initApp() {
      // Fetch company info and dashboard stats in parallel
      const [me, stats] = await Promise.all([
        api('me'),
        api('stats')
      ]);
      if (me && me.id) {
        company = me;
        updateSidebarInfo();
        // Pre-cache the letterhead image for instant print previews
        if (company.letterhead_image) {
          const img = new Image();
          img.src = company.letterhead_image + '?t=' + _sessionTs;
        }
        if (company.company_logo) {
          const img = new Image();
          img.src = company.company_logo + '?t=' + _sessionTs;
        }
      }
      // Stats are already cached from the parallel fetch above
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
      document.querySelectorAll('.nav-sub').forEach(s => s.classList.remove('open'));
      document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('open'));
      if (!isOpen) { sub.classList.add('open'); nav.classList.add('open'); }
    }

    function toggleSidebar() {
      const sidebar = $('sidebar');
      const overlay = $('sidebarOverlay');
      sidebar.classList.toggle('open');
      if (overlay) {
        if (sidebar.classList.contains('open')) {
          overlay.classList.add('open');
        } else {
          overlay.classList.remove('open');
        }
      }
    }

    const PAGE_TITLES = {
      'dashboard': 'Dashboard',
      'cert-intern': 'Intern Certificates',
      'cert-employee': 'Course Completion',
      'cert-iv': 'IV Certificates',
      'letter-internship': 'Internship Offer Letters',
      'letter-relieving': 'Relieving Letters',
      'letter-experience': 'Experience Letters',
      'letter-bonafide': 'Bonafide Letters',
      'letter-employee-offer': 'Employee Offer Letters',
      'letter-completion': 'Completion Letters',
      'letter-payslip': 'Pay Slip (Previous 3 Months)',
      'report-certificates': 'Certificate Reports',
      'report-letters': 'Letter Reports',
      'roles': 'Roles Management',
      'settings': 'Company Settings',
    };

    function navigate(page) {
      currentPage = page;
      $('pageTitle').textContent = PAGE_TITLES[page] || page;
      document.querySelectorAll('.nav-item,.nav-sub-item').forEach(n => n.classList.remove('active'));

      // Close sidebar on navigation if in mobile view
      const sidebar = $('sidebar');
      const overlay = $('sidebarOverlay');
      if (sidebar && sidebar.classList.contains('open')) {
        sidebar.classList.remove('open');
      }
      if (overlay && overlay.classList.contains('open')) {
        overlay.classList.remove('open');
      }

      // Highlight active
      document.querySelectorAll('.nav-sub-item').forEach(n => {
        if (n.getAttribute('onclick') === `navigate('${page}')`) n.classList.add('active');
      });
      document.querySelectorAll('.nav-item').forEach(n => {
        if (n.getAttribute('onclick') === `navigate('${page}')`) n.classList.add('active');
      });

      const c = $('pageContent');
      c.innerHTML = '<div class="loading" style="margin:80px auto;width:fit-content"><span></span><span></span><span></span></div>';

      if (page === 'dashboard') renderDashboard();
      else if (page.startsWith('cert-')) renderCertificates(page.replace('cert-', ''));
      else if (page.startsWith('letter-')) renderLetters(page.replace('letter-', ''));
      else if (page === 'report-certificates') renderReportCerts();
      else if (page === 'report-letters') renderReportLetters();
      else if (page === 'roles') renderRoles();
      else if (page === 'settings') renderSettings();
    }

    // ══════════════════════════════════════════════════════════
    // DASHBOARD
    // ══════════════════════════════════════════════════════════
    async function renderDashboard() {
      const stats = await api('stats');
      const certMap = {}, letterMap = {};
      (stats.cert_stats || []).forEach(x => certMap[x.type] = x.count);
      (stats.letter_stats || []).forEach(x => letterMap[x.type] = x.count);

      const totalDocs = (stats.total_certs || 0) + (stats.total_letters || 0);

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
        <div class="sc-value">${certMap.intern || 0}</div>
        <div class="sc-sub">Click to manage</div>
      </div>
      <div class="stat-card gold" onclick="navigate('cert-employee')">
        <div class="sc-icon">🏆</div>
        <div class="sc-label">Course Completion</div>
        <div class="sc-value">${certMap.employee || 0}</div>
        <div class="sc-sub">Click to manage</div>
      </div>
      <div class="stat-card purple" onclick="navigate('cert-iv')">
        <div class="sc-icon">🔍</div>
        <div class="sc-label">IV Certificates</div>
        <div class="sc-value">${certMap.iv || 0}</div>
        <div class="sc-sub">Click to manage</div>
      </div>
      <div class="stat-card green" onclick="navigate('letter-internship')">
        <div class="sc-icon">📝</div>
        <div class="sc-label">Internship Offer Letters</div>
        <div class="sc-value">${letterMap.internship || 0}</div>
        <div class="sc-sub">Click to manage</div>
      </div>
      <div class="stat-card red" onclick="navigate('letter-relieving')">
        <div class="sc-icon">📋</div>
        <div class="sc-label">Relieving Letters</div>
        <div class="sc-value">${letterMap.relieving || 0}</div>
        <div class="sc-sub">Click to manage</div>
      </div>
      <div class="stat-card rose" onclick="navigate('letter-experience')">
        <div class="sc-icon">⭐</div>
        <div class="sc-label">Experience Letters</div>
        <div class="sc-value">${letterMap.experience || 0}</div>
        <div class="sc-sub">Click to manage</div>
      </div>
      <div class="stat-card purple" onclick="navigate('letter-payslip')">
        <div class="sc-icon">💰</div>
        <div class="sc-label">Pay Slips</div>
        <div class="sc-value">${letterMap.payslip || 0}</div>
        <div class="sc-sub">Click to manage</div>
      </div>
    </div>


  `;
    }

    // ══════════════════════════════════════════════════════════
    // CERTIFICATES
    // ══════════════════════════════════════════════════════════
    const CERT_LABELS = { intern: 'Internship', employee: 'Course Completion', iv: 'Industrial Visit' };
    const CERT_COLORS = { intern: 'blue', employee: 'gold', iv: 'purple' };

    async function renderCertificates(type) {
      const data = await api(`get_certificates&type=${type}`);
      const label = CERT_LABELS[type];
      const color = CERT_COLORS[type];

      // Store current type certificates globally for bulk processing
      window._currentCerts = data;
      window._selectedCertIds = [];

      const showImport = (type === 'intern' || type === 'iv');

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
          ${showImport ? `<button class="btn btn-sm" onclick="openBulkImportModal('${type}')" style="background:var(--purple-light);color:var(--purple);border:1px solid rgba(124,58,237,0.15);"><span style="font-size:1rem;margin-right:2px;">📥</span> Import Excel/CSV</button>` : ''}
          <button class="btn btn-ghost btn-sm" id="bulkPrintBtn" onclick="bulkPrintCertificates('${type}')" disabled>🖨️ Bulk Print (0)</button>
          <button class="btn btn-danger btn-sm" id="bulkDeleteBtn" onclick="bulkDeleteCertificates('${type}')" disabled style="display:none;">🗑️ Bulk Delete (0)</button>
          <button class="btn btn-primary" onclick="openCertModal('${type}')">➕ New Certificate</button>
        </div>
      </div>
      <div style="overflow-x:auto">
      <table id="certTable">
        <thead><tr>
          <th style="width: 40px; text-align: center;"><input type="checkbox" id="selectAllCerts" onchange="toggleSelectAllCerts(this)" style="width:16px;height:16px;cursor:pointer;"></th>
          <th>#</th><th>Recipient Name</th><th>Position</th><th>Department</th>
          <th>Duration</th><th>Issue Date</th><th>Performance</th><th>Actions</th>
        </tr></thead>
        <tbody>
          ${data.length === 0 ? `<tr><td colspan="9"><div class="empty-state"><div class="empty-icon">📭</div><p>No ${label} certificates yet. Click "New Certificate" to create one.</p></div></td></tr>`
          : data.map((r, i) => `
            <tr>
              <td style="text-align: center;"><input type="checkbox" class="cert-select" value="${r.id}" onchange="updateBulkSelection()" style="width:16px;height:16px;cursor:pointer;"></td>
              <td><span style="color:var(--text3);font-size:0.82rem;font-family:'JetBrains Mono',monospace">${String(i + 1).padStart(3, '0')}</span></td>
              <td><strong>${r.recipient_name}</strong></td>
              <td><span class="badge badge-${color}">${r.position}</span></td>
              <td>${r.department || '—'}</td>
              <td>${r.duration || '—'}</td>
              <td>${fmt(r.issue_date)}</td>
              <td>${r.performance ? `<span class="badge badge-green">${r.performance}</span>` : '—'}</td>
              <td>
                <div class="table-actions">
                  <button class="btn btn-ghost btn-sm" onclick="printCert(${JSON.stringify(r).replace(/"/g, '&quot;')})">🖨️ Print</button>
                  <button class="btn btn-ghost btn-sm" onclick="editCert(${JSON.stringify(r).replace(/"/g, '&quot;')})">✏️ Edit</button>
                  <button class="btn btn-danger btn-sm" onclick="deleteCert(${r.id},'${type}')">🗑️</button>
                </div>
              </td>
            </tr>`).join('')}
        </tbody>
      </table>
      </div>
    </div>
  `;

      // Initialize bulk selection elements
      updateBulkSelection();
    }

    const filterTable = debounce(function(tableId, query) {
      const rows = document.querySelectorAll(`#${tableId} tbody tr`);
      const q = query.toLowerCase();
      // Use requestAnimationFrame for smooth DOM updates
      requestAnimationFrame(() => {
        rows.forEach(r => {
          r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
      });
    }, 120);

    // ══════════════════════════════════════════════════════════
    // ROLES
    // ══════════════════════════════════════════════════════════
    let allRolesCache = [];
    async function loadRolesCache() {
      allRolesCache = await api('get_roles');
      return allRolesCache;
    }
    
    async function renderRoles() {
      const data = await loadRolesCache();
      $('pageContent').innerHTML = `
        <div class="table-card">
          <div class="table-header">
            <h3>Roles <span class="badge badge-purple" style="margin-left:10px">${data.length} records</span></h3>
            <div class="table-toolbar">
              <button class="btn btn-primary" onclick="openRoleModal()">➕ New Role</button>
            </div>
          </div>
          <div style="overflow-x:auto">
          <table id="roleTable">
            <thead><tr><th>#</th><th>Role Name</th><th>Description</th><th>Actions</th></tr></thead>
            <tbody>
              ${data.length === 0 ? '<tr><td colspan="4"><div class="empty-state"><p>No roles yet.</p></div></td></tr>' :
                data.map((r, i) => `
                  <tr>
                    <td>${i + 1}</td>
                    <td><strong>${r.role_name}</strong></td>
                    <td>${r.description || '—'}</td>
                    <td>
                      <div class="table-actions">
                        <button class="btn btn-ghost btn-sm" onclick='editRole(${JSON.stringify(r).replace(/'/g, "&#39;")})'>✏️ Edit</button>
                        <button class="btn btn-danger btn-sm" onclick="deleteRole('${r.id}')">🗑️</button>
                      </div>
                    </td>
                  </tr>
                `).join('')}
            </tbody>
          </table>
          </div>
        </div>
      `;
    }

    function openRoleModal(data = null) {
      $('roleModalTitle').textContent = data ? 'Edit Role' : 'New Role';
      $('roleId').value = data?.id || '';
      $('roleName').value = data?.role_name || '';
      $('roleDescription').value = data?.description || '';
      openModal('roleModal');
    }

    function editRole(r) { openRoleModal(r); }

    async function saveRole() {
      const name = $('roleName').value.trim();
      if (!name) { toast('Role Name is required', 'error'); return; }
      const res = await api('save_role', 'POST', {
        id: $('roleId').value || null,
        role_name: name,
        description: $('roleDescription').value.trim()
      });
      if (res.success) {
        toast('Role saved!');
        closeModal('roleModal');
        navigate('roles');
      } else {
        toast(res.error || 'Error saving role', 'error');
      }
    }

    async function deleteRole(id) {
      confirmDelete(async () => {
        const res = await api('delete_role', 'POST', { id });
        if (res.success) { toast('Role deleted!'); navigate('roles'); }
        else toast(res.error || 'Error deleting', 'error');
      });
    }

    async function populateRolesDropdown(selectElement, selectedValue) {
      const roles = await loadRolesCache();
      selectElement.innerHTML = '<option value="">Select a Role...</option>' + 
        roles.map(r => `<option value="${r.id}">${r.role_name}</option>`).join('');
      if (selectedValue) selectElement.value = selectedValue;
    }

    let categoriesCache = null;
    async function loadCategoriesCache(type) {
      if (!categoriesCache) {
        categoriesCache = await api('get_categories');
      }
      return type ? categoriesCache.filter(c => c.category_type === type) : categoriesCache;
    }

    async function populateCategoryDropdown(selectElement, type, selectedValue) {
      if (!selectElement) return;
      const categories = await loadCategoriesCache(type);
      selectElement.innerHTML = '<option value="">Select a Category...</option>' + 
        categories.map(c => `<option value="${c.id}">${c.category_name}</option>`).join('');
      if (selectedValue) selectElement.value = selectedValue;
    }

    async function openCertModal(type, data = null) {
      $('certModalTitle').textContent = data ? 'Edit Certificate' : `New ${CERT_LABELS[type] || type} Certificate`;
      $('certTypeHidden').value = type;
      $('certId').value = data?.id || '';
      $('certName').value = data?.recipient_name || '';
      
      const roleSelect = $('certRole');
      roleSelect.innerHTML = '<option>Loading...</option>';
      await populateRolesDropdown(roleSelect, data?.role_id);
      
      const catSelect = $('certCategory');
      if (catSelect) {
          catSelect.innerHTML = '<option>Loading...</option>';
          await populateCategoryDropdown(catSelect, 'certificate', data?.category_id);
      }
      
      $('certPosition').value = data?.position || '';
      $('certDepartment').value = data?.department || '';
      $('certIssueDate').value = data?.issue_date || new Date().toISOString().split('T')[0];
      $('certStartDate').value = data?.start_date || '';
      $('certEndDate').value = data?.end_date || '';
      $('certDuration').value = data?.duration || '';
      $('certPerformance').value = data?.performance || '';
      $('certNotes').value = data?.extra_notes || '';
      openModal('certModal');
    }

    function editCert(r) { openCertModal(r.cert_type, r); }

    async function saveCertificate() {
      const name = $('certName').value.trim();
      const roleSelect = $('certRole');
      const roleId = roleSelect.value;
      const pos = roleSelect.options[roleSelect.selectedIndex]?.text || '';
      const date = $('certIssueDate').value;
      if (!name || !pos || !date) { toast('Please fill required fields', 'error'); return; }
      const body = {
        id: $('certId').value || null,
        cert_type: $('certTypeHidden').value,
        category_id: $('certCategory')?.value || null,
        recipient_name: name, position: pos, role_id: roleId,
        department: $('certDepartment').value,
        issue_date: date,
        start_date: $('certStartDate').value || null,
        end_date: $('certEndDate').value || null,
        duration: $('certDuration').value,
        performance: $('certPerformance').value,
        extra_notes: $('certNotes').value,
      };
      const r = await api('save_certificate', 'POST', body);
      if (r.success) {
        toast('Certificate saved!');
        closeModal('certModal');
        navigate(currentPage);
      } else toast(r.error || 'Error saving', 'error');
    }

    async function deleteCert(id, type) {
      confirmDelete(async () => {
        const r = await api('delete_certificate', 'POST', { id });
        if (r.success) { toast('Deleted!'); navigate(currentPage); }
        else toast('Error deleting', 'error');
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
          ${data.length === 0 ? `<tr><td colspan="7"><div class="empty-state"><div class="empty-icon">📭</div><p>No ${label} letters yet. Click "New Letter" to create one.</p></div></td></tr>`
          : data.map((r, i) => `
            <tr>
              <td><span style="color:var(--text3);font-size:0.82rem;font-family:'JetBrains Mono',monospace">${String(i + 1).padStart(3, '0')}</span></td>
              <td><strong>${r.recipient_name}</strong></td>
              <td><span class="badge badge-${color}">${r.position}</span></td>
              <td>${r.department || '—'}</td>
              <td>${fmt(r.issue_date)}</td>
              <td>${r.duration || '—'}</td>
              <td>
                <div class="table-actions">
                  <button class="btn btn-ghost btn-sm" onclick="printLetter(${JSON.stringify(r).replace(/"/g, '&quot;')})">🖨️ Print</button>
                  <button class="btn btn-ghost btn-sm" onclick="editLetter(${JSON.stringify(r).replace(/"/g, '&quot;')})">✏️ Edit</button>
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

    function getDefaultLetterData(type) {
      const today = new Date().toISOString().split('T')[0];
      const map = {
        internship: { recipient_name: 'Dinolin', position: 'Software Development Intern', department: 'Engineering', issue_date: today, start_date: '2026-07-01', end_date: '', salary: '', ctc: '', duration: '3 Months', extra_notes: 'We are pleased to offer you an internship at our company. This period will be reviewed for future employment.', employee_id: '' },
        offer: { recipient_name: 'Rijo', position: 'Fullstack Developer', department: 'Development', issue_date: today, start_date: '2026-06-01', end_date: '', salary: '₹25,000', ctc: '₹3,00,000', duration: 'Permanent', extra_notes: 'Please report by the joining date with the required documents.', employee_id: '' },
        relieving: { recipient_name: 'Sutherson Issac', position: 'Quality Analyst', department: 'Quality Assurance', issue_date: today, start_date: '2023-01-15', end_date: '2026-04-30', salary: '', ctc: '', duration: '', extra_notes: 'This letter confirms your relieving from duties with appreciation for your services.', employee_id: '' },
        experience: { recipient_name: 'Mary Thomas', position: 'Product Manager', department: 'Product', issue_date: today, start_date: '2021-05-01', end_date: '2026-04-30', salary: '', ctc: '', duration: '', extra_notes: 'This is to certify that the above employee worked with dedication and professionalism.', employee_id: '' },
        bonafide: { recipient_name: 'Samuel Peter', position: 'Business Analyst', department: 'Analytics', issue_date: today, start_date: '2025-08-01', end_date: '', salary: '', ctc: '', duration: '', extra_notes: 'This is to certify that the above person is a bonafide employee of the company.', employee_id: '' },
        'employee-offer': { recipient_name: 'Vinod Kumar', position: 'Frontend Developer', department: 'Engineering', issue_date: today, start_date: '2026-06-15', end_date: '', salary: '₹28,000', ctc: '₹3,50,000', duration: 'Permanent', extra_notes: 'We are delighted to have you join our team as a full-time employee.', employee_id: '' },
        completion: { recipient_name: 'Leena Thomas', position: 'Intern', department: 'Operations', issue_date: today, start_date: '2025-10-01', end_date: '2026-01-31', salary: '', ctc: '', duration: '4 Months', extra_notes: 'This is to certify that the internship has been completed successfully.', employee_id: '' },
        payslip: { recipient_name: 'Rijo', position: 'Software Developer', department: 'Development', issue_date: today, start_date: '', end_date: '', salary: '₹30,000', ctc: '₹3,60,000', duration: '1 Month', extra_notes: '', employee_id: '', pf_amount: '' }
      };
      return map[type] || { recipient_name: '', position: '', department: '', issue_date: today, start_date: '', end_date: '', salary: '', ctc: '', duration: '', extra_notes: '', employee_id: '', pf_amount: '' };
    }

    async function openLetterModal(type, data = null) {
      const defaults = getDefaultLetterData(type);
      const record = data ? data : defaults;

      $('letterModalTitle').textContent = data ? 'Edit Letter' : `New ${LETTER_LABELS[type] || type} Letter`;
      $('letterTypeHidden').value = type;
      $('letterId').value = data?.id || '';
      $('letterName').value = record.recipient_name || defaults.recipient_name;
      
      const catSelect = $('letterCategory');
      if (catSelect) {
          catSelect.innerHTML = '<option>Loading...</option>';
          await populateCategoryDropdown(catSelect, 'letter', data?.category_id);
      }
      
      $('letterPosition').value = record.position || defaults.position;
      $('letterDepartment').value = record.department || defaults.department;
      $('letterIssueDate').value = record.issue_date || defaults.issue_date;
      $('letterStartDate').value = record.start_date || defaults.start_date;
      $('letterEndDate').value = record.end_date || defaults.end_date;
      $('letterSalary').value = record.salary || defaults.salary;
      $('letterCTC').value = record.ctc || defaults.ctc;
      if ($('letterPfAmount')) $('letterPfAmount').value = record.pf_amount || defaults.pf_amount || '';
      $('letterDuration').value = record.duration || defaults.duration;
      $('letterNotes').value = record.extra_notes || defaults.extra_notes;
      $('letterSignatory').value = data?.signatory || 'ragupathi';
      $('letterEmployeeId').value = record.employee_id || '';
      $('salaryFieldRow').style.display = (type === 'salary' || type === 'employee' || type === 'employee-offer' || type === 'offer' || type === 'payslip') ? '' : 'none';
      if ($('pfFieldRow')) $('pfFieldRow').style.display = (type === 'payslip') ? '' : 'none';
      $('employeeIdFieldRow').style.display = (type === 'payslip') ? '' : 'none';
      openModal('letterModal');
    }

    function autoCalculateCTC(val) {
      const numericVal = parseFloat(val.replace(/[^0-9.]/g, ''));
      if (!isNaN(numericVal) && numericVal > 0) {
        const gross = Math.round(numericVal * 1.5);
        const ctc = gross * 12;
        $('letterCTC').value = '₹' + ctc.toLocaleString('en-IN');
      } else {
        $('letterCTC').value = '';
      }
    }

    function editLetter(r) { openLetterModal(r.letter_type, r); }

    async function saveLetter() {
      const name = $('letterName').value.trim();
      const pos = $('letterPosition').value.trim();
      const date = $('letterIssueDate').value;
      if (!name || !pos || !date) { toast('Please fill required fields', 'error'); return; }
      const body = {
        id: $('letterId').value || null,
        letter_type: $('letterTypeHidden').value,
        category_id: $('letterCategory')?.value || null,
        recipient_name: name, position: pos,
        department: $('letterDepartment').value,
        issue_date: date,
        start_date: $('letterStartDate').value || null,
        end_date: $('letterEndDate').value || null,
        salary: $('letterSalary').value,
        ctc: $('letterCTC').value,
        duration: $('letterDuration').value,
        extra_notes: $('letterNotes').value,
        pf_amount: $('letterPfAmount') ? $('letterPfAmount').value : null,
        signatory: $('letterSignatory').value,
        employee_id: $('letterEmployeeId').value.trim() || null,
      };
      const r = await api('save_letter', 'POST', body);
      if (r.success) {
        toast('Letter saved!');
        closeModal('letterModal');
        navigate(currentPage);
      } else toast(r.error || 'Error saving', 'error');
    }

    async function deleteLetter(id, type) {
      confirmDelete(async () => {
        const r = await api('delete_letter', 'POST', { id });
        if (r.success) { toast('Deleted!'); navigate(currentPage); }
        else toast('Error deleting', 'error');
      });
    }

    // ══════════════════════════════════════════════════════════
    // PRINT FUNCTIONS
    // ══════════════════════════════════════════════════════════
    // Cache for background image sources (converted PDFs)
    let pdfBgCache = {};

    async function getBackgroundImageSrc(url) {
      if (!url) return '';
      if (pdfBgCache[url]) return pdfBgCache[url];

      if (!url.toLowerCase().endsWith('.pdf')) {
        pdfBgCache[url] = url;
        return url;
      }

      try {
        const loadingTask = pdfjsLib.getDocument(url + '?t=' + new Date().getTime());
        const pdf = await loadingTask.promise;
        const page = await pdf.getPage(1);

        const viewport = page.getViewport({ scale: 2.5 });
        const canvas = document.createElement('canvas');
        const context = canvas.getContext('2d');
        canvas.height = viewport.height;
        canvas.width = viewport.width;

        await page.render({ canvasContext: context, viewport: viewport }).promise;
        const dataUrl = canvas.toDataURL('image/png');
        pdfBgCache[url] = dataUrl;
        return dataUrl;
      } catch (e) {
        console.error('Error rendering PDF background:', e);
        return url;
      }
    }

    function getLetterClosingHtml(signatory) {
      let sigName = 'Ragupathi';
      let sigTitle = 'Chief Executive Officer (CEO)';
      let sigCompany = company.company_name || 'Roriri Software Solutions';
      let sigAddress = company.company_address || '';

      if (signatory === 'gideon') {
        sigName = 'Gideon James Samuel';
        sigTitle = 'Director';
        sigCompany = company.company_name || 'Roriri Software Solutions';
      }

      return `
    <div style="margin-top:auto;padding-top:6px;font-size:0.85rem;line-height:1.4;text-align:left;color:#000;">
      <strong>Best regards,</strong><br><br><br><br>
      <strong>${sigName}</strong><br>
      <span style="font-weight:600;font-size:0.82rem;">${sigTitle}</span><br>
      <span style="font-weight:600;font-size:0.82rem;">${sigCompany}</span>
      ${sigAddress ? `<br><span style="font-size:0.75rem;color:#555;">${sigAddress}</span>` : ''}
    </div>
  `;
    }

    async function printCert(r) {
      const typeLabel = { intern: 'Internship', employee: 'Course Completion', iv: 'Industrial Visit' }[r.cert_type] || r.cert_type;
      // Build certificate inner HTML (content only)
      const innerHtml = `
<div class="cert-template">
  <div class="cert-border-outer"></div>
  <div class="cert-border-inner"></div>
  <div class="cert-corner tl"></div><div class="cert-corner tr"></div>
  <div class="cert-corner bl"></div><div class="cert-corner br"></div>
  ${company.company_logo ? `<div style="text-align:center; margin-bottom:12px;"><img src="${company.company_logo}" style="max-height:72px; max-width:180px; object-fit:contain;"></div>` : ''}
  <div class="cert-org-name">${company.company_name || 'Company Name'}</div>
  <div class="cert-org-sub">${company.company_address || ''}</div>
  <div class="cert-of-label">Certificate of</div>
  <div class="cert-title">${typeLabel}</div>
  <div class="cert-body">
    This is to certify that
    <div class="cert-name">${r.recipient_name}</div>
    has successfully ${r.cert_type === 'iv' ? 'completed an Industrial Visit' : r.cert_type === 'employee' ? 'completed their course' : 'completed their ' + typeLabel} at <strong>${company.company_name || 'our organization'}</strong>
    ${r.position ? `in the capacity of <strong>${r.position}</strong>` : ''}
    ${r.department ? `in the <strong>${r.department}</strong> department` : ''}
    ${r.start_date && r.end_date ? `<br>from <strong>${fmtFull(r.start_date)}</strong> to <strong>${fmtFull(r.end_date)}</strong>` : ''}
    ${r.duration ? `<br>for a period of <strong>${r.duration}</strong>` : ''}
    ${r.performance ? `<br><br>Performance has been rated as <strong style="color:#1a3a6e">${r.performance}</strong>.` : ''}
    ${r.extra_notes ? `<br><br>${r.extra_notes}` : ''}
  </div>
  <div class="cert-footer">
    <div style="font-size:0.78rem;color:#777">
      <div>Date: <strong>${fmtFull(r.issue_date)}</strong></div>
      ${company.company_phone ? `<div>${company.company_phone}</div>` : ''}
    </div>
    <div class="cert-sig">
      <div class="sig-line"></div>
      <div class="sig-label">Authorized Signatory</div>
      <div style="font-size:0.75rem;color:#888;margin-top:2px">${company.company_name || ''}</div>
    </div>
  </div>
</div>`;

      // Determine background image for certificate type (allow company-specific overrides)
      const bgIntern = company.certificate_bg_intern || company.certificate_bg || '';
      const bgIV = company.certificate_bg_iv || company.certificate_bg || '';
      const bgCourse = company.certificate_bg_course || company.certificate_bg || '';
      let bgUrl = '';
      if (r.cert_type === 'intern') bgUrl = bgIntern;
      else if (r.cert_type === 'iv') bgUrl = bgIV;
      else if (r.cert_type === 'employee' || r.cert_type === 'completion') bgUrl = bgCourse;

      function getCustomCertHtml(r) {
        const name = r.recipient_name || '';
        const pos = r.position || '';
        const dept = r.department || '';
        const start = r.start_date ? fmtFull(r.start_date) : '';
        const end = r.end_date ? fmtFull(r.end_date) : '';
        const issue = r.issue_date ? fmtFull(r.issue_date) : '';
        const roleStr = pos + (dept ? ` - ${dept}` : '');

        const baseStyle = "position:absolute; transform:translate(-50%, -100%); white-space:nowrap; z-index:10;";
        const nameStyle = baseStyle + " font-family:'Georgia',serif; font-size:2.4rem; font-style:italic; font-weight:bold; color:#1a3a6e;";
        const bodyNameStyle = baseStyle + " font-family:'Georgia',serif; font-size:1.25rem; font-weight:bold; color:#1a3a6e;";
        const roleStyle = baseStyle + " font-family:'Arial',sans-serif; font-size:1.3rem; font-weight:bold; color:#333;";
        const dateStyle = baseStyle + " font-family:'Arial',sans-serif; font-size:1.1rem; font-weight:bold; color:#333;";

        if (r.cert_type === 'employee' || r.cert_type === 'completion') {
          return `
        <div style="${nameStyle} top: 43.5%; left: 54.0%;">${name}</div>
        <div style="${roleStyle} top: 50.5%; left: 53.0%;">${roleStr}</div>
        <div style="${dateStyle} top: 56.5%; left: 24.0%;">${start}</div>
        <div style="${dateStyle} top: 56.5%; left: 48.0%;">${end}</div>
        <div style="${dateStyle} top: 85.0%; left: 21.0%;">${issue}</div>
      `;
        } else if (r.cert_type === 'intern') {
          return `
        <div style="${nameStyle} top: 41.5%; left: 55.0%;">${name}</div>
        <div style="${roleStyle} top: 49.0%; left: 62.0%;">${roleStr}</div>
        <div style="${dateStyle} top: 53.5%; left: 23.0%;">${start}</div>
        <div style="${dateStyle} top: 53.5%; left: 52.0%;">${end}</div>
      `;
        } else if (r.cert_type === 'iv') {
          return `
        <div style="${nameStyle} top: 53.0%; left: 50.0%;">${name}</div>
        <div style="${roleStyle} top: 60.0%; left: 52.0%;">${dept || pos}</div>
        <div style="${dateStyle} top: 78.0%; left: 65.0%;">${issue || start}</div>
      `;
        }
        return '';
      }

      // If we have a background image, wrap content into print-page with background for better print fidelity
      if (bgUrl) {
        // Ensure we fetch cache-busted URL
        const imgSrc = await getBackgroundImageSrc(bgUrl);
        const finalImgSrc = imgSrc.startsWith('data:') ? imgSrc : imgSrc + (imgSrc.indexOf('?') === -1 ? `?t=${new Date().getTime()}` : `&t=${new Date().getTime()}`);
        const wrapped = `
      <div style="position:relative; width:100%; height:100%; background:transparent; overflow:hidden;">
        <img src="${finalImgSrc}" class="print-bg" style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:fill;z-index:1;">
        <div class="print-content" style="position:absolute;top:0;left:0;z-index:2;padding:0 !important;width:100%;height:100%;box-sizing:border-box;overflow:hidden;display:block;background:transparent;">
          <style>
            .cert-template { display: none !important; }
          </style>
          ${innerHtml}
          ${getCustomCertHtml(r)}
        </div>
      </div>
    `;
        await showPrint('Certificate — ' + r.recipient_name, wrapped, true);
      } else {
        // No background: show plain certificate template
        await showPrint('Certificate — ' + r.recipient_name, innerHtml, true);
      }
    }

    async function printLetter(r) {
      const typeLabel = {
        internship: 'Internship Offer Letter',
        relieving: 'Relieving Letter',
        experience: 'Experience Letter',
        bonafide: 'Bonafide Letter',
        'employee-offer': 'Employee Offer Letter',
        completion: 'Completion Letter',
        payslip: 'Pay Slip'
      }[r.letter_type] || r.letter_type;
      const refNo = `REF/${new Date().getFullYear()}/${String(r.id || '0').padStart(4, '0')}`;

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
      <div style="font-family:'Times New Roman',serif; color:#000; font-size:14px; line-height:1.45;">
        <div style="text-align:center;font-size:18px;font-weight:bold;margin-bottom:25px;">
          Internship Offer Letter
        </div>

        <div style="margin-bottom:20px;">
          <strong>Date:</strong> ${fmtFull(r.issue_date)}
        </div>

        <div style="margin-bottom:15px;text-align:justify;">
          <strong>Dear ${r.recipient_name} ,</strong><br><br>
          We are pleased to offer you an <strong>Internship opportunity</strong> at <strong>RORIRI Software Solutions</strong> . We appreciate your enthusiasm and potential and believe this internship will provide you with valuable industry experience.
        </div>

        <div style="margin-bottom:15px;">
          <strong>Internship Details:</strong>
          <ul style="margin-top:5px;padding-left:20px;list-style-type:disc;">
            <li style="margin-bottom:4px;"><strong>Position:</strong> ${r.position}</li>
            <li style="margin-bottom:4px;"><strong>Start Date:</strong> ${fmtFull(r.start_date)}</li>
            <li style="margin-bottom:4px;"><strong>Duration:</strong> ${r.duration || '3 Month'}</li>
            <li style="margin-bottom:4px;"><strong>Location:</strong> Roriri Software Solution Pvt.Ltd, Nallanathapuram, Kalakad</li>
            <li style="margin-bottom:4px;"><strong>Stipend:</strong> Unpaid Internship</li>
          </ul>
        </div>

        <div style="margin-bottom:15px;">
          <strong>Internship Terms & Future Opportunities:</strong>
          <ul style="margin-top:5px;padding-left:20px;list-style-type:disc;">
            <li style="margin-bottom:4px;">During the internship, you will work on <strong>${r.position}</strong>.</li>
            <li style="margin-bottom:4px;">Your <strong>performance will be evaluated</strong> during the internship period.</li>
            <li style="margin-bottom:4px;">Upon successful completion of the internship, based on your performance and company requirements, we may offer you a <strong>full-time position</strong> with a fixed salary.</li>
          </ul>
        </div>

        <div style="margin-bottom:20px;">
          We are excited to have you as part of our team and look forward to seeing your contributions.<br><br>
          <strong>Congratulations once again, and welcome to Roriri Software Solution Pvt.Ltd,</strong>
        </div>

        <div style="margin-top:25px;">
          <strong>Best regards,</strong><br><br><br>
          <strong>${sigName}</strong><br>
          <strong>${sigTitle}</strong><br>
          <strong>${sigCompany}</strong>
        </div>
      </div>
    `;
      } else if (r.letter_type === 'employee-offer') {
        // Employee Offer Letter - matching demo format
        let sigName = 'Ragupathi';
        let sigTitle = 'Chief Executive Officer (CEO)';
        let sigCompany = 'Roriri Software Solutions';
        if (r.signatory === 'gideon') {
          sigName = 'Gideon James Samuel';
          sigTitle = 'Director,';
          sigCompany = 'Roriri Software Solutions.';
        }

        const ctcVal = r.ctc ? parseFloat(r.ctc.replace(/[^0-9.]/g, '')) : 0;
        const ctcLPA = ctcVal > 0 ? (ctcVal >= 100000 ? (ctcVal / 100000).toFixed(1) : ctcVal.toLocaleString('en-IN')) + ' LPA' : r.ctc || '';

        html = `
      <div style="font-family:'Times New Roman',serif; color:#000; font-size:14px; line-height:1.45;">
        <div style="text-align:center;font-size:18px;font-weight:bold;margin-bottom:20px;">
          Offer Letter for Employment
        </div>

        <div style="margin-bottom:8px;">To</div>
        <div style="margin-bottom:15px;">
          <strong>Dear ${r.recipient_name},</strong>
        </div>

        <div style="margin-bottom:12px;text-align:justify;">
          We are pleased to offer you the position of <strong>${r.position}</strong> at <strong>Roriri Software Solutions Private Limited</strong>. Based on your skills, expertise, and performance during the selection process, we believe you will be a valuable addition to our team.
        </div>

        <div style="margin-bottom:10px;text-align:justify;">
          Below are the details of your employment:
        </div>

        <div style="margin-bottom:12px;">
          <ul style="margin-top:5px;padding-left:20px;list-style-type:disc;">
            <li style="margin-bottom:4px;"><strong>Position:</strong> ${r.position}</li>
            <li style="margin-bottom:4px;"><strong>Date of Joining:</strong> ${fmtFull(r.start_date)}</li>
            <li style="margin-bottom:4px;"><strong>Employment Type:</strong> Full-time</li>
            <li style="margin-bottom:4px;"><strong>Location:</strong> Roriri Software Solutions Pvt Ltd, Nallanathapuram, Kalakad-627501</li>
            <li style="margin-bottom:4px;"><strong>Probation Period:</strong> ${r.duration || '3 Months'}</li>
          </ul>
        </div>

        <div style="margin-bottom:8px;"><strong>Terms & Conditions:</strong></div>
        <div style="margin-bottom:12px;">
          <ol style="margin-top:5px;padding-left:20px;">
            <li style="margin-bottom:4px;text-align:justify;">You will be responsible for developing and maintaining software applications as per company requirements.</li>
            <li style="margin-bottom:4px;text-align:justify;">Your employment will be governed by company policies, which you are required to adhere to.</li>
            <li style="margin-bottom:4px;text-align:justify;">The probation period will be evaluated based on your performance and work contributions.</li>
            <li style="margin-bottom:4px;text-align:justify;">Either party may terminate the employment with prior notice as per company policy.</li>
            <li style="margin-bottom:4px;text-align:justify;">During the three-month probation period, a stipend may be provided based on your performance and contributions. Upon successful completion of the probation period, your salary will be fixed according to your performance.</li>
            ${ctcLPA ? `<li style="margin-bottom:4px;text-align:justify;">Your total remuneration package will be ${ctcLPA} per annum.</li>` : ''}
          </ol>
        </div>

        <div style="margin-bottom:15px;text-align:justify;">
          Please confirm your acceptance of this offer by signing and returning a copy of this letter by <strong>${fmtFull(r.start_date)}</strong>. We look forward to welcoming you to <strong>Roriri Software Solutions Pvt Ltd</strong> and believe that your skills and dedication will contribute significantly to our success.
        </div>

        <div style="margin-top:20px;">
          <strong>Best regards,</strong><br><br><br>
          <strong>${sigName}</strong><br>
          <strong>${sigTitle}</strong><br>
          <strong>${sigCompany}</strong>
        </div>
      </div>
    `;

      } else if (r.letter_type === 'relieving') {
        // Relieving Letter - matching demo format
        let sigName = 'Ragupathi';
        let sigTitle = 'Chief Executive Officer (CEO)';
        let sigCompany = 'Roriri Software Solutions';
        if (r.signatory === 'gideon') {
          sigName = 'Gideon James Samuel';
          sigTitle = 'Director,';
          sigCompany = 'Roriri Software Solutions.';
        }

        // Calculate tenure
        let tenureText = '';
        if (r.start_date && r.end_date) {
          const sd = new Date(r.start_date);
          const ed = new Date(r.end_date);
          const diffMs = ed - sd;
          const diffDays = Math.floor(diffMs / (1000 * 60 * 60 * 24));
          const years = Math.floor(diffDays / 365);
          const months = Math.floor((diffDays % 365) / 30);
          if (years > 0 && months > 0) tenureText = `${years} year${years > 1 ? 's' : ''} and ${months} month${months > 1 ? 's' : ''}`;
          else if (years > 0) tenureText = `${years} year${years > 1 ? 's' : ''}`;
          else tenureText = `${months} month${months > 1 ? 's' : ''}`;
        }

        html = `
      <div style="font-family:'Times New Roman',serif; color:#000; font-size:14px; line-height:1.5;">
        <div style="text-align:center;font-size:18px;font-weight:bold;margin-bottom:20px;">
          Relieving Letter
        </div>

        <div style="margin-bottom:12px;">
          <strong>Roriri Software Solutions Pvt. Ltd.</strong>
        </div>

        <div style="margin-bottom:12px;">
          <strong>Dear ${r.recipient_name},</strong>
        </div>

        <div style="margin-bottom:12px;text-align:justify;">
          This is to acknowledge the receipt of your resignation letter dated <strong>${fmtFull(r.issue_date)}</strong> and we confirm the acceptance of your resignation from the position of <strong>${r.position}</strong> at <strong>Roriri Software Solutions Pvt. Ltd.,</strong> effective <strong>${fmtFull(r.end_date)}</strong>.
        </div>

        <div style="margin-bottom:12px;text-align:justify;">
          We sincerely appreciate your dedication and contributions during your tenure with us. Your efforts in ${r.department ? r.department.toLowerCase() : 'your department'}, and ensuring the reliability of our applications have played a vital role in improving the quality of our deliverables and supporting the growth of the company.
        </div>

        <div style="margin-bottom:12px;text-align:justify;">
          As per company policies, all exit formalities have been completed, and there are no outstanding dues from your end. Accordingly, you are hereby relieved from your duties effective <strong>${fmtFull(r.end_date)}</strong>.
        </div>

        ${r.start_date ? `<div style="margin-bottom:12px;text-align:justify;">
          Your joining date with the company was <strong>${fmtFull(r.start_date)}</strong> and we acknowledge that you have completed ${tenureText || 'a valuable period'} of valuable experience with us during this time.
        </div>` : ''}

        <div style="margin-bottom:12px;text-align:justify;">
          We thank you for your professionalism and commitment. We wish you all the very best in your future endeavors and hope you achieve continued success in your career. Please stay in touch.
        </div>

        <div style="margin-bottom:15px;">
          Wishing you all the best!
        </div>

        <div style="margin-top:25px;">
          <strong>Best regards,</strong><br><br><br>
          <strong>${sigName}</strong><br>
          <strong>${sigTitle}</strong><br>
          <strong>${sigCompany}</strong>
        </div>
      </div>
    `;

      } else if (r.letter_type === 'experience') {
        // Experience Letter - matching demo format
        let sigName = 'Ragupathi';
        let sigTitle = 'Chief Executive Officer (CEO)';
        let sigCompany = 'Roriri Software Solutions';
        if (r.signatory === 'gideon') {
          sigName = 'Gideon James Samuel';
          sigTitle = 'Director,';
          sigCompany = 'Roriri Software Solutions.';
        }

        // Calculate tenure
        let tenureText = '';
        if (r.start_date && r.end_date) {
          const sd = new Date(r.start_date);
          const ed = new Date(r.end_date);
          const diffMs = ed - sd;
          const diffDays = Math.floor(diffMs / (1000 * 60 * 60 * 24));
          const years = Math.floor(diffDays / 365);
          const months = Math.floor((diffDays % 365) / 30);
          if (years > 0 && months > 0) tenureText = `${years} year${years > 1 ? 's' : ''} and ${months} month${months > 1 ? 's' : ''}`;
          else if (years > 0) tenureText = `${years} year${years > 1 ? 's' : ''}`;
          else tenureText = `${months} month${months > 1 ? 's' : ''}`;
        }

        html = `
      <div style="font-family:'Times New Roman',serif; color:#000; font-size:15px; line-height:1.6;">
        <div style="text-align:center;font-size:18px;font-weight:bold;text-transform:uppercase;margin-bottom:30px;">
          Experience Letter
        </div>

        <div style="margin-bottom:15px;text-align:justify;">
          This is to certify that <strong>${r.recipient_name}</strong> was employed with <strong>Roriri Software Solutions Pvt. Ltd.</strong> as a <strong>${r.position}</strong> from <strong>${fmtFull(r.start_date)}</strong> to <strong>${fmtFull(r.end_date)}</strong>. During their tenure of ${tenureText || r.duration || 'the employment period'}, <strong>${r.recipient_name}</strong> consistently demonstrated dedication and effectiveness in the role of <strong>${r.position}</strong>, making significant contributions to our company. We highly appreciate their efforts and contributions during this time with us and wish them all the best in future endeavors.
        </div>

        <div style="margin-top:35px;">
          <strong>Best regards,</strong><br>
          <strong>${sigName}</strong><br><br>
          <strong>${sigTitle}</strong><br>
          <strong>${sigCompany}</strong>
        </div>
      </div>
    `;

      } else if (r.letter_type === 'payslip') {
        // Pay Slip - matching demo format with blue table
        let sigName = 'Ragupathi';
        let sigTitle = 'Chief Executive Officer (CEO)';
        let sigCompany = 'Roriri Software Solutions';
        if (r.signatory === 'gideon') {
          sigName = 'Gideon James Samuel';
          sigTitle = 'Director,';
          sigCompany = 'Roriri Software Solutions.';
        }

        const grossSalVal = r.salary ? parseFloat(r.salary.replace(/[^0-9.]/g, '')) || 0 : 0;
        const basicSalVal = Math.round(grossSalVal / 1.5);
        const hraVal = Math.round(basicSalVal * 0.4);
        const specialVal = grossSalVal - basicSalVal - hraVal;

        const formattedBasic = grossSalVal > 0 ? '₹' + basicSalVal.toLocaleString('en-IN') : r.salary || '—';
        const hra = grossSalVal > 0 ? '₹' + hraVal.toLocaleString('en-IN') : '—';
        const specialAllowances = grossSalVal > 0 ? '₹' + specialVal.toLocaleString('en-IN') : '—';
        const grossEarnings = grossSalVal > 0 ? '₹' + grossSalVal.toLocaleString('en-IN') : '—';
        let pfAmountVal = Math.round(basicSalVal * 0.05);
        if (r.pf_amount && !isNaN(parseFloat(r.pf_amount))) {
          pfAmountVal = parseFloat(r.pf_amount);
        }
        const pfTax = grossSalVal > 0 || pfAmountVal > 0 ? '₹' + pfAmountVal.toLocaleString('en-IN') : '—';
        const totalDeductions = pfTax;
        const deductVal = pfAmountVal;
        const netPay = grossSalVal > 0 ? '₹' + (grossSalVal - deductVal).toLocaleString('en-IN') : '—';

        // Helper to generate the payslip HTML content for a specific month
        function getPayslipPageHtml(monthName, yearName, formattedIssueDate) {
          return `
        <div style="font-family:'Times New Roman',serif; color:#000; font-size:13.5px; line-height:1.45;">
          <div style="text-align:center;font-size:17px;font-weight:bold;margin-bottom:18px;">
            Salary Slip for the Month of ${monthName} ${yearName}
          </div>

          <div style="margin-bottom:12px;">
            <strong>Employee Details:</strong>
            <ul style="margin-top:5px;padding-left:20px;list-style-type:disc;">
              <li style="margin-bottom:3px;"><strong>Employee Name :</strong> ${r.recipient_name}</li>
              <li style="margin-bottom:3px;"><strong>Employee ID :</strong> ${r.employee_id || String(r.id || '0').substring(0, 6)}</li>
              <li style="margin-bottom:3px;"><strong>Designation :</strong> ${r.position}</li>
              <li style="margin-bottom:3px;"><strong>Salary Period :</strong> ${formattedIssueDate}</li>
            </ul>
          </div>

          <div style="margin-bottom:8px;"><strong>Earnings:</strong></div>

          <table style="width:100%; table-layout:fixed; border-collapse:collapse; margin-bottom:12px; font-size:13px; border:2px solid #1a3a6e;">
            <thead>
              <tr style="background:#1a3a6e; color:#fff;">
                <th style="width:30%; padding:8px 10px; border:1px solid #1a3a6e; text-align:left; font-size:12px; text-transform:uppercase;">Earnings Description</th>
                <th style="width:20%; padding:8px 10px; border:1px solid #1a3a6e; text-align:right; font-size:12px; text-transform:uppercase;">Amount (Monthly)</th>
                <th style="width:30%; padding:8px 10px; border:1px solid #1a3a6e; text-align:left; font-size:12px; text-transform:uppercase;">Deductions</th>
                <th style="width:20%; padding:8px 10px; border:1px solid #1a3a6e; text-align:right; font-size:12px; text-transform:uppercase;">Amount (Monthly)</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td style="padding:8px 10px; border:1px solid #ddd;">Basic Salary</td>
                <td style="padding:8px 10px; border:1px solid #ddd; text-align:right;">${formattedBasic}</td>
                <td style="padding:8px 10px; border:1px solid #ddd;">PF / Professional Tax</td>
                <td style="padding:8px 10px; border:1px solid #ddd; text-align:right;">${pfTax}</td>
              </tr>
              <tr>
                <td style="padding:8px 10px; border:1px solid #ddd;">House Rent Allowance (HRA)</td>
                <td style="padding:8px 10px; border:1px solid #ddd; text-align:right;">${hra}</td>
                <td style="padding:8px 10px; border:1px solid #ddd;">Other Deductions</td>
                <td style="padding:8px 10px; border:1px solid #ddd; text-align:right;">₹0</td>
              </tr>
              <tr>
                <td style="padding:8px 10px; border:1px solid #ddd;">Special Allowances</td>
                <td style="padding:8px 10px; border:1px solid #ddd; text-align:right;">${specialAllowances}</td>
                <td style="padding:8px 10px; border:1px solid #ddd; font-weight:bold;">Total Deductions</td>
                <td style="padding:8px 10px; border:1px solid #ddd; text-align:right; font-weight:bold;">${totalDeductions}</td>
              </tr>
              <tr style="background:#1a3a6e; color:#fff; font-weight:bold;">
                <td style="padding:8px 10px; border:1px solid #1a3a6e;">Gross Earnings</td>
                <td style="padding:8px 10px; border:1px solid #1a3a6e; text-align:right;">${grossEarnings}</td>
                <td style="padding:8px 10px; border:1px solid #1a3a6e;">Net Take-Home Pay</td>
                <td style="padding:8px 10px; border:1px solid #1a3a6e; text-align:right;">${netPay}</td>
              </tr>
            </tbody>
          </table>

          <div style="margin-top:20px;">
            <strong>Authorized Signature</strong><br><br><br>
            <strong>${sigName}</strong><br>
            <strong>${sigTitle}</strong><br>
            <strong>${sigCompany}</strong>
          </div>
        </div>
      `;
        }

        // Helper to wrap a single page with letterhead/styles
        async function wrapPageHtml(pageContent, isLandscape = false) {
          const pw = isLandscape ? '297mm' : '210mm';
          const ph = isLandscape ? '210mm' : '297mm';
          if (company.letterhead_image) {
            const imgSrc = await getBackgroundImageSrc(company.letterhead_image);
            return `
          <div class="print-page" style="position:relative; width:${pw}!important; height:${ph}!important; page-break-after:always; break-after:page;">
            <img src="${imgSrc}" class="print-bg" style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:fill;z-index:1;">
            <div class="print-content" style="position:relative;z-index:2;padding:42mm 18mm 50mm 18mm !important;width:${pw}!important;height:${ph}!important;box-sizing:border-box;overflow:hidden;background:transparent;">
              <style>
                .letter-header { display: none !important; }
                .letter-watermark { display: none !important; }
                .letter-seal { display: none !important; }
                .letter-template { background: transparent !important; }
              </style>
              ${pageContent}
            </div>
          </div>
        `;
          } else {
            const paddingStyle = 'padding:40mm 18mm 15mm 18mm;';
            return `
          <div class="print-page" style="width:${pw}!important; height:${ph}!important; page-break-after:always; break-after:page;">
            <div class="print-content" style="${paddingStyle}width:${pw}!important;height:${ph}!important;box-sizing:border-box;overflow:hidden;">
              ${pageContent}
            </div>
          </div>
        `;
          }
        }

        // Check if start_date and end_date span multiple months
        let months = [];
        if (r.start_date && r.end_date) {
          let startD = new Date(r.start_date);
          let endD = new Date(r.end_date);
          if (startD < endD) {
            let current = new Date(startD.getFullYear(), startD.getMonth(), 1);
            let endCompare = new Date(endD.getFullYear(), endD.getMonth(), 1);
            let limit = endCompare;
            if (endD.getDate() === 1 && current < endCompare) {
              limit = new Date(endD.getFullYear(), endD.getMonth() - 1, 1);
            }
            while (current <= limit) {
              months.push(new Date(current));
              current.setMonth(current.getMonth() + 1);
            }
          }
        }

        if (months.length > 1) {
          // Multi-page payslip!
          let pages = [];
          for (const m of months) {
            const monthName = m.toLocaleString('en-IN', { month: 'long' });
            const yearName = m.getFullYear();
            // Get the last day of the month as the formatted issue date
            const y = m.getFullYear();
            const mon = String(m.getMonth() + 1).padStart(2, '0');
            const d = String(new Date(y, m.getMonth() + 1, 0).getDate()).padStart(2, '0');
            const dateString = `${y}-${mon}-${d}`;
            const formattedIssueDate = fmtFull(dateString);

            const pageContent = getPayslipPageHtml(monthName, yearName, formattedIssueDate);
            const wrappedPage = await wrapPageHtml(pageContent);
            pages.push(wrappedPage);
          }
          html = `<div class="multi-page-print">${pages.join('<div class="html2pdf__page-break"></div>')}</div>`;
        } else {
          const issueD = r.issue_date ? new Date(r.issue_date) : new Date();
          const monthName = issueD.toLocaleString('en-IN', { month: 'long' });
          const yearName = issueD.getFullYear();
          const pageContent = getPayslipPageHtml(monthName, yearName, fmtFull(r.issue_date));
          html = pageContent;
        }

      } else {
        // Bonafide, completion, and any other letter types - use generic template
        let bodyContent = '';
        if (r.letter_type === 'bonafide') {
          bodyContent = `<p><strong>TO WHOMSOEVER IT MAY CONCERN</strong></p>
      <p>This is to certify that <span class="highlight">${r.recipient_name}</span> is a bonafide employee of <span class="highlight">${company.company_name || 'our organization'}</span>, working as a <span class="highlight">${r.position}</span>${r.department ? ` in the <span class="highlight">${r.department}</span> Department` : ''}.</p>
      ${r.start_date ? `<p>They have been working with us since <span class="highlight">${fmtFull(r.start_date)}</span>.</p>` : ''}
      <p>According to our company records, their conduct and character have been consistently good.</p>
      <p>This certificate is issued upon the request of the employee for official purposes.</p>
      ${r.extra_notes ? `<p>${r.extra_notes}</p>` : ''}`;
        } else if (r.letter_type === 'completion') {
          bodyContent = `<p>Dear <span class="highlight">${r.recipient_name}</span>,</p>
      <p>This is to certify that <span class="highlight">${r.recipient_name}</span> has successfully completed their tenure as <span class="highlight">${r.position}</span>${r.department ? ` in the <span class="highlight">${r.department}</span> Department` : ''} at <span class="highlight">${company.company_name || 'our organization'}</span>.
      ${r.start_date && r.end_date ? `The period of service was from <span class="highlight">${fmtFull(r.start_date)}</span> to <span class="highlight">${fmtFull(r.end_date)}</span>.` : ''}
      ${r.duration ? `Total duration: <span class="highlight">${r.duration}</span>.` : ''}</p>
      <p>During this period, ${r.recipient_name} has demonstrated professionalism and dedication. We wish them the very best in their future endeavours.</p>
      ${r.extra_notes ? `<p>${r.extra_notes}</p>` : ''}`;
        } else {
          bodyContent = `<p>Dear <span class="highlight">${r.recipient_name}</span>,</p>
      ${r.extra_notes ? `<p>${r.extra_notes}</p>` : ''}`;
        }

        html = `
  <div class="letter-template">
    <div class="letter-watermark"><span>${company.company_name || 'COMPANY'}</span></div>
    <div class="letter-content-wrap">
      <div class="letter-header">
        <div class="letter-company-info">
          <h2>${company.company_name || 'Company Name'}</h2>
          <p>${company.company_tagline || ''}</p>
          <p style="margin-top:4px;font-size:0.75rem">${company.company_address || ''}</p>
          <p style="font-size:0.75rem">${company.company_phone || ''} ${company.company_email ? '| ' + company.company_email : ''}</p>
        </div>
        ${company.company_logo ? `<div style="width:80px; height:80px; display:flex; justify-content:flex-end;"><img src="${company.company_logo}" style="max-width:100%; max-height:100%; object-fit:contain;"></div>` : `<div class="letter-logo-box">${(company.company_name || 'C')[0]}</div>`}
      </div>
      ${(r.letter_type !== 'bonafide' && r.letter_type !== 'completion') ? `
      <div class="letter-ref">
        <div>Ref No: <strong>${refNo}</strong></div>
        <div>Date: <strong>${fmtFull(r.issue_date)}</strong></div>
      </div>
      <div class="letter-subject">${typeLabel.toUpperCase()} — ${r.recipient_name.toUpperCase()}</div>
      ` : ''}
      <div class="letter-body">${bodyContent}</div>
      <div class="letter-closing">
        ${getLetterClosingHtml(r.signatory)}
      </div>
    </div>
    <div class="letter-seal">OFFICIAL<br>DOCUMENT<br>${new Date().getFullYear()}</div>
  </div>`;
      }
      await showPrint(`${typeLabel} — ${r.recipient_name}`, html);
    }

    async function showPrint(title, html, isLandscape = false) {
      window._isPrintLandscape = isLandscape;
      const pw = isLandscape ? '297mm' : '210mm';
      const ph = isLandscape ? '210mm' : '297mm';

      // Wrap with letterhead only for LETTERS.
      // Certificates must use certificate-specific backgrounds, not letter pad.
      const isLetter = typeof title === 'string' && title.toLowerCase().includes('letter');

      // If title doesn't contain the word 'letter' (we now pass `${typeLabel} — ${name}`),
      // still treat letter documents as letters by checking letter template markers.
      const isLetterDoc = /offer letter|relieving letter|experience letter|bonafide letter|internship offer letter|employee offer letter|completion letter|pay slip/i.test(title) ||
        /letter-template|letter-header|letter-subject|letter-closing|letter-seal/i.test(html);



      if (html.includes('multi-page-print')) {
        html = `
      <style>
        .multi-page-print { display: block !important; width: 100% !important; }
        .print-page { page-break-after: always !important; break-after: page !important; display: block !important; position: relative !important; margin: 0 auto 20px auto !important; }
        .html2pdf__page-break { page-break-before: always !important; break-before: page !important; height: 0 !important; overflow: hidden !important; }
        @media print { 
          .print-page { position: relative !important; margin: 0 !important; page-break-after: always !important; break-after: page !important; }
          @page { size: A4 ${isLandscape ? 'landscape' : 'portrait'}; } 
        }
      </style>
      ${html}
    `;
      } else if (company.letterhead_image && (isLetter || isLetterDoc)) {
        const imgSrc = await getBackgroundImageSrc(company.letterhead_image);
        html = `
      <div class="print-page" style="position:relative; width:${pw}!important; height:${ph}!important;">
        <img src="${imgSrc}" class="print-bg" style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:fill;z-index:1;">
        <div class="print-content" style="position:relative;z-index:2;padding:42mm 18mm 50mm 18mm !important;width:${pw}!important;height:${ph}!important;box-sizing:border-box;overflow:hidden;">
          <style>
            @media print { @page { size: A4 ${isLandscape ? 'landscape' : 'portrait'}; } }
            /* hide only decorative letter elements, but keep template content (ref/date/phone/address) */
            .letter-header { display: none !important; }
            .letter-watermark { display: none !important; }
            .letter-seal { display: none !important; }
            .letter-template { background: transparent !important; }
          </style>
          ${html}
        </div>
      </div>
    `;
      } else {
        // Default fallback wrapper (no letterpad)
        const paddingStyle = (isLetter || isLetterDoc) ? 'padding:40mm 18mm 15mm 18mm;' : 'padding:0; display:flex; align-items:center; justify-content:center;';
        html = `
      <div class="print-page" style="width:${pw}!important; height:${ph}!important;">
        <div class="print-content" style="${paddingStyle}width:${pw}!important;height:${ph}!important;box-sizing:border-box;overflow:hidden;">
          <style>
            @media print { @page { size: A4 ${isLandscape ? 'landscape' : 'portrait'}; } }
          </style>
          ${html}
        </div>
      </div>
    `;
      }

      $('printModalTitle').textContent = title;
      $('printContent').innerHTML = html;

      // Handle Background Option visibility (only for Letters)
      const bgOptionContainer = $('printBgOptionContainer');
      const bgSelector = $('printBgSelector');
      if (bgOptionContainer) {
        if (isLetter || isLetterDoc) {
          bgOptionContainer.style.display = 'flex';
          if (bgSelector) bgSelector.value = 'with';
          // Cache the content so we can toggle background
          window._lastPrintHtmlOriginal = html;
          window._lastPrintIsLandscape = isLandscape;
          window._lastPrintTitle = title;
        } else {
          bgOptionContainer.style.display = 'none';
          window._lastPrintHtmlOriginal = null;
        }
      }

      openModal('printModal');
    }

    async function togglePrintBackground(mode) {
      if (!window._lastPrintHtmlOriginal) return;
      const content = $('printContent');
      const pw = window._lastPrintIsLandscape ? '297mm' : '210mm';
      const ph = window._lastPrintIsLandscape ? '210mm' : '297mm';

      if (mode === 'without') {
        // Strip the print-bg image and return clean letter pad style
        let cleanHtml = window._lastPrintHtmlOriginal;
        // Strip background img tags and force transparent background inline styles
        cleanHtml = cleanHtml.replace(/<img[^>]*class="print-bg"[^>]*>/gi, '');
        // Replace padding for letter pad to default clean layout
        cleanHtml = cleanHtml.replace(/padding:42mm 18mm 50mm 18mm/gi, 'padding:20mm 18mm 15mm 18mm');
        content.innerHTML = cleanHtml;
      } else {
        // Restore original with background
        content.innerHTML = window._lastPrintHtmlOriginal;
      }
    }

    function shareWhatsApp() {
      const title = $('printModalTitle').textContent || 'Document';
      const rawPhone = company.company_phone || '';
      // Sanitize phone number to keep only digits (e.g., +91 98765 43210 -> 919876543210)
      const cleanPhone = rawPhone.replace(/\D/g, '');
      const text = encodeURIComponent(`Hi! Here is the document: *${title}* generated by ${company.company_name || 'our company'}.`);
      
      // If a company phone is saved, send the WhatsApp message targeting that number as receiver/sender helper
      const whatsappUrl = cleanPhone 
        ? `https://api.whatsapp.com/send?phone=${cleanPhone}&text=${text}`
        : `https://api.whatsapp.com/send?text=${text}`;
        
      window.open(whatsappUrl, '_blank');
    }

    function shareEmail() {
      const title = $('printModalTitle').textContent || 'Document';
      const subject = encodeURIComponent(`Document Details: ${title}`);
      const body = encodeURIComponent(`Hi,\n\nPlease find attached details regarding: ${title}.\n\nBest regards,\n${company.company_name || 'CompanyOS'}`);
      const compEmail = company.company_email || '';
      
      // Construct mailto link. To email is left blank or filled with company email as sender reference copy
      const mailtoUrl = compEmail 
        ? `mailto:${compEmail}?subject=${subject}&body=${body}`
        : `mailto:?subject=${subject}&body=${body}`;
        
      window.location.href = mailtoUrl;
    }

    function doPrint() {
      const area = $('printArea');
      let printHtml = $('printContent').innerHTML;

      const bgSelector = $('printBgSelector');
      if (bgSelector && bgSelector.value === 'without') {
        // Strip the print-bg image for printing
        printHtml = printHtml.replace(/<img[^>]*class="print-bg"[^>]*>/gi, '');
        // Replace padding for letter pad to default clean layout
        printHtml = printHtml.replace(/padding:42mm 18mm 50mm 18mm/gi, 'padding:20mm 18mm 15mm 18mm');
      }

      area.innerHTML = printHtml;
      area.style.display = 'block';

      window.addEventListener('afterprint', () => {
        area.style.display = 'none';
        area.innerHTML = '';
      }, { once: true });

      window.print();
    }

    // ══════════════════════════════════════════════════════════
    // EXPORT PDF (uses html2pdf.js)
    // ══════════════════════════════════════════════════════════
    function exportPDF() {
      const content = $('printContent');
      const title = $('printModalTitle').textContent || 'Document';
      const isLandscape = window._isPrintLandscape === true;
      const opt = {
        margin: 0,
        filename: title.replace(/[^a-zA-Z0-9]/g, '_') + '.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 3, useCORS: true, logging: false },
        jsPDF: { unit: 'mm', format: 'a4', orientation: isLandscape ? 'landscape' : 'portrait' },
        pagebreak: { mode: ['css', 'legacy'] }
      };
      // Temporary style adjustments to render properly without letterhead if selected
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
        { k: 'cert_type', l: 'Type', r: r => `<span class="badge badge-${CERT_COLORS[r.cert_type] || 'blue'}">${CERT_LABELS[r.cert_type] || r.cert_type}</span>` },
        { k: 'recipient_name', l: 'Name', r: r => `<strong>${r.recipient_name}</strong>` },
        { k: 'position', l: 'Position' },
        { k: 'department', l: 'Department', r: r => r.department || '—' },
        { k: 'issue_date', l: 'Issue Date', r: r => fmt(r.issue_date) },
        { k: 'duration', l: 'Duration', r: r => r.duration || '—' },
        { k: 'performance', l: 'Performance', r: r => r.performance ? `<span class="badge badge-green">${r.performance}</span>` : '—' },
      ], 'certs', r => printCert(r));
    }

    async function renderReportLetters() {
      const data = await api('report_letters');
      renderReportGrid('Letter Records', data, [
        { k: 'letter_type', l: 'Type', r: r => `<span class="badge badge-${LETTER_COLORS[r.letter_type] || 'blue'}">${LETTER_LABELS[r.letter_type] || r.letter_type}</span>` },
        { k: 'recipient_name', l: 'Name', r: r => `<strong>${r.recipient_name}</strong>` },
        { k: 'position', l: 'Position' },
        { k: 'department', l: 'Department', r: r => r.department || '—' },
        { k: 'issue_date', l: 'Issue Date', r: r => fmt(r.issue_date) },
        { k: 'duration', l: 'Duration', r: r => r.duration || '—' },
      ], 'letters', r => printLetter(r));
    }

    function renderReportGrid(title, data, cols, key, onPrint) {
      const types = key === 'certs'
        ? [{ v: '', l: 'All Types' }, { v: 'intern', l: 'Intern' }, { v: 'employee', l: 'Employee' }, { v: 'iv', l: 'IV' }]
        : [{ v: '', l: 'All Types' }, { v: 'internship', l: 'Internship' }, { v: 'relieving', l: 'Relieving' }, { v: 'experience', l: 'Experience' }, { v: 'bonafide', l: 'Bonafide' }, { v: 'employee-offer', l: 'Employee Offer' }, { v: 'completion', l: 'Completion' }, { v: 'payslip', l: 'Pay Slip' }];

      $('pageContent').innerHTML = `
    <div class="table-card">
      <div class="table-header">
        <h3>${title} <span class="badge badge-blue" style="margin-left:10px" id="reportCount">${data.length} records</span></h3>
        <div class="table-toolbar">
          <div class="search-box">
            <span>🔍</span>
            <input type="text" id="reportSearch" placeholder="Search..." oninput="filterTable('reportTable',this.value)">
          </div>
          <button class="btn btn-export btn-sm" onclick="exportExcel('reportTable','${title.replace(/\s/g, '_')}')">📊 Excel</button>
        </div>
      </div>
      <div style="padding:14px 28px 0;display:flex;gap:10px;flex-wrap:wrap">
        ${types.map(t => `<button class="filter-chip ${t.v === '' ? 'active' : ''}" onclick="filterByType(this,'${t.v}','${key}')">${t.l}</button>`).join('')}
      </div>
      <div style="overflow-x:auto;margin-top:10px">
      <table id="reportTable">
        <thead><tr>
          <th>#</th>${cols.map(c => `<th>${c.l}</th>`).join('')}<th>Actions</th>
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
      if (!data.length) return `<tr><td colspan="${cols.length + 2}"><div class="empty-state"><div class="empty-icon">📭</div><p>No records found.</p></div></td></tr>`;
      return data.map((r, i) => `<tr>
    <td><span style="color:var(--text3);font-size:0.82rem;font-family:'JetBrains Mono',monospace">${String(i + 1).padStart(3, '0')}</span></td>
    ${cols.map(c => `<td>${c.r ? c.r(r) : r[c.k] || '—'}</td>`).join('')}
    <td>
      <div class="table-actions">
        ${(window._reportKey === 'letters' && r.letter_type === 'payslip') ? `<button class="btn btn-ghost btn-sm" onclick="editLetter(${JSON.stringify(r).replace(/"/g, '&quot;')})">✏️ Edit</button>` : ''}
        <button class="btn btn-ghost btn-sm" onclick="window._reportOnPrint(${JSON.stringify(r).replace(/"/g, '&quot;')})">👁️ View</button>
        <button class="btn btn-ghost btn-sm" onclick="window._reportOnPrint(${JSON.stringify(r).replace(/"/g, '&quot;')})">🖨️ Reprint</button>
      </div>
    </td>
  </tr>`).join('');
    }

    function filterByType(btn, type, key) {
      document.querySelectorAll('.filter-chip').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const all = window._reportAll || [];
      const filtered = type ? all.filter(r => (r.cert_type || r.letter_type) === type) : all;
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
        <label>Letterpad Background</label>
        <div style="display:flex; align-items:center; gap:16px;">
          <div id="settingsLetterheadPreview" style="width:120px; height:60px; border-radius:12px; background:var(--surface2); display:flex; align-items:center; justify-content:center; overflow:hidden;">
            <span style="color:var(--text3);font-size:16px;text-align:center;">Letterpad<br>Preview</span>
          </div>
          <input type="file" id="sLetterheadFile" accept="image/*,application/pdf" style="flex:1;">
          <button class="btn btn-danger btn-sm" onclick="removeLetterhead()" type="button" id="removeLetterheadBtn" style="display:none;">Remove</button>
        </div>
        <small style="color:var(--text3);">Upload your company letter pad background here; it will appear on all letters.</small>
      </div>
      <div class="form-field">
        <label>Certificate Backgrounds</label>
        <div style="display:flex; flex-direction:column; gap:12px;">
          <div style="display:flex; align-items:center; gap:12px;">
            <div id="settingsCertInternPreview" style="width:140px; height:80px; border-radius:8px; background:var(--surface2); display:flex; align-items:center; justify-content:center; overflow:hidden;">Preview</div>
            <input type="file" id="sCertInternFile" accept="image/*,application/pdf" style="flex:1;">
            <button class="btn btn-danger btn-sm" onclick="removeCertBg('intern')" type="button" id="removeCertInternBtn" style="display:none;">Remove</button>
          </div>
          <div style="display:flex; align-items:center; gap:12px;">
            <div id="settingsCertIVPreview" style="width:140px; height:80px; border-radius:8px; background:var(--surface2); display:flex; align-items:center; justify-content:center; overflow:hidden;">Preview</div>
            <input type="file" id="sCertIVFile" accept="image/*,application/pdf" style="flex:1;">
            <button class="btn btn-danger btn-sm" onclick="removeCertBg('iv')" type="button" id="removeCertIVBtn" style="display:none;">Remove</button>
          </div>
          <div style="display:flex; align-items:center; gap:12px;">
            <div id="settingsCertCoursePreview" style="width:140px; height:80px; border-radius:8px; background:var(--surface2); display:flex; align-items:center; justify-content:center; overflow:hidden;">Preview</div>
            <input type="file" id="sCertCourseFile" accept="image/*,application/pdf" style="flex:1;">
            <button class="btn btn-danger btn-sm" onclick="removeCertBg('course')" type="button" id="removeCertCourseBtn" style="display:none;">Remove</button>
          </div>
        </div>
        <small style="color:var(--text3);">Upload per-type certificate backgrounds (intern / IV / course completion).</small>
      </div>
      <div class="form-field">
        <label>Company Name</label>
          <input type="text" id="sCompanyNamePage" value="${company.company_name || ''}" placeholder="Your Company Pvt Ltd">
        </div>
        <div class="form-field">
          <label>Tagline</label>
          <input type="text" id="sTaglinePage" value="${company.company_tagline || ''}" placeholder="Excellence in Every Step">
        </div>
        <div class="form-row">
          <div class="form-field">
            <label>Phone</label>
            <input type="text" id="sPhonePage" value="${company.company_phone || ''}" placeholder="+91 98765 43210">
          </div>
          <div class="form-field">
            <label>Email</label>
            <input type="email" id="sEmailPage" value="${company.company_email || ''}" placeholder="admin@company.com">
          </div>
        </div>
        <div class="form-field">
          <label>Website</label>
          <input type="text" id="sWebsitePage" value="${company.company_website || ''}" placeholder="www.company.com">
        </div>
        <div class="form-field">
          <label>Full Address (appears on all documents)</label>
          <textarea id="sAddressPage" placeholder="Street, City, State - Pincode">${company.company_address || ''}</textarea>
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

      // Upload certificate backgrounds if selected
      const certInternFile = $('sCertInternFile').files[0];
      if (certInternFile) {
        const fd = new FormData(); fd.append('cert_bg', certInternFile);
        try {
          const res = await fetch(`${API}?action=upload_cert_bg&type=intern`, { method: 'POST', body: fd, credentials: 'include' });
          const data = await res.json();
          if (data.success) company.certificate_bg_intern = data.bg_url;
          else { toast('Intern certificate upload failed: ' + data.error, 'error'); btn.disabled = false; btn.innerHTML = '💾 Save Settings'; return; }
        } catch (e) { toast('Intern certificate upload error', 'error'); btn.disabled = false; btn.innerHTML = '💾 Save Settings'; return; }
      }
      const certIVFile = $('sCertIVFile').files[0];
      if (certIVFile) {
        const fd = new FormData(); fd.append('cert_bg', certIVFile);
        try {
          const res = await fetch(`${API}?action=upload_cert_bg&type=iv`, { method: 'POST', body: fd, credentials: 'include' });
          const data = await res.json();
          if (data.success) company.certificate_bg_iv = data.bg_url;
          else { toast('IV certificate upload failed: ' + data.error, 'error'); btn.disabled = false; btn.innerHTML = '💾 Save Settings'; return; }
        } catch (e) { toast('IV certificate upload error', 'error'); btn.disabled = false; btn.innerHTML = '💾 Save Settings'; return; }
      }
      const certCourseFile = $('sCertCourseFile').files[0];
      if (certCourseFile) {
        const fd = new FormData(); fd.append('cert_bg', certCourseFile);
        try {
          const res = await fetch(`${API}?action=upload_cert_bg&type=course`, { method: 'POST', body: fd, credentials: 'include' });
          const data = await res.json();
          if (data.success) company.certificate_bg_course = data.bg_url;
          else { toast('Course certificate upload failed: ' + data.error, 'error'); btn.disabled = false; btn.innerHTML = '💾 Save Settings'; return; }
        } catch (e) { toast('Course certificate upload error', 'error'); btn.disabled = false; btn.innerHTML = '💾 Save Settings'; return; }
      }

      const body = {
        company_name: $('sCompanyNamePage').value,
        company_tagline: $('sTaglinePage').value,
        company_phone: $('sPhonePage').value,
        company_email: $('sEmailPage').value,
        company_website: $('sWebsitePage').value,
        company_address: $('sAddressPage').value,
      };
      const r = await api('update_company', 'POST', body);
      if (r.success) {
        Object.assign(company, body);
        updateSidebarInfo();
        $('sLogoFile').value = '';
        toast('Company settings saved!');
      } else toast('Error saving', 'error');

      btn.disabled = false;
      btn.innerHTML = '💾 Save Settings';
    }

    async function removeLogo() {
      if (!confirm("Are you sure you want to remove the logo?")) return;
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
      if (!confirm("Are you sure you want to remove the letterpad background?")) return;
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

    async function removeCertBg(type) {
      if (!confirm('Are you sure you want to remove this certificate background?')) return;
      const r = await fetch(`${API}?action=remove_cert_bg&type=${encodeURIComponent(type)}`, { method: 'POST', credentials: 'include' });
      const data = await r.json();
      if (data.success) {
        if (type === 'intern') company.certificate_bg_intern = null;
        else if (type === 'iv') company.certificate_bg_iv = null;
        else if (type === 'course') company.certificate_bg_course = null;
        updateSidebarInfo();
        toast('Certificate background removed!');
      } else {
        toast('Failed to remove certificate background', 'error');
      }
    }

    function openSettingsModal() { navigate('settings'); }

    // ══════════════════════════════════════════════════════════
    // BULK SELECTION AND PRINT / IMPORT Logic
    // ══════════════════════════════════════════════════════════
    function toggleSelectAllCerts(headerCheckbox) {
      const checkboxes = document.querySelectorAll('.cert-select');
      checkboxes.forEach(cb => {
        cb.checked = headerCheckbox.checked;
      });
      updateBulkSelection();
    }

    function updateBulkSelection() {
      const checkboxes = document.querySelectorAll('.cert-select');
      const selectedIds = [];
      checkboxes.forEach(cb => {
        if (cb.checked) selectedIds.push(cb.value);
      });

      const bulkPrintBtn = $('bulkPrintBtn');
      const bulkDeleteBtn = $('bulkDeleteBtn');
      const selectAll = $('selectAllCerts');

      if (selectAll) {
        const total = checkboxes.length;
        const checked = selectedIds.length;
        selectAll.checked = total > 0 && checked === total;
        selectAll.indeterminate = checked > 0 && checked < total;
      }

      if (bulkPrintBtn) {
        bulkPrintBtn.disabled = selectedIds.length === 0;
        bulkPrintBtn.textContent = `🖨️ Bulk Print (${selectedIds.length})`;
      }
      if (bulkDeleteBtn) {
        bulkDeleteBtn.disabled = selectedIds.length === 0;
        bulkDeleteBtn.textContent = `🗑️ Bulk Delete (${selectedIds.length})`;
        if (selectedIds.length > 0) {
          bulkDeleteBtn.style.display = 'inline-flex';
        } else {
          bulkDeleteBtn.style.display = 'none';
        }
      }

      window._selectedCertIds = selectedIds;
    }

    function bulkDeleteCertificates(type) {
      const ids = window._selectedCertIds || [];
      if (ids.length === 0) return;
      confirmDelete(async () => {
        const r = await api('delete_certificates_bulk', 'POST', { ids });
        if (r.success) {
          toast(`Successfully deleted ${ids.length} certificates!`);
          navigate(currentPage);
        } else {
          toast('Error deleting certificates', 'error');
        }
      });
    }

    async function bulkPrintCertificates(type) {
      const ids = window._selectedCertIds || [];
      if (ids.length === 0) return;

      toast('Generating certificates, please wait...', 'info');

      const selectedCerts = (window._currentCerts || []).filter(c => ids.includes(String(c.id)));
      if (selectedCerts.length === 0) {
        toast('No matching certificates found.', 'error');
        return;
      }

      const typeLabel = { intern: 'Internship', employee: 'Course Completion', iv: 'Industrial Visit' }[type] || type;

      // Determine background image for certificate type
      const bgIntern = company.certificate_bg_intern || company.certificate_bg || '';
      const bgIV = company.certificate_bg_iv || company.certificate_bg || '';
      const bgCourse = company.certificate_bg_course || company.certificate_bg || '';
      let bgUrl = '';
      if (type === 'intern') bgUrl = bgIntern;
      else if (type === 'iv') bgUrl = bgIV;
      else if (type === 'employee' || type === 'completion') bgUrl = bgCourse;

      let finalImgSrc = '';
      if (bgUrl) {
        const imgSrc = await getBackgroundImageSrc(bgUrl);
        finalImgSrc = imgSrc.startsWith('data:') ? imgSrc : imgSrc + (imgSrc.indexOf('?') === -1 ? `?t=${new Date().getTime()}` : `&t=${new Date().getTime()}`);
      }

      const pages = [];
      for (const r of selectedCerts) {
        const typeLabelSingle = { intern: 'Internship', employee: 'Course Completion', iv: 'Industrial Visit' }[r.cert_type] || r.cert_type;
        const innerHtml = `
<div class="cert-template">
  <div class="cert-border-outer"></div>
  <div class="cert-border-inner"></div>
  <div class="cert-corner tl"></div><div class="cert-corner tr"></div>
  <div class="cert-corner bl"></div><div class="cert-corner br"></div>
  ${company.company_logo ? `<div style="text-align:center; margin-bottom:12px;"><img src="${company.company_logo}" style="max-height:72px; max-width:180px; object-fit:contain;"></div>` : ''}
  <div class="cert-org-name">${company.company_name || 'Company Name'}</div>
  <div class="cert-org-sub">${company.company_address || ''}</div>
  <div class="cert-of-label">Certificate of</div>
  <div class="cert-title">${typeLabelSingle}</div>
  <div class="cert-body">
    This is to certify that
    <div class="cert-name">${r.recipient_name}</div>
    has successfully ${r.cert_type === 'iv' ? 'completed an Industrial Visit' : r.cert_type === 'employee' ? 'completed their course' : 'completed their ' + typeLabelSingle} at <strong>${company.company_name || 'our organization'}</strong>
    ${r.position ? `in the capacity of <strong>${r.position}</strong>` : ''}
    ${r.department ? `in the <strong>${r.department}</strong> department` : ''}
    ${r.start_date && r.end_date ? `<br>from <strong>${fmtFull(r.start_date)}</strong> to <strong>${fmtFull(r.end_date)}</strong>` : ''}
    ${r.duration ? `<br>for a period of <strong>${r.duration}</strong>` : ''}
    ${r.performance ? `<br><br>Performance has been rated as <strong style="color:#1a3a6e">${r.performance}</strong>.` : ''}
    ${r.extra_notes ? `<br><br>${r.extra_notes}` : ''}
  </div>
  <div class="cert-footer">
    <div style="font-size:0.78rem;color:#777">
      <div>Date: <strong>${fmtFull(r.issue_date)}</strong></div>
      ${company.company_phone ? `<div>${company.company_phone}</div>` : ''}
    </div>
    <div class="cert-sig">
      <div class="sig-line"></div>
      <div class="sig-label">Authorized Signatory</div>
      <div style="font-size:0.75rem;color:#888;margin-top:2px">${company.company_name || ''}</div>
    </div>
  </div>
</div>`;

        function getCustomCertHtml(r) {
          const name = r.recipient_name || '';
          const pos = r.position || '';
          const dept = r.department || '';
          const start = r.start_date ? fmtFull(r.start_date) : '';
          const end = r.end_date ? fmtFull(r.end_date) : '';
          const issue = r.issue_date ? fmtFull(r.issue_date) : '';
          const roleStr = pos + (dept ? ` - ${dept}` : '');

          const baseStyle = "position:absolute; transform:translate(-50%, -100%); white-space:nowrap; z-index:10;";
          const nameStyle = baseStyle + " font-family:'Georgia',serif; font-size:2.4rem; font-style:italic; font-weight:bold; color:#1a3a6e;";
          const roleStyle = baseStyle + " font-family:'Arial',sans-serif; font-size:1.3rem; font-weight:bold; color:#333;";
          const dateStyle = baseStyle + " font-family:'Arial',sans-serif; font-size:1.1rem; font-weight:bold; color:#333;";

          if (r.cert_type === 'employee' || r.cert_type === 'completion') {
            return `
          <div style="${nameStyle} top: 42.5%; left: 52.0%;">${name}</div>
          <div style="${roleStyle} top: 48.2%; left: 54.0%;">${roleStr}</div>
          <div style="${dateStyle} top: 54.2%; left: 26.0%;">${start}</div>
          <div style="${dateStyle} top: 54.2%; left: 49.0%;">${end}</div>
          <div style="${dateStyle} top: 86.0%; left: 24.0%;">${issue}</div>
        `;
          } else if (r.cert_type === 'intern') {
            return `
          <div style="${nameStyle} top: 41.5%; left: 50.0%;">${name}</div>
          <div style="${roleStyle} top: 48.2%; left: 66.0%;">${roleStr}</div>
          <div style="${dateStyle} top: 52.8%; left: 21.0%;">${start}</div>
          <div style="${dateStyle} top: 52.8%; left: 44.0%;">${end}</div>
        `;
          } else if (r.cert_type === 'iv') {
            return `
          <div style="${nameStyle} top: 54.0%; left: 47.5%;">${name}</div>
          <div style="${roleStyle} top: 63.5%; left: 41.0%;">${dept || pos}</div>
          <div style="${dateStyle} top: 80.0%; left: 50.0%;">${issue || start}</div>
        `;
          }
          return '';
        }

        let certHtml = '';
        if (finalImgSrc) {
          certHtml = `
        <div class="print-page" style="position:relative; width:297mm!important; height:210mm!important; page-break-after:always; break-after:page; background:transparent; overflow:hidden; display:block; margin:0 auto 20px auto;">
          <img src="${finalImgSrc}" class="print-bg" style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:fill;z-index:1;">
          <div class="print-content" style="position:absolute;top:0;left:0;z-index:2;padding:0 !important;width:100%;height:100%;box-sizing:border-box;overflow:hidden;display:block;background:transparent;">
            <style>
              .cert-template { display: none !important; }
            </style>
            ${innerHtml}
            ${getCustomCertHtml(r)}
          </div>
        </div>
      `;
        } else {
          certHtml = `
        <div class="print-page" style="width:297mm!important; height:210mm!important; page-break-after:always; break-after:page; display:flex; align-items:center; justify-content:center; margin:0 auto 20px auto;">
          <div class="print-content" style="padding:0; display:flex; align-items:center; justify-content:center; width:297mm!important; height:210mm!important; box-sizing:border-box; overflow:hidden;">
            ${innerHtml}
          </div>
        </div>
      `;
        }
        pages.push(certHtml);
      }

      const bulkHtml = `<div class="multi-page-print">${pages.join('<div class="html2pdf__page-break"></div>')}</div>`;
      await showPrint(`Bulk Certificates (${selectedCerts.length} records)`, bulkHtml, true);
    }

    // ══════════════════════════════════════════════════════════
    // EXCEL / CSV BULK IMPORT WIZARD FLOW
    // ══════════════════════════════════════════════════════════
    let bulkParsedHeaders = [];
    let bulkParsedRows = [];
    let bulkFieldMappings = {};
    let bulkValidatedData = [];

    function openBulkImportModal(type) {
      $('bulkImportType').value = type;
      $('bulkImportModalTitle').textContent = `📥 Bulk Import ${CERT_LABELS[type] || type} Certificates`;

      // Reset inputs & state
      $('bulkFile').value = '';
      bulkParsedHeaders = [];
      bulkParsedRows = [];
      bulkFieldMappings = {};
      bulkValidatedData = [];

      showBulkStep('upload');
      openModal('bulkImportModal');
    }

    function closeBulkImportModal() {
      closeModal('bulkImportModal');
    }

    function showBulkStep(step) {
      document.querySelectorAll('.bulk-step').forEach(el => el.style.display = 'none');
      if (step === 'upload') $('bulkStepUpload').style.display = 'block';
      else if (step === 'mapping') $('bulkStepMapping').style.display = 'block';
      else if (step === 'preview') $('bulkStepPreview').style.display = 'block';
    }

    function handleBulkFileDrop(e) {
      const files = e.dataTransfer.files;
      if (files.length > 0) {
        processBulkFile(files[0]);
      }
    }

    function handleBulkFileSelect(e) {
      const files = e.target.files;
      if (files.length > 0) {
        processBulkFile(files[0]);
      }
    }

    function smartMatchHeader(fieldName, excelHeaders) {
      const mappings = {
        recipient_name: ['name', 'student name', 'candidate', 'recipient', 'recipient_name', 'full name', 'fullname', 'studentname', 'name of student'],
        position: ['position', 'role', 'designation', 'job', 'position / role', 'title', 'post'],
        department: ['department', 'dept', 'stream', 'branch', 'course'],
        start_date: ['start date', 'start', 'joining date', 'from date', 'start_date', 'doj'],
        end_date: ['end date', 'end', 'relieving date', 'to date', 'end_date', 'dor'],
        issue_date: ['issue date', 'issue', 'date', 'issue_date', 'date of issue', 'issuedate'],
        duration: ['duration', 'period', 'months', 'tenure', 'time'],
        performance: ['performance', 'grade', 'rating', 'remarks']
      };

      const targets = mappings[fieldName] || [];
      for (const h of excelHeaders) {
        const lh = h.toLowerCase().trim().replace(/[\s_\-\/]+/g, ' ');
        if (targets.includes(lh)) {
          return h;
        }
      }
      return '';
    }

    function toggleBulkDefaultInput(field, mappedValue) {
      const container = document.getElementById('bulkDefaultContainer_' + field);
      if (container) {
        container.style.display = mappedValue ? 'none' : 'block';
      }
    }

    function processBulkFile(file) {
      const reader = new FileReader();
      const isCsv = file.name.toLowerCase().endsWith('.csv');

      reader.onload = function (e) {
        try {
          const data = e.target.result;
          let workbook;
          if (isCsv) {
            workbook = XLSX.read(data, { type: 'binary', cellDates: true });
          } else {
            const bytes = new Uint8Array(data);
            workbook = XLSX.read(bytes, { type: 'array', cellDates: true });
          }

          const firstSheet = workbook.SheetNames[0];
          const sheet = workbook.Sheets[firstSheet];

          // Parse all rows (empty columns default to empty string)
          const rows = XLSX.utils.sheet_to_json(sheet, { defval: '', raw: false });
          if (rows.length === 0) {
            toast('The selected file has no records.', 'error');
            return;
          }

          // Get all headers present in the sheet
          const headerSet = new Set();
          rows.slice(0, 5).forEach(r => Object.keys(r).forEach(k => headerSet.add(k)));
          bulkParsedHeaders = Array.from(headerSet);
          bulkParsedRows = rows;

          if (bulkParsedHeaders.length === 0) {
            toast('Could not find headers in the file.', 'error');
            return;
          }

          renderMappingStep();
        } catch (err) {
          console.error(err);
          toast('Failed to parse file: ' + err.message, 'error');
        }
      };

      if (isCsv) {
        reader.readAsBinaryString(file);
      } else {
        reader.readAsArrayBuffer(file);
      }
    }

    function renderMappingStep() {
      const container = $('mappingFieldsContainer');
      const today = new Date().toISOString().split('T')[0];
      const fields = [
        { key: 'recipient_name', label: 'Recipient Name *', required: true, placeholder: 'Student Name' },
        { key: 'position', label: 'Position / Role *', required: true, placeholder: 'Software Development Intern' },
        { key: 'department', label: 'Department', required: false, placeholder: 'Engineering' },
        { key: 'start_date', label: 'Start Date', required: false, placeholder: '' },
        { key: 'end_date', label: 'End Date', required: false, placeholder: '' },
        { key: 'issue_date', label: 'Issue Date', required: false, placeholder: '' },
        { key: 'duration', label: 'Duration', required: false, placeholder: '3 Months' },
        { key: 'performance', label: 'Performance', required: false, placeholder: '' }
      ];

      container.innerHTML = fields.map(f => {
        const bestMatch = smartMatchHeader(f.key, bulkParsedHeaders);
        const hasMatch = bestMatch !== '';

        return `
          <div style="margin-bottom:16px; border-bottom:1px solid var(--border); padding-bottom:16px; grid-column: span ${f.key === 'recipient_name' ? '2' : '1'};">
            <label style="font-weight: 700; display:block; margin-bottom:6px; font-size:0.9rem; color:var(--text);">${f.label}</label>
            <div style="display:flex; flex-direction:column; gap:8px;">
              <div>
                <span style="font-size:0.75rem; color:var(--text3); display:block; margin-bottom:2px;">Map to Excel Column:</span>
                <select class="bulk-map-select" data-field="${f.key}" onchange="toggleBulkDefaultInput('${f.key}', this.value)" style="width:100%; padding:9px 12px; border-radius:8px; border:1px solid var(--border2); background:var(--bg2); color:var(--text); outline:none;">
                  <option value="">${f.key === 'recipient_name' ? '-- Select Column --' : '-- Use Default Fallback Value --'}</option>
                  ${bulkParsedHeaders.map(h => `<option value="${h}" ${h === bestMatch ? 'selected' : ''}>${h}</option>`).join('')}
                </select>
              </div>
              
              ${f.key !== 'recipient_name' ? `
                <div id="bulkDefaultContainer_${f.key}" style="display:${hasMatch ? 'none' : 'block'};">
                  <span style="font-size:0.75rem; color:var(--accent); font-weight:600; display:block; margin-bottom:2px;">OR Use Default Value for All:</span>
                  ${f.key === 'performance' ? `
                    <select class="bulk-default-input" data-field="${f.key}" style="width:100%; padding:9px 12px; border-radius:8px; border:1px solid var(--border2); background:var(--bg2); color:var(--text); outline:none;">
                      <option value="">Select...</option>
                      <option>Outstanding</option>
                      <option selected>Excellent</option>
                      <option>Very Good</option>
                      <option>Good</option>
                      <option>Satisfactory</option>
                    </select>
                  ` : f.key.endsWith('_date') ? `
                    <input type="date" class="bulk-default-input" data-field="${f.key}" value="${f.key === 'issue_date' ? today : ''}" style="width:100%; padding:9px 12px; border-radius:8px; border:1px solid var(--border2); background:var(--bg2); color:var(--text); outline:none;">
                  ` : `
                    <input type="text" class="bulk-default-input" data-field="${f.key}" placeholder="e.g. ${f.placeholder}" value="${f.key === 'position' ? 'Software Development Intern' : f.key === 'duration' ? '3 Months' : ''}" style="width:100%; padding:9px 12px; border-radius:8px; border:1px solid var(--border2); background:var(--bg2); color:var(--text); outline:none;">
                  `}
                </div>
              ` : ''}
            </div>
          </div>
        `;
      }).join('');

      showBulkStep('mapping');
    }

    function processBulkMapping() {
      // Gather selects
      const selects = document.querySelectorAll('.bulk-map-select');
      const mapping = {};
      selects.forEach(s => {
        const field = s.getAttribute('data-field');
        const val = s.value;
        if (val) mapping[field] = val;
      });

      const defaults = {};
      const defaultInputs = document.querySelectorAll('.bulk-default-input');
      defaultInputs.forEach(i => {
        const field = i.getAttribute('data-field');
        defaults[field] = i.value.trim();
      });

      // Validate required mappings
      if (!mapping.recipient_name) {
        toast('Please map the Recipient Name column!', 'error');
        return;
      }

      // Validate position mapping or default fallback value
      if (!mapping.position && !defaults.position) {
        toast('Please map the Position / Role column OR provide a default fallback value!', 'error');
        return;
      }

      bulkFieldMappings = { mapping, defaults };

      // Process data rows
      const type = $('bulkImportType').value;
      const today = new Date().toISOString().split('T')[0];
      bulkValidatedData = bulkParsedRows.map((row, index) => {
        return {
          id: index, // temporary id for interactive delete
          cert_type: type,
          recipient_name: (row[mapping.recipient_name] || '').toString().trim(),
          position: mapping.position ? (row[mapping.position] || '').toString().trim() : defaults.position,
          department: mapping.department ? (row[mapping.department] || '').toString().trim() : (defaults.department || ''),
          start_date: mapping.start_date ? cleanExcelDate(row[mapping.start_date]) : (defaults.start_date || ''),
          end_date: mapping.end_date ? cleanExcelDate(row[mapping.end_date]) : (defaults.end_date || ''),
          issue_date: mapping.issue_date && row[mapping.issue_date] ? cleanExcelDate(row[mapping.issue_date]) : (defaults.issue_date || today),
          duration: mapping.duration ? (row[mapping.duration] || '').toString().trim() : (defaults.duration || ''),
          performance: mapping.performance ? (row[mapping.performance] || '').toString().trim() : (defaults.performance || ''),
          extra_notes: '',
          institution: ''
        };
      }).filter(r => r.recipient_name !== '' && r.position !== ''); // drop rows with empty names/positions

      if (bulkValidatedData.length === 0) {
        toast('No rows could be validated. Make sure Recipient Name and Position values are filled!', 'error');
        return;
      }

      renderBulkPreviewStep();
    }

    function cleanExcelDate(val) {
      if (!val) return '';
      if (typeof val === 'string' && /^\d{4}-\d{2}-\d{2}$/.test(val)) return val;

      if (val instanceof Date && !isNaN(val)) {
        return val.toISOString().split('T')[0];
      }

      try {
        const parsed = new Date(val);
        if (!isNaN(parsed)) {
          return parsed.toISOString().split('T')[0];
        }
      } catch (e) { }

      return val.toString().trim();
    }

    function renderBulkPreviewStep() {
      const tbody = $('bulkPreviewTable').querySelector('tbody');
      const thead = $('bulkPreviewTable').querySelector('thead');

      thead.innerHTML = `
        <tr style="background:var(--bg3);">
          <th style="padding:12px; font-size:0.8rem; font-weight:700; color:var(--text3); border-bottom:2px solid var(--border); text-transform:uppercase;">Name</th>
          <th style="padding:12px; font-size:0.8rem; font-weight:700; color:var(--text3); border-bottom:2px solid var(--border); text-transform:uppercase;">Position</th>
          <th style="padding:12px; font-size:0.8rem; font-weight:700; color:var(--text3); border-bottom:2px solid var(--border); text-transform:uppercase;">Department</th>
          <th style="padding:12px; font-size:0.8rem; font-weight:700; color:var(--text3); border-bottom:2px solid var(--border); text-transform:uppercase;">Start Date</th>
          <th style="padding:12px; font-size:0.8rem; font-weight:700; color:var(--text3); border-bottom:2px solid var(--border); text-transform:uppercase;">End Date</th>
          <th style="padding:12px; font-size:0.8rem; font-weight:700; color:var(--text3); border-bottom:2px solid var(--border); text-transform:uppercase;">Issue Date</th>
          <th style="padding:12px; font-size:0.8rem; font-weight:700; color:var(--text3); border-bottom:2px solid var(--border); text-transform:uppercase;">Duration</th>
          <th style="padding:12px; font-size:0.8rem; font-weight:700; color:var(--text3); border-bottom:2px solid var(--border); text-transform:uppercase;">Performance</th>
          <th style="padding:12px; font-size:0.8rem; font-weight:700; color:var(--text3); border-bottom:2px solid var(--border); text-transform:uppercase; width:60px; text-align:center;">Action</th>
        </tr>
      `;

      updateBulkPreviewRows();
      showBulkStep('preview');
    }

    function updateBulkPreviewRows() {
      const tbody = $('bulkPreviewTable').querySelector('tbody');
      $('bulkPreviewCount').textContent = `${bulkValidatedData.length} records to import`;

      if (bulkValidatedData.length === 0) {
        tbody.innerHTML = `<tr><td colspan="9" style="text-align:center;color:var(--text3);padding:24px;">No rows remaining. Back to Step 1 to load a new file.</td></tr>`;
        return;
      }

      tbody.innerHTML = bulkValidatedData.map(r => `
        <tr data-preview-id="${r.id}">
          <td contenteditable="true" onblur="updateBulkDataVal(${r.id}, 'recipient_name', this.textContent)" style="padding: 10px 12px; border-bottom:1px solid var(--border); font-size:0.88rem; outline:none; background:var(--bg2);"><strong>${escapeHTML(r.recipient_name)}</strong></td>
          <td contenteditable="true" onblur="updateBulkDataVal(${r.id}, 'position', this.textContent)" style="padding: 10px 12px; border-bottom:1px solid var(--border); font-size:0.88rem; outline:none; background:var(--bg2);">${escapeHTML(r.position)}</td>
          <td contenteditable="true" onblur="updateBulkDataVal(${r.id}, 'department', this.textContent)" style="padding: 10px 12px; border-bottom:1px solid var(--border); font-size:0.88rem; outline:none; background:var(--bg2);">${escapeHTML(r.department)}</td>
          <td contenteditable="true" onblur="updateBulkDataVal(${r.id}, 'start_date', this.textContent)" style="padding: 10px 12px; border-bottom:1px solid var(--border); font-size:0.88rem; outline:none; background:var(--bg2);">${escapeHTML(r.start_date)}</td>
          <td contenteditable="true" onblur="updateBulkDataVal(${r.id}, 'end_date', this.textContent)" style="padding: 10px 12px; border-bottom:1px solid var(--border); font-size:0.88rem; outline:none; background:var(--bg2);">${escapeHTML(r.end_date)}</td>
          <td contenteditable="true" onblur="updateBulkDataVal(${r.id}, 'issue_date', this.textContent)" style="padding: 10px 12px; border-bottom:1px solid var(--border); font-size:0.88rem; outline:none; background:var(--bg2);">${escapeHTML(r.issue_date)}</td>
          <td contenteditable="true" onblur="updateBulkDataVal(${r.id}, 'duration', this.textContent)" style="padding: 10px 12px; border-bottom:1px solid var(--border); font-size:0.88rem; outline:none; background:var(--bg2);">${escapeHTML(r.duration)}</td>
          <td contenteditable="true" onblur="updateBulkDataVal(${r.id}, 'performance', this.textContent)" style="padding: 10px 12px; border-bottom:1px solid var(--border); font-size:0.88rem; outline:none; background:var(--bg2);">${escapeHTML(r.performance)}</td>
          <td style="padding: 10px 12px; border-bottom:1px solid var(--border); text-align:center; background:var(--bg2);">
            <button class="btn btn-danger btn-sm" onclick="removeBulkPreviewRow(${r.id})" style="padding:4px 8px;border-radius:6px; font-size:0.75rem;">🗑️</button>
          </td>
        </tr>
      `).join('');
    }

    function updateBulkDataVal(id, key, val) {
      const idx = bulkValidatedData.findIndex(r => r.id === id);
      if (idx !== -1) {
        bulkValidatedData[idx][key] = val.trim();
      }
    }

    function removeBulkPreviewRow(id) {
      bulkValidatedData = bulkValidatedData.filter(r => r.id !== id);
      updateBulkPreviewRows();
    }

    function escapeHTML(str) {
      if (!str) return '';
      return str
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
    }

    async function submitBulkCertificates() {
      if (bulkValidatedData.length === 0) {
        toast('No certificates to import', 'error');
        return;
      }

      const btn = $('btnSubmitBulk');
      btn.disabled = true;
      btn.innerHTML = '<span class="loading"><span></span><span></span><span></span></span> Importing...';

      // Clean temporary preview IDs
      const finalCerts = bulkValidatedData.map(r => {
        const { id, ...cleanRow } = r;
        return cleanRow;
      });

      try {
        const res = await api('save_certificates_bulk', 'POST', { certificates: finalCerts });
        if (res.success) {
          toast(`Successfully imported ${finalCerts.length} certificates!`);
          closeBulkImportModal();
          navigate(currentPage);
        } else {
          toast(res.error || 'Bulk save failed', 'error');
          btn.disabled = false;
          btn.innerHTML = '💾 Generate & Save Certificates';
        }
      } catch (e) {
        toast('Bulk save network error', 'error');
        btn.disabled = false;
        btn.innerHTML = '💾 Generate & Save Certificates';
      }
    }

    function openSettingsModal() { navigate('settings'); }
  </script>
</body>

</html>