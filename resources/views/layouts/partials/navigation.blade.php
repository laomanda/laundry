{{-- Navigasi Utama (Untuk Semua Role) --}}
<a href="{{ route(auth()->user()->role . '.dashboard') }}" class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-100 hover:text-primary transition">
    <i class="fas fa-tachometer-alt fa-fw w-6"></i>
    <span class="ml-3">Dashboard</span>
</a>

{{-- MENU KHUSUS ADMIN --}}
@if (auth()->user()->role == 'admin')
    <h3 class="px-6 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Master Data</h3>
    <a href="{{ route('admin.outlets.index') }}" class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-100 hover:text-primary transition">
        <i class="fas fa-store fa-fw w-6"></i>
        <span class="ml-3">Outlet</span>
    </a>
    <a href="{{ route('admin.packages.index') }}" class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-100 hover:text-primary transition">
        <i class="fas fa-box-open fa-fw w-6"></i>
        <span class="ml-3">Paket Cucian</span>
    </a>
    <a href="{{ route('admin.users.index') }}" class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-100 hover:text-primary transition">
        <i class="fas fa-users-cog fa-fw w-6"></i>
        <span class="ml-3">Pengguna</span>
    </a>

    {{-- MENU BARU UNTUK ACTIVITY LOGS --}}
    <h3 class="px-6 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Keamanan</h3>
    <a href="{{ route('admin.activity-logs.index') }}" class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-100 hover:text-primary transition">
        <i class="fas fa-shield-alt fa-fw w-6"></i>
        <span class="ml-3">Activity Logs</span>
    </a>
@endif

{{-- MENU OPERASIONAL (Hanya untuk Admin & Kasir) --}}
@if (in_array(auth()->user()->role, ['admin', 'kasir']))
    <h3 class="px-6 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Operasional</h3>
    <a href="{{ route('transactions.index') }}" class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-100 hover:text-primary transition">
        <i class="fas fa-list-alt fa-fw w-6"></i>
        <span class="ml-3">Daftar Transaksi</span>
    </a>
    <a href="{{ route('transactions.create') }}" class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-100 hover:text-primary transition">
        <i class="fas fa-receipt fa-fw w-6"></i>
        <span class="ml-3">Entri Transaksi</span>
    </a>
    <a href="{{ route('customers.index') }}" class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-100 hover:text-primary transition">
        <i class="fas fa-user-plus fa-fw w-6"></i>
        <span class="ml-3">Registrasi Pelanggan</span>
    </a>
@endif

{{-- MENU LAPORAN (Untuk Semua Role) --}}
<h3 class="px-6 py-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Laporan</h3>
<a href="{{ route('laporan.index') }}" class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-100 hover:text-primary transition">
    <i class="fas fa-file-alt fa-fw w-6"></i>
    <span class="ml-3">Laporan Transaksi</span>
</a>
