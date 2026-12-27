<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>منصة الإبلاغ عن الروابط والرسائل المشبوهة</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f8; color: #222; margin: 0; padding: 15px; }
        .container { max-width: 750px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
        h1 { font-size: 20px; margin-top: 0; color: #1e293b; text-align: center; }
        p.subtitle { font-size: 13px; color: #555; text-align: center; margin-bottom: 20px; }
        form { display: flex; flex-direction: column; gap: 10px; margin-bottom: 25px; border-bottom: 1px solid #eee; padding-bottom: 20px; }
        textarea, select, button { font-size: 14px; padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
        textarea { resize: vertical; min-height: 70px; }
        button { background: #0f766e; color: #fff; border: none; cursor: pointer; font-weight: bold; }
        button:hover { background: #0d5f59; }
        #message { font-size: 13px; margin-top: 5px; font-weight: bold; }
        .report-card { border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; margin-bottom: 10px; background: #fafafa; }
        .report-content { font-size: 14px; word-break: break-word; margin-bottom: 8px; }
        .meta { display: flex; flex-wrap: wrap; gap: 8px; font-size: 12px; align-items: center; }
        .badge { padding: 3px 8px; border-radius: 4px; color: #fff; font-weight: bold; }
        .UnderReview { background: #64748b; }
        .Suspicious { background: #d97706; }
        .ConfirmedScam { background: #dc2626; }

        .admin-bar { background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 6px; padding: 10px; margin-bottom: 20px; font-size: 13px; }
        .admin-bar form { display: flex; flex-direction: row; flex-wrap: wrap; gap: 8px; border: none; padding: 0; margin: 0; }
        .admin-bar input { flex: 1; min-width: 140px; padding: 6px 8px; font-size: 13px; border: 1px solid #ccc; border-radius: 4px; }
        .admin-bar button { padding: 6px 12px; font-size: 13px; }
        .admin-actions { margin-top: 8px; padding-top: 8px; border-top: 1px dashed #cbd5e1; display: flex; gap: 6px; flex-wrap: wrap; }
        .btn-sm { padding: 4px 8px; font-size: 12px; border-radius: 4px; border: none; cursor: pointer; color: #fff; }
        .btn-warn { background: #d97706; }
        .btn-danger { background: #dc2626; }
        .btn-dark { background: #334155; }

        .admin-bar {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 0; /* عدلناها ليتولى الفاصل المسافة */
            font-size: 13px;
        }
        .section-divider {
            border: 0;
            border-top: 2px dashed #e2e8f0;
            margin: 18px 0 28px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1> منصة الإبلاغ عن التصيد والاحتيال</h1>
        <p class="subtitle">تحقق من الروابط والرسائل المشبوهة أو أبلغ عنها لحماية الآخرين </p>

        <div style="text-align: left; margin-bottom: 10px;">
            <button type="button" id="toggleAdminBtn" class="btn-sm btn-dark" style="background: #64748b;">🔐 دخول المسؤول</button>
        </div>

        <div class="admin-bar" id="adminBar" style="display: none;">
            <form id="loginForm">
                <input type="email" id="adminEmail" placeholder="بريد المسؤول (Admin)" required>
                <input type="password" id="adminPassword" placeholder="كلمة المرور" required>
                <button type="submit" class="btn-dark">دخول</button>
            </form>
            <div id="adminStatus" style="display:none; justify-content:space-between; align-items:center;">
                <span> تم تسجيل الدخول كمسؤول (Admin)</span>
                <button type="button" id="logoutBtn" class="btn-sm btn-dark">تسجيل خروج</button>
            </div>
            <div id="loginMsg" style="font-size:12px; margin-top:4px; color:red;"></div>
        </div>

        <hr class="section-divider">

        <form id="reportForm">
            <label for="content">الرابط أو نص الرسالة المشبوهة:</label>
            <textarea id="content" placeholder="مثال: http://urgent-aid-link.test أو نص الرسالة..." required></textarea>

            <label for="type">نوع البلاغ:</label>
            <select id="type">
                <option value="link">رابط (Link)</option>
                <option value="message">رسالة نصية (Message)</option>
            </select>

            <button type="submit">إرسال وفحص البلاغ</button>
            <div id="message"></div>
        </form>

        <h2 style="font-size: 16px; margin-bottom: 10px;">أحدث البلاغات المسجلة:</h2>
        <label for="searchInput" style="font-size: 14px; font-weight: bold; display: block; margin-bottom: 6px;">تحقق من رابط أو رسالة قبل التفاعل معها:</label>
        <input type="text" id="searchInput" placeholder=" ابحث أو تحقق من رابط أو نص رسالة هنا..." style="width: 100%; box-sizing: border-box; padding: 10px; margin-bottom: 12px; border: 1px solid #cbd5e1; border-radius: 5px; font-size: 14px;">
        <div id="reportsList">جاري تحميل البلاغات...</div>
    </div>

  <script>
        const API_URL = '/api/reports';
        let allReports = [];
        let adminToken = localStorage.getItem('adminToken') || null;

        function updateAdminUI() {
            const loginForm = document.getElementById('loginForm');
            const adminStatus = document.getElementById('adminStatus');
            if (adminToken) {
                loginForm.style.display = 'none';
                adminStatus.style.display = 'flex';
            } else {
                loginForm.style.display = 'flex';
                adminStatus.style.display = 'none';
            }
            renderReports(allReports);
        }

        function statusClass(status) {
            return status.replace(/\s+/g, '');
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function renderReports(reports) {
            const list = document.getElementById('reportsList');
            if (!reports || reports.length === 0) {
                list.innerHTML = '<p>لا توجد بلاغات مطابقة لبحثك.</p>';
                return;
            }
            list.innerHTML = reports.map(r => `
                <div class="report-card">
                    <div class="report-content">${escapeHtml(r.content)}</div>
                    <div class="meta">
                        <span class="badge ${statusClass(r.status)}">${escapeHtml(r.status)}</span>
                        <span>النوع: ${r.type === 'link' ? 'رابط' : 'رسالة'}</span>
                        <span>عدد البلاغات: ${r.report_count}</span>
                    </div>
                    ${adminToken ? `
                    <div class="admin-actions">
                        <button type="button" class="btn-sm btn-warn" onclick="updateStatus(${r.id}, 'Suspicious')">تحويل لمشبوه</button>
                        <button type="button" class="btn-sm btn-danger" onclick="updateStatus(${r.id}, 'Confirmed Scam')">تأكيد احتيال</button>
                        <button type="button" class="btn-sm btn-dark" onclick="deleteReport(${r.id})">حذف البلاغ</button>
                    </div>
                    ` : ''}
                </div>
            `).join('');
        }

        async function loadReports() {
            const list = document.getElementById('reportsList');
            try {
                const res = await fetch(API_URL);
                const data = await res.json();
                allReports = data.reverse();
                renderReports(allReports);
            } catch (err) {
                list.innerHTML = '<p style="color:red;">تعذر تحميل البلاغات.</p>';
            }
        }

        async function updateStatus(id, newStatus) {
            try {
                const res = await fetch(`${API_URL}/${id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${adminToken}`
                    },
                    body: JSON.stringify({ status: newStatus })
                });
                if (res.ok) {
                    loadReports();
                } else if (res.status === 401) {
                    alert('انتهت صلاحية الجلسة، يرجى تسجيل الدخول مجدداً.');
                    logout();
                } else {
                    alert('تعذر تعديل الحالة.');
                }
            } catch (err) {
                alert('فشل الاتصال بالخادم.');
            }
        }

        async function deleteReport(id) {
            if (!confirm('هل أنت متأكد من حذف هذا البلاغ؟')) return;
            try {
                const res = await fetch(`${API_URL}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${adminToken}`
                    }
                });
                if (res.ok) {
                    loadReports();
                } else if (res.status === 401) {
                    alert('انتهت صلاحية الجلسة، يرجى تسجيل الدخول مجدداً.');
                    logout();
                } else {
                    alert('تعذر حذف البلاغ.');
                }
            } catch (err) {
                alert('فشل الاتصال بالخادم.');
            }
        }

        function logout() {
            adminToken = null;
            localStorage.removeItem('adminToken');
            updateAdminUI();
        }

        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const msg = document.getElementById('loginMsg');
            const email = document.getElementById('adminEmail').value.trim();
            const password = document.getElementById('adminPassword').value;
            msg.textContent = '';

            try {
                const res = await fetch('/api/login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ email, password })
                });
                const data = await res.json();
                if (res.ok && data.token) {
                    adminToken = data.token;
                    localStorage.setItem('adminToken', adminToken);
                    document.getElementById('loginForm').reset();
                    updateAdminUI();
                } else {
                    msg.textContent = data.message || 'بيانات الدخول غير صحيحة.';
                }
            } catch (err) {
                msg.textContent = 'فشل الاتصال بالخادم.';
            }
        });

        document.getElementById('logoutBtn').addEventListener('click', logout);

        document.getElementById('searchInput').addEventListener('input', (e) => {
            const term = e.target.value.toLowerCase().trim();
            const filtered = allReports.filter(r => r.content.toLowerCase().includes(term));
            renderReports(filtered);
        });

        document.getElementById('reportForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const msg = document.getElementById('message');
            const content = document.getElementById('content').value.trim();
            const type = document.getElementById('type').value;

            msg.style.color = '#333';
            msg.textContent = 'جاري الفحص والإرسال...';

            try {
                const res = await fetch(API_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ content, type })
                });

                if (res.ok) {
                    const newReport = await res.json();
                    msg.style.color = '#0f766e';
                    msg.textContent = `تم تسجيل البلاغ بنجاح! الحالة: ${newReport.status}`;
                    document.getElementById('reportForm').reset();
                    loadReports();
                } else {
                    msg.style.color = 'red';
                    msg.textContent = 'حدث خطأ أثناء إرسال البلاغ.';
                }
            } catch (err) {
                msg.style.color = 'red';
                msg.textContent = 'فشل الاتصال بالخادم.';
            }
        });
        const toggleAdminBtn = document.getElementById('toggleAdminBtn');
        const adminBar = document.getElementById('adminBar');

        toggleAdminBtn.addEventListener('click', () => {
            const isHidden = adminBar.style.display === 'none';
            adminBar.style.display = isHidden ? 'block' : 'none';
            toggleAdminBtn.textContent = isHidden ? 'إخفاء دخول المسؤول' : ' دخول المسؤول';
        });

        // إذا كان المسؤول مسجلاً دخول بالفعل، نظهر الشريط تلقائياً
        if (adminToken) {
            adminBar.style.display = 'block';
            toggleAdminBtn.style.display = 'none';
        }

        loadReports();
        updateAdminUI();
    </script>
</body>
</html>
