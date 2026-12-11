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
    });
  });

  form.addEventListener('submit', function (event) {
    event.preventDefault();
    var name = document.getElementById('cmName').value.trim();
    var email = document.getElementById('cmEmail').value.trim();
    var topic = document.getElementById('cmTopic').value;
    var message = document.getElementById('cmMessage').value.trim();
    var subject = encodeURIComponent('CARE Media: ' + topic + ' — ' + name);
    var body = encodeURIComponent('Name: ' + name + '\nEmail: ' + email + '\nInquiry Focus: ' + topic + '\n\n' + message);
    window.location.href = 'mailto:info@lakecare.com?subject=' + subject + '&body=' + body;
  });
})();
