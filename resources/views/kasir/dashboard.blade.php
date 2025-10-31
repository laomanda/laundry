@extends('layouts.panel')

@section('title', 'Kasir Dashboard')

@section('page-title', 'Dashboard Kasir')
@section('page-subtitle', 'Ringkasan operasional harian Anda.')

@section('content')
<div class="space-y-6">
    <!-- Baris Pertama: Cards KPI Operasional -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="relative bg-success text-light p-6 rounded-2xl shadow-lg overflow-hidden group">
            <div class="absolute -right-4 -bottom-4 text-white/10 transition-transform duration-500 group-hover:scale-110">
                <i class="fas fa-calendar-day fa-6x"></i>
            </div>
            <p class="font-semibold text-lg">Pemasukan Hari Ini</p>
            <h3 id="pemasukan-hari-ini" class="font-poppins text-2xl font-extrabold mt-4 break-words">Rp 0</h3>
        </div>
        <div class="relative bg-primary text-light p-6 rounded-2xl shadow-lg overflow-hidden group">
            <div class="absolute -right-4 -bottom-4 text-white/10 transition-transform duration-500 group-hover:scale-110">
                <i class="fas fa-wallet fa-6x"></i>
            </div>
            <p class="font-semibold text-lg">Total Pemasukan Outlet</p>
            <h3 id="total-pemasukan-outlet" class="font-poppins text-1xl font-extrabold mt-4 break-words">Rp 0</h3>
        </div>
        <div class="relative bg-secondary text-dark p-6 rounded-2xl shadow-lg overflow-hidden group">
            <div class="absolute -right-4 -bottom-4 text-black/10 transition-transform duration-500 group-hover:scale-110">
                <i class="fas fa-spinner fa-6x"></i>
            </div>
            <p class="font-semibold text-lg text-white">Transaksi Diproses</p>
            <h3 id="transaksi-diproses" class="font-poppins text-5xl font-extrabold mt-4 text-white">0</h3>
        </div>
        <div class="relative bg-gray-700 text-light p-6 rounded-2xl shadow-lg overflow-hidden group">
            <div class="absolute -right-4 -bottom-4 text-white/10 transition-transform duration-500 group-hover:scale-110">
                <i class="fas fa-check-circle fa-6x"></i>
            </div>
            <p class="font-semibold text-lg">Transaksi Selesai</p>
            <h3 id="transaksi-selesai" class="font-poppins text-5xl font-extrabold mt-4">0</h3>
        </div>
    </div>

    <!-- Baris Kedua: Aksi Cepat -->
    <div class="card bg-light shadow-lg rounded-2xl">
        <div class="card-header bg-transparent border-b px-6 py-4">
            <h3 class="font-poppins font-semibold text-lg text-dark">Aksi Cepat</h3>
        </div>
        <div class="card-body p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            <a href="{{ route('transactions.create') }}" class="bg-primary hover:bg-opacity-90 text-light p-6 rounded-xl flex items-center justify-center text-center transition transform hover:-translate-y-1">
                <div>
                    <i class="fas fa-receipt fa-3x mb-2"></i>
                    <p class="font-poppins font-semibold text-lg">Entri Transaksi Baru</p>
                </div>
            </a>
            <a href="{{ route('customers.index') }}" class="bg-gray-200 hover:bg-gray-300 text-dark p-6 rounded-xl flex items-center justify-center text-center transition transform hover:-translate-y-1">
                 <div>
                    <i class="fas fa-user-plus fa-3x mb-2"></i>
                    <p class="font-poppins font-semibold text-lg">Manajemen Pelanggan</p>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const formatRupiah = (number) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number || 0);

        fetch('{{ route("kasir.dashboard") }}', {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            document.getElementById('pemasukan-hari-ini').textContent = formatRupiah(data.pemasukan_hari_ini);
            document.getElementById('total-pemasukan-outlet').textContent = formatRupiah(data.total_pemasukan_outlet);
            document.getElementById('transaksi-diproses').textContent = data.transaksi_diproses_outlet || '0';
            document.getElementById('transaksi-selesai').textContent = data.transaksi_selesai_outlet || '0';
        })
        .catch(error => {
            console.error('Error fetching dashboard data:', error);
            // Anda bisa tambahkan notifikasi error di sini jika perlu
        });
    });
</script>
@endpush
