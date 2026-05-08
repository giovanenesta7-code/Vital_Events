

// ═══════════════════════════════════════════════════════
//  DATA STORE (replace push() calls with fetch() for DB)
// ═══════════════════════════════════════════════════════
const store = {
    user: null,
    records: []   // ← swap this array with a backend call
};

// ═══════════════════════════════════════════════════════
//  AUTH
// ═══════════════════════════════════════════════════════
function switchAuthTab(tab, el) {
    document.querySelectorAll('.auth-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.auth-form').forEach(f => f.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('form-' + tab).classList.add('active');
}

function validateFaydaInput(input, badgeId) {
    const raw = input.value.replace(/[^0-9]/g, '');
    let formatted = '';
    for (let i = 0; i < raw.length && i < 12; i++) {
        if (i === 0) formatted = 'ETH-';
        formatted += raw[i];
        if ((i === 3 || i === 7) && i < raw.length - 1) formatted += '-';
    }
    if (raw.length === 0) formatted = '';
    input.value = formatted;
    const badge = document.getElementById(badgeId);
    const valid = /^ETH-\d{4}-\d{4}-\d{4}$/.test(formatted);
    badge.textContent = valid ? '✓ VALID' : (formatted.length > 3 ? 'INVALID' : 'FAYDA ID');
    badge.className = 'fayda-badge ' + (valid ? 'valid' : (formatted.length > 3 ? 'invalid' : ''));
}

async function doLogin() {
    const fayda = document.getElementById('loginFayda').value;
    const pass = document.getElementById('loginPass').value;

    if (!fayda || !pass) { toast('Please fill in all fields.', 'error'); return; }

    try {
        const response = await fetch('login.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ fayda_id: fayda, password: pass })
        });

        const result = await response.json();

        if (result.success) {
            store.user = result.user;
            enterApp();
        } else {
            toast(result.message || 'Login failed.', 'error');
        }
    } catch (error) {
        toast('Server error. Make sure XAMPP is running.', 'error');
        console.error('Login Error:', error);
    }
}

async function doSignup() {
    const first = document.getElementById('signupFirst').value.trim();
    const last = document.getElementById('signupLast').value.trim();
    const fayda = document.getElementById('signupFayda').value;
    const pass = document.getElementById('signupPass').value;
    const role = document.getElementById('signupRole').value;

    if (!first || !last || !fayda || !pass) { toast('Please fill all required fields.', 'error'); return; }
    if (!/^ETH-\d{4}-\d{4}-\d{4}$/.test(fayda)) { toast('Invalid Fayda ID format.', 'error'); return; }
    if (pass.length < 8) { toast('Password must be at least 8 characters.', 'error'); return; }

    try {
        const response = await fetch('signup.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                first_name: first,
                last_name: last,
                fayda_id: fayda,
                password: pass,
                role: role
            })
        });

        const result = await response.json();

        if (result.success) {
            toast('Registration successful! Please login.', 'success');
            // Clear fields
            document.getElementById('signupFirst').value = '';
            document.getElementById('signupLast').value = '';
            document.getElementById('signupFayda').value = '';
            document.getElementById('signupPass').value = '';

            // Switch to login tab
            const loginTab = document.querySelector('.auth-tab[onclick*="login"]');
            if (loginTab) switchAuthTab('login', loginTab);
        } else {
            toast(result.message || 'Registration failed.', 'error');
        }
    } catch (error) {
        toast('Server error. Make sure XAMPP is running.', 'error');
        console.error('Signup Error:', error);
    }
}

function enterApp() {
    document.getElementById('auth-wrapper').classList.remove('active');
    document.getElementById('app').style.display = 'flex';
    document.getElementById('sidebarName').textContent = store.user.name;
    document.getElementById('sidebarRole').textContent = store.user.role || 'Citizen';
    document.getElementById('sidebarAvatar').textContent = store.user.initials || '?';
    document.getElementById('topBarDate').textContent = new Date().toLocaleDateString('en-ET', { dateStyle: 'long' });
    toast('Welcome back, ' + store.user.name.split(' ')[0] + '!', 'success');
    fetchRecords();
}

async function fetchRecords() {
    try {
        const response = await fetch('get_records.php');
        const result = await response.json();
        if (result.success) {
            store.records = result.records;
            renderVault();
        }
    } catch (error) {
        console.error('Fetch Records Error:', error);
    }
}

async function doLogout() {
    try {
        await fetch('logout.php');
        store.user = null;
        document.getElementById('app').style.display = 'none';
        document.getElementById('auth-wrapper').classList.add('active');
        toast('Signed out successfully.', 'info');
    } catch (error) {
        console.error('Logout Error:', error);
    }
}

// ═══════════════════════════════════════════════════════
//  NAVIGATION
// ═══════════════════════════════════════════════════════
const titles = { dashboard: 'Personal Vault — Dashboard', birth: 'Birth Registration', death: 'Death Registration', marriage: 'Marriage Registration', divorce: 'Divorce Registration', help: 'Help & Support' };

function navigate(viewId, el) {
    document.querySelectorAll('.view').forEach(v => v.classList.remove('active'));
    document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
    document.getElementById('view-' + viewId).classList.add('active');
    if (el) el.classList.add('active');
    document.getElementById('topBarTitle').textContent = titles[viewId] || viewId;
    if (viewId === 'dashboard') renderVault();
}

// ═══════════════════════════════════════════════════════
//  STEP NAVIGATION HELPERS
// ═══════════════════════════════════════════════════════
function goStep(prefix, count, idx, reviewFn) {
    for (let i = 0; i < count; i++) {
        const panel = document.getElementById(prefix + 'Panel' + i);
        const step = document.getElementById(prefix.replace('P', 'S').replace('anel', 'tep').replace('dv', 'dv') + 'Step' + i);
        if (!panel) continue;
        panel.classList.toggle('active', i === idx);
        if (step) {
            step.classList.remove('active', 'done');
            if (i < idx) step.classList.add('done');
            else if (i === idx) step.classList.add('active');
        }
    }
    const prog = document.getElementById(prefix.replace('Panel', '').replace('b', 'birth').replace('d', 'death').replace('m', 'marriage').replace('dv', 'divorce') + 'Progress');
    const pct = idx === 0 ? 0 : Math.round((idx / (count - 1)) * 100);
    // Use direct IDs for progress bars
    const bars = { bPanel: 'birthProgress', dPanel: 'deathProgress', mPanel: 'marriageProgress', dvPanel: 'divorceProgress' };
    const bar = document.getElementById(bars[prefix]);
    if (bar) bar.style.width = pct + '%';
    if (reviewFn && idx === count - 1) reviewFn();
}

function birthStep(i) {
    if (i === 3) buildReview('birthReview', ['Child Name', 'b_fname_en'], ['Sex', 'b_sex'], ['Date of Birth', 'b_dob'], ['Region', 'b_region'], ['Mother', 'b_mname'], ["Mother's Fayda", 'b_mfayda'], ['Father', 'b_fname2'], ['Hospital', 'b_hospital']);
    for (let j = 0; j < 4; j++) {
        document.getElementById('bPanel' + j).classList.toggle('active', j === i);
        const s = document.getElementById('bStep' + j);
        s.classList.remove('active', 'done');
        if (j < i) s.classList.add('done'); else if (j === i) s.classList.add('active');
    }
    document.getElementById('birthProgress').style.width = [0, 33, 66, 100][i] + '%';
}

function deathStep(i) {
    if (i === 2) buildReview('deathReview', ['Deceased Name', 'd_name'], ['Fayda', 'd_fayda'], ['Sex', 'd_sex'], ['Date of Death', 'd_dod'], ['Place', 'd_place'], ['Cause', 'd_cause'], ['Informant', 'd_iname']);
    for (let j = 0; j < 3; j++) {
        document.getElementById('dPanel' + j).classList.toggle('active', j === i);
        const s = document.getElementById('dStep' + j);
        s.classList.remove('active', 'done');
        if (j < i) s.classList.add('done'); else if (j === i) s.classList.add('active');
    }
    document.getElementById('deathProgress').style.width = [0, 50, 100][i] + '%';
}

function marriageStep(i) {
    if (i === 3) buildReview('marriageReview', ['Spouse 1', 'm_s1name'], ['Fayda 1', 'm_s1fayda'], ['Spouse 2', 'm_s2name'], ['Fayda 2', 'm_s2fayda'], ['Marriage Date', 'm_date'], ['Type', 'm_type'], ['Venue', 'm_venue']);
    for (let j = 0; j < 4; j++) {
        document.getElementById('mPanel' + j).classList.toggle('active', j === i);
        const s = document.getElementById('mStep' + j);
        s.classList.remove('active', 'done');
        if (j < i) s.classList.add('done'); else if (j === i) s.classList.add('active');
    }
    document.getElementById('marriageProgress').style.width = [0, 33, 66, 100][i] + '%';
}

function divorceStep(i) {
    if (i === 2) buildReview('divorceReview', ['Petitioner', 'dv_p1name'], ['Fayda 1', 'dv_p1fayda'], ['Respondent', 'dv_p2name'], ['Court', 'dv_court'], ['Case No.', 'dv_caseno'], ['Decree Date', 'dv_date'], ['Type', 'dv_type']);
    for (let j = 0; j < 3; j++) {
        document.getElementById('dvPanel' + j).classList.toggle('active', j === i);
        const s = document.getElementById('dvStep' + j);
        s.classList.remove('active', 'done');
        if (j < i) s.classList.add('done'); else if (j === i) s.classList.add('active');
    }
    document.getElementById('divorceProgress').style.width = [0, 50, 100][i] + '%';
}

function buildReview(containerId, ...pairs) {
    const el = document.getElementById(containerId);
    let html = '<table style="width:100%;border-collapse:collapse">';
    pairs.forEach(([label, fieldId]) => {
        const input = document.getElementById(fieldId);
        const val = input ? (input.value || '<em style="color:var(--text-muted)">—</em>') : '—';
        html += `<tr><td style="padding:4px 0;color:var(--text-muted);width:40%;font-size:12px;text-transform:uppercase;letter-spacing:0.5px">${label}</td><td style="padding:4px 0;color:var(--text-bright);font-weight:500">${val}</td></tr>`;
    });
    html += '</table>';
    el.innerHTML = html;
}

// ═══════════════════════════════════════════════════════
//  FORM SUBMISSION
// ═══════════════════════════════════════════════════════
async function submitForm(type) {
    const confirmMap = { birth: 'b_confirm', death: 'd_confirm', marriage: 'm_confirm', divorce: 'dv_confirm' };
    if (!document.getElementById(confirmMap[type]).checked) {
        toast('Please confirm the declaration checkbox.', 'error'); return;
    }

    const formData = collectData(type);
    if (!formData) return;

    const record = { ...formData, type, id: generateId(), timestamp: new Date().toISOString() };

    // Show recording animation
    document.getElementById('recordingOverlay').classList.add('active');

    try {
        const response = await fetch('register_event.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(record)
        });

        const result = await response.json();

        document.getElementById('recordingOverlay').classList.remove('active');

        if (result.success) {
            toast('Event recorded successfully! Certificate generated.', 'success');
            showCertificate(record);
            fetchRecords();
        } else {
            toast(result.message || 'Failed to record event.', 'error');
        }
    } catch (error) {
        document.getElementById('recordingOverlay').classList.remove('active');
        toast('Server error while recording.', 'error');
        console.error('Submission Error:', error);
    }
}

function collectData(type) {
    const g = (id) => { const el = document.getElementById(id); return el ? el.value.trim() : ''; };
    switch (type) {
        case 'birth':
            if (!g('b_fname_en') || !g('b_dob') || !g('b_sex')) { toast('Please complete all required fields in Step 1.', 'error'); birthStep(0); return null; }
            if (!g('b_mname') || !g('b_mfayda')) { toast("Please complete the mother's information in Step 2.", 'error'); birthStep(1); return null; }
            return { childName: g('b_fname_en'), childNameAm: g('b_fname'), sex: g('b_sex'), dob: g('b_dob'), tob: g('b_tob'), region: g('b_region'), birthType: g('b_type'), motherName: g('b_mname'), motherFayda: g('b_mfayda'), fatherName: g('b_fname2'), fatherFayda: g('b_ffayda'), hospital: g('b_hospital'), facType: g('b_factype'), notes: g('b_notes'), primaryName: g('b_fname_en'), primaryFayda: g('b_mfayda') };
        case 'death':
            if (!g('d_name') || !g('d_dod') || !g('d_place')) { toast('Please complete all required fields.', 'error'); deathStep(0); return null; }
            return { deceasedName: g('d_name'), fayda: g('d_fayda'), sex: g('d_sex'), dob: g('d_dob'), dod: g('d_dod'), place: g('d_place'), region: g('d_region'), cause: g('d_cause'), marital: g('d_marital'), informantName: g('d_iname'), informantFayda: g('d_ifayda'), primaryName: g('d_name'), primaryFayda: g('d_fayda') };
        case 'marriage':
            if (!g('m_s1name') || !g('m_s1fayda')) { toast('Please complete Spouse 1 fields.', 'error'); marriageStep(0); return null; }
            if (!g('m_s2name') || !g('m_s2fayda')) { toast('Please complete Spouse 2 fields.', 'error'); marriageStep(1); return null; }
            if (!g('m_date') || !g('m_venue')) { toast('Please complete ceremony details.', 'error'); marriageStep(2); return null; }
            return { spouse1: g('m_s1name'), fayda1: g('m_s1fayda'), dob1: g('m_s1dob'), spouse2: g('m_s2name'), fayda2: g('m_s2fayda'), dob2: g('m_s2dob'), marriageDate: g('m_date'), marriageType: g('m_type'), venue: g('m_venue'), officiant: g('m_offic'), witness1: g('m_w1'), witness2: g('m_w2'), primaryName: g('m_s1name') + ' & ' + g('m_s2name'), primaryFayda: g('m_s1fayda') };
        case 'divorce':
            if (!g('dv_p1name') || !g('dv_p1fayda')) { toast('Please complete Party 1 fields.', 'error'); divorceStep(0); return null; }
            if (!g('dv_court') || !g('dv_caseno') || !g('dv_date')) { toast('Please complete decree details.', 'error'); divorceStep(1); return null; }
            return { party1: g('dv_p1name'), fayda1: g('dv_p1fayda'), party2: g('dv_p2name'), fayda2: g('dv_p2fayda'), court: g('dv_court'), caseNo: g('dv_caseno'), decreeDate: g('dv_date'), marriageDate: g('dv_mdate'), divorceType: g('dv_type'), grounds: g('dv_grounds'), primaryName: g('dv_p1name') + ' & ' + g('dv_p2name'), primaryFayda: g('dv_p1fayda') };
    }
}

function generateId() {
    return 'REG-' + Math.random().toString(36).substr(2, 4).toUpperCase() + '-' + Date.now().toString(36).toUpperCase().substr(-4) + '-' + Math.random().toString(36).substr(2, 4).toUpperCase();
}

// ═══════════════════════════════════════════════════════
//  CERTIFICATE GENERATOR
// ═══════════════════════════════════════════════════════
const certConfig = {
    birth: { title: 'Certificate of Birth', sub: 'Official Birth Registration Record', emoji: '👶' },
    death: { title: 'Certificate of Death', sub: 'Official Death Registration Record', emoji: '🕊' },
    marriage: { title: 'Certificate of Marriage', sub: 'Official Marriage Registration Record', emoji: '💍' },
    divorce: { title: 'Certificate of Divorce', sub: 'Official Divorce Registration Record', emoji: '⚖️' }
};

const certFields = {
    birth: (r) => [
        ['Full Name of Child', r.childName], ['Amharic Name', r.childNameAm || '—'], ['Sex', r.sex],
        ['Date of Birth', fmt(r.dob)], ['Time of Birth', r.tob || '—'], ['Region', r.region || '—'],
        ['Mother\'s Name', r.motherName], ['Mother\'s Fayda ID', r.motherFayda],
        ['Father\'s Name', r.fatherName || '—'], ['Birth Facility', r.hospital || '—']
    ],
    death: (r) => [
        ['Deceased Name', r.deceasedName], ['Fayda ID', r.fayda || '—'], ['Sex', r.sex],
        ['Date of Birth', fmt(r.dob)], ['Date of Death', fmt(r.dod)],
        ['Place of Death', r.place], ['Cause of Death', r.cause || '—'],
        ['Informant', r.informantName]
    ],
    marriage: (r) => [
        ['First Spouse', r.spouse1], ['Fayda ID (Spouse 1)', r.fayda1],
        ['Second Spouse', r.spouse2], ['Fayda ID (Spouse 2)', r.fayda2],
        ['Date of Marriage', fmt(r.marriageDate)], ['Type of Marriage', r.marriageType],
        ['Venue', r.venue], ['Officiant', r.officiant || '—']
    ],
    divorce: (r) => [
        ['First Party', r.party1], ['Fayda ID', r.fayda1],
        ['Second Party', r.party2], ['Court', r.court],
        ['Case Number', r.caseNo], ['Decree Date', fmt(r.decreeDate)],
        ['Type', r.divorceType]
    ]
};

function fmt(d) { if (!d) return '—'; try { return new Date(d).toLocaleDateString('en-ET', { dateStyle: 'long' }); } catch { return d; } }

function showCertificate(record) {
    const cfg = certConfig[record.type];
    document.getElementById('certDocType').textContent = cfg.title;
    document.getElementById('certDocSub').textContent = cfg.sub;
    document.getElementById('certRegNum').textContent = record.id;
    document.getElementById('certIssuedBy').textContent = store.user.name;
    document.getElementById('certIssueDate').textContent = fmt(record.timestamp.split('T')[0]);
    const fields = certFields[record.type](record);
    document.getElementById('certFields').innerHTML = fields.map(([l, v]) =>
        `<div class="cert-field"><div class="cert-field-label">${l}</div><div class="cert-field-value">${v || '—'}</div></div>`
    ).join('');
    document.getElementById('certOverlay').classList.add('active');
}

function closeCert() {
    document.getElementById('certOverlay').classList.remove('active');
}

function printCert() {
    window.print();
}

// ═══════════════════════════════════════════════════════
//  VAULT / DASHBOARD
// ═══════════════════════════════════════════════════════
function renderVault() {
    const grid = document.getElementById('vaultGrid');
    const counts = { birth: 0, death: 0, marriage: 0, divorce: 0 };
    store.records.forEach(r => counts[r.type]++);
    document.getElementById('statBirth').textContent = counts.birth;
    document.getElementById('statDeath').textContent = counts.death;
    document.getElementById('statMarriage').textContent = counts.marriage;
    document.getElementById('statDivorce').textContent = counts.divorce;
    document.getElementById('recordCount').textContent = '(' + store.records.length + ')';

    if (store.records.length === 0) {
        grid.innerHTML = `<div class="empty-state"><div class="empty-state-icon">🗂</div><div class="empty-state-text">No records yet</div><div class="empty-state-sub">Register a vital event to see your certificates here.</div></div>`;
        return;
    }

    const icons = { birth: '👶', death: '🕊', marriage: '💍', divorce: '📋' };
    const labels = { birth: 'Birth', death: 'Death', marriage: 'Marriage', divorce: 'Divorce' };
    grid.innerHTML = [...store.records].reverse().map(r => `
    <div class="record-card">
      <div class="record-type-strip type-${r.type}"></div>
      <div style="padding-left:10px">
        <div class="record-header">
          <span class="record-type-badge badge-${r.type}">${icons[r.type]} ${labels[r.type]}</span>
          <span class="record-status status-recorded">✓ Recorded</span>
        </div>
        <div class="record-name">${r.primaryName}</div>
        <div class="record-id">${r.id}</div>
        <div class="record-meta">
          <span class="record-meta-item">📅 ${fmt(r.timestamp.split('T')[0])}</span>
          ${r.primaryFayda ? `<span class="record-meta-item">🪪 ${r.primaryFayda}</span>` : ''}
        </div>
        <div class="record-actions">
          <button class="btn btn-primary btn-sm" onclick="viewCertFromVault('${r.id}')">📄 View Certificate</button>
          <button class="btn btn-ghost btn-sm" onclick="printFromVault('${r.id}')">🖨 Print</button>
        </div>
      </div>
    </div>
  `).join('');
}

function viewCertFromVault(id) {
    const record = store.records.find(r => r.id === id);
    if (record) showCertificate(record);
}

function printFromVault(id) {
    viewCertFromVault(id);
    setTimeout(() => window.print(), 400);
}

// ═══════════════════════════════════════════════════════
//  TOAST NOTIFICATIONS
// ═══════════════════════════════════════════════════════
const toastIcons = { success: '✅', error: '❌', info: 'ℹ️' };
function toast(msg, type = 'info') {
    const container = document.getElementById('toast-container');
    const el = document.createElement('div');
    el.className = 'toast ' + type;
    el.innerHTML = `<span class="toast-icon">${toastIcons[type]}</span><span class="toast-msg">${msg}</span>`;
    container.appendChild(el);
    setTimeout(() => { el.classList.add('removing'); setTimeout(() => el.remove(), 300); }, 3500);
}

// ═══════════════════════════════════════════════════════
//  INIT
// ═══════════════════════════════════════════════════════
document.addEventListener('DOMContentLoaded', async () => {
    document.getElementById('topBarDate').textContent = new Date().toLocaleDateString('en-ET', { dateStyle: 'long' });
    
    // Check if user is already logged in
    try {
        const response = await fetch('check_session.php');
        const result = await response.json();
        if (result.success) {
            store.user = result.user;
            enterApp();
        }
    } catch (error) {
        console.error('Session Check Error:', error);
    }
});
