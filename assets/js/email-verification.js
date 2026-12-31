(function () {
  'use strict';

  var form = document.querySelector('[data-email-verification-form]');
  if (!form) return;

  var status = document.getElementById('email-verification-status');
  var tokenInput = form.querySelector('input[name="token"]');
  var submit = form.querySelector('[data-email-verification-submit]');
  var fragment = window.location.hash;
  var match = fragment.match(/^#token=([a-f0-9]{64})$/);

  // Remove fragment e query antes de expor o token ao formulário em memória.
  window.history.replaceState(null, document.title, window.location.pathname);

  if (!tokenInput || !submit || !match) {
    if (status) {
      status.textContent = 'Este link é inválido ou está incompleto. Solicite uma nova mensagem pela sua conta.';
    }
    return;
  }

  tokenInput.value = match[1];
  form.hidden = false;
  submit.disabled = false;
  if (status) {
    status.textContent = 'O link expira após 24 horas. A confirmação ocorre somente ao enviar este formulário.';
  }
})();
