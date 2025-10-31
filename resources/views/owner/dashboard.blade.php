@extends('layouts.panel')

@section('title', 'Owner Dashboard')
@section('page-title', 'Dashboard Owner')
@section('page-subtitle', 'Analisis & ringkasan performa bisnis Anda.')

@section('content')
<div class="space-y-8">
    <!-- Main KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
        <!-- Total Outlet Card -->
        <div class="relative bg-gradient-to-br from-blue-600 to-blue-700 text-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 group">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-medium opacity-90">Total Outlet</h3>
                <div class="p-2 bg-white/20 rounded-lg">
                    <i class="fas fa-store text-sm"></i>
                </div>
            </div>
            <div class="flex items-end gap-2">
                <span id="total-outlet" class="text-3xl font-bold">0</span>
                <span class="text-xs opacity-70 mb-1">outlet</span>
            </div>
        </div>

        <!-- Monthly Revenue Card -->
        <div class="relative bg-gradient-to-br from-green-600 to-green-700 text-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 group">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-medium opacity-90">Pemasukan Bulan Ini</h3>
                <div class="p-2 bg-white/20 rounded-lg">
                    <i class="fas fa-wallet text-sm"></i>
                </div>
            </div>
            <div class="flex items-end gap-2">
                <span id="total-pemasukan-bulan-ini" class="text-xl font-bold break-all">Rp 0</span>
            </div>
            <div class="mt-2 text-xs opacity-70">
                <i class="fas fa-arrow-up mr-1"></i>
                <span id="revenue-growth">0%</span> dari bulan lalu
            </div>
        </div>

        <!-- Payment Success Rate Card -->
        <div class="relative bg-gradient-to-br from-purple-600 to-purple-700 text-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 group">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-medium opacity-90">Persentase Lunas</h3>
                <div class="p-2 bg-white/20 rounded-lg">
                    <i class="fas fa-percent text-sm"></i>
                </div>
            </div>
            <div class="flex items-end gap-2">
                <span id="persentase-lunas" class="text-3xl font-bold">0%</span>
            </div>
            <div class="mt-3 w-full bg-white/20 rounded-full h-2">
                <div id="lunas-progress" class="bg-white rounded-full h-2 transition-all duration-1000" style="width: 0%"></div>
            </div>
        </div>

        <!-- New Customers Card -->
        <div class="relative bg-gradient-to-br from-orange-600 to-orange-700 text-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 group">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-medium opacity-90">Pelanggan Baru</h3>
                <div class="p-2 bg-white/20 rounded-lg">
                    <i class="fas fa-users text-sm"></i>
                </div>
            </div>
            <div class="flex items-end gap-2">
                <span id="pelanggan-baru" class="text-3xl font-bold">0</span>
                <span class="text-xs opacity-70 mb-1">bulan ini</span>
            </div>
        </div>
    </div>

    <!-- Secondary Metrics -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Outstanding Debt Card -->
        <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Persentase Hutang</h3>
                <div class="p-3 bg-red-100 rounded-lg">
                    <i class="fas fa-exclamation-triangle text-red-600"></i>
                </div>
            </div>
            <div class="mb-4">
                <span id="persentase-hutang" class="text-3xl font-bold text-red-600">0%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-3 mb-2">
                <div id="hutang-progress" class="bg-gradient-to-r from-red-500 to-red-600 rounded-full h-3 transition-all duration-1000" style="width: 0%"></div>
            </div>
            <p class="text-sm text-gray-600">Dari total transaksi</p>
        </div>

        <!-- Average Transaction Card -->
        <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Rata-rata Transaksi</h3>
                <div class="p-3 bg-blue-100 rounded-lg">
                    <i class="fas fa-calculator text-blue-600"></i>
                </div>
            </div>
            <div class="mb-2">
                <span id="rata-rata-transaksi" class="text-2xl font-bold text-blue-600 break-all">Rp 0</span>
            </div>
            <p class="text-sm text-gray-600">Per transaksi</p>
        </div>

        <!-- Best Selling Package Card -->
        <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Paket Terlaris</h3>
                <div class="p-3 bg-green-100 rounded-lg">
                    <i class="fas fa-trophy text-green-600"></i>
                </div>
            </div>
            <div class="mb-2">
                <h4 id="paket-terlaris-nama" class="text-lg font-bold text-gray-800 line-clamp-2 min-h-[3.5rem] flex items-center">
                    <span class="animate-pulse">Memuat...</span>
                </h4>
                <p id="paket-terlaris-revenue" class="text-sm font-semibold text-green-600">Rp 0</p>
            </div>
            <p class="text-sm text-gray-600">Total pendapatan</p>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        <!-- Outlet Performance Chart -->
        <div class="xl:col-span-5 bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <h4 class="text-xl font-bold text-gray-800">Performa Outlet</h4>
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-chart-bar text-blue-600"></i>
                </div>
            </div>
            <div class="h-80">
                <canvas id="outletPerformanceChart"></canvas>
            </div>
        </div>

        <!-- Analytics Section -->
        <div class="xl:col-span-7 bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <h4 class="text-xl font-bold text-gray-800">Analisis Paket & Pemasukan</h4>
                <div class="p-2 bg-purple-100 rounded-lg">
                    <i class="fas fa-chart-line text-purple-600"></i>
                </div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Package Distribution -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h5 class="text-lg font-semibold text-gray-700 mb-4 text-center">Distribusi Paket</h5>
                    <div class="h-64 flex items-center justify-center">
                        <canvas id="donutChart"></canvas>
                    </div>
                </div>
                <!-- Revenue Trend -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h5 class="text-lg font-semibold text-gray-700 mb-4 text-center">Tren Pemasukan</h5>
                    <div class="h-64 flex items-center justify-center">
                        <canvas id="lineChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loading-overlay" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white p-6 rounded-xl shadow-xl">
        <div class="flex items-center space-x-4">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
            <span class="text-gray-700 font-medium">Memuat data dashboard...</span>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Utility Functions
    const formatRupiah = (number) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(number || 0);
    };

    const formatCompactNumber = (number) => {
        return new Intl.NumberFormat('id-ID', {
            notation: 'compact'
        }).format(number || 0);
    };

    const animateCounter = (elementId, targetValue, duration = 2000) => {
        const element = document.getElementById(elementId);
        if (!element) return;

        let startValue = 0;
        const increment = targetValue / (duration / 16);

        const animate = () => {
            startValue += increment;
            if (startValue < targetValue) {
                element.textContent = Math.floor(startValue);
                requestAnimationFrame(animate);
            } else {
                element.textContent = targetValue;
            }
        };

        animate();
    };

    const showLoading = () => {
        document.getElementById('loading-overlay').classList.remove('hidden');
    };

    const hideLoading = () => {
        document.getElementById('loading-overlay').classList.add('hidden');
    };

    // Chart Configuration
    const chartDefaults = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 20,
                    usePointStyle: true
                }
            }
        }
    };

    const colorPalette = {
        primary: '#4F46E5',
        secondary: '#7C3AED',
        success: '#059669',
        warning: '#D97706',
        danger: '#DC2626',
        info: '#0284C7'
    };

    // Chart Rendering Function
    function renderChart(canvasId, type, data, customOptions = {}) {
        const ctx = document.getElementById(canvasId)?.getContext('2d');
        if (!ctx) {
            console.error(`Canvas element '${canvasId}' not found`);
            return null;
        }

        const options = {
            ...chartDefaults,
            ...customOptions
        };

        try {
            return new Chart(ctx, {
                type,
                data,
                options
            });
        } catch (error) {
            console.error(`Error creating chart '${canvasId}':`, error);
            return null;
        }
    }

    // Dashboard Data Fetcher
    async function fetchDashboardData() {
        showLoading();

        try {
            const response = await fetch('{{ route("owner.dashboard") }}', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            updateDashboard(data);

        } catch (error) {
            console.error('Error fetching dashboard data:', error);
            showError('Gagal memuat data dashboard. Silakan refresh halaman.');
        } finally {
            hideLoading();
        }
    }

    // Dashboard Update Function
    function updateDashboard(data) {
        // Update KPI cards with animation
        animateCounter('total-outlet', parseInt(data.total_outlet || 0));

        document.getElementById('total-pemasukan-bulan-ini').textContent = formatRupiah(data.total_pemasukan_bulan_ini);

        const persentaseLunas = parseFloat(data.persentase_lunas || 0);
        document.getElementById('persentase-lunas').textContent = `${persentaseLunas.toFixed(1)}%`;

        animateCounter('pelanggan-baru', parseInt(data.pelanggan_baru_bulan_ini || 0));

        // Update secondary metrics
        const persentaseHutang = parseFloat(data.persentase_hutang || 0);
        document.getElementById('persentase-hutang').textContent = `${persentaseHutang.toFixed(1)}%`;
        document.getElementById('rata-rata-transaksi').textContent = formatRupiah(data.rata_rata_transaksi);

        // Update best selling package
        if (data.paket_terlaris) {
            document.getElementById('paket-terlaris-nama').textContent = data.paket_terlaris.nama_paket || 'Tidak ada data';
            document.getElementById('paket-terlaris-revenue').textContent = formatRupiah(data.paket_terlaris.total_revenue);
        }

        // Animate progress bars
        setTimeout(() => {
            document.getElementById('hutang-progress').style.width = `${Math.min(persentaseHutang, 100)}%`;
            document.getElementById('lunas-progress').style.width = `${Math.min(persentaseLunas, 100)}%`;
        }, 500);

        // Render charts
        renderCharts(data);
    }

    // Charts Rendering
    function renderCharts(data) {
        // Outlet Performance Chart
        if (data.outletPerformanceChart) {
            renderChart('outletPerformanceChart', 'bar', {
                labels: data.outletPerformanceChart.labels || [],
                datasets: [{
                    label: 'Pemasukan (Rp)',
                    data: data.outletPerformanceChart.values || [],
                    backgroundColor: colorPalette.primary,
                    borderRadius: 8,
                    borderSkipped: false
                }]
            }, {
                indexAxis: 'y',
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        ticks: {
                            callback: (value) => formatCompactNumber(value)
                        },
                        grid: {
                            color: '#F3F4F6'
                        }
                    },
                    y: {
                        grid: {
                            display: false
                        }
                    }
                }
            });
        }

        // Package Distribution Chart
        if (data.donutChart) {
            renderChart('donutChart', 'doughnut', {
                labels: data.donutChart.labels || [],
                datasets: [{
                    label: 'Jumlah Terjual',
                    data: data.donutChart.values || [],
                    backgroundColor: [
                        colorPalette.primary,
                        colorPalette.success,
                        colorPalette.warning,
                        colorPalette.danger,
                        colorPalette.secondary
                    ],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            }, {
                cutout: '60%',
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            });
        }

        // Revenue Trend Chart
        if (data.lineChart) {
            renderChart('lineChart', 'line', {
                labels: data.lineChart.labels || [],
                datasets: [{
                    label: 'Pemasukan',
                    data: data.lineChart.values || [],
                    backgroundColor: `${colorPalette.primary}20`,
                    borderColor: colorPalette.primary,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: colorPalette.primary,
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
                }]
            }, {
                scales: {
                    y: {
                        ticks: {
                            callback: (value) => formatCompactNumber(value)
                        },
                        grid: {
                            color: '#F3F4F6'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            });
        }
    }

    // Error Display Function
    function showError(message) {
        // You can implement a toast notification here
        console.error(message);
        alert(message); // Temporary solution
    }

    // Initialize Dashboard
    document.addEventListener('DOMContentLoaded', function() {
        // Check if Chart.js is loaded
        if (typeof Chart === 'undefined') {
            console.error('Chart.js is not loaded');
            showError('Chart library tidak tersedia. Silakan refresh halaman.');
            return;
        }

        // Set Chart.js defaults
        Chart.defaults.font.family = "'Poppins', sans-serif";
        Chart.defaults.font.size = 12;
        Chart.defaults.color = '#6B7280';

        // Fetch and display dashboard data
        fetchDashboardData();

        // Auto-refresh every 5 minutes
        setInterval(fetchDashboardData, 300000);
    });

    // Handle window resize for responsive charts
    window.addEventListener('resize', function() {
        Chart.helpers.each(Chart.instances, function(instance) {
            instance.resize();
        });
    });
</script>
@endpush
