@extends('layouts.panel')

@section('title', 'Activity Logs')

@section('page-title', 'Activity Logs')
@section('page-subtitle', 'Lihat semua riwayat aktivitas yang tercatat di sistem.')

@section('content')
<div class="card bg-light shadow-lg rounded-2xl">
    <div class="card-header bg-transparent border-b border-gray-200 px-6 py-4">
        <h3 class="font-poppins font-semibold text-lg text-dark">Riwayat Aktivitas Sistem</h3>
    </div>
    <div class="card-body p-0"> {{-- Hapus padding agar tabel menempel --}}
        <!-- Tabel Data -->
        <div class="overflow-x-auto">
            <table class="w-full table-auto">
                <thead>
                    {{-- Header dengan style baru --}}
                    <tr class="text-left text-sm font-semibold text-gray-600 border-b-2 border-gray-200">
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Pengguna</th>
                        <th class="px-6 py-4">Aktivitas</th>
                        <th class="px-6 py-4">Info Tambahan</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-gray-700 divide-y divide-gray-100">
                    @forelse($logs as $log)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 w-16">
                                {{-- Menampilkan nomor urut --}}
                                {{ $logs->firstItem() + $loop->index }}
                            </td>
                            <td class="px-6 py-4">
                                @if($log->user)
                                    <p class="font-semibold text-dark">{{ $log->user->nama }}</p>
                                    <p class="text-xs text-gray-500 capitalize">{{ $log->user->role }}</p>
                                @else
                                    <p class="italic text-gray-500">Pengguna Dihapus</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 max-w-md">
                                <p class="font-medium text-dark">{{ $log->aktivitas }}</p>
                                {{-- Menampilkan tanggal di bawah aktivitas --}}
                                <p class="text-xs text-gray-500 mt-1">{{ $log->created_at->format('d M Y, H:i:s') }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 bg-gray-200 text-gray-800 rounded-md text-xs font-mono">{{ $log->ipv4_address }}</span>
                                <p class="text-xs text-gray-500 mt-2 max-w-xs truncate" title="{{ $log->user_agent }}">
                                    {{ $log->user_agent }}
                                </p>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-12">
                                <div class="text-gray-500">
                                    <i class="fas fa-ghost fa-3x mb-2"></i>
                                    <p>Tidak ada data aktivitas ditemukan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination diletakkan di footer card --}}
    @if ($logs->hasPages())
        <div class="card-footer bg-light rounded-b-2xl border-t border-gray-200 px-6 py-4">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
