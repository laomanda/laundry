@extends('layouts.base')

@section('title', 'Login')

@section('body')
    <div class="flex items-center justify-center min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 p-4">
        <div class="w-full max-w-6xl mx-auto">
            <div class="flex flex-col lg:flex-row bg-white shadow-2xl rounded-3xl overflow-hidden min-h-[600px]">

                <!-- LEFT COLUMN: ILLUSTRATION -->
                <div
                    class="w-full lg:w-1/2 bg-gradient-to-br from-blue-50 to-cyan-50 p-8 lg:p-12 flex items-center justify-center relative overflow-hidden">
                    <!-- Background decorative elements -->
                    <div
                        class="absolute top-0 left-0 w-32 h-32 bg-blue-200 rounded-full opacity-20 -translate-x-16 -translate-y-16">
                    </div>
                    <div
                        class="absolute bottom-0 right-0 w-24 h-24 bg-cyan-200 rounded-full opacity-20 translate-x-12 translate-y-12">
                    </div>

                    <!-- Illustration Container - Replace this with your image -->
                    <div class="relative z-10 w-full max-w-md mx-auto">
                        <div class="aspect-square rounded-2xl overflow-hidden">
                            <img src="{{ asset('assets/login.png') }}" alt="Login Illustration" class="w-full h-full object-cover">
                        </div>
                    </div>

                    <!-- Optional: Add some decorative text -->
                    <div class="absolute bottom-8 left-8 right-8 text-center lg:text-left">
                        <h3 class="text-2xl font-bold text-gray-700 mb-2">Selamat Datang kembali!</h3>
                        <p class="text-gray-500 text-sm">Kelola bisnis laundry Anda secara efisien</p>
                    </div>
                </div>

                <!-- RIGHT COLUMN: LOGIN FORM -->
                <div class="w-full lg:w-1/2 p-8 lg:p-12 flex items-center justify-center">
                    <div class="w-full max-w-md">

                        <!-- Header -->
                        <div class="text-center mb-8">
                            <h1 class="text-3xl lg:text-4xl font-bold text-gray-800 mb-2">Login</h1>
                            <p class="text-gray-500">Selamat datang kembali! Silakan masuk untuk melanjutkan.</p>
                        </div>

                        <!-- Error Message -->
                        @if ($errors->has('username') && !$errors->has('password'))
                            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-400 rounded-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-exclamation-triangle text-red-400 mr-2"></i>
                                    <p class="text-red-700 text-sm">{{ $errors->first('username') }}</p>
                                </div>
                            </div>
                        @endif

                        <!-- Login Form -->
                        <form method="POST" action="{{ route('login') }}" class="space-y-6">
                            @csrf

                            <!-- Username Field -->
                            <div>
                                <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Username
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-user text-gray-400"></i>
                                    </div>
                                    <input type="text" id="username" name="username" value="{{ old('username') }}"
                                        class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 text-gray-700 placeholder-gray-400"
                                        placeholder="Enter your username" required autofocus>
                                </div>
                            </div>

                            <!-- Password Field -->
                            <div>
                                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                                    Password
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <i class="fas fa-lock text-gray-400"></i>
                                    </div>
                                    <input type="password" id="password" name="password"
                                        class="w-full pl-12 pr-4 py-3.5 bg-gray-50 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 text-gray-700 placeholder-gray-400"
                                        placeholder="Enter your password" required>
                                </div>
                            </div>

                            <!-- Remember & Forgot Password -->
                            <div class="flex items-center justify-between text-sm">
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox" name="remember"
                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                                    <span class="ml-2 text-gray-600">Ingat saya</span>
                                </label>
                            </div>

                            <!-- Login Button -->
                            <div>
                                <button type="submit"
                                    class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold py-3.5 px-6 rounded-xl transition-all duration-300 transform hover:scale-[1.02] hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-blue-300">
                                    Login
                                </button>
                            </div>
                        </form>

                        <!-- Back to Landing Page -->
                        <div class="text-center mt-8">
                            <a href="{{ route('landing') }}"
                                class="inline-flex items-center text-gray-500 hover:text-blue-600 transition-colors duration-300">
                                <i class="fas fa-arrow-left mr-2"></i>
                                <span class="text-sm font-medium">Kembali ke Beranda</span>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
