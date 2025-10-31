@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-between">
        {{-- Teks Ringkasan Data --}}
        <div>
            <p class="text-sm text-gray-500 leading-5">
                Menampilkan
                <span class="font-semibold text-dark">{{ $paginator->firstItem() }}</span>
                sampai
                <span class="font-semibold text-dark">{{ $paginator->lastItem() }}</span>
                dari
                <span class="font-semibold text-dark">{{ $paginator->total() }}</span>
                hasil
            </p>
        </div>

        {{-- Tombol Navigasi --}}
        <div class="flex justify-between sm:justify-end space-x-2">
            {{-- Tombol "Sebelumnya" --}}
            @if ($paginator->onFirstPage())
                <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-400 bg-white border border-gray-200 cursor-default rounded-lg">
                    « Sebelumnya
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition ease-in-out duration-150">
                    « Sebelumnya
                </a>
            @endif

            {{-- Tombol "Selanjutnya" --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition ease-in-out duration-150">
                    Selanjutnya »
                </a>
            @else
                <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-400 bg-white border border-gray-200 cursor-default rounded-lg">
                    Selanjutnya »
                </span>
            @endif
        </div>
    </nav>
@endif
