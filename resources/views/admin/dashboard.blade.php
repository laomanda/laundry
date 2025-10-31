@extends('layouts.panel')

@section('title', 'Admin Dashboard')

@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan data & statistik untuk Administrator')

@section('content')
    <div class="space-y-6">
        <!-- Baris Pertama: Cards KPI Utama -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

    <!-- Card Total Outlet -->
    <div class="relative bg-primary/80 backdrop-blur-sm text-light p-6 rounded-2xl shadow-lg overflow-hidden
                transition-all duration-300 ease-in-out hover:shadow-2xl hover:-translate-y-1">
        <div class="absolute -right-4 -bottom-4 text-white/10">
            <i class="fas fa-store fa-6x"></i>
        </div>
        <div class="flex justify-between items-start">
            <p class="font-semibold text-lg">Total Outlet</p>
        </div>
        <h3 id="total-outlet" class="font-poppins text-5xl font-extrabold mt-4">0</h3>
    </div>

    <!-- Card Total Pelanggan -->
    <div class="relative bg-secondary/80 backdrop-blur-sm text-light p-6 rounded-2xl shadow-lg overflow-hidden
                transition-all duration-300 ease-in-out hover:shadow-2xl hover:-translate-y-1">
        <div class="absolute -right-4 -bottom-4 text-white/10">
            <i class="fas fa-users fa-6x"></i>
        </div>
        <p class="font-semibold text-lg">Total Pelanggan</p>
        <h3 id="total-pelanggan" class="font-poppins text-5xl font-extrabold mt-4">0</h3>
    </div>

    <!-- Card Total Pemasukan -->
    <div class="relative bg-success/80 backdrop-blur-sm text-light p-6 rounded-2xl shadow-lg overflow-hidden
                transition-all duration-300 ease-in-out hover:shadow-2xl hover:-translate-y-1">
        <div class="absolute -right-4 -bottom-4 text-white/10">
            <i class="fas fa-wallet fa-6x"></i>
        </div>
        <p class="font-semibold text-lg">Total Pemasukan</p>
        <h3 id="total-pemasukan" class="font-poppins text-1xl font-extrabold mt-4 break-words leading-tight">Rp 0</h3>
    </div>

    <!-- Card Transaksi Baru -->
    <div class="relative bg-red-500/80 backdrop-blur-sm text-light p-6 rounded-2xl shadow-lg overflow-hidden
                transition-all duration-300 ease-in-out hover:shadow-2xl hover:-translate-y-1">
        <div class="absolute -right-4 -bottom-4 text-white/10">
            <i class="fas fa-receipt fa-6x"></i>
        </div>
        <p class="font-semibold text-lg">Transaksi Baru</p>
        <h3 id="transaksi-baru" class="font-poppins text-5xl font-extrabold mt-4">0</h3>
    </div>

</div>

        <!-- Baris Kedua: Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Chart Garis: Pemasukan 7 Hari Terakhir -->
            <div class="lg:col-span-2 bg-light p-6 rounded-2xl shadow-lg">
                <h4 class="font-poppins font-bold text-lg mb-4 text-dark">Pemasukan 7 Hari Terakhir</h4>
                <div>
                    <canvas id="lineChart"></canvas>
                </div>
            </div>
            <!-- Chart Donat: Paket Terpopuler -->
            <div class="bg-light p-6 rounded-2xl shadow-lg">
                <h4 class="font-poppins font-bold text-lg mb-4 text-dark">Paket Terpopuler</h4>
                <div class="h-64 flex items-center justify-center">
                    <canvas id="donutChart"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{-- Kode JavaScript di sini TIDAK BERUBAH. Anda bisa biarkan seperti yang sudah ada. --}}
    <script>
        // Fungsi untuk memformat angka menjadi format Rupiah
        const formatRupiah = (number) => {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(number);
        }

        // Ambil data dari backend saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            fetch('{{ route('admin.dashboard') }}', {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    // 1. Update data di Cards
                    document.getElementById('total-outlet').textContent = data.total_outlet || '0';
                    document.getElementById('total-pelanggan').textContent = data.total_pelanggan || '0';
                    document.getElementById('total-pemasukan').textContent = formatRupiah(data
                        .total_pemasukan || 0);
                    document.getElementById('transaksi-baru').textContent = data.transaksi_baru || '0';

                    // 2. Render Line Chart
                    const lineCtx = document.getElementById('lineChart').getContext('2d');
                    new Chart(lineCtx, {
                        type: 'line',
                        data: {
                            labels: data.lineChart.labels,
                            datasets: [{
                                label: 'Pemasukan',
                                data: data.lineChart.values,
                                backgroundColor: 'rgba(78, 101, 198, 0.1)',
                                borderColor: '#4E65C6',
                                tension: 0.4,
                                fill: true,
                            }]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });

                    // 3. Render Donut Chart
                    const donutCtx = document.getElementById('donutChart').getContext('2d');
                    new Chart(donutCtx, {
                        type: 'doughnut',
                        data: {
                            labels: data.donutChart.labels,
                            datasets: [{
                                label: 'Jumlah Dibeli',
                                data: data.donutChart.values,
                                backgroundColor: [
                                    '#4E65C6', // primary
                                    '#EAB642', // secondary
                                    '#4DAB5B', // success
                                    '#e57373', // red-400
                                    '#9575cd', // deep-purple-300
                                ],
                                hoverOffset: 4
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false, // Penting untuk kontrol ukuran
                        }
                    });
                })
                .catch(error => console.error('Error fetching dashboard data:', error));
        });
    </script>
@endpush
