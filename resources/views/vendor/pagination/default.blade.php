@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-between">
        {{-- Teks Ringkasan Data --}}
        <div class="hidden sm:block">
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

        {{-- Tombol Navigasi Angka --}}
        <div>
            <span class="relative z-0 inline-flex shadow-sm rounded-lg">
                {{-- Tombol "Sebelumnya" --}}
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="relative inline-flex items-center px-3 py-2 rounded-l-lg bg-dark text-white text-sm font-medium hover:bg-gray-700 @if ($paginator->onFirstPage()) opacity-50 cursor-not-allowed @endif">
                    <i class="fas fa-chevron-left"></i>
                </a>

                {{-- Elemen Angka Halaman --}}
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <span class="relative inline-flex items-center px-4 py-2 -ml-px bg-dark text-white text-sm font-medium">{{ $element }}</span>
                    @endif

                    {{-- Array Angka --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="relative inline-flex items-center px-4 py-2 -ml-px bg-primary text-light text-sm font-bold z-10">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="relative inline-flex items-center px-4 py-2 -ml-px bg-dark text-white text-sm font-medium hover:bg-gray-700">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Tombol "Selanjutnya" --}}
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="relative inline-flex items-center px-3 py-2 -ml-px rounded-r-lg bg-dark text-white text-sm font-medium hover:bg-gray-700 @if (!$paginator->hasMorePages()) opacity-50 cursor-not-allowed @endif">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </span>
        </div>
    </nav>
@endif
