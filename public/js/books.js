// books.js — Load and display all books with search
document.addEventListener('DOMContentLoaded', function () {
    const booksBody   = document.getElementById('booksBody');
    const totalCount  = document.getElementById('totalCount');
    const searchInput = document.getElementById('searchInput');
    const logoutBtn   = document.getElementById('logoutBtn');

    // Check session
    fetch('/api/session.php')
        .then(r => r.json())
        .then(data => {
            if (!data.loggedIn) {
                window.location.href = '/public/login.html';
                return;
            }
            if (data.user.role === 'admin' || data.user.role === 'superadmin') {
                document.querySelectorAll('.admin-only').forEach(el => el.style.display = '');
            }
        });

    // Load books
    fetch('/api/books.php')
        .then(r => r.json())
        .then(data => {
            if (!data.success) return;

            // Sort by title ascending
            const books = data.books.sort((a, b) => a.title.localeCompare(b.title, 'ar'));
            totalCount.textContent = books.length;

            booksBody.innerHTML = books.map(book => {
                const statusBadge = book.quantity > 0
                    ? '<span class="badge available">متاح (' + book.quantity + ')</span>'
                    : '<span class="badge borrowed">مستعار</span>';

                const borrowLink = book.quantity > 0
                    ? '<a href="/public/borrow.html?book_id=' + book.id + '" class="borrow-link">استعر</a>'
                    : '<a href="#" class="borrow-link disabled">غير متاح</a>';

                return '<tr>'
                    + '<td>' + book.id + '</td>'
                    + '<td>' + escapeHtml(book.title) + '</td>'
                    + '<td>' + escapeHtml(book.author) + '</td>'
                    + '<td>' + escapeHtml(book.category) + '</td>'
                    + '<td>' + statusBadge + '</td>'
                    + '<td>' + borrowLink + '</td>'
                    + '</tr>';
            }).join('');
        });

    // Search filter
    searchInput.addEventListener('keyup', function () {
        const filter = searchInput.value.toLowerCase();
        const rows = booksBody.getElementsByTagName('tr');
        for (let row of rows) {
            const cells = row.getElementsByTagName('td');
            let match = false;
            // Search in title (1), author (2), category (3)
            for (let i = 1; i <= 3; i++) {
                if (cells[i] && cells[i].textContent.toLowerCase().includes(filter)) {
                    match = true;
                    break;
                }
            }
            row.style.display = match ? '' : 'none';
        }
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
