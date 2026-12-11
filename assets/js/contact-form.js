(function () {
  'use strict';
  var form = document.getElementById('contact-form');
  var status = document.getElementById('lc-contact-status');
  if (!form || !status) return;

  form.addEventListener('submit', function (event) {
    event.preventDefault();
    if (!form.reportValidity()) return;

    var name = form.elements.name.value.trim();
    var email = form.elements.email.value.trim();
    var phone = form.elements.phone.value.trim();
    var organization = form.elements.organization.value.trim();
    var inquiryType = form.elements.inquiry_type.value;
    var message = form.elements.message.value.trim();
    var subject = encodeURIComponent('LakeCare inquiry: ' + inquiryType + ' — ' + name);
    var body = encodeURIComponent(
      'Name: ' + name + '\n' +
      'Email: ' + email + '\n' +
      (phone ? 'Phone: ' + phone + '\n' : '') +
      (organization ? 'Organization: ' + organization + '\n' : '') +
      'Inquiry type: ' + inquiryType + '\n\n' + message
    );
    var mailto = 'mailto:info@lakecare.com?subject=' + subject + '&body=' + body;
    var tooLong = mailto.length > 1800;

    status.textContent = tooLong
      ? 'This message is too long to prefill reliably. Please shorten it and try again, or email LakeCare directly: '
      : 'Your email app should open with the inquiry draft. Review and send it to contact LakeCare. If it does not open, use this link: ';
    var fallback = document.createElement('a');
    fallback.href = tooLong ? 'mailto:info@lakecare.com' : mailto;
    fallback.textContent = tooLong ? 'Email LakeCare' : 'Open email draft';
    status.appendChild(fallback);
    status.classList.add('is-visible');
    status.focus();
    if (!tooLong) window.location.href = mailto;
  });
})();
