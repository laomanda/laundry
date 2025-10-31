@extends('layouts.panel')

@section('title', 'Manajemen Outlet')

@section('page-title', 'Manajemen Outlet')
@section('page-subtitle', 'Kelola semua data cabang outlet Anda.')

@section('content')
<div class="card bg-light shadow-lg rounded-2xl">
    <div class="card-header bg-transparent border-b border-gray-200 px-6 py-4 flex justify-between items-center">
        <h3 class="font-poppins font-semibold text-lg text-dark">Daftar Outlet</h3>
        <button id="add-outlet-btn" class="btn bg-primary hover:bg-opacity-90 text-light font-bold py-2 px-4 rounded-lg flex items-center">
            <i class="fas fa-plus mr-2"></i>
            Tambah Outlet
        </button>
    </div>
    <div class="card-body p-6">
        <!-- Search Bar -->
        <div class="mb-4">
            <input type="text" id="search-input" class="w-full md:w-1/3 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary" placeholder="Cari berdasarkan nama outlet...">
        </div>

        <!-- Tabel Data -->
        <div class="overflow-x-auto">
            <table class="w-full table-auto">
                <thead>
                    <tr class="bg-gray-100 text-left text-sm font-semibold text-gray-600">
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Nama Outlet</th>
                        <th class="px-4 py-3">Alamat</th>
                        <th class="px-4 py-3">Telepon</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="outlet-table-body" class="text-sm">
                    <tr><td colspan="5" class="text-center py-8"><div class="text-gray-500">Memuat data...</div></td></tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div id="pagination-links" class="mt-6">
            <!-- Link pagination akan diisi oleh JavaScript di sini -->
        </div>
    </div>
</div>

<!-- Modal untuk Tambah/Edit Outlet (Versi Premium & Ringkas) -->
<div id="outlet-modal" class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm flex items-center justify-center hidden z-50 p-4">
    <div class="bg-light p-6 rounded-2xl shadow-2xl w-full max-w-md mx-auto animate-fade-in-down">
        <!-- Modal Header -->
        <div class="flex justify-between items-center mb-4 pb-3 border-b">
            <h2 id="modal-title" class="font-poppins text-xl font-bold text-dark">Tambah Outlet Baru</h2>
            <button id="close-modal-btn" class="text-gray-400 hover:text-red-500 transition duration-300">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <!-- Modal Body -->
        <form id="outlet-form">
            @csrf
            <input type="hidden" id="outlet-id" name="id">
            <div class="space-y-3">
                <div>
                    <label for="name" class="block text-xs font-bold text-gray-700 mb-1">Nama Outlet</label>
                    <input type="text" id="name" name="name" class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary transition" required>
                    <div id="name-error" class="text-red-500 text-xs mt-1"></div>
                </div>
                <div>
                    <label for="alamat" class="block text-xs font-bold text-gray-700 mb-1">Alamat Lengkap</label>
                    <textarea id="alamat" name="alamat" rows="3" class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary transition" required></textarea>
                    <div id="alamat-error" class="text-red-500 text-xs mt-1"></div>
                </div>
                <div>
                    <label for="tlp" class="block text-xs font-bold text-gray-700 mb-1">Nomor Telepon</label>
                    <input type="text" id="tlp" name="tlp" class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary transition" required>
                    <div id="tlp-error" class="text-red-500 text-xs mt-1"></div>
                </div>
            </div>
            <!-- Modal Footer -->
            <div class="flex justify-end mt-6 pt-4 border-t">
                <button type="button" id="cancel-btn" class="btn bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-lg mr-2 transition">Batal</button>
                <button type="submit" id="save-btn" class="btn bg-primary hover:bg-opacity-90 text-light font-bold py-2 px-4 rounded-lg transition">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // --- DEKLARASI ELEMEN ---
        const addOutletBtn = document.getElementById('add-outlet-btn');
        const outletModal = document.getElementById('outlet-modal');
        const closeModalBtn = document.getElementById('close-modal-btn');
        const cancelBtn = document.getElementById('cancel-btn');
        const outletForm = document.getElementById('outlet-form');
        const modalTitle = document.getElementById('modal-title');
        const saveBtn = document.getElementById('save-btn');
        const outletTableBody = document.getElementById('outlet-table-body');
        const paginationLinks = document.getElementById('pagination-links');
        const searchInput = document.getElementById('search-input');

        let editMode = false;
        let currentOutletId = null;
        let searchTimeout;

        // --- FUNGSI NOTIFIKASI ---
        const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true, didOpen: (toast) => { toast.addEventListener('mouseenter', Swal.stopTimer); toast.addEventListener('mouseleave', Swal.resumeTimer); }});
        const showSuccessToast = (message) => { Toast.fire({ icon: 'success', title: message }); };
        const showErrorAlert = (message) => { Swal.fire({ icon: 'error', title: 'Oops...', text: message, }); };

        // --- FUNGSI-FUNGSI UTAMA ---
        const fetchOutlets = async (url = '{{ route("admin.outlets.index") }}') => {
            outletTableBody.innerHTML = `<tr><td colspan="5" class="text-center py-8">Memuat data...</td></tr>`;
            try {
                const response = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                const result = await response.json();
                renderTable(result);
                renderPagination(result);
            } catch (error) {
                outletTableBody.innerHTML = `<tr><td colspan="5" class="text-center py-8">Gagal memuat data.</td></tr>`;
            }
        };

        const renderTable = (data) => {
            outletTableBody.innerHTML = '';
            if (data.data.length === 0) {
                outletTableBody.innerHTML = `<tr><td colspan="5" class="text-center py-8">Tidak ada data ditemukan.</td></tr>`;
                return;
            }
            data.data.forEach((outlet, index) => {
                const row = `
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-3">${data.from + index}</td>
                        <td class="px-4 py-3 font-semibold text-dark">${outlet.name}</td>
                        <td class="px-4 py-3">${outlet.alamat}</td>
                        <td class="px-4 py-3">${outlet.tlp}</td>
                        <td class="px-4 py-3 text-center">
                            <button class="edit-btn text-secondary hover:text-yellow-700 p-1" data-id="${outlet.id}" title="Edit"><i class="fas fa-edit"></i></button>
                            <button class="delete-btn text-red-500 hover:text-red-700 p-1 ml-4" data-id="${outlet.id}" title="Hapus"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                `;
                outletTableBody.innerHTML += row;
            });
        };

        const renderPagination = (data) => {
            paginationLinks.innerHTML = '';
            if (data.links && Array.isArray(data.links)) {
                data.links.forEach(link => {
                    const label = new DOMParser().parseFromString(link.label, 'text/html').body.textContent;
                    paginationLinks.innerHTML += `<button class="px-3 py-1 border rounded-md text-sm transition mx-1 ${link.active ? 'bg-primary text-light border-primary' : 'bg-light hover:bg-gray-100'} ${!link.url ? 'cursor-not-allowed opacity-50' : ''}" data-url="${link.url}" ${!link.url ? 'disabled' : ''}>${label}</button>`;
                });
            }
        };

        const openModal = (isEdit = false, outlet = null) => {
            editMode = isEdit;
            outletForm.reset();
            clearErrors();
            if (isEdit && outlet) {
                modalTitle.textContent = 'Edit Outlet';
                document.getElementById('outlet-id').value = outlet.id;
                document.getElementById('name').value = outlet.name;
                document.getElementById('alamat').value = outlet.alamat;
                document.getElementById('tlp').value = outlet.tlp;
                currentOutletId = outlet.id;
            } else {
                modalTitle.textContent = 'Tambah Outlet Baru';
                currentOutletId = null;
            }
            outletModal.classList.remove('hidden');
        };

        const closeModal = () => { outletModal.classList.add('hidden'); };

        // --- EVENT LISTENERS ---
        addOutletBtn.addEventListener('click', () => openModal());
        closeModalBtn.addEventListener('click', closeModal);
        cancelBtn.addEventListener('click', closeModal);

        outletForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(outletForm);
            let url = '{{ route("admin.outlets.store") }}';
            if (editMode) {
                url = `/admin/outlets/${currentOutletId}`;
                formData.append('_method', 'PUT');
            }
            saveBtn.disabled = true; saveBtn.innerHTML = 'Menyimpan...';
            try {
                const response = await fetch(url, { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }, body: formData, });
                const result = await response.json();
                if (!response.ok) {
                    if (response.status === 422) displayErrors(result.errors);
                    throw new Error(result.message || 'Terjadi kesalahan.');
                }
                closeModal();
                fetchOutlets();
                showSuccessToast(result.message);
            } catch (error) {
                if (!outletForm.querySelector('[id$="-error"]').textContent) {
                     showErrorAlert(error.message);
                }
            } finally {
                saveBtn.disabled = false; saveBtn.innerHTML = 'Simpan';
            }
        });

        // Event listener untuk search
        searchInput.addEventListener('keyup', () => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                const query = searchInput.value;
                const url = query ? `{{ route('admin.outlets.search') }}?query=${encodeURIComponent(query)}` : `{{ route('admin.outlets.index') }}`;
                fetchOutlets(url);
            }, 500);
        });

        document.body.addEventListener('click', async (e) => {
            const editBtn = e.target.closest('.edit-btn');
            const deleteBtn = e.target.closest('.delete-btn');
            const paginationBtn = e.target.closest('#pagination-links button');

            if (editBtn) {
                const id = editBtn.dataset.id;
                try {
                    const response = await fetch(`/admin/outlets/${id}`);
                    if(!response.ok) throw new Error('Data outlet tidak ditemukan.');
                    const outlet = await response.json();
                    openModal(true, outlet);
                } catch (error) { showErrorAlert(error.message); }
            }

            if (deleteBtn) {
                const id = deleteBtn.dataset.id;
                Swal.fire({ title: 'Apakah Anda yakin?', text: "Data tidak bisa dikembalikan!", icon: 'warning', showCancelButton: true, confirmButtonColor: '#4E65C6', cancelButtonColor: '#d33', confirmButtonText: 'Ya, hapus!', cancelButtonText: 'Batal' })
                .then(async (result) => {
                    if (result.isConfirmed) {
                        try {
                            const response = await fetch(`/admin/outlets/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }});
                            const res = await response.json();
                            if (!response.ok) throw new Error(res.message);
                            fetchOutlets();
                            showSuccessToast(res.message);
                        } catch (error) { showErrorAlert(error.message); }
                    }
                });
            }
            if (paginationBtn && paginationBtn.dataset.url) { fetchOutlets(paginationBtn.dataset.url); }
        });

        const displayErrors = (errors) => { clearErrors(); for (const key in errors) { const el = document.getElementById(`${key}-error`); if (el) el.textContent = errors[key][0]; }};
        const clearErrors = () => { document.querySelectorAll('[id$="-error"]').forEach(el => el.textContent = ''); };

        fetchOutlets();
    });
</script>
@endpush
