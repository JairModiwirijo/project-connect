/* ================================================
   UNIFIED SCRIPTS  (fixed — June 2026)
   All fetch() calls now point to Laravel routes
   instead of the old api.php that doesn't exist.
   ================================================ */

/* ================================================
   SHARED — Toast helper
   ================================================ */
var toastTimer = null;

function showToast(msg, type) {
  type = type || 'success';
  var toast = document.getElementById('toast');
  if (!toast) return;

  var icon  = document.getElementById('toast-icon');
  var msgEl = document.getElementById('toast-msg');

  if (icon && msgEl) {
    toast.className = 'toast ' + type;
    toast.classList.remove('hidden');
    msgEl.textContent = msg;
    icon.textContent = type === 'success' ? '\u2713' : type === 'error' ? '\u2715' : 'i';
    if (toastTimer) clearTimeout(toastTimer);
    toastTimer = setTimeout(hideToast, 4000);
  } else {
    toast.textContent = msg;
    toast.className = 'toast ' + type + ' show';
    setTimeout(function() { toast.classList.remove('show'); }, 4000);
  }
}

function hideToast() {
  var toast = document.getElementById('toast');
  if (toast) toast.classList.add('hidden');
}

/* ================================================
   CSRF helper — needed for all POST requests in Laravel
   ================================================ */
function getCsrfToken() {
  var meta = document.querySelector('meta[name="csrf-token"]');
  return meta ? meta.getAttribute('content') : '';
}

function postFetch(url, formData) {
  formData.append('_token', getCsrfToken());
  return fetch(url, { method: 'POST', body: formData });
}


/* ================================================
   COMPANY DASHBOARD
   ================================================ */
if (document.body.classList.contains('pg-dashboard')) {
  (function() {

    var assignments = (typeof INIT_ASSIGNMENTS !== 'undefined') ? INIT_ASSIGNMENTS : [];
    var currentEditId    = null;
    var selectedAssignId = null;

    // Safe element getters — avoids "bare variable name" crashes
    function el(id) { return document.getElementById(id); }

    /* -- RENDER ASSIGNMENTS -- */
    window.render = function() {
      var tb = el('assignmentTable');
      if (!tb) return;
      tb.innerHTML = '';

      assignments.forEach(function(a) {
        var tr = document.createElement('tr');
        tr.className = 'assign-row' + (selectedAssignId === a.id ? ' selected' : '');
        tr.onclick = function() { selectAssignment(a.id); };
        tr.innerHTML =
          '<td style="max-width:100px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;" title="' + a.title + '">' + a.title + '</td>' +
          '<td style="text-align:center;">' + a.applicants + '</td>' +
          '<td><span class="status ' + a.status.toLowerCase() + '">' + a.status + '</span></td>' +
          '<td><button class="edit-btn" onclick="event.stopPropagation(); openEdit(' + a.id + ')">Edit</button></td>';
        tb.appendChild(tr);
      });
    };

    /* -- SELECT ASSIGNMENT -> SHOW APPLICANTS -- */
    window.selectAssignment = function(id) {
      selectedAssignId = id;
      render();
      loadApplicants(id);
    };

    /* -- LOAD APPLICANTS VIA AJAX -- */
    function loadApplicants(id) {
      var panel = el('applicantsPanel');
      if (!panel) return;
      var asgn = assignments.find(function(a) { return a.id === id; });
      panel.innerHTML = '<div class="empty-state">Loading...</div>';

      // FIXED: was 'api.php?action=get_applicants' — now a real Laravel route
      fetch('/api/get-applicants?assignment_id=' + id)
        .then(function(r) { return r.json(); })
        .then(function(resp) {
          if (!resp.success) {
            panel.innerHTML = '<div class="empty-state">Error loading applicants.</div>';
            return;
          }
          renderApplicants(asgn, resp.data);
        })
        .catch(function() {
          panel.innerHTML = '<div class="empty-state">Failed to load applicants.</div>';
        });
    }

    function renderApplicants(asgn, list) {
      var panel = el('applicantsPanel');
      if (!panel) return;

      if (!list || list.length === 0) {
        panel.innerHTML =
          '<div class="panel-title">' + asgn.title + ' \u2014 Applicants</div>' +
          '<div class="empty-state">' +
          '<span class="empty-icon">&#128237;</span>' +
          'No applications received yet.' +
          '</div>';
        return;
      }

      var html = '<div class="panel-title">' + asgn.title + ' \u2014 ' + list.length + ' Applicant' + (list.length !== 1 ? 's' : '') + '</div>';

      list.forEach(function(ap) {
        var dateStr = new Date(ap.date).toLocaleDateString('en-NL', { day: 'numeric', month: 'short', year: 'numeric' });
        html +=
          '<div class="app-card">' +
          '<div class="app-card-top">' +
          '<div class="app-card-left">' +
          '<div class="app-top-row">' +
          '<div class="avatar">' + ap.initials + '</div>' +
          '<div style="min-width:0;">' +
          '<div class="app-name">' + ap.name + '</div>' +
          '<div class="app-date">Applied ' + dateStr + '</div>' +
          '</div></div></div>' +
          '<div class="app-card-right">' +
          '<span class="app-status ' + ap.status + '">' + ap.status.charAt(0).toUpperCase() + ap.status.slice(1) + '</span>' +
          '<select class="status-select" onchange="changeStatus(' + ap.id + ', this.value, ' + asgn.id + ')">' +
          '<option value="pending"'  + (ap.status === 'pending'  ? ' selected' : '') + '>Pending</option>' +
          '<option value="accepted"' + (ap.status === 'accepted' ? ' selected' : '') + '>Accept</option>' +
          '<option value="rejected"' + (ap.status === 'rejected' ? ' selected' : '') + '>Reject</option>' +
          '</select></div></div>' +
          '<div class="app-motivation">' + ap.motivation + '</div>' +
          '</div>';
      });

      panel.innerHTML = html;
    }

    /* -- CHANGE APPLICANT STATUS -- */
    window.changeStatus = function(applicantId, newStatus, assignmentId) {
      var formData = new FormData();
      formData.append('id', applicantId);
      formData.append('status', newStatus);

      // FIXED: was 'api.php?action=update_applicant_status'
      postFetch('/api/update-applicant-status', formData)
        .then(function(r) { return r.json(); })
        .then(function(resp) {
          if (resp.success) loadApplicants(assignmentId);
        });
    };

    /* -- EDIT ASSIGNMENT -- */
    window.openEdit = function(id) {
      var a = assignments.find(function(x) { return x.id === id; });
      if (!a) return;
      currentEditId = id;
      el('editTitle').value  = a.title;
      el('editDesc').value   = a.desc || '';
      el('editStatus').value = a.status;
      el('editModal').style.display = 'flex';
    };

    window.closeEditModal = function() {
      el('editModal').style.display = 'none';
    };

    window.saveEdit = function() {
      var formData = new FormData();
      formData.append('id', currentEditId);
      formData.append('title', el('editTitle').value);
      formData.append('desc', el('editDesc').value);
      formData.append('status', el('editStatus').value);

      // FIXED: was 'api.php?action=update_assignment'
      postFetch('/api/update-assignment', formData)
        .then(function(r) { return r.json(); })
        .then(function(resp) {
          if (resp.success) {
            var a = assignments.find(function(x) { return x.id === currentEditId; });
            a.title  = el('editTitle').value;
            a.desc   = el('editDesc').value;
            a.status = el('editStatus').value;
            closeEditModal();
            render();
            if (selectedAssignId === currentEditId) loadApplicants(currentEditId);
            showToast('Assignment updated.');
          } else {
            showToast('Failed to save. Try again.', 'error');
          }
        });
    };

    /* -- DELETE ASSIGNMENT -- */
    window.deleteAssignment = function() {
      var formData = new FormData();
      formData.append('id', currentEditId);

      // FIXED: was 'api.php?action=delete_assignment'
      postFetch('/api/delete-assignment', formData)
        .then(function(r) { return r.json(); })
        .then(function(resp) {
          if (resp.success) {
            assignments = assignments.filter(function(x) { return x.id !== currentEditId; });
            if (selectedAssignId === currentEditId) {
              selectedAssignId = null;
              el('applicantsPanel').innerHTML =
                '<div class="empty-state">' +
                '<span class="empty-icon">&#128101;</span>' +
                'Select an assignment to view applicants.' +
                '</div>';
            }
            closeEditModal();
            render();
            showToast('Assignment deleted.');
          }
        });
    };

    /* -- ADD ASSIGNMENT -- */
    window.openAddModal  = function() { el('addModal').style.display = 'flex'; };
    window.closeAddModal = function() { el('addModal').style.display = 'none'; };

    window.createAssignment = function() {
      var title = el('newTitle').value.trim();
      if (!title) { showToast('Please enter a title.', 'error'); return; }

      var formData = new FormData();
      formData.append('title', title);
      formData.append('desc', el('newDesc').value);
      formData.append('status', el('newStatus').value);

      // FIXED: was 'api.php?action=create_assignment'
      postFetch('/api/create-assignment', formData)
        .then(function(r) { return r.json(); })
        .then(function(resp) {
          if (resp.success) {
            assignments.push({
              id:         resp.id,
              title:      el('newTitle').value.trim(),
              desc:       el('newDesc').value,
              applicants: 0,
              status:     el('newStatus').value
            });
            el('newTitle').value = '';
            el('newDesc').value  = '';
            closeAddModal();
            render();
            showToast('Assignment created!');
          } else {
            showToast('Failed to create. Try again.', 'error');
          }
        });
    };

    /* -- IMAGE VIEWER -- */
    window.openImage = function(src) {
      el('viewerImg').src = src;
      el('viewer').style.display = 'flex';
    };
    window.closeViewer = function() {
      el('viewer').style.display = 'none';
    };

    /* -- PROFILE LOGO (dashboard left panel) -- */
    var logoInput = el('logoInput');
    if (logoInput) {
      logoInput.addEventListener('change', function() {
        var file = this.files[0];
        if (!file) return;

        // Preview locally
        var reader = new FileReader();
        reader.onload = function(e) {
          el('logoPreview').src = e.target.result;
          el('logoPreview').style.display = 'block';
          el('logoPlaceholder').style.display = 'none';
        };
        reader.readAsDataURL(file);

        // Upload to server
        var formData = new FormData();
        formData.append('logo', file);
        postFetch('/api/upload-logo', formData)
          .then(function(r) { return r.json(); })
          .then(function(resp) {
            if (!resp.success) {
              showToast('Logo upload failed.', 'error');
            }
          })
          .catch(function() { showToast('Network error uploading logo.', 'error'); });
      });
    }

    /* -- LEFT GALLERY (add company images) -- */
    var leftImageInput = el('leftImageInput');
    if (leftImageInput) {
      leftImageInput.addEventListener('change', function() {
        var gallery = el('leftGallery');
        var files = [].slice.call(this.files);

        files.forEach(function(file) {
          // Preview locally
          var reader = new FileReader();
          reader.onload = function(e) {
            var img = document.createElement('img');
            img.src = e.target.result;
            img.onclick = function() { openImage(img.src); };
            gallery.appendChild(img);
          };
          reader.readAsDataURL(file);
        });

        // Upload all selected files to server
        if (files.length > 0) {
          var formData = new FormData();
          files.forEach(function(file) { formData.append('images[]', file); });
          postFetch('/api/upload-gallery', formData)
            .then(function(r) { return r.json(); })
            .then(function(resp) {
              if (!resp.success) {
                showToast('Gallery upload failed.', 'error');
              }
            })
            .catch(function() { showToast('Network error uploading images.', 'error'); });
        }
      });
    }

    // Click outside modal to close
    window.addEventListener('click', function(e) {
      if (e.target === el('editModal')) closeEditModal();
      if (e.target === el('addModal'))  closeAddModal();
    });

    render();

  })();
}


/* ================================================
   COMPANY PROFILE
   ================================================ */
if (document.body.classList.contains('pg-profile')) {
  (function() {

    function el(id) { return document.getElementById(id); }

    /* -- STATE -- */
    var savedProfile = {
      name:     (el('f-name')     || {}).value || '',
      desc:     (el('f-desc')     || {}).value || '',
      email:    (el('f-email')    || {}).value || '',
      phone:    (el('f-phone')    || {}).value || '',
      website:  (el('f-website')  || {}).value || '',
      location: (el('f-location') || {}).value || '',
    };

    /* -- TAB NAVIGATION -- */
    document.querySelectorAll('.tab[data-page]').forEach(function(tab) {
      tab.addEventListener('click', function() {
        var page = tab.dataset.page;
        document.querySelectorAll('.tab').forEach(function(t) { t.classList.remove('active'); });
        tab.classList.add('active');
        document.querySelectorAll('.page').forEach(function(p) { p.classList.remove('active'); });
        var target = el('page-' + page);
        if (target) target.classList.add('active');
      });
    });

    /* -- LIVE PREVIEW SYNC -- */
    window.syncPreview = function() {
      var get = function(id) { var e = el(id); return e ? e.value : ''; };
      if (el('preview-name'))     el('preview-name').textContent     = get('f-name')     || 'Company Name';
      if (el('preview-location')) el('preview-location').textContent = get('f-location') || '\u2014';
      if (el('preview-email'))    el('preview-email').textContent    = get('f-email')    || '\u2014';
      if (el('preview-website'))  el('preview-website').textContent  = get('f-website')  || '\u2014';
      if (el('preview-phone'))    el('preview-phone').textContent    = get('f-phone')    || '\u2014';
      if (el('preview-about'))    el('preview-about').textContent    = get('f-desc')     || '';
    };

    window.updateCount = function() {
      var desc = el('f-desc');
      var counter = el('char-count');
      if (!desc || !counter) return;
      var len = desc.value.length;
      counter.textContent = len + ' / 500';
      counter.style.color = len > 450 ? '#e84393' : '#888';
    };

    /* -- LOGO UPLOAD -- */
    window.handleLogo = function(input) {
      var file = input.files[0];
      if (!file) return;
      if (file.size > 2 * 1024 * 1024) {
        showToast('Logo must be under 2MB.', 'error');
        input.value = '';
        return;
      }
      var url = URL.createObjectURL(file);
      el('logo-thumb').innerHTML = '<img src="' + url + '" alt="Logo">';
      el('preview-logo-badge').innerHTML = '<img src="' + url + '" alt="Logo">';
      el('remove-logo-btn').style.display = 'inline-flex';
    };

    var DEFAULT_LOGO_SVG_THUMB  = '<svg width="42" height="42" viewBox="0 0 40 40" fill="none"><polygon points="20,5 35,13 35,29 20,37 5,29 5,13" fill="#ede9fe" stroke="#6c5ce7" stroke-width="1.5"/><circle cx="20" cy="14" r="3.5" fill="#6c5ce7"/><circle cx="11" cy="28" r="3.5" fill="#6c5ce7"/><circle cx="29" cy="28" r="3.5" fill="#6c5ce7"/><line x1="20" y1="14" x2="11" y2="28" stroke="#6c5ce7" stroke-width="1.5"/><line x1="20" y1="14" x2="29" y2="28" stroke="#6c5ce7" stroke-width="1.5"/><line x1="11" y1="28" x2="29" y2="28" stroke="#6c5ce7" stroke-width="1.5"/></svg>';
    var DEFAULT_LOGO_SVG_BADGE  = '<svg width="36" height="36" viewBox="0 0 40 40" fill="none"><polygon points="20,5 35,13 35,29 20,37 5,29 5,13" fill="#ede9fe" stroke="#6c5ce7" stroke-width="1.5"/><circle cx="20" cy="14" r="3.5" fill="#6c5ce7"/><circle cx="11" cy="28" r="3.5" fill="#6c5ce7"/><circle cx="29" cy="28" r="3.5" fill="#6c5ce7"/><line x1="20" y1="14" x2="11" y2="28" stroke="#6c5ce7" stroke-width="1.5"/><line x1="20" y1="14" x2="29" y2="28" stroke="#6c5ce7" stroke-width="1.5"/><line x1="11" y1="28" x2="29" y2="28" stroke="#6c5ce7" stroke-width="1.5"/></svg>';

    window.removeLogo = function() {
      el('logo-thumb').innerHTML = DEFAULT_LOGO_SVG_THUMB;
      el('preview-logo-badge').innerHTML = DEFAULT_LOGO_SVG_BADGE;
      el('logo-input').value = '';
      el('remove-logo-btn').style.display = 'none';
    };

    /* -- VALIDATION -- */
    function showError(id, show) {
      var errEl = el('err-' + id);
      if (errEl) errEl.classList.toggle('hidden', !show);
    }

    function validateForm() {
      var name  = (el('f-name')  || {}).value || '';
      var desc  = (el('f-desc')  || {}).value || '';
      var email = (el('f-email') || {}).value || '';
      var phone = (el('f-phone') || {}).value || '';
      var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      var errors = {
        name:  !name.trim(),
        desc:  !desc.trim(),
        email: !email.trim() || !emailRegex.test(email.trim()),
        phone: !phone.trim(),
      };

      Object.keys(errors).forEach(function(k) { showError(k, errors[k]); });
      return !Object.values(errors).some(Boolean);
    }

    /* -- SAVE PROFILE -- */
    window.saveProfile = function() {
      if (!validateForm()) {
        showToast('Please fix the errors before saving.', 'error');
        return;
      }

      var formData = new FormData();
      formData.append('name',        el('f-name').value.trim());
      formData.append('description', el('f-desc').value.trim());
      formData.append('email',       el('f-email').value.trim());
      formData.append('phone',       el('f-phone').value.trim());
      formData.append('website',     el('f-website').value.trim());
      formData.append('location',    el('f-location').value.trim());

      // Include logo file if selected
      var logoInput = el('logo-input');
      if (logoInput && logoInput.files[0]) {
        formData.append('logo', logoInput.files[0]);
      }

      // FIXED: was 'api.php?action=save_profile'
      postFetch('/api/save-profile', formData)
        .then(function(r) { return r.json(); })
        .then(function(resp) {
          if (resp.success) {
            savedProfile = {
              name:     el('f-name').value.trim(),
              desc:     el('f-desc').value.trim(),
              email:    el('f-email').value.trim(),
              phone:    el('f-phone').value.trim(),
              website:  el('f-website').value.trim(),
              location: el('f-location').value.trim(),
            };
            updateDashboardSummary();
            showToast('Profile updated successfully!');
          } else {
            showToast('Failed to save. Please try again.', 'error');
          }
        })
        .catch(function() {
          showToast('Network error. Please try again.', 'error');
        });
    };

    /* -- RESET FORM -- */
    window.resetForm = function() {
      el('f-name').value     = savedProfile.name;
      el('f-desc').value     = savedProfile.desc;
      el('f-email').value    = savedProfile.email;
      el('f-phone').value    = savedProfile.phone;
      el('f-website').value  = savedProfile.website;
      el('f-location').value = savedProfile.location;
      ['name','desc','email','phone'].forEach(function(k) { showError(k, false); });
      removeLogo();
      syncPreview();
      updateCount();
      showToast('Form reset to last saved values.', 'info');
    };

    /* -- DASHBOARD SUMMARY SYNC (elements that exist on the profile page dashboard tab) -- */
    function updateDashboardSummary() {
      var map = {
        'dash-company-name':      savedProfile.name,
        'dash-summary-name':      savedProfile.name,
        'dash-summary-location':  savedProfile.location || 'Not set',
        'dash-summary-email':     savedProfile.email,
        'dash-summary-website':   savedProfile.website || 'Not set',
        'topbar-name':            savedProfile.name,
      };
      Object.keys(map).forEach(function(id) {
        var node = el(id);
        if (node) node.textContent = map[id];
      });
    }

    /* -- SETTINGS -- */
    window.toggleSetting = function(toggleEl) {
      toggleEl.classList.toggle('active');
    };

    window.saveSettings = function() {
      showToast('Settings saved successfully.');
    };

    /* -- INIT -- */
    syncPreview();
    updateCount();
    updateDashboardSummary();

  })();
}


/* ================================================
   REGISTRATION / VERIFY
   ================================================ */
if (document.body.classList.contains('pg-registration')) {
  (function() {

    window.handleVerify = function(e) {
      e.preventDefault();
      var btn = document.getElementById('submitBtn');
      btn.disabled = true;
      btn.textContent = 'Submitting...';

      var formData = new FormData(e.target);

      postFetch('/api/register', formData)
        .then(function(res) {
          if (!res.ok && res.status !== 422) {
            return res.text().then(function(text) {
              throw new Error('Server error (' + res.status + ')');
            });
          }
          return res.json();
        })
        .then(function(data) {
          if (data.success) {
            showToast('Verification request submitted! Redirecting...', 'success');
            setTimeout(function() {
              window.location.href = data.redirect || '/pending-approval';
            }, 1500);
          } else {
            showToast(data.error || 'Something went wrong. Please try again.', 'error');
            btn.disabled = false;
            btn.textContent = 'Verify Company';
          }
        })
        .catch(function(err) {
          showToast(err.message || 'Something went wrong. Please try again.', 'error');
          btn.disabled = false;
          btn.textContent = 'Verify Company';
        });
    };

  })();
}
