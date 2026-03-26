// borrow.js — Borrow a book + show borrow history
document.addEventListener('DOMContentLoaded', function () {
    const form        = document.getElementById('borrowForm');
    const msgDiv      = document.getElementById('message');
    const bookSelect  = document.getElementById('bookSelect');
    const returnDate  = document.getElementById('returnDate');
    const historyBody = document.getElementById('historyBody');
    const logoutBtn   = document.getElementById('logoutBtn');

    // Set minimum date to tomorrow
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    returnDate.min = tomorrow.toISOString().split('T')[0];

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

    // Load available books into select
    fetch('/api/books.php')
        .then(r => r.json())
        .then(data => {
            if (!data.success) return;

            const available = data.books.filter(b => b.quantity > 0).sort((a, b) => a.title.localeCompare(b.title, 'ar'));
            available.forEach(book => {
                const opt = document.createElement('option');
                opt.value = book.id;
                opt.textContent = book.title + ' — ' + book.author + ' (متاح: ' + book.quantity + ')';
                bookSelect.appendChild(opt);
            });

            // Pre-select from URL param
            const params = new URLSearchParams(window.location.search);
            const preselect = params.get('book_id');
            if (preselect) {
                bookSelect.value = preselect;
            }
        });

    // Load borrow history
    function loadHistory() {
        fetch('/api/borrow.php')
            .then(r => r.json())
            .then(data => {
                if (!data.success || data.borrows.length === 0) {
                    historyBody.innerHTML = '<tr><td colspan="5" style="color:#888;">لا توجد سجلات استعارة.</td></tr>';
                    return;
                }

                historyBody.innerHTML = data.borrows.map((record, i) => {
                    const statusClass = record.status === 'borrowed' ? 'borrowed' : 'returned';
                    const statusText  = record.status === 'borrowed' ? 'مستعار' : 'مُعاد';

                    return '<tr>'
                        + '<td>' + (i + 1) + '</td>'
                        + '<td>' + escapeHtml(record.title) + '</td>'
                        + '<td>' + record.borrow_date + '</td>'
                        + '<td>' + record.return_date + '</td>'
                        + '<td><span class="badge ' + statusClass + '">' + statusText + '</span></td>'
                        + '</tr>';
                }).join('');
            });
    }

    loadHistory();

    // Borrow form submit
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        msgDiv.innerHTML = '';

        const book_id     = bookSelect.value;
        const return_date = returnDate.value;

        fetch('/api/borrow.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ book_id: parseInt(book_id), return_date })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                msgDiv.innerHTML = '<div style="background:#d4edda;color:#155724;padding:10px;border-radius:6px;margin-bottom:15px;text-align:right;">✅ ' + escapeHtml(data.message) + '</div>';
                form.reset();
                loadHistory();
                // Reload available books
                bookSelect.innerHTML = '<option value="">-- اختر كتاباً --</option>';
                fetch('/api/books.php').then(r => r.json()).then(d => {
                    if (!d.success) return;
                    d.books.filter(b => b.quantity > 0).forEach(book => {
                        const opt = document.createElement('option');
                        opt.value = book.id;
                        opt.textContent = book.title + ' — ' + book.author + ' (متاح: ' + book.quantity + ')';
                        bookSelect.appendChild(opt);
                    });
                });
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
