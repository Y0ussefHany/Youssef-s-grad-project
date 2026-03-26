// login.js — Handle login form submission
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('loginForm');
    const msgDiv = document.getElementById('message');

    // If already logged in, redirect to home
    fetch('/api/session.php')
        .then(r => r.json())
        .then(data => {
            if (data.loggedIn) {
                window.location.href = '/public/home.html';
            }
        });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        msgDiv.innerHTML = '';

        const username = form.username.value.trim();
        const password = form.password.value;

        fetch('/api/login.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ username, password })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                window.location.href = '/public/home.html';
            } else {
                msgDiv.innerHTML = '<div style="background:#f8d7da;color:#721c24;padding:10px;border-radius:6px;margin-bottom:15px;text-align:right;">' + escapeHtml(data.message) + '</div>';
            }
        })
        .catch(() => {
            msgDiv.innerHTML = '<div style="background:#f8d7da;color:#721c24;padding:10px;border-radius:6px;margin-bottom:15px;text-align:right;">حدث خطأ في الاتصال بالخادم.</div>';
        });
    });
});

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
