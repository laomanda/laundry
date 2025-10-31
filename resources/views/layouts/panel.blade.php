@extends('layouts.base')

@section('body')
    <div class="flex h-screen bg-gray-50">
        <!-- START: Sidebar -->
        <aside class="w-64 bg-light flex-shrink-0 border-r border-gray-200">
            <div class="flex items-center justify-center h-20 border-b border-gray-200">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" class="w-8 h-8 text-primary mr-2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 7.5h18M3 7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5m-18 0v9A2.25 2.25 0 0 0 5.25 18.75h13.5A2.25 2.25 0 0 0 21 16.5v-9M9.75 12h.008v.008H9.75V12zm4.5 0h.008v.008h-.008V12z" />
                </svg>

                <!-- Brand Name -->
                <h1 class="font-poppins text-2xl text-primary font-extrabold">
                    CleanFast
                </h1>
            </div>

            <nav class="mt-6">
                {{-- Navigasi akan disuntikkan di sini dari file terpisah --}}
                @include('layouts.partials.navigation')
            </nav>
        </aside>
        <!-- END: Sidebar -->

        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- START: Header -->
            <header class="flex justify-between items-center px-6 h-20 bg-light border-b border-gray-200">
                <div>
                    <h2 class="font-poppins text-xl font-semibold text-dark">@yield('page-title', 'Dashboard')</h2>
                    <p class="text-sm text-gray-500">@yield('page-subtitle', 'Ringkasan data & statistik')</p>
                </div>
                <div class="flex items-center">
                    <span class="mr-4 text-right">
                        <span class="font-semibold text-dark">{{ auth()->user()->nama ?? 'Tamu' }}</span><br>
                        <span class="text-sm text-gray-500 capitalize">{{ auth()->user()->role ?? '' }}</span>
                    </span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="bg-red-100 text-red-600 hover:bg-red-200 p-2 rounded-full w-10 h-10 flex items-center justify-center transition"
                            title="Logout">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </header>
            <!-- END: Header -->

            <!-- START: Main Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                @yield('content')
            </main>
            <!-- END: Main Content -->
        </div>
    </div>
@endsection
