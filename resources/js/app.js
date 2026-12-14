// ===================================
// DAY & NIGHT THEME
// ===================================

document.addEventListener('DOMContentLoaded', function () {

    const themeButton = document.getElementById('theme-toggle');
    const themeIcon = document.getElementById('theme-icon');
    const themeText = document.getElementById('theme-text');

    if (!themeButton) return;

    // Update theme appearance
    function updateTheme(isDay) {

        document.body.classList.toggle('day-mode', isDay);

        if (isDay) {
            themeIcon.textContent = '☀️';
            themeText.textContent = 'Light';

            localStorage.setItem('portfolio-theme', 'day');

        } else {
            themeIcon.textContent = '🌙';
            themeText.textContent = 'Dark';

            localStorage.setItem('portfolio-theme', 'night');
        }
    }

    // Load saved theme
    const savedTheme = localStorage.getItem('portfolio-theme');

    updateTheme(savedTheme === 'day');

    // Click theme button
    themeButton.addEventListener('click', function () {

        const isDay = !document.body.classList.contains('day-mode');

        updateTheme(isDay);

    });

});