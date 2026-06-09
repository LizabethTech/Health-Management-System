<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MediFlow HMS — Hospital Management System</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="app-shell">

  <!-- ══ SIDEBAR ══════════════════════════════════════════ -->
  <aside class="sidebar">
    <div class="sidebar-brand">
      <div class="brand-icon">🏥</div>
      <h1>MediFlow HMS</h1>
      <p>Hospital Management System</p>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-section-label">Overview</div>
      <div class="nav-item active" data-nav="dashboard" onclick="showSection('dashboard')">
        <span class="icon">📊</span> <span>Dashboard</span>
      </div>

      <div class="nav-section-label">Patient Flow</div>
      <div class="nav-item" data-nav="registration" onclick="showSection('registration')">
        <span class="icon">📝</span> <span>Registration</span>
      </div>
      <div class="nav-item emergency" data-nav="emergency" onclick="showSection('emergency')">
        <span class="icon">🚨</span> <span>Emergency (ER)</span>
      </div>
      <div class="nav-item" data-nav="triage" onclick="showSection('triage')">
        <span class="icon">⚖️</span> <span>Triage</span>
      </div>
      <div class="nav-item" data-nav="consultation" onclick="showSection('consultation')">
        <span class="icon">🩺</span> <span>Consultation</span>
      </div>

      <div class="nav-section-label">Services</div>
      <div class="nav-item" data-nav="lab" onclick="showSection('lab')">
        <span class="icon">🧪</span> <span>Laboratory</span>
        <span class="badge" id="lab-badge" style="display:none">0</span>
      </div>
      <div class="nav-item" data-nav="pharmacy" onclick="showSection('pharmacy')">
        <span class="icon">💊</span> <span>Pharmacy</span>
        <span class="badge" id="pharm-badge" style="display:none">0</span>
      </div>

      <div class="nav-section-label">Records</div>
      <div class="nav-item" data-nav="records" onclick="showSection('records')">
        <span class="icon">📁</span> <span>Patient Records</span>
      </div>
    </nav>

    <div class="sidebar-footer">
      <div class="time-display" id="clock">--:--:--</div>
      <p id="date-display"></p>
    </div>
  </aside>

  <!--MAIN CONTENT  -->
  <main class="main-content">

    <!-- Topbar -->
    <header class="topbar">
      <div class="topbar-left">
        <h2>Dashboard</h2>
        <p>Overview of today's hospital activity</p>
      </div>
      <div class="topbar-right">
        <div class="search-global">
          <span>🔍</span>
          <input type="text" id="global-search" placeholder="Search patient ID or name…">
        </div>
        <button class="btn-icon" title="Refresh" onclick="loadDashboard()">🔄</button>
      </div>
    </header>

    <div class="page-body">

      <!-- DASHBOARD -->
      <section class="section active" id="sec-dashboard">
        <!-- Stats -->
        <div class="stats-grid">
          <div class="stat-card teal">
            <div class="stat-icon">👥</div>
            <div class="stat-value" id="stat-today-reg">—</div>
            <div class="stat-label">Registered Today</div>
          </div>
          <div class="stat-card emergency">
            <div class="stat-icon">🚨</div>
            <div class="stat-value" id="stat-emergency">—</div>
            <div class="stat-label">Emergency Cases</div>
          </div>
          <div class="stat-card green">
            <div class="stat-icon">⚖️</div>
            <div class="stat-value" id="stat-triage">—</div>
            <div class="stat-label">Triaged Today</div>
          </div>
          <div class="stat-card teal">
            <div class="stat-icon">🩺</div>
            <div class="stat-value" id="stat-consult">—</div>
            <div class="stat-label">Consultations</div>
          </div>
          <div class="stat-card amber">
            <div class="stat-icon">🧪</div>
            <div class="stat-value" id="stat-pending-lab">—</div>
            <div class="stat-label">Pending Lab Tests</div>
          </div>
          <div class="stat-card amber">
            <div class="stat-icon">💊</div>
            <div class="stat-value" id="stat-pending-pharm">—</div>
            <div class="stat-label">Pending Prescriptions</div>
          </div>
          <div class="stat-card teal">
            <div class="stat-icon">📋</div>
            <div class="stat-value" id="stat-total">—</div>
            <div class="stat-label">Total Patients</div>
          </div>
        </div>

        <div class="card mb-24">
          <div class="card-header">
            <div>
              <h3>Patient Journey</h3>
              <p>Standard workflow from arrival to discharge</p>
            </div>
          </div>
          <div class="card-body" style="padding:16px 24px">
            <div class="workflow-bar">
              <div class="workflow-step" onclick="showSection('registration')">
                <div class="step-num">1</div> <span>Registration</span>
              </div>
              <div class="workflow-arrow">→</div>
              <div class="workflow-step" onclick="showSection('triage')">
                <div class="step-num">2</div> <span>Triage</span>
              </div>
              <div class="workflow-arrow">→</div>
              <div class="workflow-step" onclick="showSection('consultation')">
                <div class="step-num">3</div> <span>Doctor Consultation</span>
              </div>
              <div class="workflow-arrow">→</div>
              <div class="workflow-step" onclick="showSection('lab')">
                <div class="step-num">4</div> <span>Laboratory</span>
              </div>
              <div class="workflow-arrow">→</div>
              <div class="workflow-step" onclick="showSection('pharmacy')">
                <div class="step-num">5</div> <span>Pharmacy</span>
              </div>
              <div class="workflow-arrow">→</div>
              <div class="workflow-step" style="background:var(--green);color:#fff">
                <div class="step-num" style="background:rgba(255,255,255,.3)">✓</div> <span>Discharge</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Recent patients -->
        <div class="card">
          <div class="card-header">
            <div><h3>Recent Patients</h3><p>Latest registrations</p></div>
            <button class="btn btn-outline btn-sm" onclick="showSection('registration')">+ Register New</button>
          </div>
          <div class="table-wrap">
            <table>
              <thead><tr><th>Patient ID</th><th>Full Name</th><th>Gender</th><th>Phone</th><th>Blood Group</th><th>Registered</th></tr></thead>
              <tbody id="recent-patients-body">
                <tr><td colspan="6"><div class="empty-state"><div class="empty-icon">👥</div><p>Loading...</p></div></td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- REGISTRATION  -->
      <section class="section" id="sec-registration">
        <div class="card">
          <div class="card-header">
            <div><h3>New Patient Registration</h3><p>Complete all required fields marked with *</p></div>
          </div>
          <div class="card-body" id="registration-form">
            <p class="section-title">Personal Information</p>
            <div class="form-grid">
              <div class="form-group full">
                <label>Full Name <span class="req">*</span></label>
                <input type="text" id="reg-name" placeholder="Enter patient's full name">
              </div>
              <div class="form-group">
                <label>Date of Birth <span class="req">*</span></label>
                <input type="date" id="reg-dob" max="<?= date('Y-m-d') ?>">
              </div>
              <div class="form-group">
                <label>Gender <span class="req">*</span></label>
                <select id="reg-gender">
                  <option value="">— Select Gender —</option>
                  <option>Male</option>
                  <option>Female</option>
                  <option>Other</option>
                </select>
              </div>
              <div class="form-group">
                <label>Phone Number <span class="req">*</span></label>
                <input type="tel" id="reg-phone" placeholder="e.g. +255 712 345 678">
              </div>
              <div class="form-group">
                <label>Blood Group</label>
                <select id="reg-blood">
                  <option value="">— Unknown —</option>
                  <option>A+</option><option>A-</option>
                  <option>B+</option><option>B-</option>
                  <option>AB+</option><option>AB-</option>
                  <option>O+</option><option>O-</option>
                </select>
              </div>
              <div class="form-group full">
                <label>Address</label>
                <input type="text" id="reg-address" placeholder="Street, City, Region">
              </div>
              <div class="form-group full">
                <label>Known Allergies</label>
                <textarea id="reg-allergies" placeholder="List any known drug or food allergies (or 'None')"></textarea>
              </div>
            </div>

            <div class="divider"></div>
            <p class="section-title">Emergency Contact</p>
            <div class="form-grid">
              <div class="form-group">
                <label>Contact Name</label>
                <input type="text" id="reg-ec-name" placeholder="Next of kin name">
              </div>
              <div class="form-group">
                <label>Contact Phone</label>
                <input type="tel" id="reg-ec-phone" placeholder="Emergency phone number">
              </div>
            </div>

            <div class="divider"></div>
            <div class="d-flex gap-12">
              <button class="btn btn-primary btn-lg" id="btn-register" onclick="submitRegistration(false)">
                📝 Register Patient
              </button>
              <button class="btn btn-ghost" onclick="resetForm('registration-form')">Clear Form</button>
            </div>
          </div>
        </div>
      </section>

      <!-- EMERGENCY  -->
      <section class="section" id="sec-emergency">
        <div class="emergency-banner">
          <div class="e-icon">🚨</div>
          <div>
            <h4>Emergency Admission (Casualty / ER)</h4>
            <p>Fast-track registration for critical patients. This bypasses the standard queue.</p>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <div><h3>Emergency Patient Registration</h3><p>Enter minimum required information</p></div>
          </div>
          <div class="card-body" id="emergency-form">
            <div class="form-grid">
              <div class="form-group full">
                <label>Full Name <span class="req">*</span></label>
                <input type="text" id="reg-name" placeholder="Patient name (if known)">
              </div>
              <div class="form-group">
                <label>Date of Birth <span class="req">*</span></label>
                <input type="date" id="reg-dob" max="<?= date('Y-m-d') ?>">
              </div>
              <div class="form-group">
                <label>Gender <span class="req">*</span></label>
                <select id="reg-gender">
                  <option value="">— Select —</option>
                  <option>Male</option><option>Female</option><option>Other</option>
                </select>
              </div>
              <div class="form-group">
                <label>Phone <span class="req">*</span></label>
                <input type="tel" id="reg-phone" placeholder="Contact number">
              </div>
              <div class="form-group">
                <label>Blood Group</label>
                <select id="reg-blood">
                  <option value="">— Unknown —</option>
                  <option>A+</option><option>A-</option><option>B+</option><option>B-</option>
                  <option>AB+</option><option>AB-</option><option>O+</option><option>O-</option>
                </select>
              </div>
              <div class="form-group full">
                <label>Known Allergies</label>
                <input type="text" id="reg-allergies" placeholder="Any known allergies">
              </div>
            </div>
            <div class="divider"></div>
            <button class="btn btn-danger btn-lg" id="btn-emergency-reg" onclick="submitRegistration(true)">
              🚨 Admit Emergency Patient
            </button>
          </div>
        </div>
      </section>

      <section class="section" id="sec-triage">
        <div class="card">
          <div class="card-header">
            <div><h3>Triage Assessment</h3><p>Record patient vitals and assign priority level</p></div>
          </div>
          <div class="card-body" id="triage-form">
            <div class="form-group mb-16">
              <label>Patient ID <span class="req">*</span></label>
              <input type="text" id="triage-pid" placeholder="e.g. HMS-20240101-XXXXX" style="font-family:var(--font-mono)">
            </div>

            <p class="section-title">Vital Signs</p>
            <div class="form-grid cols-3">
              <div class="form-group">
                <label>Weight (kg)</label>
                <input type="number" id="triage-weight" placeholder="e.g. 70" step="0.1" min="1" max="300" oninput="calcBMI()">
              </div>
              <div class="form-group">
                <label>Height (cm)</label>
                <input type="number" id="triage-height" placeholder="e.g. 175" step="0.5" min="30" max="250" oninput="calcBMI()">
              </div>
              <div class="form-group">
                <label>BMI Result</label>
                <div id="bmi-display" style="padding:10px 0;font-weight:700;font-size:.95rem"></div>
              </div>
              <div class="form-group">
                <label>Blood Pressure</label>
                <input type="text" id="triage-bp" placeholder="e.g. 120/80 mmHg">
              </div>
              <div class="form-group">
                <label>Temperature (°C)</label>
                <input type="number" id="triage-temp" placeholder="e.g. 37.2" step="0.1" min="30" max="45">
              </div>
              <div class="form-group">
                <label>Pulse Rate (bpm)</label>
                <input type="number" id="triage-pulse" placeholder="e.g. 72" min="20" max="300">
              </div>
              <div class="form-group">
                <label>Oxygen Saturation (SpO₂ %)</label>
                <input type="number" id="triage-spo2" placeholder="e.g. 98" min="0" max="100">
              </div>
            </div>

            <div class="divider"></div>
            <p class="section-title">Clinical Assessment</p>
            <div class="form-grid">
              <div class="form-group full">
                <label>Chief Complaint <span class="req">*</span></label>
                <textarea id="triage-complaint" placeholder="Describe main symptoms and reason for visit…"></textarea>
              </div>
              <div class="form-group">
                <label>Triage Level <span class="req">*</span></label>
                <select id="triage-level">
                  <option value="">— Assign Priority —</option>
                  <option value="Emergency">🔴 Emergency — Immediate</option>
                  <option value="Urgent">🟠 Urgent — Within 15 min</option>
                  <option value="Semi-Urgent">🟡 Semi-Urgent — Within 30 min</option>
                  <option value="Non-Urgent">🟢 Non-Urgent — Routine</option>
                </select>
              </div>
              <div class="form-group full">
                <label>Triage Notes</label>
                <textarea id="triage-notes" placeholder="Additional clinical observations…"></textarea>
              </div>
            </div>

            <div class="divider"></div>
            <div class="d-flex gap-12">
              <button class="btn btn-primary btn-lg" id="btn-triage" onclick="submitTriage()">
                ⚖️ Save Triage Assessment
              </button>
              <button class="btn btn-ghost" onclick="resetForm('triage-form')">Clear</button>
            </div>
          </div>
        </div>
      </section>

      <!-- CONSULTATION -->
      <section class="section" id="sec-consultation">
        <div class="card">
          <div class="card-header">
            <div><h3>Doctor Consultation</h3><p>Record diagnosis, prescription, and referral decisions</p></div>
          </div>
          <div class="card-body" id="consultation-form">
            <div class="form-grid">
              <div class="form-group">
                <label>Patient ID <span class="req">*</span></label>
                <input type="text" id="consult-pid" placeholder="HMS-XXXXXXXX-XXXXX" style="font-family:var(--font-mono)">
              </div>
              <div class="form-group">
                <label>Doctor's Name <span class="req">*</span></label>
                <input type="text" id="consult-doctor" placeholder="Dr. Full Name">
              </div>
              <div class="form-group">
                <label>Department <span class="req">*</span></label>
                <select id="consult-dept">
                  <option value="">— Select Department —</option>
                  <option>General Medicine</option>
                  <option>Pediatrics</option>
                  <option>Obstetrics & Gynecology</option>
                  <option>Surgery</option>
                  <option>Orthopedics</option>
                  <option>Cardiology</option>
                  <option>Neurology</option>
                  <option>Dermatology</option>
                  <option>ENT</option>
                  <option>Ophthalmology</option>
                  <option>Psychiatry</option>
                  <option>Oncology</option>
                  <option>Emergency Medicine</option>
                </select>
              </div>
            </div>

            <div class="divider"></div>
            <div class="form-grid">
              <div class="form-group full">
                <label>Diagnosis <span class="req">*</span></label>
                <textarea id="consult-diagnosis" placeholder="Clinical diagnosis and ICD code if applicable…"></textarea>
              </div>
              <div class="form-group full">
                <label>Prescription</label>
                <textarea id="consult-prescription" placeholder="Medications prescribed (full details in Pharmacy section)…"></textarea>
              </div>
              <div class="form-group">
                <label>Referral / Next Step</label>
                <select id="consult-referral">
                  <option value="None">No Referral</option>
                  <option value="Laboratory">→ Send to Laboratory</option>
                  <option value="Pharmacy">→ Send to Pharmacy</option>
                  <option value="Specialist">→ Refer to Specialist</option>
                  <option value="Admit">→ Admit to Ward</option>
                </select>
              </div>
              <div class="form-group">
                <label>Follow-up Date</label>
                <input type="date" id="consult-followup" min="<?= date('Y-m-d') ?>">
              </div>
              <div class="form-group full">
                <label>Consultation Notes</label>
                <textarea id="consult-notes" placeholder="Additional clinical notes, observations, patient instructions…"></textarea>
              </div>
            </div>

            <div class="divider"></div>
            <div class="d-flex gap-12">
              <button class="btn btn-primary btn-lg" id="btn-consult" onclick="submitConsultation()">
                🩺 Save Consultation
              </button>
              <button class="btn btn-ghost" onclick="resetForm('consultation-form')">Clear</button>
            </div>
          </div>
        </div>
      </section>

      <!-- LABORATORY  -->
      <section class="section" id="sec-lab">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px" class="lab-split">

          <!-- Request Panel -->
          <div class="card">
            <div class="card-header">
              <div><h3>Request Lab Tests</h3><p>Select tests for the patient</p></div>
            </div>
            <div class="card-body">
              <div class="form-grid" style="margin-bottom:16px">
                <div class="form-group">
                  <label>Patient ID <span class="req">*</span></label>
                  <input type="text" id="lab-pid" placeholder="HMS-XXXXXXXX-XXXXX" style="font-family:var(--font-mono)">
                </div>
                <div class="form-group">
                  <label>Requested By <span class="req">*</span></label>
                  <input type="text" id="lab-doctor" placeholder="Dr. Name">
                </div>
              </div>
              <p class="section-title mb-8">Select Tests</p>
              <div class="lab-tests-grid" id="lab-tests-grid"></div>
              <div class="divider"></div>
              <button class="btn btn-primary" id="btn-lab" onclick="submitLabRequest()">
                🧪 Submit Lab Request
              </button>
            </div>
          </div>

          <!-- Pending Results -->
          <div class="card">
            <div class="card-header">
              <div><h3>Pending Lab Tests</h3><p>Tests awaiting results</p></div>
              <button class="btn btn-ghost btn-sm" onclick="loadPendingLabs()">🔄 Refresh</button>
            </div>
            <div class="table-wrap">
              <table>
                <thead><tr><th>Patient ID</th><th>Name</th><th>Test</th><th>Type</th><th>Status</th><th>Action</th></tr></thead>
                <tbody id="pending-labs-body">
                  <tr><td colspan="6"><div class="empty-state"><div class="empty-icon">🧪</div><p>Loading…</p></div></td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </section>

      <!-- PHARMACY -->
      <section class="section" id="sec-pharmacy">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">

          <!-- Prescribe -->
          <div class="card">
            <div class="card-header">
              <div><h3>Issue Prescription</h3><p>Enter medications for the patient</p></div>
            </div>
            <div class="card-body">
              <div class="form-grid" style="margin-bottom:16px">
                <div class="form-group">
                  <label>Patient ID <span class="req">*</span></label>
                  <input type="text" id="pharm-pid" placeholder="HMS-XXXXXXXX-XXXXX" style="font-family:var(--font-mono)">
                </div>
                <div class="form-group">
                  <label>Prescribed By <span class="req">*</span></label>
                  <input type="text" id="pharm-doctor" placeholder="Dr. Name">
                </div>
              </div>

              <p class="section-title mb-8">Medications</p>
              <div style="font-size:.72rem;color:var(--text-muted);margin-bottom:8px;display:grid;grid-template-columns:2fr 1fr 1fr 1fr 80px 40px;gap:8px">
                <span>Medication</span><span>Dosage</span><span>Frequency</span><span>Duration</span><span>Qty</span><span></span>
              </div>
              <div id="med-rows"></div>
              <button class="btn btn-outline btn-sm mt-16" onclick="addMedRow()">+ Add Medication</button>

              <div class="divider"></div>
              <button class="btn btn-primary" id="btn-pharmacy" onclick="submitPharmacy()">
                💊 Save Prescription
              </button>
            </div>
          </div>

          <!-- Dispensing Queue -->
          <div class="card">
            <div class="card-header">
              <div><h3>Dispensing Queue</h3><p>Pending medications to dispense</p></div>
              <button class="btn btn-ghost btn-sm" onclick="loadPendingPharmacy()">🔄 Refresh</button>
            </div>
            <div class="table-wrap">
              <table>
                <thead><tr><th>Patient ID</th><th>Name</th><th>Medication</th><th>Details</th><th>Status</th><th>Action</th></tr></thead>
                <tbody id="pending-pharm-body">
                  <tr><td colspan="6"><div class="empty-state"><div class="empty-icon">💊</div><p>Loading…</p></div></td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </section>

      <!--  PATIENT RECORDS  -->
      <section class="section" id="sec-records">
        <div class="card mb-24">
          <div class="card-body">
            <div class="d-flex gap-12 align-center">
              <div class="form-group" style="flex:1;margin:0">
                <input type="text" id="search-query" placeholder="Search by Patient ID, name, or phone number…"
                  onkeydown="if(event.key==='Enter') searchPatients()" style="height:44px">
              </div>
              <button class="btn btn-primary" onclick="searchPatients()">🔍 Search</button>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-header"><h3>Search Results</h3></div>
          <div class="table-wrap">
            <table>
              <thead><tr><th>Patient ID</th><th>Full Name</th><th>Age</th><th>Gender</th><th>Phone</th><th>Blood Group</th><th>Registered</th></tr></thead>
              <tbody id="search-results-body">
                <tr><td colspan="7"><div class="empty-state"><div class="empty-icon">🔍</div><h4>Search for a Patient</h4><p>Enter a name, ID, or phone number above</p></div></td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

    </div><!-- /page-body -->
  </main>
</div>

<!-- MODALS  -->

<!-- Patient ID Confirmation -->
<div class="modal-overlay" id="patient-id-modal">
  <div class="modal" style="max-width:440px">
    <div class="modal-header">
      <h3>✅ Patient Registered</h3>
      <button class="modal-close" onclick="closeModal('patient-id-modal')">✕</button>
    </div>
    <div class="modal-body" style="text-align:center;padding:32px">
      <div style="font-size:3rem;margin-bottom:16px">🏥</div>
      <h3 style="margin-bottom:8px" id="modal-name"></h3>
      <p class="text-muted mb-16">Patient registered successfully. Please give this ID to the patient.</p>
      <div style="background:var(--teal-pale);border:2px dashed var(--teal);border-radius:10px;padding:20px;margin-bottom:20px">
        <div style="font-size:.75rem;color:var(--teal);font-weight:700;letter-spacing:1px;margin-bottom:6px">PATIENT ID</div>
        <div id="modal-pid" style="font-family:var(--font-mono);font-size:1.4rem;font-weight:800;color:var(--navy)"></div>
      </div>
      <div class="d-flex gap-12 justify-between">
        <button class="btn btn-outline" onclick="copyPID()">📋 Copy ID</button>
        <button class="btn btn-primary" onclick="closeModal('patient-id-modal');showSection('triage')">→ Go to Triage</button>
      </div>
    </div>
  </div>
</div>

<!-- Lab Result Modal -->
<div class="modal-overlay" id="lab-result-modal">
  <div class="modal" style="max-width:480px">
    <div class="modal-header">
      <h3>🧪 Enter Lab Result</h3>
      <button class="modal-close" onclick="closeModal('lab-result-modal')">✕</button>
    </div>
    <div class="modal-body">
      <input type="hidden" id="lab-result-id">
      <div class="form-group mb-16">
        <label>Results <span class="req">*</span></label>
        <textarea id="lab-result-text" placeholder="Enter test findings and values…" style="min-height:120px"></textarea>
      </div>
      <div class="form-group">
        <label>Status</label>
        <select id="lab-result-status">
          <option value="In Progress">In Progress</option>
          <option value="Completed">Completed</option>
        </select>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeModal('lab-result-modal')">Cancel</button>
      <button class="btn btn-primary" id="btn-save-result" onclick="submitLabResult()">Save Result</button>
    </div>
  </div>
</div>

<!-- Patient Record View Modal -->
<div class="modal-overlay" id="patient-view-modal">
  <div class="modal">
    <div class="modal-header">
      <h3>Patient Record</h3>
      <button class="modal-close" onclick="closeModal('patient-view-modal')">✕</button>
    </div>
    <div class="modal-body">
      <div class="patient-profile-card">
        <div class="patient-avatar" id="view-avatar">?</div>
        <div class="patient-profile-info">
          <h3 id="view-name">—</h3>
          <p id="view-details">—</p>
          <span class="pid" id="view-pid">—</span>
        </div>
      </div>

      <!-- Tabs -->
      <div style="display:flex;gap:0;border-bottom:2px solid var(--border);margin-bottom:20px">
        <?php foreach(['triage'=>'⚖️ Triage','consultations'=>'🩺 Consultations','lab'=>'🧪 Lab Results','pharmacy'=>'💊 Pharmacy'] as $k=>$label): ?>
        <button onclick="document.querySelectorAll('.view-tab').forEach(t=>t.style.display='none');document.getElementById('view-<?= $k ?>').style.display='block';document.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));this.classList.add('active')"
          class="tab-btn <?= $k==='triage'?'active':'' ?>"
          style="padding:10px 16px;border:none;background:transparent;cursor:pointer;font-size:.85rem;font-weight:600;color:var(--text-muted);border-bottom:2px solid transparent;margin-bottom:-2px;transition:all .15s">
          <?= $label ?>
        </button>
        <?php endforeach; ?>
      </div>
      <style>
        .tab-btn.active { color:var(--teal)!important; border-bottom-color:var(--teal)!important; }
        .view-tab { display:none; }
        #view-triage { display:block; }
      </style>

      <div class="timeline view-tab" id="view-triage"></div>
      <div class="timeline view-tab" id="view-consultations" style="display:none"></div>
      <div class="timeline view-tab" id="view-lab" style="display:none"></div>
      <div class="timeline view-tab" id="view-pharmacy" style="display:none"></div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-ghost" onclick="closeModal('patient-view-modal')">Close</button>
    </div>
  </div>
</div>

<!-- Toast container -->
<div class="toast-container" id="toast-container"></div>

<script src="js/app.js"></script>
</body>
</html>
