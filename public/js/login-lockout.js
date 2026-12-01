(() => {
    const form = document.querySelector('[data-lockout-remaining]');
    const countdown = document.getElementById('login-lockout-countdown');
    const submit = form?.querySelector('button[type="submit"]');

    if (!form || !countdown || !submit) {
        return;
    }

    let remaining = Number.parseInt(form.dataset.lockoutRemaining, 10) || 0;

    const render = () => {
        if (remaining <= 0) {
            countdown.hidden = true;
            submit.disabled = false;
            return;
        }

        countdown.hidden = false;
        countdown.textContent = `Sign-in is temporarily locked. Try again in ${remaining} second${remaining === 1 ? '' : 's'}.`;
        submit.disabled = true;
    };

    render();

    form.addEventListener('submit', (event) => {
        if (remaining > 0) {
            event.preventDefault();
        }
    });

    if (remaining > 0) {
        const timer = window.setInterval(() => {
            remaining = Math.max(remaining - 1, 0);
            render();

            if (remaining === 0) {
                window.clearInterval(timer);
            }
        }, 1000);
    }
})();
