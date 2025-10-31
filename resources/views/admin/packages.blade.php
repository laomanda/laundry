@extends('layouts.panel')

@section('title', 'Manajemen Paket Cucian')

@section('page-title', 'Manajemen Paket')
@section('page-subtitle', 'Kelola semua jenis layanan laundry Anda.')

@section('content')
<div class="card bg-light shadow-lg rounded-2xl">
    <div class="card-header bg-transparent border-b border-gray-200 px-6 py-4 flex justify-between items-center">
        <h3 class="font-poppins font-semibold text-lg text-dark">Daftar Paket</h3>
        <button id="add-package-btn" class="btn bg-primary hover:bg-opacity-90 text-light font-bold py-2 px-4 rounded-lg flex items-center">
            <i class="fas fa-plus mr-2"></i>
            Tambah Paket
        </button>
    </div>
    <div class="card-body p-6">
        <!-- Search Bar -->
        <div class="mb-4">
            <input type="text" id="search-input"
                   class="w-full md:w-1/3 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary"
                   placeholder="Cari berdasarkan nama paket...">
        </div>

        <!-- Tabel Data -->
        <div class="overflow-x-auto">
            <table class="w-full table-auto">
                <thead>
                    <tr class="bg-gray-100 text-left text-sm font-semibold text-gray-600">
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Nama Paket</th>
                        <th class="px-4 py-3">Outlet</th>
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3">Harga</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="package-table-body" class="text-sm">
                    <!-- Data akan diisi oleh JavaScript -->
                    <tr><td colspan="6" class="text-center py-8"><div class="text-gray-500">Memuat data...</div></td></tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div id="pagination-links" class="mt-6">
            <!-- Link pagination akan diisi oleh JavaScript -->
        </div>
    </div>
</div>

<!-- Modal untuk Tambah/Edit Paket -->
<div id="package-modal" class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm flex items-center justify-center hidden z-50 p-4">
    <div class="bg-light p-6 rounded-2xl shadow-2xl w-full max-w-md mx-auto animate-fade-in-down">
        <!-- Modal Header -->
        <div class="flex justify-between items-center mb-4 pb-3 border-b">
            <h2 id="modal-title" class="font-poppins text-xl font-bold text-dark">Tambah Paket Baru</h2>
            <button id="close-modal-btn" class="text-gray-400 hover:text-red-500 transition duration-300">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <form id="package-form">
            @csrf
            <div class="space-y-3">
                <div>
                    <label for="nama_paket" class="block text-xs font-bold text-gray-700 mb-1">Nama Paket</label>
                    <input type="text" id="nama_paket" name="nama_paket" class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary transition" required>
                    <div id="nama_paket-error" class="text-red-500 text-xs mt-1"></div>
                </div>

                <div>
                    <label for="outlet_id" class="block text-xs font-bold text-gray-700 mb-1">Outlet</label>
                    <select name="outlet_id" id="outlet_id" class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg appearance-none focus:outline-none focus:ring-2 focus:ring-primary transition" required>
                        <option value="">Pilih Outlet</option>
                        @foreach($outlets as $outlet)
                            <option value="{{ $outlet->id }}">{{ $outlet->name }}</option>
                        @endforeach
                    </select>
                    <div id="outlet_id-error" class="text-red-500 text-xs mt-1"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label for="jenis" class="block text-xs font-bold text-gray-700 mb-1">Jenis Paket</label>
                        <select name="jenis" id="jenis" class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg appearance-none focus:outline-none focus:ring-2 focus:ring-primary transition" required>
                            <option value="">Pilih Jenis</option>
                            <option value="kiloan">Kiloan</option>
                            <option value="selimut">Selimut</option>
                            <option value="bed_cover">Bed Cover</option>
                            <option value="kaos">Kaos</option>
                            <option value="lain">Lainnya</option>
                        </select>
                        <div id="jenis-error" class="text-red-500 text-xs mt-1"></div>
                    </div>
                    <div>
                        <label for="harga" class="block text-xs font-bold text-gray-700 mb-1">Harga</label>
                        <input type="number" id="harga" name="harga" class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary transition" required>
                        <div id="harga-error" class="text-red-500 text-xs mt-1"></div>
                    </div>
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
        const addPackageBtn = document.getElementById('add-package-btn');
        const packageModal = document.getElementById('package-modal');
        const closeModalBtn = document.getElementById('close-modal-btn');
        const cancelBtn = document.getElementById('cancel-btn');
        const packageForm = document.getElementById('package-form');
        const modalTitle = document.getElementById('modal-title');
        const saveBtn = document.getElementById('save-btn');
        const packageTableBody = document.getElementById('package-table-body');
        const paginationLinks = document.getElementById('pagination-links');
        const searchInput = document.getElementById('search-input');

        let editMode = false;
        let currentPackageId = null;
        let searchTimeout;

        // --- FUNGSI NOTIFIKASI (Sama) ---
        const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true, didOpen: (toast) => { toast.addEventListener('mouseenter', Swal.stopTimer); toast.addEventListener('mouseleave', Swal.resumeTimer); }});
        const showSuccessToast = (message) => { Toast.fire({ icon: 'success', title: message }); };
        const showErrorAlert = (message) => { Swal.fire({ icon: 'error', title: 'Oops...', text: message, }); };

        // --- FUNGSI-FUNGSI UTAMA (Diadaptasi untuk Paket) ---
        const fetchPackages = async (url = '{{ route("admin.packages.index") }}') => {
            packageTableBody.innerHTML = `<tr><td colspan="6" class="text-center py-8">Memuat data...</td></tr>`;
            try {
                const response = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                const result = await response.json();
                renderTable(result);
                renderPagination(result);
            } catch (error) {
                packageTableBody.innerHTML = `<tr><td colspan="6" class="text-center py-8">Gagal memuat data.</td></tr>`;
            }
        };

        const renderTable = (data) => {
            packageTableBody.innerHTML = '';
            if (data.data.length === 0) {
                packageTableBody.innerHTML = `<tr><td colspan="6" class="text-center py-8">Tidak ada data ditemukan.</td></tr>`;
                return;
            }
            data.data.forEach((pkg, index) => {
                const hargaFormatted = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(pkg.harga);
                const row = `
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-3">${data.from + index}</td>
                        <td class="px-4 py-3 font-semibold text-dark">${pkg.nama_paket}</td>
                        <td class="px-4 py-3">${pkg.outlet ? pkg.outlet.name : 'N/A'}</td>
                        <td class="px-4 py-3 capitalize">${pkg.jenis.replace('_', ' ')}</td>
                        <td class="px-4 py-3">${hargaFormatted}</td>
                        <td class="px-4 py-3 text-center">
                            <button class="edit-btn text-secondary hover:text-yellow-700 p-1" data-id="${pkg.id}" title="Edit"><i class="fas fa-edit"></i></button>
                            <button class="delete-btn text-red-500 hover:text-red-700 p-1 ml-4" data-id="${pkg.id}" title="Hapus"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>
                `;
                packageTableBody.innerHTML += row;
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

        const openModal = (isEdit = false, pkg = null) => {
            editMode = isEdit;
            packageForm.reset();
            clearErrors();
            if (isEdit && pkg) {
                modalTitle.textContent = 'Edit Paket';
                document.getElementById('nama_paket').value = pkg.nama_paket;
                document.getElementById('outlet_id').value = pkg.outlet_id;
                document.getElementById('jenis').value = pkg.jenis;
                document.getElementById('harga').value = pkg.harga;
                currentPackageId = pkg.id;
            } else {
                modalTitle.textContent = 'Tambah Paket Baru';
                currentPackageId = null;
            }
            packageModal.classList.remove('hidden');
        };

        const closeModal = () => { packageModal.classList.add('hidden'); };

        // --- EVENT LISTENERS (Diadaptasi untuk Paket) ---
        addPackageBtn.addEventListener('click', () => openModal());
        closeModalBtn.addEventListener('click', closeModal);
        cancelBtn.addEventListener('click', closeModal);

        packageForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(packageForm);
            let url = '{{ route("admin.packages.store") }}';
            if (editMode) {
                url = `/admin/packages/${currentPackageId}`;
                formData.append('_method', 'PUT');
            }
            saveBtn.disabled = true; saveBtn.innerHTML = 'Menyimpan...';
            try {
                const response = await fetch(url, { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }, body: formData });
                const result = await response.json();
                if (!response.ok) {
                    if (response.status === 422) displayErrors(result.errors);
                    throw new Error(result.message || 'Terjadi kesalahan.');
                }
                closeModal();
                fetchPackages();
                showSuccessToast(result.message);
            } catch (error) {
                if (!packageForm.querySelector('[id$="-error"]').textContent) {
                     showErrorAlert(error.message);
                }
            } finally {
                saveBtn.disabled = false; saveBtn.innerHTML = 'Simpan';
            }
        });

        searchInput.addEventListener('keyup', () => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                const query = searchInput.value;
                const url = query ? `{{ route('admin.packages.search') }}?query=${encodeURIComponent(query)}` : `{{ route('admin.packages.index') }}`;
                fetchPackages(url);
            }, 500);
        });

        document.body.addEventListener('click', async (e) => {
            const editBtn = e.target.closest('.edit-btn');
            const deleteBtn = e.target.closest('.delete-btn');
            const paginationBtn = e.target.closest('#pagination-links button');

            if (editBtn) {
                const id = editBtn.dataset.id;
                try {
                    const response = await fetch(`/admin/packages/${id}`);
                    if(!response.ok) throw new Error('Data paket tidak ditemukan.');
                    const pkg = await response.json();
                    openModal(true, pkg);
                } catch (error) { showErrorAlert(error.message); }
            }

            if (deleteBtn) {
                const id = deleteBtn.dataset.id;
                Swal.fire({ title: 'Apakah Anda yakin?', text: "Data tidak bisa dikembalikan!", icon: 'warning', showCancelButton: true, confirmButtonColor: '#4E65C6', cancelButtonColor: '#d33', confirmButtonText: 'Ya, hapus!', cancelButtonText: 'Batal' })
                .then(async (result) => {
                    if (result.isConfirmed) {
                        try {
                            const response = await fetch(`/admin/packages/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }});
                            const res = await response.json();
                            if (!response.ok) throw new Error(res.message);
                            fetchPackages();
                            showSuccessToast(res.message);
                        } catch (error) { showErrorAlert(error.message); }
                    }
                });
            }
            if (paginationBtn && paginationBtn.dataset.url) { fetchPackages(paginationBtn.dataset.url); }
        });

        const displayErrors = (errors) => { clearErrors(); for (const key in errors) { const el = document.getElementById(`${key}-error`); if (el) el.textContent = errors[key][0]; }};
        const clearErrors = () => { document.querySelectorAll('[id$="-error"]').forEach(el => el.textContent = ''); };

        fetchPackages();
    });
</script>
@endpush
