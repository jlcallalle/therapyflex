document.addEventListener('DOMContentLoaded', function () {
  const feedback = document.getElementById('tf5k-feedback');
  if (feedback) feedback.focus();
  const form = document.querySelector('.tf5k-form');
  if (!form) return;
  const submit = form.querySelector('[type="submit"]');
  form.addEventListener('submit', function () {
    submit.disabled = true;
    submit.textContent = 'ENVIANDO…';
  });
  window.addEventListener('pageshow', function () {
    submit.disabled = false;
    submit.textContent = 'OBTENER MI BENEFICIO';
  });
});
