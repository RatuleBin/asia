(function () {
  'use strict';
  var modal = document.querySelector('[data-course-modal]');
  var form = document.getElementById('careFreeCourseForm');
  var status = document.getElementById('careFreeCourseStatus');
  if (!modal || !form || !status) return;

  var opener = null;
  var dialog = modal.querySelector('[role="dialog"]');
  var focusableSelector = 'a[href], button:not([disabled]), input:not([disabled]), [tabindex]:not([tabindex="-1"])';

  function openModal(trigger) {
    opener = trigger || document.activeElement;
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('has-course-modal');
    window.requestAnimationFrame(function () {
      var firstInput = document.getElementById('careRegFirstName');
      if (firstInput) firstInput.focus();
    });
  }

  function closeModal() {
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('has-course-modal');
    if (opener && typeof opener.focus === 'function') opener.focus();
  }

  document.querySelectorAll('[data-open-course-modal]').forEach(function (button) {
    button.addEventListener('click', function () { openModal(button); });
  });

  modal.querySelectorAll('[data-close-course-modal]').forEach(function (button) {
    button.addEventListener('click', closeModal);
  });

  modal.addEventListener('click', function (event) {
    if (event.target === modal) closeModal();
  });

  document.addEventListener('keydown', function (event) {
    if (!modal.classList.contains('is-open')) return;
    if (event.key === 'Escape') {
      event.preventDefault();
      closeModal();
      return;
    }
    if (event.key === 'Tab' && dialog) {
      var focusable = Array.prototype.slice.call(dialog.querySelectorAll(focusableSelector));
      if (!focusable.length) return;
      var first = focusable[0];
      var last = focusable[focusable.length - 1];
      if (event.shiftKey && document.activeElement === first) {
        event.preventDefault();
        last.focus();
      } else if (!event.shiftKey && document.activeElement === last) {
        event.preventDefault();
        first.focus();
      }
    }
  });

  form.addEventListener('submit', function (event) {
    event.preventDefault();
    if (!form.reportValidity()) return;

    var firstName = document.getElementById('careRegFirstName').value.trim();
    var lastName = document.getElementById('careRegLastName').value.trim();
    var email = document.getElementById('careRegEmail').value.trim();
    var subject = encodeURIComponent('Free course access request — The Matter at Hand');
    var body = encodeURIComponent(
      'Hello LakeCare,\n\nI would like to request access to the complimentary course The Matter at Hand.\n\n' +
      'Name: ' + firstName + ' ' + lastName + '\n' +
      'Email: ' + email + '\n\nThank you.'
    );
    var mailto = 'mailto:info@lakecare.com?subject=' + subject + '&body=' + body;
    var tooLong = mailto.length > 1800;

    status.textContent = tooLong
      ? 'These details are too long to prefill reliably. Please email LakeCare directly: '
      : 'Your email app should open with an access request draft. Review and send it to complete your request. If it does not open, use this link: ';
    var fallbackLink = document.createElement('a');
    fallbackLink.href = tooLong ? 'mailto:info@lakecare.com' : mailto;
    fallbackLink.textContent = tooLong ? 'Email LakeCare' : 'Open email draft';
    status.appendChild(fallbackLink);
    status.classList.add('is-visible');
    status.focus();
    if (!tooLong) window.location.href = mailto;
  });
})();
