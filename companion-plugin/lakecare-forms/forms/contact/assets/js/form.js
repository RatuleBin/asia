(function () {
  function initCareContactForm() {
    var root = document.getElementById('care-contact-form');
    if (!root || root.dataset.initialized === 'true' || typeof CareContactForm === 'undefined') return;
    root.dataset.initialized = 'true';

    var inquirySelect = root.querySelector('#inquiry_type');
    var contactForm = root.querySelector('#careCustomContactForm');
    var statusBox = root.querySelector('#careFormStatus');
    var submitBtn = root.querySelector('#careSubmitBtn');
    var submitText = submitBtn.querySelector('span');

    // Preselect an inquiry type when a matching URL parameter is supplied.
    var params = new URLSearchParams(window.location.search);
    var programInterest = root.querySelector('#program_interest');
    var workshopTopic = root.querySelector('#workshop_topic');
    var requestedProgram = (params.get('program_interest') || '').trim();
    var requestedWorkshop = (params.get('workshop_topic') || '').trim();
    if (programInterest && requestedProgram) programInterest.value = requestedProgram;
    if (workshopTopic && requestedWorkshop) workshopTopic.value = requestedWorkshop;
    var requestedInquiry = (params.get('inquiry_type') || '').trim().toLowerCase();
    if (requestedInquiry) {
      Array.prototype.forEach.call(inquirySelect.options, function (option) {
        if (option.value.toLowerCase() === requestedInquiry) inquirySelect.value = option.value;
      });
    }

    // Scroll to the form when the URL includes #contact-form or #care-contact-form.
    if (window.location.hash === '#contact-form' || window.location.hash === '#care-contact-form') {
      window.setTimeout(function () {
        root.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }, 250);
    }

    contactForm.addEventListener('submit', function (event) {
      event.preventDefault();

      if (root.querySelector('#website_hp').value !== '') return;

      if (!contactForm.checkValidity()) {
        statusBox.className = 'care-form-status error';
        statusBox.textContent = 'Please complete all required fields and enter a valid email address.';
        var firstInvalid = contactForm.querySelector(':invalid');
        if (firstInvalid) firstInvalid.focus();
        return;
      }

      submitBtn.disabled = true;
      submitText.textContent = 'Sending inquiry…';
      statusBox.className = 'care-form-status';
      statusBox.style.display = 'none';

      var formData = new FormData(contactForm);
      formData.append('action', CareContactForm.action);

      fetch(CareContactForm.ajaxUrl, {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
      })
      .then(function (response) {
        // Our handler returns JSON for errors too (422, 429), so parse before judging.
        return response.json().catch(function () {
          throw new Error('Network response was not successful');
        });
      })
      .then(function (data) {
        if (data && data.success) {
          statusBox.className = 'care-form-status success';
          statusBox.textContent = (data.data && data.data.message) || 'Thank you! Your inquiry has been sent successfully.';
          statusBox.style.display = 'block';
          contactForm.reset();
          inquirySelect.value = CareContactForm.defaultType || 'General Inquiry';
        } else {
          statusBox.className = 'care-form-status error';
          statusBox.textContent = (data && data.data && data.data.message) || 'We couldn’t send your message. Please try again.';
          statusBox.style.display = 'block';
        }
      })
      .catch(function () {
        statusBox.className = 'care-form-status error';
        statusBox.textContent = 'We couldn’t connect to the server. Please try again later.';
        statusBox.style.display = 'block';
      })
      .finally(function () {
        submitBtn.disabled = false;
        submitText.textContent = 'Send inquiry';
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCareContactForm);
  } else {
    initCareContactForm();
  }
})();
