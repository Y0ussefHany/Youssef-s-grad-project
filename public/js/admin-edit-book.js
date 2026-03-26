// admin-edit-book.js — Admin: edit a single book
document.addEventListener('DOMContentLoaded', function () {
    const form     = document.getElementById('editBookForm');
    const msgDiv   = document.getElementById('message');
    const logoutBtn = document.getElementById('logoutBtn');

    const bookId       = document.getElementById('bookId');
    const bookTitle    = document.getElementById('bookTitle');
    const bookAuthor   = document.getElementById('bookAuthor');
    const bookCategory = document.getElementById('bookCategory');
    const bookQuantity = document.getElementById('bookQuantity');

    // Check session — must be admin
    fetch('/api/session.php')
        .then(r => r.json())
        .then(data => {
            if (!data.loggedIn) {
                window.location.href = '/public/login.html';
                return;
            }
            if (data.user.role !== 'admin' && data.user.role !== 'superadmin') {
                window.location.href = '/public/home.html';
                return;
            }
        });

    // Get book ID from URL
    const params = new URLSearchParams(window.location.search);
    const id = params.get('id');

    if (!id) {
        window.location.href = '/public/admin/books.html';
        return;
    }

    // Load book data
    fetch('/api/books.php?id=' + encodeURIComponent(id))
        .then(r => r.json())
        .then(data => {
            if (!data.success || !data.book) {
                window.location.href = '/public/admin/books.html';
                return;
            }

            bookId.value       = data.book.id;
            bookTitle.value    = data.book.title;
            bookAuthor.value   = data.book.author;
            bookCategory.value = data.book.category;
            bookQuantity.value = data.book.quantity;
        });

    // Handle update form
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        msgDiv.innerHTML = '';

        fetch('/api/books_update.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                id:       parseInt(bookId.value),
                title:    bookTitle.value.trim(),
                author:   bookAuthor.value.trim(),
                category: bookCategory.value.trim(),
                quantity: parseInt(bookQuantity.value)
            })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                msgDiv.innerHTML = '<div style="background:#d4edda;color:#155724;padding:10px;border-radius:6px;margin-bottom:15px;text-align:right;">' + escapeHtml(data.message) + '</div>';
            } else {
                msgDiv.innerHTML = '<div style="background:#f8d7da;color:#721c24;padding:10px;border-radius:6px;margin-bottom:15px;text-align:right;">' + escapeHtml(data.message) + '</div>';
            }
        })
        .catch(() => {
            msgDiv.innerHTML = '<div style="background:#f8d7da;color:#721c24;padding:10px;border-radius:6px;margin-bottom:15px;text-align:right;">حدث خطأ في الاتصال بالخادم.</div>';
        });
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
