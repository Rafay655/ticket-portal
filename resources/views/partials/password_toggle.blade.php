<style>
  .password-toggle-button { position:absolute; right:10px; top:50%; transform:translateY(-50%); border:0; background:transparent; color:#64748b; cursor:pointer; }
  [data-password-toggle][aria-pressed="false"] .password-toggle-slash { display:none; }
</style>
<script>
  document.addEventListener('click', function (event) {
    const button = event.target.closest('[data-password-toggle]');
    if (!button) return;
    const input = document.getElementById(button.dataset.passwordToggle);
    if (!input) return;
    const visible = input.type === 'password';
    input.type = visible ? 'text' : 'password';
    button.setAttribute('aria-pressed', String(visible));
    button.setAttribute('aria-label', button.getAttribute('aria-label').replace(/^(Show|Hide)/, visible ? 'Hide' : 'Show'));
    const icon = button.querySelector('i');
    if (icon) {
      icon.classList.toggle('fa-eye', !visible);
      icon.classList.toggle('fa-eye-slash', visible);
    }
  });
</script>
