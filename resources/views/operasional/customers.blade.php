@extends('layouts.panel')

@section('title', 'Manajemen Pelanggan')

@section('page-title', 'Manajemen Pelanggan')
@section('page-subtitle', 'Kelola semua data pelanggan Anda.')

@section('content')
    <div class="card bg-light shadow-lg rounded-2xl">
        <div class="card-header bg-transparent border-b border-gray-200 px-6 py-4 flex justify-between items-center">
            <h3 class="font-poppins font-semibold text-lg text-dark">Daftar Pelanggan</h3>
            <button id="add-customer-btn"
                class="btn bg-primary hover:bg-opacity-90 text-light font-bold py-2 px-4 rounded-lg flex items-center">
                <i class="fas fa-user-plus mr-2"></i>
                Tambah Pelanggan
            </button>
        </div>
        <div class="card-body p-6">
            <!-- Search Bar -->
            <div class="mb-4">
                <input type="text" id="search-input"
                    class="w-full md:w-1/3 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary"
                    placeholder="Cari berdasarkan nama atau telepon...">
            </div>

            <!-- Tabel Data -->
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead>
                        <tr class="bg-gray-100 text-left text-sm font-semibold text-gray-600">
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">Nama Pelanggan</th>
                            <th class="px-4 py-3">Alamat</th>
                            <th class="px-4 py-3">Jenis Kelamin</th>
                            <th class="px-4 py-3">Telepon</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="customer-table-body" class="text-sm">
                        <!-- Data akan diisi oleh JavaScript -->
                        <tr>
                            <td colspan="6" class="text-center py-8">
                                <div class="text-gray-500">Memuat data...</div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div id="pagination-links" class="mt-6">
                <!-- Link pagination akan diisi oleh JavaScript -->
            </div>
        </div>
    </div>

    <!-- Modal untuk Tambah/Edit Pelanggan -->
    <div id="customer-modal"
        class="fixed inset-0 bg-gray-900 bg-opacity-50 backdrop-blur-sm flex items-center justify-center hidden z-50 p-4">
        <div class="bg-light p-6 rounded-2xl shadow-2xl w-full max-w-md mx-auto animate-fade-in-down">
            <!-- Modal Header -->
            <div class="flex justify-between items-center mb-4 pb-3 border-b">
                <h2 id="modal-title" class="font-poppins text-xl font-bold text-dark">Tambah Pelanggan Baru</h2>
                <button id="close-modal-btn" class="text-gray-400 hover:text-red-500 transition duration-300">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <form id="customer-form">
                @csrf
                <input type="hidden" id="customer-id" name="id"> {{-- Tambahkan ini untuk menyimpan ID --}}
                <div class="space-y-3">
                    <div>
                        <label for="nama" class="block text-xs font-bold text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama"
                            class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary transition"
                            required>
                        <div id="nama-error" class="text-red-500 text-xs mt-1"></div>
                    </div>
                    <div>
                        <label for="alamat" class="block text-xs font-bold text-gray-700 mb-1">Alamat</label>
                        <textarea id="alamat" name="alamat" rows="3"
                            class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary transition"
                            required></textarea>
                        <div id="alamat-error" class="text-red-500 text-xs mt-1"></div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label for="jenis_kelamin" class="block text-xs font-bold text-gray-700 mb-1">Jenis
                                Kelamin</label>
                            <select name="jenis_kelamin" id="jenis_kelamin"
                                class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg appearance-none focus:outline-none focus:ring-2 focus:ring-primary transition"
                                required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                            <div id="jenis_kelamin-error" class="text-red-500 text-xs mt-1"></div>
                        </div>
                        <div>
                            <label for="tlp" class="block text-xs font-bold text-gray-700 mb-1">Nomor Telepon</label>
                            <input type="text" id="tlp" name="tlp"
                                class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary transition"
                                required> {{-- Atribut pattern, inputmode, title dihapus di sini --}}
                            <div id="tlp-error" class="text-red-500 text-xs mt-1"></div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="flex justify-end mt-6 pt-4 border-t">
                    <button type="button" id="cancel-btn"
                        class="btn bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded-lg mr-2 transition">Batal</button>
                    <button type="submit" id="save-btn"
                        class="btn bg-primary hover:bg-opacity-90 text-light font-bold py-2 px-4 rounded-lg transition">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- DEKLARASI ELEMEN ---
            const addCustomerBtn = document.getElementById('add-customer-btn');
            const customerModal = document.getElementById('customer-modal');
            const closeModalBtn = document.getElementById('close-modal-btn');
            const cancelBtn = document.getElementById('cancel-btn');
            const customerForm = document.getElementById('customer-form');
            const modalTitle = document.getElementById('modal-title');
            const saveBtn = document.getElementById('save-btn');
            const customerTableBody = document.getElementById('customer-table-body');
            const paginationLinks = document.getElementById('pagination-links');
            const searchInput = document.getElementById('search-input');

            // Menambahkan elemen tersembunyi untuk ID customer saat edit
            const customerIdInput = document.getElementById('customer-id');

            let editMode = false;
            let currentCustomerId = null;
            let searchTimeout;

            // --- FUNGSI NOTIFIKASI ---
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });
            const showSuccessToast = (message) => {
                Toast.fire({
                    icon: 'success',
                    title: message
                });
            };
            const showErrorAlert = (message) => {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: message,
                });
            };

            // --- FUNGSI-FUNGSI UTAMA ---
            const fetchCustomers = async (url = '{{ route('customers.index') }}') => {
                customerTableBody.innerHTML =
                    `<tr><td colspan="6" class="text-center py-8">Memuat data...</td></tr>`;
                try {
                    const response = await fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    const result = await response.json();
                    renderTable(result);
                    renderPagination(result);
                } catch (error) {
                    console.error('Error fetching customers:', error);
                    customerTableBody.innerHTML =
                        `<tr><td colspan="6" class="text-center py-8">Gagal memuat data.</td></tr>`;
                }
            };

            const renderTable = (data) => {
                customerTableBody.innerHTML = '';
                if (data.data.length === 0) {
                    customerTableBody.innerHTML =
                        `<tr><td colspan="6" class="text-center py-8">Tidak ada data ditemukan.</td></tr>`;
                    return;
                }
                data.data.forEach((customer, index) => {
                    const row = `
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-3">${data.from + index}</td>
                        <td class="px-4 py-3 font-semibold text-dark">${customer.nama}</td>
                        <td class="px-4 py-3">${customer.alamat}</td>
                        <td class="px-4 py-3">${customer.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'}</td>
                        <td class="px-4 py-3">${customer.tlp}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center space-x-2">
                                <button class="edit-btn text-secondary hover:text-yellow-700 p-2 rounded-md transition" data-id="${customer.id}" title="Edit">
                                    <i class="fas fa-pen-to-square"></i>
                                </button>
                                <button class="delete-btn text-red-500 hover:text-red-700 p-2 rounded-md transition" data-id="${customer.id}" title="Hapus">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
                    customerTableBody.innerHTML += row;
                });
            };

            const renderPagination = (data) => {
                paginationLinks.innerHTML = '';
                if (data.links && Array.isArray(data.links)) {
                    data.links.forEach(link => {
                        const label = new DOMParser().parseFromString(link.label, 'text/html').body
                            .textContent;
                        paginationLinks.innerHTML +=
                            `<button class="px-3 py-1 border rounded-md text-sm transition mx-1 ${link.active ? 'bg-primary text-light border-primary' : 'bg-light hover:bg-gray-100'} ${!link.url ? 'cursor-not-allowed opacity-50' : ''}" data-url="${link.url}" ${!link.url ? 'disabled' : ''}>${label}</button>`;
                    });
                }
            };

            const openModal = (isEdit = false, customer = null) => {
                editMode = isEdit;
                customerForm.reset();
                clearErrors();
                if (isEdit && customer) {
                    modalTitle.textContent = 'Edit Pelanggan';
                    customerIdInput.value = customer.id; // Set ID untuk update
                    document.getElementById('nama').value = customer.nama;
                    document.getElementById('alamat').value = customer.alamat;
                    document.getElementById('jenis_kelamin').value = customer.jenis_kelamin;
                    document.getElementById('tlp').value = customer.tlp;
                    currentCustomerId = customer.id;
                } else {
                    modalTitle.textContent = 'Tambah Pelanggan Baru';
                    customerIdInput.value = ''; // Kosongkan ID saat menambah
                    currentCustomerId = null;
                }
                customerModal.classList.remove('hidden');
            };

            const closeModal = () => {
                customerModal.classList.add('hidden');
            };

            // --- EVENT LISTENERS ---
            addCustomerBtn.addEventListener('click', () => openModal());
            closeModalBtn.addEventListener('click', closeModal);
            cancelBtn.addEventListener('click', closeModal);

            customerForm.addEventListener('submit', async (e) => {
                e.preventDefault(); // Mencegah pengiriman form default

                // --- VALIDASI SISI KLIEN UNTUK `tlp` DENGAN SWEETALERT ---
                const tlpInput = document.getElementById('tlp');
                const tlpValue = tlpInput.value.trim();
                const tlpErrorDiv = document.getElementById('tlp-error');

                clearErrors(); // Bersihkan error sebelumnya

                // Regex untuk memastikan hanya angka
                const numericRegex = /^[0-9]+$/;

                if (!numericRegex.test(tlpValue)) {
                    tlpErrorDiv.textContent = 'Nomor telepon hanya boleh berisi angka.'; // Tampilkan di div error
                    showErrorAlert('Nomor telepon hanya boleh berisi angka.'); // Tampilkan juga dengan SweetAlert
                    tlpInput.focus(); // Fokuskan kembali ke input tlp
                    return; // Hentikan proses submit jika validasi gagal
                }

                // Lanjutkan dengan pengiriman form jika validasi `tlp` berhasil
                const formData = new FormData(customerForm);
                let url = '{{ route('customers.store') }}';
                if (editMode) {
                    url = `/customers/${currentCustomerId}`;
                    formData.append('_method', 'PUT'); // Penting untuk Laravel PUT/PATCH
                }
                saveBtn.disabled = true;
                saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...'; // Loading state
                try {
                    const response = await fetch(url, {
                        method: 'POST', // Method POST karena _method override
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: formData
                    });
                    const result = await response.json();
                    if (!response.ok) {
                        // Jika status 422 (Unprocessable Entity) berarti ada error validasi dari backend
                        if (response.status === 422) {
                            displayErrors(result.errors);
                        }
                        throw new Error(result.message || 'Terjadi kesalahan saat menyimpan data.');
                    }
                    closeModal();
                    fetchCustomers();
                    showSuccessToast(result.message);
                } catch (error) {
                    // Hanya tampilkan alert jika belum ada error spesifik dari backend yang ditangani displayErrors
                    // atau jika error bukan dari validasi 422 yang sudah ditangani
                    if (!customerForm.querySelector('[id$="-error"]').textContent && error.message) {
                        showErrorAlert(error.message);
                    }
                } finally {
                    saveBtn.disabled = false;
                    saveBtn.innerHTML = 'Simpan';
                }
            });

            searchInput.addEventListener('keyup', () => {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    const query = searchInput.value;
                    const url = query ?
                        `{{ route('customers.search') }}?query=${encodeURIComponent(query)}` :
                        `{{ route('customers.index') }}`;
                    fetchCustomers(url);
                }, 500);
            });

            document.body.addEventListener('click', async (e) => {
                const editBtn = e.target.closest('.edit-btn');
                const deleteBtn = e.target.closest('.delete-btn');
                const paginationBtn = e.target.closest('#pagination-links button');

                if (editBtn) {
                    const id = editBtn.dataset.id;
                    try {
                        const response = await fetch(`/customers/${id}`);
                        if (!response.ok) throw new Error('Data pelanggan tidak ditemukan.');
                        const customer = await response.json();
                        openModal(true, customer);
                    } catch (error) {
                        console.error('Error fetching customer for edit:', error);
                        showErrorAlert(error.message);
                    }
                }

                if (deleteBtn) {
                    const id = deleteBtn.dataset.id;
                    Swal.fire({
                            title: 'Apakah Anda yakin?',
                            text: "Data tidak bisa dikembalikan!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#4E65C6',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Ya, hapus!',
                            cancelButtonText: 'Batal'
                        })
                        .then(async (result) => {
                            if (result.isConfirmed) {
                                try {
                                    const response = await fetch(`/customers/${id}`, {
                                        method: 'DELETE',
                                        headers: {
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                            'Accept': 'application/json'
                                        }
                                    });
                                    const res = await response.json();
                                    if (!response.ok) throw new Error(res.message);
                                    fetchCustomers();
                                    showSuccessToast(res.message);
                                } catch (error) {
                                    console.error('Error deleting customer:', error);
                                    showErrorAlert(error.message);
                                }
                            }
                        });
                }
                if (paginationBtn && paginationBtn.dataset.url) {
                    fetchCustomers(paginationBtn.dataset.url);
                }
            });

            const displayErrors = (errors) => {
                clearErrors();
                for (const key in errors) {
                    const el = document.getElementById(`${key}-error`);
                    // Pastikan elemen input juga diwarnai merah atau diberi border error
                    const inputEl = document.getElementById(key);
                    if (el) {
                        el.textContent = errors[key][0];
                    }
                    if (inputEl) {
                        inputEl.classList.add('border-red-500', 'focus:ring-red-500'); // Tambahkan kelas error Tailwind
                    }
                }
            };
            const clearErrors = () => {
                document.querySelectorAll('[id$="-error"]').forEach(el => el.textContent = '');
                // Juga bersihkan kelas error pada input
                document.querySelectorAll('.modal-body input, .modal-body textarea, .modal-body select').forEach(el => {
                    el.classList.remove('border-red-500', 'focus:ring-red-500');
                });
            };

            fetchCustomers();
        });
    </script>
@endpush
