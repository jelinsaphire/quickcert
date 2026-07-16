// ============================================================
// COMPANY MANAGEMENT SYSTEM - BACKEND SERVER
// Node.js + Express + SQLite
// Run: npm install && node server.js
// ============================================================

const express = require("express");
const Database = require("better-sqlite3");
const cors = require("cors");
const session = require("express-session");
const bcrypt = require("bcryptjs");
const { v4: uuidv4 } = require("uuid");
const path = require("path");

const app = express();
const PORT = 5000;

// ── Middleware ───────────────────────────────────────────────
app.use(cors({ origin: "http://localhost:3000", credentials: true }));
app.use(express.json());
app.use(
  session({
    secret: process.env.SESSION_SECRET || "company-secret-fallback-2024",
    resave: false,
    saveUninitialized: false,
    cookie: { secure: false, maxAge: 24 * 60 * 60 * 1000 },
  }),
);

// ── Database Setup ───────────────────────────────────────────
const db = new Database("./company.db");

db.exec(`
  CREATE TABLE IF NOT EXISTS admins (
    id TEXT PRIMARY KEY,
    username TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL,
    company_name TEXT NOT NULL,
    company_address TEXT,
    company_phone TEXT,
    company_email TEXT,
    created_at TEXT DEFAULT (datetime('now'))
  );

  CREATE TABLE IF NOT EXISTS certificates (
    id TEXT PRIMARY KEY,
    type TEXT NOT NULL CHECK(type IN ('intern','employee','iv')),
    recipient_name TEXT NOT NULL,
    position TEXT NOT NULL,
    start_date TEXT,
    end_date TEXT,
    issue_date TEXT NOT NULL,
    department TEXT,
    duration TEXT,
    performance TEXT,
    extra_notes TEXT,
    created_at TEXT DEFAULT (datetime('now'))
  );

  CREATE TABLE IF NOT EXISTS letters (
    id TEXT PRIMARY KEY,
    type TEXT NOT NULL CHECK(type IN ('internship','employee','completion','salary')),
    recipient_name TEXT NOT NULL,
    position TEXT NOT NULL,
    issue_date TEXT NOT NULL,
    start_date TEXT,
    end_date TEXT,
    department TEXT,
    salary TEXT,
    ctc TEXT,
    duration TEXT,
    extra_notes TEXT,
    created_at TEXT DEFAULT (datetime('now'))
  );
`);

// ── Seed default admin ───────────────────────────────────────
const existingAdmin = db
  .prepare("SELECT id FROM admins WHERE username = ?")
  .get("admin");
if (!existingAdmin) {
  const hashed = bcrypt.hashSync("admin123", 10);
  db.prepare(
    `INSERT INTO admins (id, username, password, company_name, company_address, company_phone, company_email)
              VALUES (?, ?, ?, ?, ?, ?, ?)`,
  ).run(
    uuidv4(),
    "admin",
    hashed,
    "Your Company Name",
    "123 Business Street, Chennai",
    "+91 98765 43210",
    "admin@company.com",
  );
  console.log("✅ Default admin created: admin / admin123");
}

// ── Auth Middleware ──────────────────────────────────────────
const requireAuth = (req, res, next) => {
  if (!req.session.adminId)
    return res.status(401).json({ error: "Unauthorized" });
  next();
};

app.get("/", (req, res) => {
  res.send(
    "Company Management Backend is running. Use /api/* endpoints or connect a frontend.",
  );
});

// ══════════════════════════════════════════════════════════════
// AUTH ROUTES
// ══════════════════════════════════════════════════════════════

app.post("/api/auth/login", (req, res) => {
  const { username, password } = req.body;
  const admin = db
    .prepare("SELECT * FROM admins WHERE username = ?")
    .get(username);
  if (!admin || !bcrypt.compareSync(password, admin.password))
    return res.status(401).json({ error: "Invalid credentials" });
  req.session.adminId = admin.id;
  res.json({
    success: true,
    admin: {
      id: admin.id,
      username: admin.username,
      company_name: admin.company_name,
      company_address: admin.company_address,
      company_phone: admin.company_phone,
      company_email: admin.company_email,
    },
  });
});

app.post("/api/auth/logout", (req, res) => {
  req.session.destroy();
  res.json({ success: true });
});

app.get("/api/auth/me", requireAuth, (req, res) => {
  const admin = db
    .prepare(
      "SELECT id, username, company_name, company_address, company_phone, company_email FROM admins WHERE id = ?",
    )
    .get(req.session.adminId);
  res.json(admin);
});

app.put("/api/auth/company", requireAuth, (req, res) => {
  const { company_name, company_address, company_phone, company_email } =
    req.body;
  db.prepare(
    "UPDATE admins SET company_name=?, company_address=?, company_phone=?, company_email=? WHERE id=?",
  ).run(
    company_name,
    company_address,
    company_phone,
    company_email,
    req.session.adminId,
  );
  res.json({ success: true });
});

// ══════════════════════════════════════════════════════════════
// CERTIFICATES ROUTES
// ══════════════════════════════════════════════════════════════

app.get("/api/certificates", requireAuth, (req, res) => {
  const { type } = req.query;
  const certs = type
    ? db
        .prepare(
          "SELECT * FROM certificates WHERE type = ? ORDER BY created_at DESC",
        )
        .all(type)
    : db.prepare("SELECT * FROM certificates ORDER BY created_at DESC").all();
  res.json(certs);
});

app.post("/api/certificates", requireAuth, (req, res) => {
  const {
    type,
    recipient_name,
    position,
    start_date,
    end_date,
    issue_date,
    department,
    duration,
    performance,
    extra_notes,
  } = req.body;
  try {
    const id = uuidv4();
    db.prepare(
      `INSERT INTO certificates (id, type, recipient_name, position, start_date, end_date, issue_date, department, duration, performance, extra_notes)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)`,
    ).run(
      id,
      type,
      recipient_name,
      position,
      start_date,
      end_date,
      issue_date,
      department,
      duration,
      performance,
      extra_notes,
    );
    res.json({ success: true, id });
  } catch (err) {
    res.status(500).json({ error: "Failed to create certificate" });
  }
});

app.put("/api/certificates/:id", requireAuth, (req, res) => {
  const {
    recipient_name,
    position,
    start_date,
    end_date,
    issue_date,
    department,
    duration,
    performance,
    extra_notes,
  } = req.body;
  db.prepare(
    `UPDATE certificates SET recipient_name=?, position=?, start_date=?, end_date=?, issue_date=?, department=?, duration=?, performance=?, extra_notes=? WHERE id=?`,
  ).run(
    recipient_name,
    position,
    start_date,
    end_date,
    issue_date,
    department,
    duration,
    performance,
    extra_notes,
    req.params.id,
  );
  res.json({ success: true });
});

app.delete("/api/certificates/:id", requireAuth, (req, res) => {
  db.prepare("DELETE FROM certificates WHERE id = ?").run(req.params.id);
  res.json({ success: true });
});

// ══════════════════════════════════════════════════════════════
// LETTERS ROUTES
// ══════════════════════════════════════════════════════════════

app.get("/api/letters", requireAuth, (req, res) => {
  const { type } = req.query;
  const letters = type
    ? db
        .prepare(
          "SELECT * FROM letters WHERE type = ? ORDER BY created_at DESC",
        )
        .all(type)
    : db.prepare("SELECT * FROM letters ORDER BY created_at DESC").all();
  res.json(letters);
});

app.post("/api/letters", requireAuth, (req, res) => {
  const {
    type,
    recipient_name,
    position,
    issue_date,
    start_date,
    end_date,
    department,
    salary,
    ctc,
    duration,
    extra_notes,
  } = req.body;
  const id = uuidv4();
  db.prepare(
    `INSERT INTO letters (id, type, recipient_name, position, issue_date, start_date, end_date, department, salary, ctc, duration, extra_notes)
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)`,
  ).run(
    id,
    type,
    recipient_name,
    position,
    issue_date,
    start_date,
    end_date,
    department,
    salary,
    ctc,
    duration,
    extra_notes,
  );
  res.json({ success: true, id });
});

app.put("/api/letters/:id", requireAuth, (req, res) => {
  const {
    recipient_name,
    position,
    issue_date,
    start_date,
    end_date,
    department,
    salary,
    ctc,
    duration,
    extra_notes,
  } = req.body;
  db.prepare(
    `UPDATE letters SET recipient_name=?, position=?, issue_date=?, start_date=?, end_date=?, department=?, salary=?, ctc=?, duration=?, extra_notes=? WHERE id=?`,
  ).run(
    recipient_name,
    position,
    issue_date,
    start_date,
    end_date,
    department,
    salary,
    ctc,
    duration,
    extra_notes,
    req.params.id,
  );
  res.json({ success: true });
});

app.delete("/api/letters/:id", requireAuth, (req, res) => {
  db.prepare("DELETE FROM letters WHERE id = ?").run(req.params.id);
  res.json({ success: true });
});

// ══════════════════════════════════════════════════════════════
// REPORTS ROUTES
// ══════════════════════════════════════════════════════════════

app.get("/api/reports/certificates", requireAuth, (req, res) => {
  const data = db
    .prepare("SELECT * FROM certificates ORDER BY created_at DESC")
    .all();
  res.json(data);
});

app.get("/api/reports/letters", requireAuth, (req, res) => {
  const data = db
    .prepare("SELECT * FROM letters ORDER BY created_at DESC")
    .all();
  res.json(data);
});

app.get("/api/reports/stats", requireAuth, (req, res) => {
  const certCount = db
    .prepare("SELECT type, COUNT(*) as count FROM certificates GROUP BY type")
    .all();
  const letterCount = db
    .prepare("SELECT type, COUNT(*) as count FROM letters GROUP BY type")
    .all();
  res.json({ certificates: certCount, letters: letterCount });
});

// ── Start Server ─────────────────────────────────────────────
app.listen(PORT, () => {
  console.log(
    `🚀 Company Management Backend running at http://localhost:${PORT}`,
  );
  console.log(`📋 Default Login: admin / admin123`);
});
