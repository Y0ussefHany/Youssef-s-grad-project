// home.js — Load user session + latest books
document.addEventListener('DOMContentLoaded', function () {
    const usernameSpan = document.getElementById('username');
    const booksGrid    = document.getElementById('books-grid');
    const logoutBtn    = document.getElementById('logoutBtn');

    // Check session
    fetch('/api/session.php')
        .then(r => r.json())
        .then(data => {
            if (!data.loggedIn) {
                window.location.href = '/public/login.html';
                return;
            }
            usernameSpan.textContent = data.user.name;

            // Show admin links if admin
            if (data.user.role === 'admin' || data.user.role === 'superadmin') {
                document.querySelectorAll('.admin-only').forEach(el => el.style.display = '');
            }
        });

    // Load latest 4 books
    fetch('/api/books.php')
        .then(r => r.json())
        .then(data => {
            if (!data.success || data.books.length === 0) {
                booksGrid.innerHTML = '<div class="no-books">لا توجد كتب في المكتبة بعد.</div>';
                return;
            }

            // Show only first 4
            const latest = data.books.slice(0, 4);
            booksGrid.innerHTML = latest.map(book => {
                const statusBadge = book.quantity > 0
                    ? '<span class="badge available">متاح (' + book.quantity + ')</span>'
                    : '<span class="badge borrowed">غير متاح</span>';

                return '<div class="book-card">'
                    + '<div class="book-cover">📚</div>'
                    + '<h3>' + escapeHtml(book.title) + '</h3>'
                    + '<p>' + escapeHtml(book.author) + '</p>'
                    + statusBadge
                    + '</div>';
            }).join('');
        });

    // Logout
    logoutBtn.addEventListener('click', function (e) {
        e.preventDefault();
        fetch('/api/logout.php', { method: 'POST' })
            .then(() => window.location.href = '/public/login.html');
    });
});

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
