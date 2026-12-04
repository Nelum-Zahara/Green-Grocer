import './bootstrap';

document.addEventListener('click', (event) => {
    const toggleBtn = event.target.closest('[data-password-toggle]');
    if (!toggleBtn) {
        return;
    }

    const wrapper = toggleBtn.closest('[data-password-wrapper]');
    const input = wrapper?.querySelector('[data-password-input]');
    if (!input) {
        return;
    }

    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    toggleBtn.setAttribute('aria-pressed', String(isHidden));
    toggleBtn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');

    const eyeOpen = toggleBtn.querySelector('[data-eye-open]');
    const eyeClosed = toggleBtn.querySelector('[data-eye-closed]');
    eyeOpen?.classList.toggle('hidden', isHidden);
    eyeClosed?.classList.toggle('hidden', !isHidden);
});
