<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Student Enrollment Form</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/tabler-icons.min.css" />
     <link rel="stylesheet" type="text/css" href="enroll.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="icon" href="image only/623413962_122274726614219360_4105992920009194675_n.jpg" type="image/x-icon">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
</head>
<body>

  <div class="enroll-wrap">

    <!-- Header -->
    <div class="enroll-header">
      <div class="header-icon">
        <div class="card-icon">💻</div>
        <i class="ti ti-school"></i>
      </div>
      <div class="header-text">
        <div class="title">Student Enrollment</div>
        <div class="subtitle">Complete all steps to enroll in the program</div>
      </div>
    </div>

    <!-- Body -->
    <div class="enroll-body">

      <!-- Step Bar -->
      <div class="step-bar" id="stepBar">
        <div class="step active" id="s1"><i class="ti ti-user"></i>Personal</div>
        <div class="step" id="s2"><i class="ti ti-book"></i>Academic</div>
        <div class="step" id="s3"><i class="ti ti-check"></i>Confirm</div>
      </div>

      <!-- Page 1: Personal Info -->
      <div class="page active" id="page1">
        <div class="section-label">Personal information</div>
        <div class="field-grid">
          <div class="field">
            <label>First name<span class="req">*</span></label>
            <input type="text" id="fname" placeholder="Juan" />
          </div>
          <div class="field">
            <label>Last name<span class="req">*</span></label>
            <input type="text" id="lname" placeholder="dela Cruz" />
          </div>
          <div class="field">
            <label>Date of birth<span class="req">*</span></label>
            <input type="date" id="dob" />
          </div>
          <div class="field">
            <label>Gender</label>
            <select id="gender">
              <option value="">Select</option>
              <option>Male</option>
              <option>Female</option>
              <option>Prefer not to say</option>
            </select>
          </div>
          <div class="field">
            <label>Email address<span class="req">*</span></label>
            <input type="email" id="email" placeholder="juan@email.com" />
          </div>
          <div class="field">
            <label>Phone number</label>
            <input type="tel" id="phone" placeholder="+63 912 345 6789" />
          </div>
        </div>
        <div class="field-grid full">
          <div class="field">
            <label>Home address</label>
            <textarea id="address" placeholder="Street, City, Province"></textarea>
          </div>
        </div>
        <div class="btn-row">
          <button class="btn-primary" onclick="goTo(2)">Next <i class="ti ti-arrow-right"></i></button>
        </div>
      </div>

      <!-- Page 2: Academic Details -->
      <div class="page" id="page2">
        <div class="section-label">Academic details</div>
        <div class="field-grid">
          <div class="field">
            <label>Program / course<span class="req">*</span></label>
            <select id="program">
              <option value="">Select program</option>
              <option>BS Computer Science</option>
              <option>BS Information Technology</option>
              <option>BS Education</option>
              <option>BS Business Administration</option>
              <option>AB Communication</option>
            </select>
          </div>
          <div class="field">
            <label>Year level<span class="req">*</span></label>
            <select id="year">
              <option value="">Select</option>
              <option>1st Year</option>
              <option>2nd Year</option>
              <option>3rd Year</option>
              <option>4th Year</option>
            </select>
          </div>
          <div class="field">
            <label>Enrollment type</label>
            <select id="etype">
              <option>New student</option>
              <option>Transferee</option>
              <option>Returnee</option>
            </select>
          </div>
          <div class="field">
            <label>School year</label>
            <input type="text" id="sy" value="2026 – 2027" />
          </div>
          <div class="field">
            <label>Previous school</label>
            <input type="text" id="prevschool" placeholder="Name of previous school" />
          </div>
          <div class="field">
            <label>GWA / GPA (optional)</label>
            <input type="number" id="gpa" min="1" max="5" step="0.01" placeholder="e.g. 1.75" />
          </div>
        </div>
        <div class="field-grid full">
          <div class="field">
            <label>Remarks / special requests</label>
            <textarea id="remarks" placeholder="Scholarship application, disability accommodations, etc."></textarea>
          </div>
        </div>
        <div class="btn-row">
          <button class="btn-secondary" onclick="goTo(1)"><i class="ti ti-arrow-left"></i> Back</button>
          <button class="btn-primary" onclick="goTo(3)">Next <i class="ti ti-arrow-right"></i></button>
        </div>
      </div>

      <!-- Page 3: Review & Confirm -->
      <div class="page" id="page3">
        <div class="section-label">Review & confirm</div>
        <div class="summary-box" id="summaryBox"></div>
        <div class="checkbox-row">
          <input type="checkbox" id="agree" />
          <span>I confirm that all information provided is accurate and complete. I agree to the school's enrollment terms and policies.</span>
        </div>
        <div class="btn-row">
          <button class="btn-secondary" onclick="goTo(2)"><i class="ti ti-arrow-left"></i> Back</button>
          <button class="btn-primary" onclick="submitForm()"><i class="ti ti-send"></i> Submit enrollment</button>
        </div>
      </div>

      <!-- Success State -->
      <div class="success-box" id="successBox">
        <div class="success-circle"><i class="ti ti-check"></i></div>
        <div class="success-title">Enrollment submitted!</div>
        <div class="success-msg">Your enrollment form has been received. Please check your email for confirmation and next steps.</div>
        <button class="btn-primary" style="margin-top:8px" onclick="resetForm()"><i class="ti ti-refresh"></i> Enroll another</button>
      </div>

    </div><!-- /enroll-body -->
  </div><!-- /enroll-wrap -->

  <script>
    let cur = 1;

    function goTo(n) {
      document.getElementById('page' + cur).classList.remove('active');
      [1, 2, 3].forEach(i => {
        const s = document.getElementById('s' + i);
        s.className = 'step' + (i === n ? ' active' : i < n ? ' done' : '');
      });
      if (n === 3) buildSummary();
      document.getElementById('page' + n).classList.add('active');
      cur = n;
    }

    function val(id) {
      return (document.getElementById(id) || {}).value || '—';
    }

    function buildSummary() {
      document.getElementById('summaryBox').innerHTML = `
        <b>Personal</b><br>
        Name: ${val('fname')} ${val('lname')}<br>
        Date of birth: ${val('dob')}<br>
        Gender: ${val('gender')}<br>
        Email: ${val('email')}<br>
        Phone: ${val('phone')}<br>
        <br>
        <b>Academic</b><br>
        Program: ${val('program')}<br>
        Year level: ${val('year')}<br>
        Enrollment type: ${val('etype')}<br>
        School year: ${val('sy')}<br>
        Previous school: ${val('prevschool')}
      `;
    }

    function submitForm() {
      if (!document.getElementById('agree').checked) {
        alert('Please agree to the terms before submitting.');
        return;
      }
      document.getElementById('page3').classList.remove('active');
      document.getElementById('stepBar').style.display = 'none';
      document.getElementById('successBox').classList.add('visible');
    }

    function resetForm() {
      ['fname','lname','dob','email','phone','address','sy','prevschool','gpa','remarks'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.value = '';
      });
      ['gender','program','year','etype'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.selectedIndex = 0;
      });
      document.getElementById('agree').checked = false;
      document.getElementById('successBox').classList.remove('visible');
      document.getElementById('stepBar').style.display = 'flex';
      cur = 1;
      [1, 2, 3].forEach(i => {
        const p = document.getElementById('page' + i);
        p.classList.toggle('active', i === 1);
        document.getElementById('s' + i).className = 'step' + (i === 1 ? ' active' : '');
      });
    }
  </script>

</body>
</html>