(function () {
  'use strict';
  var form = document.getElementById('cmInquiryForm');
  if (!form) return;

  document.querySelectorAll('[data-cm-topic]').forEach(function (button) {
    button.addEventListener('click', function () {
      var topic = button.getAttribute('data-cm-topic');
      var select = document.getElementById('cmTopic');
      form.classList.add('is-open');
      if (select && topic) select.value = topic;
      form.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      if (select) select.focus({ preventScroll: true });
    });
  });

  form.addEventListener('submit', function (event) {
    event.preventDefault();
    if (!form.reportValidity()) return;

    var name = document.getElementById('cmName').value.trim();
    var email = document.getElementById('cmEmail').value.trim();
    var topic = document.getElementById('cmTopic').value;
    var message = document.getElementById('cmMessage').value.trim();
    var subject = encodeURIComponent('CARE Media: ' + topic + ' — ' + name);
    var body = encodeURIComponent('Name: ' + name + '\nEmail: ' + email + '\nInquiry Focus: ' + topic + '\n\n' + message);
    var mailto = 'mailto:info@lakecare.com?subject=' + subject + '&body=' + body;
    var tooLong = mailto.length > 1800;
    var status = document.getElementById('cm-form-status');

    if (!status) {
      status = document.createElement('p');
      status.id = 'cm-form-status';
      status.className = 'cm-form-status';
      status.setAttribute('role', 'status');
      status.setAttribute('aria-live', 'polite');
      status.tabIndex = -1;
      form.insertAdjacentElement('afterend', status);
    }
    status.textContent = tooLong
      ? 'This message is too long to prefill reliably. Please shorten it and try again, or email LakeCare directly: '
      : 'Your email app should open with the inquiry draft. Review and send it to contact LakeCare. If it does not open, use this link: ';
    var link = document.createElement('a');
    link.href = tooLong ? 'mailto:info@lakecare.com' : mailto;
    link.textContent = tooLong ? 'Email LakeCare' : 'Open email draft';
    status.appendChild(link);
    status.focus();
    if (!tooLong) window.location.href = mailto;
  });
})();
