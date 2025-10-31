@extends('layouts.panel')

@section('title', 'Daftar Transaksi')
@section('page-title', 'Daftar Transaksi')
@section('page-subtitle', 'Lihat dan kelola semua data transaksi.')

@section('content')
<div class="card bg-light shadow-lg rounded-2xl">
    <div class="card-header bg-transparent border-b border-gray-200 px-6 py-4 flex justify-between items-center">
        <h3 class="font-poppins font-semibold text-lg text-dark">Daftar Transaksi</h3>
        <a href="{{ route('transactions.create') }}" class="btn bg-primary hover:bg-opacity-90 text-light font-bold py-2 px-4 rounded-lg flex items-center">
            <i class="fas fa-plus mr-2"></i>
            Entri Transaksi Baru
        </a>
    </div>
    <div class="card-body p-6">
        <!-- Tabel Data -->
        <div class="overflow-x-auto">
            <table class="w-full table-auto">
                <thead>
                    <tr class="bg-gray-100 text-left text-sm font-semibold text-gray-600">
                        <th class="px-4 py-3">Invoice & Pelanggan</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Outlet</th>
                        <th class="px-4 py-3">Status Pengerjaan</th>
                        <th class="px-4 py-3">Pembayaran</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="transaction-table-body" class="text-sm">
                    <!-- Data akan diisi oleh JavaScript -->
                </tbody>
            </table>
        </div>
        <!-- Pagination -->
        <div id="pagination-links" class="mt-6"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tableBody = document.getElementById('transaction-table-body');
        const paginationLinks = document.getElementById('pagination-links');

        const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true });
        const showSuccessToast = (message) => { Toast.fire({ icon: 'success', title: message }); };
        const showErrorAlert = (message) => { Swal.fire({ icon: 'error', title: 'Oops...', text: message }); };

        const fetchTransactions = async (url = '{{ route("transactions.index") }}') => {
            tableBody.innerHTML = `<tr><td colspan="6" class="text-center py-8">Memuat data...</td></tr>`;
            try {
                const response = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
                const result = await response.json();
                renderTable(result);
                renderPagination(result);
            } catch (error) {
                tableBody.innerHTML = `<tr><td colspan="6" class="text-center py-8">Gagal memuat data.</td></tr>`;
            }
        };

        const renderTable = (data) => {
            tableBody.innerHTML = '';
            if (data.data.length === 0) {
                tableBody.innerHTML = `<tr><td colspan="6" class="text-center py-8">Tidak ada data ditemukan.</td></tr>`;
                return;
            }
            data.data.forEach(trx => {
                const isPaid = trx.dibayar === 'dibayar';
                const row = `
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-dark">${trx.kode_invoice}</p>
                            <p class="text-xs text-gray-500">${trx.customer.nama}</p>
                        </td>
                        <td class="px-4 py-3">${new Date(trx.created_at).toLocaleDateString('id-ID')}</td>
                        <td class="px-4 py-3">${trx.outlet.name}</td>
                        <td class="px-4 py-3">
                            <select class="status-select text-xs font-semibold rounded-full border-0 capitalize py-1 focus:ring-primary ${
                                trx.status === 'baru' ? 'bg-blue-100 text-blue-800' :
                                trx.status === 'proses' ? 'bg-indigo-100 text-indigo-800' :
                                trx.status === 'selesai' ? 'bg-green-100 text-green-800' :
                                'bg-gray-100 text-gray-800'
                            }" data-id="${trx.id}">
                                <option value="baru" ${trx.status === 'baru' ? 'selected' : ''}>Baru</option>
                                <option value="proses" ${trx.status === 'proses' ? 'selected' : ''}>Proses</option>
                                <option value="selesai" ${trx.status === 'selesai' ? 'selected' : ''}>Selesai</option>
                                <option value="diambil" ${trx.status === 'diambil' ? 'selected' : ''}>Diambil</option>
                            </select>
                        </td>
                        <td class="px-4 py-3"><span class="px-2 py-1 text-xs font-semibold rounded-full ${isPaid ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'} capitalize">${trx.dibayar.replace('_', ' ')}</span></td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center space-x-2">
                                ${!isPaid ? `<button class="pay-btn text-success hover:text-green-700 p-2 rounded-md transition" data-id="${trx.id}" title="Konfirmasi Pembayaran"><i class="fas fa-money-bill-wave"></i></button>` : ''}
                                <a href="/transactions/${trx.id}/print" target="_blank" class="text-primary hover:text-blue-700 p-2 rounded-md transition" title="Cetak Struk"><i class="fas fa-print"></i></a>
                            </div>
                        </td>
                    </tr>
                `;
                tableBody.innerHTML += row;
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

        // --- EVENT DELEGATION UNTUK SEMUA AKSI ---
        document.body.addEventListener('click', async (e) => {
            const payBtn = e.target.closest('.pay-btn');
            const deleteBtn = e.target.closest('.delete-btn'); // Logika delete belum ditambahkan di sini, tapi bisa
            const paginationBtn = e.target.closest('#pagination-links button');

            if (payBtn) {
                const id = payBtn.dataset.id;
        Swal.fire({
            title: 'Konfirmasi Pembayaran',
            text: "Ubah status transaksi ini menjadi LUNAS?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4DAB5B', // Warna success
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Lunas!',
            cancelButtonText: 'Batal'
        }).then(async (result) => {
            if (result.isConfirmed) {
                try {
                    const response = await fetch(`/transactions/${id}/pay`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    });
                    const res = await response.json();
                    if (!response.ok) throw new Error(res.message);

                    // Refresh tabel untuk menampilkan status baru
                    fetchTransactions(document.querySelector('#pagination-links .bg-primary')?.dataset.url || '{{ route("transactions.index") }}');
                    showSuccessToast(res.message);
                } catch (error) {
                    showErrorAlert(error.message);
                }
            }
        });
            }
            if (paginationBtn && paginationBtn.dataset.url) { fetchTransactions(paginationBtn.dataset.url); }
        });

        // --- EVENT LISTENER BARU UNTUK DROPDOWN STATUS ---
        tableBody.addEventListener('change', async (e) => {
            if (e.target.classList.contains('status-select')) {
                const id = e.target.dataset.id;
                const newStatus = e.target.value;

                try {
                    const response = await fetch(`/transactions/${id}/status`, {
                        method: 'PATCH', // Menggunakan PATCH untuk update parsial
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ status: newStatus })
                    });
                    const res = await response.json();
                    if (!response.ok) throw new Error(res.message);

                    showSuccessToast(res.message);
                    fetchTransactions(document.querySelector('#pagination-links .bg-primary')?.dataset.url || '{{ route("transactions.index") }}');
                } catch (error) {
                    showErrorAlert(error.message);
                    e.target.value = e.target.querySelector('option[selected]').value; // Kembalikan ke nilai semula jika gagal
                }
            }
        });

        fetchTransactions();
    });
</script>
@endpush
