
@extends('admin.layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page-heading', 'Manajemen Pengguna')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5 class="fw-bold mb-1">Manajemen Akun</h5>
                <small class="text-muted">
                    Kelola akun User dan Administrator Cikal Barokah.
                </small>
            </div>

            <button class="btn btn-warning fw-semibold" id="btnTambah" type="button">
                + Tambah User
            </button>
        </div>
    </div>

    <div class="card-body">
        <div id="alertMessage"></div>

        <!-- Tab -->
        <ul class="nav nav-tabs mb-3">
            <li class="nav-item">
                <button class="nav-link active" id="tabUser" type="button">
                    Data User
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link" id="tabAdmin" type="button">
                    Data Administrator
                </button>
            </li>
        </ul>

        <!-- Tabel User -->
        <div id="userSection">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th width="60">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No. Telepon</th>
                            <th>Alamat</th>
                            <th>Role</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="userTableBody">
                        <tr>
                            <td colspan="7" class="text-center">
                                Memuat data User...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tabel Administrator -->
        <div id="adminSection" class="d-none">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th width="60">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Tanggal Dibuat</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="adminTableBody">
                        <tr>
                            <td colspan="6" class="text-center">
                                Memuat data Administrator...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal User -->
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="userModalTitle">Tambah User</h5>
                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
            </div>

            <form id="userForm">
                <div class="modal-body">
                    <div id="userFormErrors"></div>

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="userName" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" id="userEmail" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" class="form-control" id="userPhone" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea class="form-control" id="userAddress"
                                  rows="3" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" id="userPassword">
                        <small class="text-muted" id="userPasswordHelp">
                            Minimal 8 karakter.
                        </small>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-semibold"
                            id="userSaveButton">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Administrator -->
<div class="modal fade" id="adminModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="adminModalTitle">
                    Tambah Administrator
                </h5>
                <button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
            </div>

            <form id="adminForm">
                <div class="modal-body">
                    <div id="adminFormErrors"></div>

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="adminName" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" id="adminEmail" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" id="adminPassword">
                        <small class="text-muted" id="adminPasswordHelp">
                            Minimal 8 karakter.
                        </small>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-semibold"
                            id="adminSaveButton">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // URL dan CSRF
    const csrfToken = @json(csrf_token());

    const userDataUrl = @json(route('admin.users.data'));
    const userStoreUrl = @json(route('admin.users.store'));
    const userUpdateBase = @json(url('/admin/users/data'));

    const adminDataUrl = @json(route('admin.users.admins.data'));
    const adminStoreUrl = @json(route('admin.users.admins.store'));
    const adminUpdateBase = @json(url('/admin/users/admins/data'));

    const alertMessage = document.getElementById('alertMessage');

    let userEditingId = null;
    let adminEditingId = null;

    const userModal = new bootstrap.Modal(
        document.getElementById('userModal')
    );

    const adminModal = new bootstrap.Modal(
        document.getElementById('adminModal')
    );

    // Mengamankan teks HTML
    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    // Format tanggal Indonesia
    function formatDate(date) {
        if (!date) return '-';

        const parsedDate = new Date(date);

        if (isNaN(parsedDate.getTime())) {
            return '-';
        }

        return parsedDate.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric',
            timeZone: 'Asia/Jakarta'
        });
    }

    // Notifikasi
    function showAlert(message, type = 'success') {
        alertMessage.innerHTML = `
            <div class="alert alert-${type} alert-dismissible fade show">
                ${escapeHtml(message)}
                <button type="button" class="btn-close"
                        data-bs-dismiss="alert"></button>
            </div>
        `;
    }

    // AJAX
    async function sendRequest(url, method = 'GET', body = null) {
        const options = {
            method: method,
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        };

        if (body !== null) {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(body);
        }

        const response = await fetch(url, options);

        let result;

        try {
            result = await response.json();
        } catch {
            throw {
                message: 'Server memberikan respons yang tidak valid.'
            };
        }

        if (!response.ok) {
            throw result;
        }

        return result;
    }

    // Menampilkan error validasi
    function showErrors(element, error) {
        if (error.errors) {
            element.innerHTML = Object.values(error.errors)
                .flat()
                .map(message => `
                    <div class="alert alert-danger py-2">
                        ${escapeHtml(message)}
                    </div>
                `).join('');
        } else {
            element.innerHTML = `
                <div class="alert alert-danger py-2">
                    ${escapeHtml(error.message || 'Terjadi kesalahan.')}
                </div>
            `;
        }
    }

    // =========================
    // TAB USER DAN ADMIN
    // =========================

    const tabUser = document.getElementById('tabUser');
    const tabAdmin = document.getElementById('tabAdmin');

    const userSection = document.getElementById('userSection');
    const adminSection = document.getElementById('adminSection');

    const btnTambah = document.getElementById('btnTambah');

    tabUser.addEventListener('click', function () {
        tabUser.classList.add('active');
        tabAdmin.classList.remove('active');

        userSection.classList.remove('d-none');
        adminSection.classList.add('d-none');

        btnTambah.textContent = '+ Tambah User';

        loadUsers();
    });

    tabAdmin.addEventListener('click', function () {
        tabAdmin.classList.add('active');
        tabUser.classList.remove('active');

        adminSection.classList.remove('d-none');
        userSection.classList.add('d-none');

        btnTambah.textContent = '+ Tambah Administrator';

        loadAdmins();
    });

    // =========================
    // CRUD USER
    // =========================

    const userTableBody = document.getElementById('userTableBody');
    const userForm = document.getElementById('userForm');
    const userFormErrors = document.getElementById('userFormErrors');

    // Menampilkan User
    async function loadUsers() {
        userTableBody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center">Memuat data User...</td>
            </tr>
        `;

        try {
            const result = await sendRequest(userDataUrl);
            const users = result.data || [];

            if (users.length === 0) {
                userTableBody.innerHTML = `
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Belum ada data User.
                        </td>
                    </tr>
                `;
                return;
            }

            userTableBody.innerHTML = users.map((user, index) => `
                <tr>
                    <td>${index + 1}</td>
                    <td>${escapeHtml(user.name)}</td>
                    <td>${escapeHtml(user.email)}</td>
                    <td>${escapeHtml(user.phone)}</td>
                    <td>${escapeHtml(user.address)}</td>
                    <td>
                        <span class="badge bg-primary">
                            ${escapeHtml(user.role)}
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning btn-edit-user"
                                data-id="${Number(user.id)}">Edit</button>
                        <button class="btn btn-sm btn-danger btn-delete-user"
                                data-id="${Number(user.id)}">Hapus</button>
                    </td>
                </tr>
            `).join('');

        } catch (error) {
            userTableBody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center text-danger">
                        Gagal mengambil data User.
                    </td>
                </tr>
            `;

            showAlert(error.message || 'Gagal mengambil data User.', 'danger');
        }
    }

    // Modal User
    function openUserModal(user = null) {
        userEditingId = user ? user.id : null;

        userForm.reset();
        userFormErrors.innerHTML = '';

        document.getElementById('userModalTitle').textContent =
            user ? 'Edit User' : 'Tambah User';

        document.getElementById('userName').value = user?.name || '';
        document.getElementById('userEmail').value = user?.email || '';
        document.getElementById('userPhone').value = user?.phone || '';
        document.getElementById('userAddress').value = user?.address || '';

        document.getElementById('userPassword').required = !user;

        document.getElementById('userPasswordHelp').textContent = user
            ? 'Kosongkan jika tidak ingin mengubah password.'
            : 'Password minimal 8 karakter.';

        userModal.show();
    }

    // Tombol tambah
    btnTambah.addEventListener('click', function () {
        if (adminSection.classList.contains('d-none')) {
            openUserModal();
        } else {
            openAdminModal();
        }
    });

    // Simpan User
    userForm.addEventListener('submit', async function (event) {
        event.preventDefault();

        userFormErrors.innerHTML = '';

        const payload = {
            name: document.getElementById('userName').value,
            email: document.getElementById('userEmail').value,
            phone: document.getElementById('userPhone').value,
            address: document.getElementById('userAddress').value,
            password: document.getElementById('userPassword').value
        };

        if (userEditingId && !payload.password) {
            delete payload.password;
        }

        const button = document.getElementById('userSaveButton');

        button.disabled = true;
        button.textContent = 'Menyimpan...';

        try {
            if (userEditingId) {
                await sendRequest(
                    `${userUpdateBase}/${userEditingId}`,
                    'PUT',
                    payload
                );

                showAlert('Data User berhasil diperbarui.');
            } else {
                await sendRequest(userStoreUrl, 'POST', payload);

                showAlert('User berhasil ditambahkan.');
            }

            userModal.hide();

            await loadUsers();

        } catch (error) {
            showErrors(userFormErrors, error);
        } finally {
            button.disabled = false;
            button.textContent = 'Simpan';
        }
    });

    // Edit dan Hapus User
    userTableBody.addEventListener('click', async function (event) {

        const editButton = event.target.closest('.btn-edit-user');
        const deleteButton = event.target.closest('.btn-delete-user');

        if (editButton) {
            try {
                const result = await sendRequest(userDataUrl);

                const user = (result.data || []).find(
                    item => Number(item.id) === Number(editButton.dataset.id)
                );

                if (!user) {
                    showAlert('Data User tidak ditemukan.', 'danger');
                    return;
                }

                openUserModal(user);

            } catch (error) {
                showAlert(error.message || 'Gagal mengambil data User.', 'danger');
            }
        }

        if (deleteButton) {
            if (!confirm('Yakin ingin menghapus User ini?')) {
                return;
            }

            try {
                const result = await sendRequest(
                    `${userUpdateBase}/${deleteButton.dataset.id}`,
                    'DELETE'
                );

                showAlert(result.message || 'User berhasil dihapus.');

                await loadUsers();

            } catch (error) {
                showAlert(error.message || 'Gagal menghapus User.', 'danger');
            }
        }
    });

    // =========================
    // CRUD ADMINISTRATOR
    // =========================

    const adminTableBody = document.getElementById('adminTableBody');
    const adminForm = document.getElementById('adminForm');
    const adminFormErrors = document.getElementById('adminFormErrors');

    // Menampilkan Administrator
    async function loadAdmins() {
        adminTableBody.innerHTML = `
            <tr>
                <td colspan="6" class="text-center">
                    Memuat data Administrator...
                </td>
            </tr>
        `;

        try {
            const result = await sendRequest(adminDataUrl);
            const admins = result.data || [];

            if (admins.length === 0) {
                adminTableBody.innerHTML = `
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Belum ada Administrator.
                        </td>
                    </tr>
                `;
                return;
            }

            adminTableBody.innerHTML = admins.map((admin, index) => `
                <tr>
                    <td>${index + 1}</td>
                    <td>${escapeHtml(admin.name)}</td>
                    <td>${escapeHtml(admin.email)}</td>
                    <td>
                        <span class="badge bg-dark">
                            ${escapeHtml(admin.role)}
                        </span>
                    </td>
                    <td>${formatDate(admin.created_at)}</td>
                    <td>
                        <button class="btn btn-sm btn-warning btn-edit-admin"
                                data-id="${Number(admin.id)}">Edit</button>
                        <button class="btn btn-sm btn-danger btn-delete-admin"
                                data-id="${Number(admin.id)}">Hapus</button>
                    </td>
                </tr>
            `).join('');

        } catch (error) {
            adminTableBody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-danger">
                        Gagal mengambil data Administrator.
                    </td>
                </tr>
            `;

            showAlert(
                error.message || 'Gagal mengambil data Administrator.',
                'danger'
            );
        }
    }

    // Modal Administrator
    function openAdminModal(admin = null) {
        adminEditingId = admin ? admin.id : null;

        adminForm.reset();
        adminFormErrors.innerHTML = '';

        document.getElementById('adminModalTitle').textContent =
            admin ? 'Edit Administrator' : 'Tambah Administrator';

        document.getElementById('adminName').value = admin?.name || '';
        document.getElementById('adminEmail').value = admin?.email || '';

        document.getElementById('adminPassword').required = !admin;

        document.getElementById('adminPasswordHelp').textContent = admin
            ? 'Kosongkan jika tidak ingin mengubah password.'
            : 'Password minimal 8 karakter.';

        adminModal.show();
    }

    // Simpan Administrator
    adminForm.addEventListener('submit', async function (event) {
        event.preventDefault();

        adminFormErrors.innerHTML = '';

        const payload = {
            name: document.getElementById('adminName').value,
            email: document.getElementById('adminEmail').value,
            password: document.getElementById('adminPassword').value
        };

        if (adminEditingId && !payload.password) {
            delete payload.password;
        }

        const button = document.getElementById('adminSaveButton');

        button.disabled = true;
        button.textContent = 'Menyimpan...';

        try {
            if (adminEditingId) {
                await sendRequest(
                    `${adminUpdateBase}/${adminEditingId}`,
                    'PUT',
                    payload
                );

                showAlert('Data Administrator berhasil diperbarui.');
            } else {
                await sendRequest(adminStoreUrl, 'POST', payload);

                showAlert('Administrator berhasil ditambahkan.');
            }

            adminModal.hide();

            await loadAdmins();

        } catch (error) {
            showErrors(adminFormErrors, error);
        } finally {
            button.disabled = false;
            button.textContent = 'Simpan';
        }
    });

    // Edit dan Hapus Administrator
    adminTableBody.addEventListener('click', async function (event) {

        const editButton = event.target.closest('.btn-edit-admin');
        const deleteButton = event.target.closest('.btn-delete-admin');

        if (editButton) {
            try {
                const result = await sendRequest(adminDataUrl);

                const admin = (result.data || []).find(
                    item => Number(item.id) === Number(editButton.dataset.id)
                );

                if (!admin) {
                    showAlert('Administrator tidak ditemukan.', 'danger');
                    return;
                }

                openAdminModal(admin);

            } catch (error) {
                showAlert(
                    error.message || 'Gagal mengambil data Administrator.',
                    'danger'
                );
            }
        }

        if (deleteButton) {
            if (!confirm('Yakin ingin menghapus Administrator ini?')) {
                return;
            }

            try {
                const result = await sendRequest(
                    `${adminUpdateBase}/${deleteButton.dataset.id}`,
                    'DELETE'
                );

                showAlert(result.message || 'Administrator berhasil dihapus.');

                await loadAdmins();

            } catch (error) {
                showAlert(
                    error.message || 'Gagal menghapus Administrator.',
                    'danger'
                );
            }
        }
    });

    // Memuat data pertama kali
    loadUsers();

});
</script>
@endpush
