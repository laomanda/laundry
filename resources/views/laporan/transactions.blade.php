@extends('layouts.panel')

@section('title', 'Laporan Transaksi')

@section('page-title', 'Laporan Transaksi')
@section('page-subtitle', 'Filter dan lihat riwayat transaksi.')

@section('content')
<div class="space-y-6">
    <!-- Card Filter -->
    <div class="card bg-light shadow-lg rounded-2xl">
        <div class="card-header bg-transparent border-b px-6 py-4">
            <h3 class="font-poppins font-semibold text-lg text-dark">Filter Laporan</h3>
        </div>
        <div class="card-body p-6">
            <form id="report-filter-form" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4 items-end">
                <div class="lg:col-span-2">
                    <label for="search" class="block text-xs font-bold text-gray-700 mb-1">Cari Invoice / Pelanggan</label>
                    <input type="text" id="search" name="search" class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div>
                    <label for="start_date" class="block text-xs font-bold text-gray-700 mb-1">Tanggal Mulai</label>
                    <input type="date" id="start_date" name="start_date" class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg" required>
                </div>
                <div>
                    <label for="end_date" class="block text-xs font-bold text-gray-700 mb-1">Tanggal Selesai</label>
                    <input type="date" id="end_date" name="end_date" class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg" required>
                </div>
                @if(auth()->user()->role !== 'kasir')
                <div>
                    <label for="outlet_id" class="block text-xs font-bold text-gray-700 mb-1">Outlet</label>
                    <select id="outlet_id" name="outlet_id" class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg">
                        <option value="">Semua Outlet</option>
                        @foreach($outlets as $outlet)
                            <option value="{{ $outlet->id }}">{{ $outlet->name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <div>
                    <label for="dibayar" class="block text-xs font-bold text-gray-700 mb-1">Status Bayar</label>
                    <select id="dibayar" name="dibayar" class="w-full px-4 py-2 bg-gray-50 border-2 border-gray-200 rounded-lg">
                        <option value="">Semua Status</option>
                        <option value="dibayar">Dibayar</option>
                        <option value="belum_dibayar">Belum Dibayar</option>
                    </select>
                </div>
                <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                     <button type="submit" class="w-full btn bg-primary hover:bg-opacity-90 text-light font-bold py-2.5 px-4 rounded-lg flex items-center justify-center transition duration-300">
                        <i class="fas fa-filter mr-2"></i>
                        <span>Terapkan</span>
                    </button>

                    <button type="button" id="export-excel-btn" class="w-full btn bg-success hover:bg-opacity-90 text-light font-bold py-2.5 px-4 rounded-lg flex items-center justify-center transition duration-300">
                        <i class="fas fa-file-excel mr-2"></i>
                        <span>Excel</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Card Hasil Laporan -->
    <div class="card bg-light shadow-lg rounded-2xl">
        <div class="card-header bg-transparent border-b px-6 py-4">
            <h3 class="font-poppins font-semibold text-lg text-dark">Hasil Laporan</h3>
        </div>
        <div class="card-body p-6">
            <div id="report-summary" class="mb-4 text-center"></div>
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead>
                        <tr class="bg-gray-100 text-left text-sm font-semibold text-gray-600">
                            <th class="px-4 py-3">Invoice</th>
                            <th class="px-4 py-3">Pelanggan</th>
                            <th class="px-4 py-3">Tanggal Masuk</th>
                            <th class="px-4 py-3">Total Bayar</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody id="report-table-body" class="text-sm">
                        <tr><td colspan="6" class="text-center py-8"><div class="text-gray-500">Silakan pilih filter dan terapkan untuk melihat laporan.</div></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterForm = document.getElementById('report-filter-form');
            const reportTableBody = document.getElementById('report-table-body');
            const reportSummary = document.getElementById('report-summary');
            const exportExcelBtn = document.getElementById('export-excel-btn');

            const today = new Date().toISOString().split('T')[0];
            document.getElementById('start_date').value = today;
            document.getElementById('end_date').value = today;

            const formatRupiah = (number) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);

            filterForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const formData = new FormData(filterForm);
                const params = new URLSearchParams(formData).toString();
                const url = `{{ route('laporan.generate') }}?${params}`;

                reportTableBody.innerHTML = `<tr><td colspan="6" class="text-center py-8">Memuat laporan...</td></tr>`;
                reportSummary.innerHTML = '';

                try {
                    const response = await fetch(url, { headers: { 'Accept': 'application/json' }});
                    const result = await response.json();
                    if (!response.ok) throw new Error(result.message || 'Gagal mengambil data laporan.');
                    renderReport(result);
                } catch (error) {
                    reportTableBody.innerHTML = `<tr><td colspan="6" class="text-center py-8 text-red-500">${error.message}</td></tr>`;
                }
            });

            exportExcelBtn.addEventListener('click', () => {
                const formData = new FormData(filterForm);
                const params = new URLSearchParams(formData).toString();
                const url = `{{ route('laporan.export') }}?${params}`;
                window.open(url, '_blank');
            });

            const renderReport = (result) => {
                reportSummary.innerHTML = `
                <div class="bg-gray-100 p-4 rounded-lg flex justify-around">
                    <div>
                        <p class="text-sm text-gray-500">Total Transaksi</p>
                        <p class="font-poppins text-2xl font-bold">${result.total_transaksi}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Pemasukan</p>
                        <p class="font-poppins text-2xl font-bold text-success">${formatRupiah(result.total_pemasukan)}</p>
                    </div>
                </div>`;

                reportTableBody.innerHTML = '';
                if (result.data.length === 0) {
                    reportTableBody.innerHTML = `<tr><td colspan="6" class="text-center py-8">Tidak ada data transaksi ditemukan untuk filter ini.</td></tr>`;
                    return;
                }
                result.data.forEach(trx => {
                    const row = `
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-3 font-semibold text-dark">${trx.kode_invoice}</td>
                        <td class="px-4 py-3">${trx.customer.nama}</td>
                        <td class="px-4 py-3">${new Date(trx.created_at).toLocaleString('id-ID')}</td>
                        <td class="px-4 py-3">${formatRupiah(trx.total_bayar)}</td>
                        <td class="px-4 py-3"><span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 capitalize">${trx.status}</span></td>
                        <td class="px-4 py-3"><span class="px-2 py-1 text-xs font-semibold rounded-full ${trx.dibayar === 'dibayar' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'} capitalize">${trx.dibayar.replace('_', ' ')}</span></td>
                    </tr>`;
                    reportTableBody.innerHTML += row;
                });
            };
        });
    </script>
@endpush
