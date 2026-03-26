// admin-books.js — Admin: manage books (add, delete, list)
document.addEventListener('DOMContentLoaded', function () {
    const addForm   = document.getElementById('addBookForm');
    const msgDiv    = document.getElementById('message');
    const booksBody = document.getElementById('booksBody');
    const totalCount = document.getElementById('totalCount');
    const logoutBtn  = document.getElementById('logoutBtn');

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

    // Load books
    function loadBooks() {
        fetch('/api/books.php')
            .then(r => r.json())
            .then(data => {
                if (!data.success) return;

                totalCount.textContent = data.books.length;

                if (data.books.length === 0) {
                    booksBody.innerHTML = '<tr><td colspan="6" style="color:#888;">لا توجد كتب.</td></tr>';
                    return;
                }

                booksBody.innerHTML = data.books.map(book => {
                    return '<tr>'
                        + '<td>' + book.id + '</td>'
                        + '<td>' + escapeHtml(book.title) + '</td>'
                        + '<td>' + escapeHtml(book.author) + '</td>'
                        + '<td>' + escapeHtml(book.category) + '</td>'
                        + '<td>' + book.quantity + '</td>'
                        + '<td>'
                        +   '<a href="/public/admin/edit-book.html?id=' + book.id + '" class="btn-edit" style="display:inline-block;padding:5px 12px;border-radius:5px;color:white;text-decoration:none;font-size:12px;background:#3498db;">✏️ تعديل</a> '
                        +   '<button class="btn-delete" data-id="' + book.id + '" style="display:inline-block;padding:5px 12px;border-radius:5px;color:white;font-size:12px;border:none;cursor:pointer;background:#e74c3c;">🗑️ حذف</button>'
                        + '</td>'
                        + '</tr>';
                }).join('');

                // Attach delete handlers
                document.querySelectorAll('.btn-delete').forEach(btn => {
                    btn.addEventListener('click', function () {
                        if (!confirm('هل أنت متأكد من حذف هذا الكتاب؟')) return;

                        const bookId = parseInt(this.getAttribute('data-id'));
                        fetch('/api/books_delete.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ book_id: bookId })
                        })
                        .then(r => r.json())
                        .then(data => {
                            if (data.success) {
                                msgDiv.innerHTML = '<div style="background:#d4edda;color:#155724;padding:10px;border-radius:6px;margin-bottom:15px;text-align:right;">' + escapeHtml(data.message) + '</div>';
                                loadBooks();
                            } else {
                                msgDiv.innerHTML = '<div style="background:#f8d7da;color:#721c24;padding:10px;border-radius:6px;margin-bottom:15px;text-align:right;">' + escapeHtml(data.message) + '</div>';
                            }
                        });
                    });
                });
            });
    }

    loadBooks();

    // Add book form
    addForm.addEventListener('submit', function (e) {
        e.preventDefault();
        msgDiv.innerHTML = '';

        const title    = addForm.title.value.trim();
        const author   = addForm.author.value.trim();
        const category = addForm.category.value.trim();
        const quantity = parseInt(addForm.quantity.value);

        fetch('/api/books.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ title, author, category, quantity })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                msgDiv.innerHTML = '<div style="background:#d4edda;color:#155724;padding:10px;border-radius:6px;margin-bottom:15px;text-align:right;">' + escapeHtml(data.message) + '</div>';
                addForm.reset();
                addForm.quantity.value = '1';
                loadBooks();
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
