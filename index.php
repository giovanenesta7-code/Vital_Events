<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<link rel="stylesheet" href="style.css">
<title>Vital Events Registry — Federal System</title>


</head>
<body>

<!-- TOAST CONTAINER -->
<div id="toast-container"></div>

<!-- RECORDING OVERLAY -->
<div class="recording-overlay" id="recordingOverlay">
  <div class="recording-ring"></div>
  <div class="recording-text">Recording Event…</div>
  <div class="recording-sub">Verifying Fayda ID and generating certificate</div>
</div>

<!-- CERTIFICATE OVERLAY -->
<div class="cert-overlay" id="certOverlay">
  <div class="cert-wrapper">
    <div class="cert-actions-bar">
      <button class="btn btn-success btn-sm" onclick="printCert()">🖨 Print / Download PDF</button>
      <button class="btn btn-ghost btn-sm" onclick="closeCert()">✕ Close</button>
    </div>
    <div class="certificate" id="certificateEl">
      <div class="cert-watermark">OFFICIAL</div>
      <div class="cert-outer-border"></div>
      <div class="cert-inner-border"></div>
      <div class="cert-corner tl">❧</div>
      <div class="cert-corner tr">❧</div>
      <div class="cert-corner bl">❧</div>
      <div class="cert-corner br">❧</div>
      <div class="cert-header">
        <div class="cert-emblem">🦁</div>
        <div class="cert-nation">Federal Democratic Republic of Ethiopia</div>
        <div class="cert-ministry">Ministry of Peace — Civil Registration Agency</div>
        <div class="cert-divider"></div>
        <div class="cert-doc-type" id="certDocType">Certificate of Birth</div>
        <div class="cert-doc-subtitle" id="certDocSub">Official Vital Event Record</div>
      </div>
      <div class="cert-divider"></div>
      <div class="cert-preamble" id="certPreamble">This certifies that the following vital event has been officially recorded in the Federal Vital Events Registry in accordance with Proclamation No. 1049/2018.</div>
      <div class="cert-body">
        <div class="cert-fields" id="certFields"><!-- injected by JS --></div>
        <div class="cert-reg-number" id="certRegNum">REG-XXXX-XXXX-XXXX</div>
      </div>
      <div class="cert-divider"></div>
      <div class="cert-footer">
        <div class="cert-sig-block">
          <div class="cert-sig-line"></div>
          <div class="cert-sig-name">Registrar General</div>
          <div class="cert-sig-title">Civil Registration Agency</div>
        </div>
        <div class="cert-center-seal">
          <div>🔏</div>
          <div>OFFICIAL</div>
          <div>SEAL</div>
        </div>
        <div class="cert-sig-block">
          <div class="cert-sig-line"></div>
          <div class="cert-sig-name" id="certIssuedBy">Issuing Officer</div>
          <div class="cert-sig-title" id="certIssueDate">Date of Issue</div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- AUTH WRAPPER -->
<div id="auth-wrapper" class="active">
  <div class="auth-bg"></div>
  <div class="auth-grid-overlay"></div>
  <div class="auth-card">
    <div class="auth-header">
      <div class="auth-seal">🏛</div>
      <div class="auth-title">Vital Events Registry</div>
      <div class="auth-subtitle">Federal Civil Registration System — Ethiopia</div>
    </div>
    <div class="auth-toggle">
      <button class="auth-tab active" onclick="switchAuthTab('login',this)">Sign In</button>
      <button class="auth-tab" onclick="switchAuthTab('signup',this)">Create Account</button>
    </div>

    <!-- LOGIN FORM -->
    <div class="auth-form active" id="form-login">
      <div class="field-group">
        <label class="field-label">Fayda National ID <span>*</span></label>
        <div class="field-wrap fayda-wrap">
          <input type="text" id="loginFayda" class="form-input fayda-input no-icon" placeholder="ETH-XXXX-XXXX-XXXX" maxlength="18" oninput="validateFaydaInput(this,'loginFaydaBadge')" />
          <span class="fayda-badge" id="loginFaydaBadge">FAYDA ID</span>
        </div>
      </div>
      <div class="field-group">
        <label class="field-label">Password <span>*</span></label>
        <div class="field-wrap">
          <span class="field-icon">🔒</span>
          <input type="password" id="loginPass" class="form-input" placeholder="Enter your password" required />
        </div>
      </div>
      <button class="btn btn-primary btn-full btn-lg" onclick="doLogin()">Sign In to Registry</button>
      <div class="auth-divider">Demo credentials</div>
      <div style="text-align:center;font-size:12px;color:var(--text-muted);">
        Fayda: <code style="color:var(--primary-light)">ETH-1234-5678-9012</code> &nbsp;|&nbsp; Pass: <code style="color:var(--primary-light)">admin123</code>
      </div>
    </div>

    <!-- SIGNUP FORM -->
    <div class="auth-form" id="form-signup">
      <div class="form-grid-2">
        <div class="field-group">
          <label class="field-label">First Name <span>*</span></label>
          <div class="field-wrap">
            <span class="field-icon">👤</span>
            <input type="text" id="signupFirst" class="form-input" placeholder="Abebe" required minlength="2" />
          </div>
        </div>
        <div class="field-group">
          <label class="field-label">Last Name <span>*</span></label>
          <div class="field-wrap">
            <span class="field-icon">👤</span>
            <input type="text" id="signupLast" class="form-input" placeholder="Bekele" required minlength="2" />
          </div>
        </div>
      </div>
      <div class="field-group">
        <label class="field-label">Fayda National ID <span>*</span></label>
        <div class="field-wrap fayda-wrap">
          <input type="text" id="signupFayda" class="form-input fayda-input no-icon" placeholder="ETH-XXXX-XXXX-XXXX" maxlength="18" oninput="validateFaydaInput(this,'signupFaydaBadge')" />
          <span class="fayda-badge" id="signupFaydaBadge">FAYDA ID</span>
        </div>
      </div>
      <div class="field-group">
        <label class="field-label">Email Address</label>
        <div class="field-wrap">
          <span class="field-icon">✉</span>
          <input type="email" id="signupEmail" class="form-input" placeholder="abebe@example.com" />
        </div>
      </div>
      <div class="field-group">
        <label class="field-label">Password <span>*</span></label>
        <div class="field-wrap">
          <span class="field-icon">🔒</span>
          <input type="password" id="signupPass" class="form-input" placeholder="Min. 8 characters" required minlength="8" />
        </div>
        <div class="field-hint">Must be at least 8 characters.</div>
      </div>
      <div class="field-group">
        <label class="field-label">Role</label>
        <select id="signupRole" class="form-input no-icon">
          <option value="citizen">Citizen / Applicant</option>
          <option value="registrar">Local Registrar</option>
          <option value="officer">Civil Registration Officer</option>
        </select>
      </div>
      <button class="btn btn-primary btn-full btn-lg" onclick="doSignup()">Create Registry Account</button>
    </div>
  </div>
</div>

<!-- MAIN APP -->
<div id="app" style="display:none">
  <!-- SIDEBAR -->
  <nav class="sidebar">
    <div class="sidebar-brand">
      <div class="brand-logo">
        <div class="brand-seal">🏛</div>
        <div>
          <div class="brand-name">Vital Events<br>Registry</div>
          <div class="brand-sub">Ethiopia • CRA System</div>
        </div>
      </div>
    </div>
    <div class="sidebar-user">
      <div class="user-avatar" id="sidebarAvatar">A</div>
      <div class="user-info">
        <div class="user-name" id="sidebarName">User</div>
        <div class="user-role" id="sidebarRole">Citizen</div>
      </div>
    </div>
    <div class="nav-section">
      <div class="nav-label">Overview</div>
      <div class="nav-item active" data-view="dashboard" onclick="navigate('dashboard',this)">
        <span class="nav-icon">🏠</span>
        <span class="nav-text">Personal Vault</span>
      </div>
    </div>
    <div class="nav-section">
      <div class="nav-label">Register Event</div>
      <div class="nav-item" data-view="birth" onclick="navigate('birth',this)">
        <span class="nav-icon">👶</span>
        <span class="nav-text">Birth Registration</span>
      </div>
      <div class="nav-item" data-view="death" onclick="navigate('death',this)">
        <span class="nav-icon">🕊</span>
        <span class="nav-text">Death Registration</span>
      </div>
      <div class="nav-item" data-view="marriage" onclick="navigate('marriage',this)">
        <span class="nav-icon">💍</span>
        <span class="nav-text">Marriage Registration</span>
      </div>
      <div class="nav-item" data-view="divorce" onclick="navigate('divorce',this)">
        <span class="nav-icon">📋</span>
        <span class="nav-text">Divorce Registration</span>
      </div>
    </div>
    <div class="nav-section">
      <div class="nav-label">System</div>
      <div class="nav-item" data-view="help" onclick="navigate('help',this)">
        <span class="nav-icon">❓</span>
        <span class="nav-text">Help & Support</span>
      </div>
    </div>
    <div class="sidebar-footer">
      <button class="btn-logout" onclick="doLogout()">⬅ Sign Out</button>
    </div>
  </nav>

  <!-- MAIN -->
  <div class="main-content">
    <div class="top-bar">
      <div class="top-bar-title" id="topBarTitle">Personal Vault — Dashboard</div>
      <div class="top-bar-meta">
        <span><span class="status-dot"></span> System Online</span>
        <span id="topBarDate"></span>
      </div>
    </div>
    <div class="page-wrap">

      <!-- DASHBOARD VIEW -->
      <div class="view active" id="view-dashboard">
        <div class="page-header">
          <div class="page-title">Personal Vault</div>
          <div class="page-subtitle">Your registered vital event certificates and documents.</div>
        </div>
        <div class="stats-grid">
          <div class="stat-card birth">
            <span class="stat-icon">👶</span>
            <div class="stat-number" id="statBirth">0</div>
            <div class="stat-label">Birth Records</div>
          </div>
          <div class="stat-card death">
            <span class="stat-icon">🕊</span>
            <div class="stat-number" id="statDeath">0</div>
            <div class="stat-label">Death Records</div>
          </div>
          <div class="stat-card marriage">
            <span class="stat-icon">💍</span>
            <div class="stat-number" id="statMarriage">0</div>
            <div class="stat-label">Marriage Records</div>
          </div>
          <div class="stat-card divorce">
            <span class="stat-icon">📋</span>
            <div class="stat-number" id="statDivorce">0</div>
            <div class="stat-label">Divorce Records</div>
          </div>
        </div>
        <div class="records-header">
          <div class="records-title">All Certificates <span id="recordCount" style="font-size:13px;color:var(--text-muted);font-weight:400">(0)</span></div>
          <button class="btn btn-primary btn-sm" onclick="navigate('birth', document.querySelector('[data-view=birth]'))">+ Register New Event</button>
        </div>
        <div class="records-grid" id="vaultGrid">
          <div class="empty-state">
            <div class="empty-state-icon">🗂</div>
            <div class="empty-state-text">No records yet</div>
            <div class="empty-state-sub">Register a vital event to see your certificates here.</div>
          </div>
        </div>
      </div>

      <!-- BIRTH REGISTRATION -->
      <div class="view" id="view-birth">
        <div class="page-header">
          <div class="page-title">👶 Birth Registration</div>
          <div class="page-subtitle">Register a live birth event under Proclamation No. 1049/2018</div>
        </div>
        <div class="form-container" id="birthFormContainer">
          <div class="step-track" id="birthStepTrack">
            <div class="step-progress" id="birthProgress" style="width:0%"></div>
            <div class="step-item active" id="bStep0">
              <div class="step-dot">1</div>
              <div class="step-label">Child Info</div>
            </div>
            <div class="step-item" id="bStep1">
              <div class="step-dot">2</div>
              <div class="step-label">Parents</div>
            </div>
            <div class="step-item" id="bStep2">
              <div class="step-dot">3</div>
              <div class="step-label">Hospital</div>
            </div>
            <div class="step-item" id="bStep3">
              <div class="step-dot">4</div>
              <div class="step-label">Confirm</div>
            </div>
          </div>

          <!-- Step 1 -->
          <div class="step-panel active" id="bPanel0">
            <div class="form-card">
              <div class="form-section-title">Child Information</div>
              <div class="form-grid-2">
                <div class="field-group">
                  <label class="field-label">First Name (Amharic) <span>*</span></label>
                  <div class="field-wrap"><span class="field-icon">👤</span><input type="text" id="b_fname" class="form-input" placeholder="ምሳሌ: አበበ" required /></div>
                </div>
                <div class="field-group">
                  <label class="field-label">First Name (Latin) <span>*</span></label>
                  <div class="field-wrap"><span class="field-icon">👤</span><input type="text" id="b_fname_en" class="form-input" placeholder="e.g. Abebe" required /></div>
                </div>
              </div>
              <div class="form-grid-3">
                <div class="field-group">
                  <label class="field-label">Sex <span>*</span></label>
                  <select id="b_sex" class="form-input no-icon">
                    <option value="">— Select —</option>
                    <option>Male</option>
                    <option>Female</option>
                  </select>
                </div>
                <div class="field-group">
                  <label class="field-label">Date of Birth <span>*</span></label>
                  <input type="date" id="b_dob" class="form-input no-icon" required />
                </div>
                <div class="field-group">
                  <label class="field-label">Time of Birth</label>
                  <input type="time" id="b_tob" class="form-input no-icon" />
                </div>
              </div>
              <div class="form-grid-2">
                <div class="field-group">
                  <label class="field-label">Birth Region <span>*</span></label>
                  <select id="b_region" class="form-input no-icon">
                    <option value="">— Select Region —</option>
                    <option>Addis Ababa</option><option>Afar</option><option>Amhara</option>
                    <option>Benishangul-Gumuz</option><option>Dire Dawa</option><option>Gambela</option>
                    <option>Harari</option><option>Oromia</option><option>Sidama</option>
                    <option>SNNPR</option><option>Somali</option><option>Tigray</option>
                  </select>
                </div>
                <div class="field-group">
                  <label class="field-label">Birth Type</label>
                  <select id="b_type" class="form-input no-icon">
                    <option>Single Birth</option><option>Twin</option><option>Triplet</option><option>Other Multiple</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="form-nav">
              <div></div>
              <button class="btn btn-primary" onclick="birthStep(1)">Next: Parents →</button>
            </div>
          </div>

          <!-- Step 2 -->
          <div class="step-panel" id="bPanel1">
            <div class="form-card">
              <div class="form-section-title">Mother's Information</div>
              <div class="form-grid-2">
                <div class="field-group">
                  <label class="field-label">Mother's Full Name <span>*</span></label>
                  <div class="field-wrap"><span class="field-icon">👩</span><input type="text" id="b_mname" class="form-input" placeholder="Full name" required /></div>
                </div>
                <div class="field-group">
                  <label class="field-label">Mother's Fayda ID <span>*</span></label>
                  <div class="field-wrap fayda-wrap"><input type="text" id="b_mfayda" class="form-input fayda-input no-icon" placeholder="ETH-XXXX-XXXX-XXXX" maxlength="18" oninput="validateFaydaInput(this,'bMFaydaBadge')" /><span class="fayda-badge" id="bMFaydaBadge">FAYDA ID</span></div>
                </div>
              </div>
              <div class="form-grid-2">
                <div class="field-group">
                  <label class="field-label">Mother's Nationality</label>
                  <input type="text" id="b_mnat" class="form-input no-icon" placeholder="Ethiopian" />
                </div>
                <div class="field-group">
                  <label class="field-label">Mother's Date of Birth</label>
                  <input type="date" id="b_mdob" class="form-input no-icon" />
                </div>
              </div>
            </div>
            <div class="form-card">
              <div class="form-section-title">Father's Information</div>
              <div class="form-grid-2">
                <div class="field-group">
                  <label class="field-label">Father's Full Name</label>
                  <div class="field-wrap"><span class="field-icon">👨</span><input type="text" id="b_fname2" class="form-input" placeholder="Full name" /></div>
                </div>
                <div class="field-group">
                  <label class="field-label">Father's Fayda ID</label>
                  <div class="field-wrap fayda-wrap"><input type="text" id="b_ffayda" class="form-input fayda-input no-icon" placeholder="ETH-XXXX-XXXX-XXXX" maxlength="18" oninput="validateFaydaInput(this,'bFFaydaBadge')" /><span class="fayda-badge" id="bFFaydaBadge">FAYDA ID</span></div>
                </div>
              </div>
            </div>
            <div class="form-nav">
              <button class="btn btn-ghost" onclick="birthStep(0)">← Back</button>
              <button class="btn btn-primary" onclick="birthStep(2)">Next: Hospital →</button>
            </div>
          </div>

          <!-- Step 3 -->
          <div class="step-panel" id="bPanel2">
            <div class="form-card">
              <div class="form-section-title">Birth Facility & Attending</div>
              <div class="form-grid-2">
                <div class="field-group">
                  <label class="field-label">Facility Name <span>*</span></label>
                  <div class="field-wrap"><span class="field-icon">🏥</span><input type="text" id="b_hospital" class="form-input" placeholder="Black Lion Hospital" required /></div>
                </div>
                <div class="field-group">
                  <label class="field-label">Facility Type</label>
                  <select id="b_factype" class="form-input no-icon">
                    <option>Government Hospital</option><option>Private Hospital</option>
                    <option>Health Center</option><option>Home Birth</option><option>Other</option>
                  </select>
                </div>
              </div>
              <div class="form-grid-2">
                <div class="field-group">
                  <label class="field-label">Attending Officer / Midwife</label>
                  <div class="field-wrap"><span class="field-icon">👨‍⚕️</span><input type="text" id="b_doctor" class="form-input" placeholder="Dr. / Midwife name" /></div>
                </div>
                <div class="field-group">
                  <label class="field-label">Notification Date</label>
                  <input type="date" id="b_ndate" class="form-input no-icon" />
                </div>
              </div>
              <div class="field-group">
                <label class="field-label">Remarks / Notes</label>
                <textarea id="b_notes" class="form-input no-icon" placeholder="Any additional information…"></textarea>
              </div>
            </div>
            <div class="form-nav">
              <button class="btn btn-ghost" onclick="birthStep(1)">← Back</button>
              <button class="btn btn-primary" onclick="birthStep(3)">Next: Review →</button>
            </div>
          </div>

          <!-- Step 4: Confirm -->
          <div class="step-panel" id="bPanel3">
            <div class="form-card">
              <div class="form-section-title">Review & Submit</div>
              <div id="birthReview" style="font-size:13px;color:var(--text-secondary);line-height:2;"></div>
              <div style="margin-top:20px;padding:16px;background:var(--primary-dim);border-radius:var(--radius-sm);border:1px solid rgba(37,99,235,0.2)">
                <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;font-size:13px;color:var(--text-primary);">
                  <input type="checkbox" id="b_confirm" style="margin-top:2px;" />
                  I confirm that the information provided is accurate and complete to the best of my knowledge, and I accept full legal responsibility for this declaration.
                </label>
              </div>
            </div>
            <div class="form-nav">
              <button class="btn btn-ghost" onclick="birthStep(2)">← Back</button>
              <button class="btn btn-primary btn-lg" onclick="submitForm('birth')">🗂 Record Birth Event</button>
            </div>
          </div>
        </div>
      </div>

      <!-- DEATH REGISTRATION -->
      <div class="view" id="view-death">
        <div class="page-header">
          <div class="page-title">🕊 Death Registration</div>
          <div class="page-subtitle">Register a death event under Proclamation No. 1049/2018</div>
        </div>
        <div class="form-container">
          <div class="step-track" id="deathStepTrack">
            <div class="step-progress" id="deathProgress" style="width:0%"></div>
            <div class="step-item active" id="dStep0"><div class="step-dot">1</div><div class="step-label">Deceased</div></div>
            <div class="step-item" id="dStep1"><div class="step-dot">2</div><div class="step-label">Informant</div></div>
            <div class="step-item" id="dStep2"><div class="step-dot">3</div><div class="step-label">Confirm</div></div>
          </div>

          <div class="step-panel active" id="dPanel0">
            <div class="form-card">
              <div class="form-section-title">Deceased Person's Information</div>
              <div class="form-grid-2">
                <div class="field-group"><label class="field-label">Full Name <span>*</span></label><div class="field-wrap"><span class="field-icon">👤</span><input type="text" id="d_name" class="form-input" placeholder="Full name of deceased" required /></div></div>
                <div class="field-group"><label class="field-label">Fayda ID</label><div class="field-wrap fayda-wrap"><input type="text" id="d_fayda" class="form-input fayda-input no-icon" placeholder="ETH-XXXX-XXXX-XXXX" maxlength="18" oninput="validateFaydaInput(this,'dFaydaBadge')" /><span class="fayda-badge" id="dFaydaBadge">FAYDA ID</span></div></div>
              </div>
              <div class="form-grid-3">
                <div class="field-group"><label class="field-label">Sex <span>*</span></label><select id="d_sex" class="form-input no-icon"><option value="">— Select —</option><option>Male</option><option>Female</option></select></div>
                <div class="field-group"><label class="field-label">Date of Birth</label><input type="date" id="d_dob" class="form-input no-icon" /></div>
                <div class="field-group"><label class="field-label">Date of Death <span>*</span></label><input type="date" id="d_dod" class="form-input no-icon" required /></div>
              </div>
              <div class="form-grid-2">
                <div class="field-group"><label class="field-label">Place of Death <span>*</span></label><div class="field-wrap"><span class="field-icon">📍</span><input type="text" id="d_place" class="form-input" placeholder="Hospital / Location" required /></div></div>
                <div class="field-group"><label class="field-label">Region</label><select id="d_region" class="form-input no-icon"><option value="">— Select Region —</option><option>Addis Ababa</option><option>Afar</option><option>Amhara</option><option>Oromia</option><option>SNNPR</option><option>Somali</option><option>Tigray</option><option>Other</option></select></div>
              </div>
              <div class="form-grid-2">
                <div class="field-group"><label class="field-label">Cause of Death</label><input type="text" id="d_cause" class="form-input no-icon" placeholder="Medical cause or 'Unknown'" /></div>
                <div class="field-group"><label class="field-label">Marital Status</label><select id="d_marital" class="form-input no-icon"><option>Single</option><option>Married</option><option>Widowed</option><option>Divorced</option></select></div>
              </div>
            </div>
            <div class="form-nav"><div></div><button class="btn btn-primary" onclick="deathStep(1)">Next: Informant →</button></div>
          </div>

          <div class="step-panel" id="dPanel1">
            <div class="form-card">
              <div class="form-section-title">Informant / Next of Kin</div>
              <div class="form-grid-2">
                <div class="field-group"><label class="field-label">Informant Name <span>*</span></label><div class="field-wrap"><span class="field-icon">👤</span><input type="text" id="d_iname" class="form-input" placeholder="Full name" required /></div></div>
                <div class="field-group"><label class="field-label">Informant Fayda ID <span>*</span></label><div class="field-wrap fayda-wrap"><input type="text" id="d_ifayda" class="form-input fayda-input no-icon" placeholder="ETH-XXXX-XXXX-XXXX" maxlength="18" oninput="validateFaydaInput(this,'dIFaydaBadge')" /><span class="fayda-badge" id="dIFaydaBadge">FAYDA ID</span></div></div>
              </div>
              <div class="form-grid-2">
                <div class="field-group"><label class="field-label">Relationship to Deceased</label><select id="d_rel" class="form-input no-icon"><option>Spouse</option><option>Child</option><option>Parent</option><option>Sibling</option><option>Other Relative</option><option>Non-relative</option></select></div>
                <div class="field-group"><label class="field-label">Contact Phone</label><div class="field-wrap"><span class="field-icon">📞</span><input type="tel" id="d_phone" class="form-input" placeholder="+251 9X XXX XXXX" /></div></div>
              </div>
              <div class="field-group"><label class="field-label">Additional Notes</label><textarea id="d_notes" class="form-input no-icon" placeholder="Burial location, additional circumstances…"></textarea></div>
            </div>
            <div class="form-nav"><button class="btn btn-ghost" onclick="deathStep(0)">← Back</button><button class="btn btn-primary" onclick="deathStep(2)">Next: Review →</button></div>
          </div>

          <div class="step-panel" id="dPanel2">
            <div class="form-card">
              <div class="form-section-title">Review & Submit</div>
              <div id="deathReview" style="font-size:13px;color:var(--text-secondary);line-height:2;"></div>
              <div style="margin-top:20px;padding:16px;background:var(--primary-dim);border-radius:var(--radius-sm);border:1px solid rgba(37,99,235,0.2)">
                <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;font-size:13px;color:var(--text-primary);">
                  <input type="checkbox" id="d_confirm" style="margin-top:2px;" /> I confirm the above information is accurate and complete.
                </label>
              </div>
            </div>
            <div class="form-nav"><button class="btn btn-ghost" onclick="deathStep(1)">← Back</button><button class="btn btn-primary btn-lg" onclick="submitForm('death')">🗂 Record Death Event</button></div>
          </div>
        </div>
      </div>

      <!-- MARRIAGE REGISTRATION -->
      <div class="view" id="view-marriage">
        <div class="page-header">
          <div class="page-title">💍 Marriage Registration</div>
          <div class="page-subtitle">Register a marriage under Proclamation No. 213/2000</div>
        </div>
        <div class="form-container">
          <div class="step-track">
            <div class="step-progress" id="marriageProgress" style="width:0%"></div>
            <div class="step-item active" id="mStep0"><div class="step-dot">1</div><div class="step-label">Spouse 1</div></div>
            <div class="step-item" id="mStep1"><div class="step-dot">2</div><div class="step-label">Spouse 2</div></div>
            <div class="step-item" id="mStep2"><div class="step-dot">3</div><div class="step-label">Ceremony</div></div>
            <div class="step-item" id="mStep3"><div class="step-dot">4</div><div class="step-label">Confirm</div></div>
          </div>

          <div class="step-panel active" id="mPanel0">
            <div class="form-card">
              <div class="form-section-title">First Spouse Information</div>
              <div class="form-grid-2">
                <div class="field-group"><label class="field-label">Full Name <span>*</span></label><div class="field-wrap"><span class="field-icon">👤</span><input type="text" id="m_s1name" class="form-input" placeholder="Full legal name" required /></div></div>
                <div class="field-group"><label class="field-label">Fayda ID <span>*</span></label><div class="field-wrap fayda-wrap"><input type="text" id="m_s1fayda" class="form-input fayda-input no-icon" placeholder="ETH-XXXX-XXXX-XXXX" maxlength="18" oninput="validateFaydaInput(this,'mS1FaydaBadge')" /><span class="fayda-badge" id="mS1FaydaBadge">FAYDA ID</span></div></div>
              </div>
              <div class="form-grid-3">
                <div class="field-group"><label class="field-label">Date of Birth <span>*</span></label><input type="date" id="m_s1dob" class="form-input no-icon" required /></div>
                <div class="field-group"><label class="field-label">Nationality</label><input type="text" id="m_s1nat" class="form-input no-icon" placeholder="Ethiopian" /></div>
                <div class="field-group"><label class="field-label">Prior Marital Status</label><select id="m_s1ms" class="form-input no-icon"><option>Never Married</option><option>Widowed</option><option>Divorced</option></select></div>
              </div>
            </div>
            <div class="form-nav"><div></div><button class="btn btn-primary" onclick="marriageStep(1)">Next: Spouse 2 →</button></div>
          </div>

          <div class="step-panel" id="mPanel1">
            <div class="form-card">
              <div class="form-section-title">Second Spouse Information</div>
              <div class="form-grid-2">
                <div class="field-group"><label class="field-label">Full Name <span>*</span></label><div class="field-wrap"><span class="field-icon">👤</span><input type="text" id="m_s2name" class="form-input" placeholder="Full legal name" required /></div></div>
                <div class="field-group"><label class="field-label">Fayda ID <span>*</span></label><div class="field-wrap fayda-wrap"><input type="text" id="m_s2fayda" class="form-input fayda-input no-icon" placeholder="ETH-XXXX-XXXX-XXXX" maxlength="18" oninput="validateFaydaInput(this,'mS2FaydaBadge')" /><span class="fayda-badge" id="mS2FaydaBadge">FAYDA ID</span></div></div>
              </div>
              <div class="form-grid-3">
                <div class="field-group"><label class="field-label">Date of Birth <span>*</span></label><input type="date" id="m_s2dob" class="form-input no-icon" required /></div>
                <div class="field-group"><label class="field-label">Nationality</label><input type="text" id="m_s2nat" class="form-input no-icon" placeholder="Ethiopian" /></div>
                <div class="field-group"><label class="field-label">Prior Marital Status</label><select id="m_s2ms" class="form-input no-icon"><option>Never Married</option><option>Widowed</option><option>Divorced</option></select></div>
              </div>
            </div>
            <div class="form-nav"><button class="btn btn-ghost" onclick="marriageStep(0)">← Back</button><button class="btn btn-primary" onclick="marriageStep(2)">Next: Ceremony →</button></div>
          </div>

          <div class="step-panel" id="mPanel2">
            <div class="form-card">
              <div class="form-section-title">Marriage Ceremony Details</div>
              <div class="form-grid-2">
                <div class="field-group"><label class="field-label">Date of Marriage <span>*</span></label><input type="date" id="m_date" class="form-input no-icon" required /></div>
                <div class="field-group"><label class="field-label">Type of Marriage</label><select id="m_type" class="form-input no-icon"><option>Civil</option><option>Religious — Orthodox</option><option>Religious — Islam</option><option>Religious — Protestant</option><option>Traditional / Customary</option></select></div>
              </div>
              <div class="form-grid-2">
                <div class="field-group"><label class="field-label">Venue / Location <span>*</span></label><div class="field-wrap"><span class="field-icon">📍</span><input type="text" id="m_venue" class="form-input" placeholder="Registration office / Kebele" required /></div></div>
                <div class="field-group"><label class="field-label">Officiating Person</label><input type="text" id="m_offic" class="form-input no-icon" placeholder="Name of registrar / clergy" /></div>
              </div>
              <div class="form-grid-2">
                <div class="field-group"><label class="field-label">Witness 1 Name</label><input type="text" id="m_w1" class="form-input no-icon" placeholder="Full name" /></div>
                <div class="field-group"><label class="field-label">Witness 2 Name</label><input type="text" id="m_w2" class="form-input no-icon" placeholder="Full name" /></div>
              </div>
            </div>
            <div class="form-nav"><button class="btn btn-ghost" onclick="marriageStep(1)">← Back</button><button class="btn btn-primary" onclick="marriageStep(3)">Next: Review →</button></div>
          </div>

          <div class="step-panel" id="mPanel3">
            <div class="form-card">
              <div class="form-section-title">Review & Submit</div>
              <div id="marriageReview" style="font-size:13px;color:var(--text-secondary);line-height:2;"></div>
              <div style="margin-top:20px;padding:16px;background:var(--primary-dim);border-radius:var(--radius-sm);border:1px solid rgba(37,99,235,0.2)">
                <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;font-size:13px;color:var(--text-primary);">
                  <input type="checkbox" id="m_confirm" style="margin-top:2px;" /> I confirm the above information is accurate and complete.
                </label>
              </div>
            </div>
            <div class="form-nav"><button class="btn btn-ghost" onclick="marriageStep(2)">← Back</button><button class="btn btn-primary btn-lg" onclick="submitForm('marriage')">💍 Record Marriage Event</button></div>
          </div>
        </div>
      </div>

      <!-- DIVORCE REGISTRATION -->
      <div class="view" id="view-divorce">
        <div class="page-header">
          <div class="page-title">📋 Divorce Registration</div>
          <div class="page-subtitle">Register a divorce or dissolution of marriage</div>
        </div>
        <div class="form-container">
          <div class="step-track">
            <div class="step-progress" id="divorceProgress" style="width:0%"></div>
            <div class="step-item active" id="dvStep0"><div class="step-dot">1</div><div class="step-label">Parties</div></div>
            <div class="step-item" id="dvStep1"><div class="step-dot">2</div><div class="step-label">Decree</div></div>
            <div class="step-item" id="dvStep2"><div class="step-dot">3</div><div class="step-label">Confirm</div></div>
          </div>

          <div class="step-panel active" id="dvPanel0">
            <div class="form-card">
              <div class="form-section-title">First Party (Petitioner)</div>
              <div class="form-grid-2">
                <div class="field-group"><label class="field-label">Full Name <span>*</span></label><div class="field-wrap"><span class="field-icon">👤</span><input type="text" id="dv_p1name" class="form-input" placeholder="Full legal name" required /></div></div>
                <div class="field-group"><label class="field-label">Fayda ID <span>*</span></label><div class="field-wrap fayda-wrap"><input type="text" id="dv_p1fayda" class="form-input fayda-input no-icon" placeholder="ETH-XXXX-XXXX-XXXX" maxlength="18" oninput="validateFaydaInput(this,'dvP1FaydaBadge')" /><span class="fayda-badge" id="dvP1FaydaBadge">FAYDA ID</span></div></div>
              </div>
            </div>
            <div class="form-card">
              <div class="form-section-title">Second Party (Respondent)</div>
              <div class="form-grid-2">
                <div class="field-group"><label class="field-label">Full Name <span>*</span></label><div class="field-wrap"><span class="field-icon">👤</span><input type="text" id="dv_p2name" class="form-input" placeholder="Full legal name" required /></div></div>
                <div class="field-group"><label class="field-label">Fayda ID</label><div class="field-wrap fayda-wrap"><input type="text" id="dv_p2fayda" class="form-input fayda-input no-icon" placeholder="ETH-XXXX-XXXX-XXXX" maxlength="18" oninput="validateFaydaInput(this,'dvP2FaydaBadge')" /><span class="fayda-badge" id="dvP2FaydaBadge">FAYDA ID</span></div></div>
              </div>
            </div>
            <div class="form-nav"><div></div><button class="btn btn-primary" onclick="divorceStep(1)">Next: Decree Details →</button></div>
          </div>

          <div class="step-panel" id="dvPanel1">
            <div class="form-card">
              <div class="form-section-title">Court Decree Information</div>
              <div class="form-grid-2">
                <div class="field-group"><label class="field-label">Court Name <span>*</span></label><div class="field-wrap"><span class="field-icon">⚖️</span><input type="text" id="dv_court" class="form-input" placeholder="e.g. Addis Ababa Federal High Court" required /></div></div>
                <div class="field-group"><label class="field-label">Case Number <span>*</span></label><div class="field-wrap"><span class="field-icon">#</span><input type="text" id="dv_caseno" class="form-input" placeholder="CASE-XXXX/XXXX" required /></div></div>
              </div>
              <div class="form-grid-3">
                <div class="field-group"><label class="field-label">Decree Date <span>*</span></label><input type="date" id="dv_date" class="form-input no-icon" required /></div>
                <div class="field-group"><label class="field-label">Original Marriage Date</label><input type="date" id="dv_mdate" class="form-input no-icon" /></div>
                <div class="field-group"><label class="field-label">Divorce Type</label><select id="dv_type" class="form-input no-icon"><option>Mutual Consent</option><option>Contested</option><option>Judicial Separation</option></select></div>
              </div>
              <div class="field-group"><label class="field-label">Grounds for Divorce</label><textarea id="dv_grounds" class="form-input no-icon" placeholder="Briefly state grounds as per court decree…"></textarea></div>
            </div>
            <div class="form-nav"><button class="btn btn-ghost" onclick="divorceStep(0)">← Back</button><button class="btn btn-primary" onclick="divorceStep(2)">Next: Review →</button></div>
          </div>

          <div class="step-panel" id="dvPanel2">
            <div class="form-card">
              <div class="form-section-title">Review & Submit</div>
              <div id="divorceReview" style="font-size:13px;color:var(--text-secondary);line-height:2;"></div>
              <div style="margin-top:20px;padding:16px;background:var(--primary-dim);border-radius:var(--radius-sm);border:1px solid rgba(37,99,235,0.2)">
                <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;font-size:13px;color:var(--text-primary);">
                  <input type="checkbox" id="dv_confirm" style="margin-top:2px;" /> I confirm the above information is accurate and complete.
                </label>
              </div>
            </div>
            <div class="form-nav"><button class="btn btn-ghost" onclick="divorceStep(1)">← Back</button><button class="btn btn-primary btn-lg" onclick="submitForm('divorce')">📋 Record Divorce Event</button></div>
          </div>
        </div>
      </div>

      <!-- HELP VIEW -->
      <div class="view" id="view-help">
        <div class="page-header">
          <div class="page-title">❓ Help & Support</div>
          <div class="page-subtitle">Documentation, FAQs and contact information</div>
        </div>
        <div class="records-grid">
          <div class="form-card" style="margin:0">
            <div class="form-section-title">System Information</div>
            <p style="font-size:13px;color:var(--text-secondary);line-height:1.8">This is the Federal Vital Events Registry System (VERS), a digital platform for registering and managing vital events including births, deaths, marriages, and divorces in accordance with Ethiopian Civil Registration Proclamation No. 1049/2018.</p>
          </div>
          <div class="form-card" style="margin:0">
            <div class="form-section-title">Fayda ID Format</div>
            <p style="font-size:13px;color:var(--text-secondary);line-height:1.8">All Fayda National ID numbers follow the format: <code style="color:var(--primary-light);font-family:var(--font-mono)">ETH-XXXX-XXXX-XXXX</code> where X is a digit. The system validates this format in real-time as you type.</p>
          </div>
          <div class="form-card" style="margin:0">
            <div class="form-section-title">Contact Information</div>
            <p style="font-size:13px;color:var(--text-secondary);line-height:1.8">📞 Toll-free helpline: 8482<br>✉ Email: registration@cra.gov.et<br>🌐 Website: www.cra.gov.et<br>📍 Kirkos Sub-City, Addis Ababa</p>
          </div>
        </div>
      </div>

    </div><!-- end page-wrap -->
  </div><!-- end main-content -->
</div><!-- end #app -->
<script src="script.js"></script>
</body>
</html>