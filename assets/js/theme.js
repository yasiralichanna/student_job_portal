// Load saved theme immediately (before DOM paint)
(function () {
    var s = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', s);
})();

function toggleTheme() {
    var c = document.documentElement.getAttribute('data-theme');
    var n = c === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', n);
    localStorage.setItem('theme', n);
    updateAllIcons(n);
}

function updateAllIcons(theme) {
    var icon = theme === 'dark' ? '☀️' : '🌙';
    document.querySelectorAll('[id^="theme-toggle"]').forEach(function (btn) {
        btn.innerHTML = icon;
    });
}

document.addEventListener('DOMContentLoaded', function () {
    updateAllIcons(localStorage.getItem('theme') || 'light');
});

