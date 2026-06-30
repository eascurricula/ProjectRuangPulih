// ============================================
// RUANG PULIH - JAVASCRIPT
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Ruang Pulih - JavaScript Loaded!');

    // ============================================
    // 1. VALIDASI FORM
    // ============================================

    // Validasi form curhat
    const formCurhat = document.querySelector('form[action*="curhat.php"]');
    if (formCurhat) {
        formCurhat.addEventListener('submit', function(e) {
            const textarea = this.querySelector('textarea[name="isi_curhat"]');
            if (textarea && textarea.value.trim().length < 10) {
                e.preventDefault();
                showNotification('Curhat minimal 10 karakter!', 'error');
                textarea.focus();
                textarea.style.borderColor = '#EF4444';
                setTimeout(() => {
                    textarea.style.borderColor = '';
                }, 3000);
            }
        });
    }

    // Validasi form mood
    const formMood = document.querySelector('form[action*="moodtracker.php"]');
    if (formMood) {
        formMood.addEventListener('submit', function(e) {
            const selected = this.querySelector('input[name="mood"]:checked');
            if (!selected) {
                e.preventDefault();
                showNotification('Pilih mood kamu dulu ya! 😊', 'warning');
            }
        });
    }

    // Validasi form login
    const formLogin = document.querySelector('form[action*="login.php"]');
    if (formLogin) {
        formLogin.addEventListener('submit', function(e) {
            const email = this.querySelector('input[name="email"]');
            const password = this.querySelector('input[name="password"]');
            
            if (email && !email.value.trim()) {
                e.preventDefault();
                showNotification('Email wajib diisi!', 'error');
                email.focus();
                return;
            }
            
            if (password && !password.value.trim()) {
                e.preventDefault();
                showNotification('Password wajib diisi!', 'error');
                password.focus();
                return;
            }
            
            // Validasi format email
            if (email && !isValidEmail(email.value.trim())) {
                e.preventDefault();
                showNotification('Format email tidak valid!', 'error');
                email.focus();
                return;
            }
        });
    }

    // Validasi form register
    const formRegister = document.querySelector('form[action*="register.php"]');
    if (formRegister) {
        formRegister.addEventListener('submit', function(e) {
            const nama = this.querySelector('input[name="nama"]');
            const email = this.querySelector('input[name="email"]');
            const password = this.querySelector('input[name="password"]');
            
            if (nama && nama.value.trim().length < 3) {
                e.preventDefault();
                showNotification('Nama minimal 3 karakter!', 'error');
                nama.focus();
                return;
            }
            
            if (email && !isValidEmail(email.value.trim())) {
                e.preventDefault();
                showNotification('Format email tidak valid!', 'error');
                email.focus();
                return;
            }
            
            if (password && password.value.trim().length < 6) {
                e.preventDefault();
                showNotification('Password minimal 6 karakter!', 'error');
                password.focus();
                return;
            }
        });
    }

    // Validasi form profil
    const formProfil = document.querySelector('form[action*="profil.php"]');
    if (formProfil) {
        formProfil.addEventListener('submit', function(e) {
            const nama = this.querySelector('input[name="nama"]');
            const email = this.querySelector('input[name="email"]');
            
            if (nama && nama.value.trim().length < 3) {
                e.preventDefault();
                showNotification('Nama minimal 3 karakter!', 'error');
                nama.focus();
                return;
            }
            
            if (email && !isValidEmail(email.value.trim())) {
                e.preventDefault();
                showNotification('Format email tidak valid!', 'error');
                email.focus();
                return;
            }
        });
    }

    // Validasi ganti password
    const formGantiPassword = document.querySelector('form[action*="profil.php"]');
    if (formGantiPassword) {
        const passwordSubmit = formGantiPassword.querySelector('button[name="ganti_password"]');
        if (passwordSubmit) {
            formGantiPassword.addEventListener('submit', function(e) {
                // Cek apakah ini form ganti password
                const passwordLama = this.querySelector('input[name="password_lama"]');
                const passwordBaru = this.querySelector('input[name="password_baru"]');
                const konfirmasi = this.querySelector('input[name="konfirmasi_password"]');
                
                if (passwordLama && passwordBaru && konfirmasi) {
                    if (passwordBaru.value.trim().length < 6) {
                        e.preventDefault();
                        showNotification('Password baru minimal 6 karakter!', 'error');
                        passwordBaru.focus();
                        return;
                    }
                    
                    if (passwordBaru.value.trim() !== konfirmasi.value.trim()) {
                        e.preventDefault();
                        showNotification('Password baru dan konfirmasi tidak cocok!', 'error');
                        konfirmasi.focus();
                        return;
                    }
                }
            });
        }
    }

    // ============================================
    // 2. FUNGSI UTILITY
    // ============================================

    // Validasi email
    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }

    // ============================================
    // 3. NOTIFIKASI
    // ============================================

    function showNotification(message, type = 'success') {
        const colors = {
            success: '#10B981',
            error: '#EF4444',
            warning: '#F59E0B',
            info: '#3B82F6'
        };

        const icons = {
            success: '✅',
            error: '❌',
            warning: '⚠️',
            info: 'ℹ️'
        };

        // Hapus notifikasi lama
        const oldNotification = document.querySelector('.custom-notification');
        if (oldNotification) {
            oldNotification.remove();
        }

        const notification = document.createElement('div');
        notification.className = 'custom-notification';
        notification.innerHTML = `${icons[type] || 'ℹ️'} ${message}`;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            background: ${colors[type] || colors.info};
            color: white;
            border-radius: 12px;
            font-weight: bold;
            z-index: 9999;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            animation: slideInRight 0.5s ease;
            max-width: 400px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        `;
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.5s ease';
            setTimeout(() => notification.remove(), 500);
        }, 3000);
    }

    // ============================================
    // 4. KONFIRMASI HAPUS
    // ============================================

    document.addEventListener('click', function(e) {
        const deleteBtn = e.target.closest('.delete-btn, .btn-delete');
        if (deleteBtn) {
            const message = deleteBtn.getAttribute('data-confirm') || 'Yakin ingin menghapus data ini?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        }
    });

    // ============================================
    // 5. FILTER & SEARCH (OTOMATIS)
    // ============================================

    // Search otomatis untuk semua tabel
    const searchInputs = document.querySelectorAll('.search-box input[type="text"]');
    searchInputs.forEach(input => {
        input.addEventListener('keyup', function() {
            const search = this.value.toLowerCase();
            const table = this.closest('.container').querySelector('table tbody');
            if (!table) return;

            const rows = table.querySelectorAll('tr');
            let visibleCount = 0;

            rows.forEach(row => {
                const searchText = row.getAttribute('data-search') || '';
                if (searchText.includes(search)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Update total jika ada
            const totalEl = this.closest('.container').querySelector('.total-data');
            if (totalEl) {
                const total = rows.length;
                totalEl.textContent = `Menampilkan ${visibleCount} dari total ${total}`;
            }
        });
    });

    // ============================================
    // 6. MOOD OPTION SELECTOR
    // ============================================

    document.querySelectorAll('.mood-option').forEach(option => {
        option.addEventListener('click', function() {
            document.querySelectorAll('.mood-option').forEach(opt => {
                opt.classList.remove('selected');
            });
            this.classList.add('selected');
            const radio = this.querySelector('input[type="radio"]');
            if (radio) {
                radio.checked = true;
            }
        });
    });

    // ============================================
    // 7. AUTO CLOSE ALERT
    // ============================================

    const alerts = document.querySelectorAll('.alert, .alert-success, .alert-error, .alert-warning');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.remove();
                }
            }, 500);
        }, 4000);
    });

    // ============================================
    // 8. TOGGLE MENU MOBILE
    // ============================================

    window.toggleMenu = function() {
        const menu = document.querySelector('.nav-menu, .mobile-menu');
        if (menu) {
            menu.classList.toggle('active');
            const isOpen = menu.classList.contains('active');
            const btn = document.querySelector('.menu-toggle');
            if (btn) {
                btn.textContent = isOpen ? '✕' : '☰';
            }
        }
    };

    // ============================================
    // 9. DARK MODE
    // ============================================

    // Cek preferensi dark mode dari localStorage
    if (localStorage.getItem('darkMode') === 'true') {
        document.body.classList.add('dark-mode');
    }

    window.toggleDarkMode = function() {
        document.body.classList.toggle('dark-mode');
        const isDark = document.body.classList.contains('dark-mode');
        localStorage.setItem('darkMode', isDark);
        showNotification(isDark ? '🌙 Dark Mode Aktif' : '☀️ Light Mode Aktif', 'info');
    };

    // ============================================
    // 10. SCROLL TO TOP BUTTON
    // ============================================

    // Buat tombol scroll to top
    const scrollBtn = document.createElement('button');
    scrollBtn.innerHTML = '⬆';
    scrollBtn.style.cssText = `
        position: fixed;
        bottom: 30px;
        right: 30px;
        padding: 12px 16px;
        background: #8B5CF6;
        color: white;
        border: none;
        border-radius: 50%;
        font-size: 20px;
        cursor: pointer;
        z-index: 999;
        box-shadow: 0 4px 15px rgba(139, 92, 246, 0.4);
        transition: all 0.3s;
        display: none;
    `;
    scrollBtn.addEventListener('mouseenter', function() {
        this.style.transform = 'scale(1.1)';
    });
    scrollBtn.addEventListener('mouseleave', function() {
        this.style.transform = 'scale(1)';
    });
    scrollBtn.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    document.body.appendChild(scrollBtn);

    // Tampilkan tombol saat scroll
    window.addEventListener('scroll', function() {
        if (window.scrollY > 300) {
            scrollBtn.style.display = 'block';
        } else {
            scrollBtn.style.display = 'none';
        }
    });

    // ============================================
    // 11. KEYBOARD SHORTCUTS
    // ============================================

    document.addEventListener('keydown', function(e) {
        // Ctrl + Enter untuk submit form
        if (e.ctrlKey && e.key === 'Enter') {
            const form = document.querySelector('form');
            if (form) {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.click();
                }
            }
        }

        // Escape untuk close modal/notifikasi
        if (e.key === 'Escape') {
            const notif = document.querySelector('.custom-notification');
            if (notif) {
                notif.remove();
            }
        }
    });

    // ============================================
    // 12. CHARACTER COUNTER
    // ============================================

    document.querySelectorAll('textarea[maxlength]').forEach(textarea => {
        const max = parseInt(textarea.getAttribute('maxlength'));
        const counter = document.createElement('span');
        counter.style.cssText = `
            display: block;
            text-align: right;
            color: #888;
            font-size: 12px;
            margin-top: 5px;
        `;
        counter.textContent = `0 / ${max}`;
        textarea.parentNode.insertBefore(counter, textarea.nextSibling);

        textarea.addEventListener('input', function() {
            const length = this.value.length;
            counter.textContent = `${length} / ${max}`;
            if (length > max * 0.9) {
                counter.style.color = '#F59E0B';
            } else {
                counter.style.color = '#888';
            }
            if (length >= max) {
                counter.style.color = '#EF4444';
            }
        });
    });

    // ============================================
    // 13. PRINT DATA (Untuk Admin)
    // ============================================

    window.printTable = function() {
        const table = document.querySelector('table');
        if (table) {
            const win = window.open('', '_blank');
            win.document.write(`
                <html>
                    <head>
                        <title>Print Data</title>
                        <style>
                            body { font-family: Arial, sans-serif; padding: 20px; }
                            table { width: 100%; border-collapse: collapse; }
                            th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
                            th { background: #f0f0f0; }
                            h2 { text-align: center; }
                        </style>
                    </head>
                    <body>
                        <h2>Ruang Pulih - Data</h2>
                        ${table.outerHTML}
                        <p style="text-align: center; margin-top: 20px; color: #888;">
                            Dicetak pada: ${new Date().toLocaleString()}
                        </p>
                    </body>
                </html>
            `);
            win.document.close();
            win.print();
        }
    };

    // ============================================
    // 14. EXPORT TO CSV (Untuk Admin)
    // ============================================

    window.exportCSV = function() {
        const table = document.querySelector('table');
        if (!table) return;

        const rows = table.querySelectorAll('tr');
        let csv = [];
        
        rows.forEach(row => {
            const cols = row.querySelectorAll('td, th');
            const rowData = [];
            cols.forEach(col => {
                let text = col.textContent.trim();
                // Hapus emoji dan karakter khusus
                text = text.replace(/[^\w\s,.@-]/g, '').trim();
                rowData.push(`"${text}"`);
            });
            csv.push(rowData.join(','));
        });

        const csvContent = csv.join('\n');
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = `data_${new Date().toISOString().slice(0,10)}.csv`;
        link.click();
        showNotification('Data berhasil diexport! 📊', 'success');
    };

    console.log('✅ Ruang Pulih - All features loaded!');
});

// ============================================
// CSS ANIMATIONS (ditambahkan ke head)
// ============================================

const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }

    /* Dark Mode */
    .dark-mode {
        background: #0f0f1a !important;
        color: #e0e0e0 !important;
    }

    .dark-mode .container {
        background: #1a1a2e !important;
        border-color: #333 !important;
    }

    .dark-mode .header,
    .dark-mode .card,
    .dark-mode .section,
    .dark-mode .mood-form,
    .dark-mode .form-curhat,
    .dark-mode .mood-today {
        background: #1a1a2e !important;
        border-color: #333 !important;
    }

    .dark-mode .header h1,
    .dark-mode .card h3,
    .dark-mode .section h3 {
        color: #8B5CF6 !important;
    }

    .dark-mode .header .user-info,
    .dark-mode .card .item .meta {
        color: #888 !important;
    }

    .dark-mode .header .user-info strong {
        color: #fff !important;
    }

    .dark-mode .curhat-item,
    .dark-mode .mood-item,
    .dark-mode .mood-history-item {
        background: #252540 !important;
        border-color: #333 !important;
    }

    .dark-mode .curhat-item .isi,
    .dark-mode .mood-item .mood-display .label {
        color: #ddd !important;
    }

    .dark-mode .stat-card,
    .dark-mode .menu-item {
        background: rgba(255,255,255,0.05) !important;
    }

    .dark-mode .search-box input {
        background: #1a1a2e !important;
        color: #fff !important;
        border-color: #333 !important;
    }

    .dark-mode .mood-option {
        border-color: #333 !important;
        background: #252540 !important;
    }

    .dark-mode .mood-option:hover {
        border-color: #8B5CF6 !important;
        background: #2d2d50 !important;
    }

    .dark-mode .mood-option.selected {
        border-color: #8B5CF6 !important;
        background: #2d2d50 !important;
    }

    .dark-mode .form-group input {
        background: #252540 !important;
        color: #fff !important;
        border-color: #333 !important;
    }

    .dark-mode .form-group input:focus {
        border-color: #8B5CF6 !important;
    }

    .dark-mode .form-group label {
        color: #aaa !important;
    }

    .dark-mode .mood-form textarea,
    .dark-mode .form-curhat textarea {
        background: #252540 !important;
        color: #fff !important;
        border-color: #333 !important;
    }

    .dark-mode .mood-form textarea:focus,
    .dark-mode .form-curhat textarea:focus {
        border-color: #8B5CF6 !important;
    }

    .dark-mode .table-wrapper table {
        color: #ddd !important;
    }

    .dark-mode .table-wrapper table th {
        background: rgba(139, 92, 246, 0.2) !important;
        color: #fff !important;
    }

    .dark-mode .table-wrapper table td {
        border-color: #333 !important;
    }

    .dark-mode .table-wrapper table tr:hover {
        background: rgba(255,255,255,0.05) !important;
    }

    .dark-mode .total-data {
        color: #888 !important;
    }

    .dark-mode .empty-message {
        color: #666 !important;
    }

    .dark-mode .btn-back {
        background: rgba(255,255,255,0.1) !important;
        color: #fff !important;
    }

    .dark-mode .btn-back:hover {
        background: rgba(255,255,255,0.2) !important;
    }

    .dark-mode .badge-user {
        background: #34D399 !important;
        color: #1a1a2e !important;
    }

    .dark-mode .badge-admin {
        background: #8B5CF6 !important;
        color: #fff !important;
    }

    .dark-mode .badge-normal { background: #34D399 !important; color: #1a1a2e !important; }
    .dark-mode .badge-ringan { background: #FCD34D !important; color: #1a1a2e !important; }
    .dark-mode .badge-sedang { background: #F59E0B !important; color: #fff !important; }
    .dark-mode .badge-berat { background: #EF4444 !important; color: #fff !important; }

    .dark-mode .stat-item {
        background: #252540 !important;
        border-color: #333 !important;
    }

    .dark-mode .stat-item .number {
        color: #8B5CF6 !important;
    }

    .dark-mode .stat-item .label {
        color: #888 !important;
    }

    .dark-mode .profile-avatar .name {
        color: #8B5CF6 !important;
    }

    .dark-mode .profile-avatar .role {
        color: #aaa !important;
    }

    .dark-mode .info-text {
        color: #666 !important;
    }

    /* Scroll to top button dark mode */
    .dark-mode .scroll-top-btn {
        background: #8B5CF6 !important;
    }
`;
document.head.appendChild(style);