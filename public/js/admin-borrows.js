// admin-borrows.js — Admin: manage all borrow records
document.addEventListener('DOMContentLoaded', function () {
    const msgDiv      = document.getElementById('message');
    const borrowsBody = document.getElementById('borrowsBody');
    const logoutBtn   = document.getElementById('logoutBtn');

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

    // Load all borrows
    function loadBorrows() {
        fetch('/api/borrows_admin.php')
            .then(r => r.json())
            .then(data => {
                if (!data.success) return;

                if (data.borrows.length === 0) {
                    borrowsBody.innerHTML = '<tr><td colspan="7" style="color:#888;">لا توجد سجلات استعارة.</td></tr>';
                    return;
                }

                borrowsBody.innerHTML = data.borrows.map(b => {
                    const statusClass = b.status === 'borrowed' ? 'borrowed' : 'returned';
                    const statusText  = b.status === 'borrowed' ? 'مستعار' : 'مُعاد';

                    let actionCell;
                    if (b.status === 'borrowed') {
                        actionCell = '<button class="btn-return" data-id="' + b.id + '">✅ تسجيل إرجاع</button>';
                    } else {
                        actionCell = '<span style="color:#888;">—</span>';
                    }

                    return '<tr>'
                        + '<td>' + b.id + '</td>'
                        + '<td>' + escapeHtml(b.user_name) + '</td>'
                        + '<td>' + escapeHtml(b.book_title) + '</td>'
                        + '<td>' + b.borrow_date + '</td>'
                        + '<td>' + b.return_date + '</td>'
                        + '<td><span class="badge ' + statusClass + '">' + statusText + '</span></td>'
                        + '<td>' + actionCell + '</td>'
                        + '</tr>';
                }).join('');

                // Attach return handlers
                document.querySelectorAll('.btn-return').forEach(btn => {
                    btn.addEventListener('click', function () {
                        const recordId = parseInt(this.getAttribute('data-id'));

                        fetch('/api/borrows_admin.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ record_id: recordId })
                        })
                        .then(r => r.json())
                        .then(data => {
                            if (data.success) {
                                msgDiv.innerHTML = '<div style="background:#d4edda;color:#155724;padding:10px;border-radius:6px;margin-bottom:15px;text-align:right;">' + escapeHtml(data.message) + '</div>';
                                loadBorrows();
                            } else {
                                msgDiv.innerHTML = '<div style="background:#f8d7da;color:#721c24;padding:10px;border-radius:6px;margin-bottom:15px;text-align:right;">' + escapeHtml(data.message) + '</div>';
                            }
                        });
                    });
                });
            });
    }

    loadBorrows();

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
