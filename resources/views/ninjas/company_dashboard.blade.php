<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Project Connect — Dashboard</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="pg-dashboard">

<header class="topbar">
  <div class="logo-icon">
    <svg width="20" height="20" viewBox="0 0 40 40" fill="none">
      <polygon points="20,4 36,13 36,29 20,38 4,29 4,13" fill="rgba(255,255,255,0.12)" stroke="rgba(255,255,255,0.55)" stroke-width="1.5"/>
      <circle cx="20" cy="13" r="3.4" fill="#fff"/>
      <circle cx="10" cy="29" r="3.4" fill="#fff"/>
      <circle cx="30" cy="29" r="3.4" fill="#fff"/>
      <line x1="20" y1="13" x2="10" y2="29" stroke="#fff" stroke-width="1.5"/>
      <line x1="20" y1="13" x2="30" y2="29" stroke="#fff" stroke-width="1.5"/>
      <line x1="10" y1="29" x2="30" y2="29" stroke="#fff" stroke-width="1.5"/>
    </svg>
  </div>
  <span class="logo-text">Project Connect</span>

  <nav class="tabs">
    <a class="tab active" href="/dashboard">Dashboard</a>
    <a class="tab" href="/profile">Company Profile</a>
  </nav>

  <div class="topbar-user">
    <div class="topbar-avatar">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2">
        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
        <circle cx="12" cy="7" r="4"/>
      </svg>
    </div>
    <span>{{ $company->company_name }}</span>
    <form method="POST" action="/logout" style="margin:0;">
      @csrf
      <button type="submit" style="background:none;border:none;color:rgba(255,255,255,0.45);font-size:13px;font-family:inherit;cursor:pointer;padding:4px 8px;border-radius:5px;transition:color 0.15s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.45)'">Sign out</button>
    </form>
  </div>
</header>

<div class="container">

  <div class="card" id="dashboardCard">

    <!-- LEFT: Company Profile -->
    <div class="left">

      <div class="profile-top">
        <div class="logo" onclick="logoInput.click()">
          <span id="logoPlaceholder">&#127970;</span>
          <img id="logoPreview" style="display:none;"/>
        </div>
        <input type="file" id="logoInput" hidden>
        <div>
          <div class="company-name">
            {{ $company->company_name }}
            <span class="{{ $statusClass }}">{{ $statusLabel }}</span>
          </div>
          <div style="color:var(--text-secondary);font-size:13px;margin-top:4px;">{{ Str::limit($company->description ?? '', 80) }}</div>
        </div>
      </div>

      <div class="company-info">
        {{ $company->description ?? '' }}
      </div>

      <div class="details-grid">
        <div>
          <div class="label">Contact Person</div>
          <div class="field">{{ $company->contact_name }}</div>
        </div>
        <div>
          <div class="label">Email</div>
          <div class="field">{{ $company->email ?? '' }}</div>
        </div>
        <div>
          <div class="label">Phone</div>
          <div class="field">{{ $company->phone ?? '' }}</div>
        </div>
        <div>
          <div class="label">Address</div>
          <div class="field">{{ $company->city ?? '' }}</div>
        </div>

        <div class="gallery-section">
          <div class="label">Images</div>
          <div class="gallery-grid" id="leftGallery"></div>
          <button class="btn btn-sm" style="margin-top:10px;" onclick="leftImageInput.click()">+ Add Images</button>
          <input type="file" id="leftImageInput" multiple hidden>
        </div>
      </div>

    </div>

    <!-- RIGHT: Assignments + Applicants -->
    <div class="right">

      <div class="right-top">
        <div class="assign-header">
          <h3 style="margin:0;">Assignments</h3>
          <button class="btn btn-sm" onclick="openAddModal()">+ Add</button>
        </div>

        <table>
          <thead>
            <tr>
              <th>Assignment</th>
              <th style="width:30px;text-align:center;">#</th>
              <th>Status</th>
              <th></th>
            </tr>
          </thead>
          <tbody id="assignmentTable"></tbody>
        </table>
      </div>

      <div class="applicants-panel" id="applicantsPanel">
        <div class="empty-state">
          <span class="empty-icon">&#128101;</span>
          Select an assignment to view applicants.
        </div>
      </div>

    </div>
  </div>

</div>

<!-- EDIT MODAL -->
<div class="modal" id="editModal">
  <div class="modal-content">
    <div class="modal-header">Edit Assignment</div>
    <div class="modal-body">
      <label style="font-size:12px;color:var(--text-muted);text-transform:uppercase;">Assignment Name</label>
      <input id="editTitle" placeholder="e.g. Frontend Intern"/>
      <label style="font-size:12px;color:var(--text-muted);text-transform:uppercase;display:block;margin-top:12px;">Assignment Info</label>
      <textarea id="editDesc" placeholder="Describe the assignment..."></textarea>
      <label style="font-size:12px;color:var(--text-muted);text-transform:uppercase;display:block;margin-top:12px;">Status</label>
      <select id="editStatus">
        <option>Draft</option>
        <option>Published</option>
      </select>
    </div>
    <div class="modal-footer">
      <button class="btn danger" onclick="deleteAssignment()">Delete</button>
      <button class="btn secondary" onclick="closeEditModal()">Cancel</button>
      <button class="btn" onclick="saveEdit()">Save</button>
    </div>
  </div>
</div>

<!-- ADD MODAL -->
<div class="modal" id="addModal">
  <div class="modal-content">
    <div class="modal-header">Add Assignment</div>
    <div class="modal-body">
      <input id="newTitle" placeholder="Title"/>
      <input id="newDesc" placeholder="Description" style="margin-top:8px;"/>
      <select id="newStatus" style="margin-top:8px;">
        <option>Draft</option>
        <option>Published</option>
      </select>
    </div>
    <div class="modal-footer">
      <button class="btn secondary" onclick="closeAddModal()">Cancel</button>
      <button class="btn" onclick="createAssignment()">Create</button>
    </div>
  </div>
</div>

<!-- IMAGE VIEWER -->
<div class="img-viewer" id="viewer" onclick="closeViewer()">
  <span class="close">&times;</span>
  <img id="viewerImg">
</div>

<script>
  var INIT_ASSIGNMENTS = {!! $assignmentsJson !!};
</script>
<script src="{{ asset('js/scripts.js') }}"></script>

</body>
</html>
