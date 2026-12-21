(function () {
    const key = 'orcamentaria-theme';
    const root = document.documentElement;

    let theme = 'light';

    try {
        if (localStorage.getItem(key) === 'dark') {
            theme = 'dark';
        }
    } catch (_) {}

    function apply(value) {
        theme = value;
        root.dataset.orcTheme = value;

        const button = document.getElementById(
            'orc-theme-toggle'
        );

        if (button) {
            button.textContent = value === 'dark'
                ? '☀ Tema claro'
                : '☾ Tema escuro';

            button.setAttribute(
                'aria-pressed',
                String(value === 'dark')
            );
        }
    }

    apply(theme);

    document.addEventListener('DOMContentLoaded', function () {
        apply(theme);

        const button = document.getElementById(
            'orc-theme-toggle'
        );

        if (!button) return;

        button.addEventListener('click', function () {
            apply(theme === 'dark' ? 'light' : 'dark');

            try {
                localStorage.setItem(key, theme);
            } catch (_) {}
        });
    });
})();
