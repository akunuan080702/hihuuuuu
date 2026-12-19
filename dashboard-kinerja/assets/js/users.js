/**
 * Profil, Ganti Password, Manajemen User & Audit Log
 */
(function () {
    'use strict';

    let userModal = null;
    let currentUserId = null;

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    }

    function escapeHtml(val) {
        return String(val ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function showStatus(type, msg) {
        const el = document.getElementById('statusAlert');
        if (!el) return;
        el.className = `alert alert-${type}`;
        el.textContent = msg;
        el.classList.remove('d-none');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    async function postUsersApi(payload) {
        const res = await fetch('api/users.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-Token': getCsrfToken()
            },
            body: JSON.stringify(payload)
        });
        const json = await res.json();
        if (!res.ok || json.status !== 'success') {
            throw new Error(json.message || 'Operasi gagal.');
        }
        return json;
    }

    async function loadUsersData() {
        try {
            const res = await fetch('api/users.php', { headers: { Accept: 'application/json' } });
            const json = await res.json();
            if (!res.ok || json.status !== 'success') {
                throw new Error(json.message || 'Gagal memuat data user.');
            }

            currentUserId = Number(json.data.current_user?.id || 0);

            const usersTbody = document.querySelector('#tableUsers tbody');
            if (usersTbody) {
                usersTbody.innerHTML = json.data.users.map((u) => {
                    const roleBadge = u.role === 'admin'
                        ? '<span class="badge bg-primary">Admin</span>'
                        : '<span class="badge bg-secondary">Viewer</span>';
                    const delDisabled = Number(u.id) === currentUserId ? 'disabled title="Tidak dapat menghapus akun sendiri"' : '';
                    return `
                        <tr>
                            <td class="fw-semibold">${escapeHtml(u.username)}</td>
                            <td>${escapeHtml(u.nama_lengkap)}</td>
                            <td class="text-center">${roleBadge}</td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 js-edit-user"
                                        data-id="${u.id}"
                                        data-username="${escapeHtml(u.username)}"
                                        data-nama="${escapeHtml(u.nama_lengkap)}"
                                        data-role="${escapeHtml(u.role)}" title="Edit / Reset Password">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 js-del-user"
                                        data-id="${u.id}" data-username="${escapeHtml(u.username)}" ${delDisabled} title="Hapus User">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                }).join('');
            }

            const logsTbody = document.querySelector('#tableAuditLogs tbody');
            if (logsTbody) {
                logsTbody.innerHTML = json.data.audit_logs.length > 0
                    ? json.data.audit_logs.map((l) => `
                        <tr>
                            <td class="text-nowrap">${escapeHtml(l.created_at)}</td>
                            <td class="fw-semibold">${escapeHtml(l.username)}</td>
                            <td><span class="badge bg-info text-dark">${escapeHtml(l.action)}</span></td>
                            <td>${escapeHtml(l.section)}</td>
                            <td>${escapeHtml(l.satker_kode || '-')}</td>
                            <td>${escapeHtml(l.tahun || '-')}</td>
                            <td>${escapeHtml(l.detail)}</td>
                        </tr>
                    `).join('')
                    : '<tr><td colspan="7" class="text-center text-muted">Belum ada catatan aktivitas.</td></tr>';
            }
        } catch (err) {
            showStatus('danger', err.message);
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const modalEl = document.getElementById('userModal');
        if (modalEl && typeof bootstrap !== 'undefined') {
            userModal = new bootstrap.Modal(modalEl);
        }

        const pwdForm = document.getElementById('formChangePassword');
        if (pwdForm) {
            pwdForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const oldPassword = document.getElementById('oldPassword').value;
                const newPassword = document.getElementById('newPassword').value;
                const confirmPassword = document.getElementById('confirmPassword').value;

                if (newPassword !== confirmPassword) {
                    showStatus('danger', 'Konfirmasi password baru tidak cocok.');
                    return;
                }

                try {
                    const res = await postUsersApi({
                        action: 'change_my_password',
                        old_password: oldPassword,
                        new_password: newPassword
                    });
                    pwdForm.reset();
                    showStatus('success', res.message);
                    loadUsersData();
                } catch (err) {
                    showStatus('danger', err.message);
                }
            });
        }

        const btnAdd = document.getElementById('btnOpenAddUser');
        if (btnAdd && userModal) {
            btnAdd.addEventListener('click', () => {
                document.getElementById('userModalTitle').textContent = 'Tambah User Baru';
                document.getElementById('usrId').value = '';
                document.getElementById('usrUsername').value = '';
                document.getElementById('usrUsername').readOnly = false;
                document.getElementById('usrNama').value = '';
                document.getElementById('usrRole').value = 'viewer';
                document.getElementById('usrPassword').value = '';
                document.getElementById('usrPassword').required = true;
                document.getElementById('usrPwdLabel').textContent = 'Password (min. 6 karakter)';
                userModal.show();
            });
        }

        const saveUserForm = document.getElementById('formSaveUser');
        if (saveUserForm && userModal) {
            saveUserForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const id = document.getElementById('usrId').value;
                const payload = {
                    action: id ? 'update_user' : 'create_user',
                    id: id ? Number(id) : undefined,
                    username: document.getElementById('usrUsername').value,
                    nama_lengkap: document.getElementById('usrNama').value,
                    role: document.getElementById('usrRole').value,
                    password: document.getElementById('usrPassword').value
                };
                try {
                    const res = await postUsersApi(payload);
                    userModal.hide();
                    showStatus('success', res.message);
                    loadUsersData();
                } catch (err) {
                    showStatus('danger', err.message);
                }
            });
        }

        document.addEventListener('click', async (e) => {
            const editBtn = e.target.closest('.js-edit-user');
            if (editBtn && userModal) {
                document.getElementById('userModalTitle').textContent = `Edit User: ${editBtn.dataset.username}`;
                document.getElementById('usrId').value = editBtn.dataset.id;
                document.getElementById('usrUsername').value = editBtn.dataset.username;
                document.getElementById('usrUsername').readOnly = true;
                document.getElementById('usrNama').value = editBtn.dataset.nama;
                document.getElementById('usrRole').value = editBtn.dataset.role;
                document.getElementById('usrPassword').value = '';
                document.getElementById('usrPassword').required = false;
                document.getElementById('usrPwdLabel').textContent = 'Password Baru (kosongkan jika tidak diubah)';
                userModal.show();
                return;
            }

            const delBtn = e.target.closest('.js-del-user');
            if (delBtn && !delBtn.disabled) {
                if (!confirm(`Yakin ingin menghapus user "${delBtn.dataset.username}"?`)) return;
                try {
                    const res = await postUsersApi({
                        action: 'delete_user',
                        id: Number(delBtn.dataset.id)
                    });
                    showStatus('success', res.message);
                    loadUsersData();
                } catch (err) {
                    showStatus('danger', err.message);
                }
            }
        });

        const btnReload = document.getElementById('btnReloadUsers');
        if (btnReload) {
            btnReload.addEventListener('click', loadUsersData);
        }

        loadUsersData();
    });
})();
