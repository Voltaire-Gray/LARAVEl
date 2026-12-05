const root = document.documentElement;
const toggle = document.getElementById('theme-toggle');

if (toggle) {
    const syncPressed = () => {
        toggle.setAttribute('aria-pressed', String(root.classList.contains('dark')));
    };

    syncPressed();

    toggle.addEventListener('click', () => {
        const isDark = root.classList.toggle('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        syncPressed();
    });
}
