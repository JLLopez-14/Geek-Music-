(function () {
  'use strict';

  var form = document.querySelector('[data-invite-prepare-form]');
  if (form) {
    var status = document.getElementById('invite-link-status');
    var tokenInput = form.querySelector('input[name="token"]');
    var submit = form.querySelector('[data-invite-prepare-submit]');
    var match = window.location.hash.match(/^#token=([a-f0-9]{64})$/);

    // O fragmento nunca vai para GET, query string ou armazenamento do navegador.
    window.history.replaceState(null, document.title, window.location.pathname);

    if (tokenInput && submit && match) {
      tokenInput.value = match[1];
      form.hidden = false;
      submit.disabled = false;
      if (status) {
        status.textContent = 'Link carregado. Envie o formulário protegido para preparar o resgate; isso ainda não utiliza o convite.';
      }
    } else if (status) {
      status.textContent = 'Este link é inválido ou está incompleto. Solicite um novo convite à administração.';
    }
  }

  document.querySelectorAll('[data-copy-invite]').forEach(function (button) {
    button.addEventListener('click', function () {
      var input = document.querySelector('[data-invite-link]');
      var status = document.querySelector('[data-copy-invite-status]');
      if (!input) return;

      function reportCopied(copied) {
        if (status) {
          status.textContent = copied
            ? 'Link copiado. Guarde-o com segurança; ele não poderá ser recuperado depois.'
            : 'Não foi possível copiar automaticamente. Selecione e copie o link manualmente.';
        }
      }

      function copyFallback() {
        input.focus();
        input.select();
        try {
          return document.execCommand('copy');
        } catch (error) {
          return false;
        }
      }

      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(input.value).then(function () {
          reportCopied(true);
        }).catch(function () {
          reportCopied(copyFallback());
        });
        return;
      }

      reportCopied(copyFallback());
    });
  });
})();
