(function () {
  function initCareIntakeForm() {
    var root = document.getElementById('care-intake-form');
    if (!root || root.dataset.initialized === 'true' || typeof CareIntakeForm === 'undefined') return;
    root.dataset.initialized = 'true';

    var form = root.querySelector('#careIntakeForm');
    var statusBox = root.querySelector('#careIntakeStatus');
    var submitBtn = root.querySelector('#careIntakeSubmit');
    var submitText = submitBtn.querySelector('span');
    var fileInput = root.querySelector('#care_if_signature');
    var fileText = root.querySelector('.care-upload-text');
    var sigDate = root.querySelector('#care_if_sig_date');

    function todayISO() {
      var d = new Date();
      d.setMinutes(d.getMinutes() - d.getTimezoneOffset());
      return d.toISOString().slice(0, 10);
    }
    sigDate.value = todayISO();

    function showStatus(type, text) {
      statusBox.className = 'care-form-status ' + type;
      statusBox.textContent = text;
      statusBox.style.display = 'block';
      statusBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    /* ---------- Conditional reveals ---------- */
    function setPanel(panel, show, requiredRadios) {
      panel.hidden = !show;
      if (requiredRadios) {
        Array.prototype.forEach.call(panel.querySelectorAll('input[type=radio]'), function (r) {
          r.required = show;
          if (!show) r.checked = false;
        });
      }
      if (!show) {
        Array.prototype.forEach.call(panel.querySelectorAll('input[type=checkbox]'), function (c) { c.checked = false; });
      }
    }

    var mattersPanel = root.querySelector('#care_if_matters_panel');
    var nextPanel = root.querySelector('#care_if_next_panel');
    var ministryOther = root.querySelector('#care_if_ministry_other');
    var needsOther = root.querySelector('#care_if_needs_other');

    function syncReveals() {
      setPanel(mattersPanel, form.elements.core_program.checked, true);
      setPanel(nextPanel, form.elements.care_next.checked, false);

      var ministry = form.querySelector('input[name=ministry_type]:checked');
      var showMin = !!ministry && ministry.value === 'Other';
      ministryOther.hidden = !showMin;
      if (!showMin) ministryOther.value = '';

      var needsBoxes = form.querySelectorAll('input[name="needs[]"]');
      var otherNeed = Array.prototype.some.call(needsBoxes, function (c) { return c.checked && c.value === 'Other'; });
      needsOther.hidden = !otherNeed;
      if (!otherNeed) needsOther.value = '';
    }

    form.addEventListener('change', function (e) {
      syncReveals();
      var group = e.target.closest && e.target.closest('[data-group]');
      if (group) group.classList.remove('has-error');
    });
    syncReveals();

    /* ---------- File picker ---------- */
    var ALLOWED = ['image/jpeg', 'image/png', 'application/pdf'];
    fileInput.addEventListener('change', function () {
      var f = fileInput.files && fileInput.files[0];
      fileInput.classList.remove('has-error');
      root.querySelector('.care-upload').classList.remove('has-error');
      if (!f) { fileText.textContent = fileText.dataset.default; return; }
      if (ALLOWED.indexOf(f.type) === -1 || f.size > CareIntakeForm.maxBytes) {
        fileInput.value = '';
        fileText.textContent = fileText.dataset.default;
        showStatus('error', 'Your signature must be a JPG, PNG or PDF file under 5 MB.');
        return;
      }
      fileText.textContent = f.name;
    });

    /* ---------- Submit ---------- */
    form.addEventListener('submit', function (event) {
      event.preventDefault();

      if (root.querySelector('#care_if_website_hp').value !== '') return;

      Array.prototype.forEach.call(form.querySelectorAll('.has-error'), function (el) { el.classList.remove('has-error'); });

      if (!form.checkValidity()) {
        var firstInvalid = form.querySelector(':invalid');
        if (firstInvalid) {
          var group = firstInvalid.closest('[data-group]');
          if (group) group.classList.add('has-error');
          if (firstInvalid === fileInput) root.querySelector('.care-upload').classList.add('has-error');
          firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
          try { firstInvalid.focus({ preventScroll: true }); } catch (e) { firstInvalid.focus(); }
        }
        showStatus('error', 'Please complete all required fields and enter a valid email address.');
        return;
      }

      submitBtn.disabled = true;
      submitText.textContent = 'Submitting…';
      statusBox.className = 'care-form-status';
      statusBox.style.display = 'none';

      var formData = new FormData(form);
      formData.append('action', CareIntakeForm.action);

      fetch(CareIntakeForm.ajaxUrl, { method: 'POST', body: formData, credentials: 'same-origin' })
        .then(function (response) {
          return response.json().catch(function () {
            throw new Error('Network response was not successful');
          });
        })
        .then(function (data) {
          if (data && data.success) {
            showStatus('success', (data.data && data.data.message) || 'Thank you! Your intake form has been submitted successfully.');
            form.reset();
            sigDate.value = todayISO();
            fileText.textContent = fileText.dataset.default;
            syncReveals();
          } else {
            showStatus('error', (data && data.data && data.data.message) || 'We couldn’t send your form. Please try again.');
          }
        })
        .catch(function () {
          showStatus('error', 'We couldn’t connect to the server. Please try again later.');
        })
        .finally(function () {
          submitBtn.disabled = false;
          submitText.textContent = 'Submit intake form';
        });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCareIntakeForm);
  } else {
    initCareIntakeForm();
  }
})();
