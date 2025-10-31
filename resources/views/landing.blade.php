<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CleanFast - Solusi Laundry Premium & Modern</title>

    <!-- Google Fonts: Poppins & Nunito -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&family=Poppins:wght@700;800;900&display=swap"
        rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#9381ff',
                        'secondary': '#b8b8ff',
                        'light': '#f8f7ff',
                        'dark': '#1a1a1a'
                    },
                    fontFamily: {
                        'sans': ['Nunito', 'sans-serif'],
                        'poppins': ['Poppins', 'sans-serif']
                    }
                }
            }
        }
    </script>

    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #9381ff 0%, #b8b8ff 100%);
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px -12px rgba(147, 129, 255, 0.25);
        }

        .floating-animation {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-20px);
            }
        }

        .text-gradient {
            background: linear-gradient(135deg, #9381ff 0%, #b8b8ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .glassmorphism {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>

<body class="bg-light text-dark font-sans antialiased overflow-x-hidden">

    <!-- HEADER & NAVIGASI -->
    <header id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="#" class="font-poppins text-3xl font-black text-dark relative">
                Clean<span class="text-dark">Fast</span>
            </a>
            <nav class="hidden md:flex space-x-10 items-center">
                <a href="#fitur" class="relative text-gray-600 hover:text-primary transition font-semibold group">
                    Fitur
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-primary group-hover:w-full transition-all duration-300"></span>
                </a>
                <a href="#cara-kerja" class="relative text-gray-600 hover:text-primary transition font-semibold group">
                    Cara Kerja
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-primary group-hover:w-full transition-all duration-300"></span>
                </a>
                <a href="#testimoni" class="relative text-gray-600 hover:text-primary transition font-semibold group">
                    Testimoni
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-primary group-hover:w-full transition-all duration-300"></span>
                </a>
                <a href="#kontak" class="relative text-gray-600 hover:text-primary transition font-semibold group">
                    Kontak
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-primary group-hover:w-full transition-all duration-300"></span>
                </a>
            </nav>
            <div class="flex items-center space-x-4">
                <a href="/login" class="hidden sm:block bg-gradient-to-r from-primary to-secondary text-white font-bold py-3 px-6 rounded-full hover:shadow-lg transition transform hover:scale-105 hover:shadow-primary/25">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </a>
                <button class="md:hidden text-gray-600" id="mobile-menu-btn">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>
    </header>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="fixed top-0 right-0 h-full w-80 bg-white shadow-2xl transform translate-x-full transition-transform duration-300 z-40 md:hidden">
        <div class="p-6">
            <div class="flex justify-between items-center mb-8">
                <span class="font-poppins text-xl font-bold">Menu</span>
                <button id="close-mobile-menu" class="text-gray-500">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <nav class="space-y-4">
                <a href="#fitur" class="block py-3 px-4 text-gray-600 hover:text-primary hover:bg-gray-50 rounded-lg transition">Fitur</a>
                <a href="#cara-kerja" class="block py-3 px-4 text-gray-600 hover:text-primary hover:bg-gray-50 rounded-lg transition">Cara Kerja</a>
                <a href="#testimoni" class="block py-3 px-4 text-gray-600 hover:text-primary hover:bg-gray-50 rounded-lg transition">Testimoni</a>
                <a href="#kontak" class="block py-3 px-4 text-gray-600 hover:text-primary hover:bg-gray-50 rounded-lg transition">Kontak</a>
                <a href="/login" class="block mt-6 bg-gradient-to-r from-primary to-secondary text-white font-bold py-3 px-4 rounded-lg text-center">Login</a>
            </nav>
        </div>
    </div>

    <main>
        <!-- HERO SECTION -->
        <section class="relative pt-32 pb-32 hero-gradient overflow-hidden">
            <!-- Background Elements -->
            <div class="absolute inset-0">
                <div class="absolute top-20 left-10 w-32 h-32 bg-white/10 rounded-full blur-xl floating-animation"></div>
                <div class="absolute bottom-20 right-10 w-48 h-48 bg-white/5 rounded-full blur-2xl floating-animation" style="animation-delay: 1s;"></div>
                <div class="absolute top-1/2 left-1/3 w-20 h-20 bg-white/20 rounded-full blur-lg floating-animation" style="animation-delay: 2s;"></div>
            </div>

            <div class="container mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center relative z-10">
                <div class="text-center lg:text-left text-white">
                    <div class="inline-block bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full mb-6">
                        <span class="text-sm font-semibold"><i class="fas fa-star mr-2"></i>Laundry Premium #1 di Indonesia</span>
                    </div>
                    <h1 class="font-poppins text-5xl md:text-7xl font-black leading-tight mb-6">
                        Kebersihan<br>
                        <span class="text-yellow-300">Pakaian</span>,<br>
                        Ketenangan<br>
                        <span class="text-yellow-300">Pikiran</span>.
                    </h1>
                    <p class="text-xl text-white/90 max-w-lg mx-auto lg:mx-0 mb-8 leading-relaxed">
                        Biarkan CleanFast menangani cucian Anda dengan teknologi modern dan layanan profesional. Pakaian
                        bersih, wangi, dan rapi, siap menemani hari Anda.
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center lg:justify-start space-y-4 sm:space-y-0 sm:space-x-6">
                        <a href="/login" class="bg-white text-primary font-bold py-4 px-10 rounded-full hover:bg-gray-100 transition transform hover:scale-105 shadow-2xl">
                            <i class="fas fa-rocket mr-2"></i>Mulai Sekarang
                        </a>
                        <a href="#cara-kerja" class="glassmorphism text-white font-bold py-4 px-10 rounded-full hover:bg-white/20 transition">
                            <i class="fas fa-play mr-2"></i>Lihat Cara Kerja
                        </a>
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-8 mt-16 pt-8 border-t border-white/20">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-yellow-300 mb-2">50K+</div>
                            <div class="text-sm text-white/80">Pelanggan Puas</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-yellow-300 mb-2">100+</div>
                            <div class="text-sm text-white/80">Outlet</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-yellow-300 mb-2">24/7</div>
                            <div class="text-sm text-white/80">Layanan</div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-center items-center relative">
                    <!-- Hero Visual -->
                    <div class="relative w-full max-w-md">
                        <div class="absolute inset-0 bg-white/10 backdrop-blur-sm rounded-3xl transform rotate-6"></div>
                        <div class="relative bg-white rounded-3xl shadow-2xl p-12 text-center transform -rotate-3 hover:rotate-0 transition-transform duration-500">
                            <div class="absolute -top-4 -right-4 bg-yellow-400 text-primary w-12 h-12 rounded-full flex items-center justify-center font-bold text-lg animate-bounce">
                                <i class="fas fa-star"></i>
                            </div>
                            <i class="fas fa-tshirt text-8xl text-gradient mb-6"></i>
                            <h3 class="text-2xl font-bold text-gray-800 mb-2">Premium Quality</h3>
                            <p class="text-gray-600">Teknologi modern untuk hasil terbaik</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FITUR UTAMA -->
        <section id="fitur" class="py-32 bg-gray-50">
            <div class="container mx-auto px-6 text-center">
                <div class="mb-16">
                    <div class="inline-block bg-primary/10 text-primary px-4 py-2 rounded-full text-sm font-semibold mb-4">
                        <i class="fas fa-rocket mr-2"></i>Layanan Terbaik
                    </div>
                    <h2 class="font-poppins text-5xl font-black text-gray-800 mb-6">
                        Mengapa Pilih <span class="text-gradient">CleanFast</span>?
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        Kami menyediakan berbagai layanan premium untuk semua kebutuhan cucian Anda, dengan teknologi
                        terdepan dan pelayanan yang tak tertandingi.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Fitur 1 -->
                    <div class="card-hover bg-white p-10 rounded-3xl shadow-lg border border-gray-100 text-center relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br from-primary to-secondary rounded-full -mr-10 -mt-10 opacity-10"></div>
                        <div class="bg-gradient-to-br from-primary to-secondary text-white text-4xl w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                            <i class="fas fa-tshirt"></i>
                        </div>
                        <h3 class="font-poppins font-bold text-2xl mb-4 text-gray-800">Cuci Kiloan Premium</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Solusi praktis dan hemat untuk pakaian harian Anda dengan kualitas premium dan hasil yang
                            sempurna.
                        </p>
                        <div class="text-primary font-bold text-lg">Mulai dari Rp 8.000/kg</div>
                    </div>

                    <!-- Fitur 2 -->
                    <div class="card-hover bg-white p-10 rounded-3xl shadow-lg border border-gray-100 text-center relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-full -mr-10 -mt-10 opacity-10"></div>
                        <div class="bg-gradient-to-br from-yellow-400 to-orange-500 text-white text-4xl w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h3 class="font-poppins font-bold text-2xl mb-4 text-gray-800">Express Service</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Butuh cepat? Selesai dalam 3 jam untuk pakaian biasa, 6 jam untuk barang special. Tanpa
                            kompromi kualitas.
                        </p>
                        <div class="text-orange-500 font-bold text-lg">Ready dalam 3-6 jam</div>
                    </div>

                    <!-- Fitur 3 -->
                    <div class="card-hover bg-white p-10 rounded-3xl shadow-lg border border-gray-100 text-center relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br from-green-400 to-teal-500 rounded-full -mr-10 -mt-10 opacity-10"></div>
                        <div class="bg-gradient-to-br from-green-400 to-teal-500 text-white text-4xl w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                            <i class="fas fa-bed"></i>
                        </div>
                        <h3 class="font-poppins font-bold text-2xl mb-4 text-gray-800">Perawatan Khusus</h3>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Penanganan special untuk bed cover, selimut, wedding dress, dan bahan delicate dengan
                            teknologi khusus.
                        </p>
                        <div class="text-green-500 font-bold text-lg">Treatment Premium</div>
                    </div>
                </div>

                <!-- Additional Features Grid -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-20">
                    <div class="text-center p-6">
                        <div class="bg-secondary/20 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-truck text-primary text-2xl"></i>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-2">Antar Jemput</h4>
                        <p class="text-sm text-gray-600">Gratis dalam radius 5km</p>
                    </div>
                    <div class="text-center p-6">
                        <div class="bg-green-100 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-leaf text-green-600 text-2xl"></i>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-2">Eco Friendly</h4>
                        <p class="text-sm text-gray-600">Deterjen ramah lingkungan</p>
                    </div>
                    <div class="text-center p-6">
                        <div class="bg-primary/10 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-mobile-alt text-primary text-2xl"></i>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-2">Real-time Track</h4>
                        <p class="text-sm text-gray-600">Pantau status cucian Anda</p>
                    </div>
                    <div class="text-center p-6">
                        <div class="bg-yellow-100 w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-shield-alt text-yellow-600 text-2xl"></i>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-2">Garansi 100%</h4>
                        <p class="text-sm text-gray-600">Jaminan kepuasan pelanggan</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CARA KERJA -->
        <section id="cara-kerja" class="py-32 bg-white">
            <div class="container mx-auto px-6">
                <div class="text-center mb-20">
                    <div class="inline-block bg-secondary/20 text-primary px-4 py-2 rounded-full text-sm font-semibold mb-4">
                        <i class="fas fa-magic mr-2"></i>Proses Simple
                    </div>
                    <h2 class="font-poppins text-5xl font-black text-gray-800 mb-6">
                        Cara Kerja yang <span class="text-gradient">Super Mudah</span>
                    </h2>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                        Hanya dalam 4 langkah mudah, pakaian Anda akan bersih dan wangi seperti baru.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="text-center relative">
                        <div class="bg-gradient-to-br from-primary to-secondary w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-2xl font-bold shadow-lg">
                            1
                        </div>
                        <h3 class="font-bold text-xl mb-4 text-gray-800">Entri Transaksi</h3>
                        <p class="text-gray-600">Kasir akan mengentri transaksi para pelanggan, lalu kasir akan
                            menciptakan struk sebagai bukti transaksi kasir dengan pelanggan
                        </p>
                        <div class="absolute top-10 -right-4 hidden lg:block">
                            <i class="fas fa-arrow-right text-gray-300 text-2xl"></i>
                        </div>
                    </div>
                    <div class="text-center relative">
                        <div class="bg-gradient-to-br from-yellow-400 to-orange-500 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-2xl font-bold shadow-lg">
                            2
                        </div>
                        <h3 class="font-bold text-xl mb-4 text-gray-800">Proses Pengerjaan</h3>
                        <p class="text-gray-600">CleanFast akan langsung mengerjakan berbagai paket dari para pelanggan.</p>
                        <div class="absolute top-10 -right-4 hidden lg:block">
                            <i class="fas fa-arrow-right text-gray-300 text-2xl"></i>
                        </div>
                    </div>
                    <div class="text-center relative">
                        <div class="bg-gradient-to-br from-green-400 to-teal-500 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-2xl font-bold shadow-lg">
                            3
                        </div>
                        <h3 class="font-bold text-xl mb-4 text-gray-800">Proses Selesai</h3>
                        <p class="text-gray-600">Cucian diproses dengan teknologi modern dan deterjen berkualitas tinggi.</p>
                        <div class="absolute top-10 -right-4 hidden lg:block">
                            <i class="fas fa-arrow-right text-gray-300 text-2xl"></i>
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="bg-gradient-to-br from-pink-400 to-red-500 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-2xl font-bold shadow-lg">
                            4
                        </div>
                        <h3 class="font-bold text-xl mb-4 text-gray-800">Delivery</h3>
                        <p class="text-gray-600">Cucian bersih diantar kembali ke rumah Anda tepat waktu.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- TESTIMONI -->
        <section id="testimoni" class="py-32 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="text-center mb-20">
                    <div class="inline-block bg-yellow-100 text-yellow-600 px-4 py-2 rounded-full text-sm font-semibold mb-4">
                        <i class="fas fa-star mr-2"></i>Kata Mereka
                    </div>
                    <h2 class="font-poppins text-5xl font-black text-gray-800 mb-6">
                        Apa Kata <span class="text-gradient">Pelanggan</span>?
                    </h2>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                        Lebih dari 50,000 pelanggan telah merasakan layanan premium kami.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="card-hover bg-white p-8 rounded-3xl shadow-lg">
                        <div class="flex items-center mb-6">
                            <img src="https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                                alt="Sarah" class="w-12 h-12 rounded-full mr-4">
                            <div>
                                <h4 class="font-bold text-gray-800">Totok Sutotok</h4>
                                <p class="text-sm text-gray-500">Kepala BEM</p>
                            </div>
                        </div>
                        <div class="flex text-yellow-400 mb-4">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-gray-600 italic">
                            "Pelayanannya luar biasa! Pakaian anak-anak jadi bersih dan wangi sekali. Pickup dan
                            delivery tepat waktu."
                        </p>
                    </div>

                    <div class="card-hover bg-white p-8 rounded-3xl shadow-lg">
                        <div class="flex items-center mb-6">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=60&h=60&fit=crop&crop=face&auto=format"
                                alt="Budi" class="w-12 h-12 rounded-full mr-4">
                            <div>
                                <h4 class="font-bold text-gray-800">Budi Santoso</h4>
                                <p class="text-sm text-gray-500">Eksekutif</p>
                            </div>
                        </div>
                        <div class="flex text-yellow-400 mb-4">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-gray-600 italic">
                            "Sebagai pekerja yang sibuk, CleanFast sangat membantu. Kemeja kantor selalu rapi dan hasil
                            setrikaan perfect!"
                        </p>
                    </div>

                    <div class="card-hover bg-white p-8 rounded-3xl shadow-lg">
                        <div class="flex items-center mb-6">
                            <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=60&h=60&fit=crop&crop=face&auto=format"
                                alt="Maya" class="w-12 h-12 rounded-full mr-4">
                            <div>
                                <h4 class="font-bold text-gray-800">Maya Indah</h4>
                                <p class="text-sm text-gray-500">Mahasiswa</p>
                            </div>
                        </div>
                        <div class="flex text-yellow-400 mb-4">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-gray-600 italic">
                            "Harganya terjangkau untuk mahasiswa dan kualitasnya premium. Aplikasinya juga mudah
                            digunakan!"
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA SECTION -->
        <section class="py-32 bg-gradient-to-r from-primary to-secondary text-white relative overflow-hidden">
            <div class="absolute inset-0">
                <div class="absolute top-10 left-10 w-32 h-32 bg-white/10 rounded-full blur-xl floating-animation"></div>
                <div class="absolute bottom-10 right-10 w-48 h-48 bg-white/5 rounded-full blur-2xl floating-animation" style="animation-delay: 1s;"></div>
            </div>
            <div class="container mx-auto px-6 text-center relative z-10">
                <h2 class="font-poppins text-5xl font-black mb-6">
                    Siap untuk Pengalaman<br>
                    <span class="text-yellow-300">Laundry Premium</span>?
                </h2>
                <p class="text-xl text-white/90 max-w-2xl mx-auto mb-10">
                    Bergabunglah dengan 50,000+ pelanggan yang sudah merasakan kemudahan dan kualitas layanan CleanFast.
                </p>
                <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-6">
                    <a href="/login" class="bg-white text-primary font-bold py-4 px-12 rounded-full hover:bg-gray-100 transition transform hover:scale-105 shadow-2xl">
                        <i class="fas fa-rocket mr-2"></i>Mulai Sekarang - GRATIS
                    </a>
                    <a href="#kontak" class="glassmorphism text-white font-bold py-4 px-12 rounded-full hover:bg-white/20 transition">
                        <i class="fas fa-phone mr-2"></i>Hubungi Kami
                    </a>
                </div>

                <!-- Trust Badges -->
                <div class="flex flex-wrap justify-center items-center gap-8 mt-16 pt-16 border-t border-white/20">
                    <div class="flex items-center space-x-2 text-white/80">
                        <i class="fas fa-shield-alt text-green-400"></i>
                        <span class="text-sm">Garansi 100%</span>
                    </div>
                    <div class="flex items-center space-x-2 text-white/80">
                        <i class="fas fa-clock text-secondary"></i>
                        <span class="text-sm">24/7 Support</span>
                    </div>
                    <div class="flex items-center space-x-2 text-white/80">
                        <i class="fas fa-truck text-yellow-400"></i>
                        <span class="text-sm">Free Delivery</span>
                    </div>
                    <div class="flex items-center space-x-2 text-white/80">
                        <i class="fas fa-leaf text-green-400"></i>
                        <span class="text-sm">Eco Friendly</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- PRICING SECTION -->
        <section class="py-32 bg-white">
            <div class="container mx-auto px-6">
                <div class="text-center mb-20">
                    <div class="inline-block bg-green-100 text-green-600 px-4 py-2 rounded-full text-sm font-semibold mb-4">
                        <i class="fas fa-money-bill-wave mr-2"></i>Paket Hemat
                    </div>
                    <h2 class="font-poppins text-5xl font-black text-gray-800 mb-6">
                        Pilih <span class="text-gradient">Paket Terbaik</span>
                    </h2>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                        Berbagai pilihan paket dengan harga terjangkau dan kualitas premium.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                    <!-- Basic Plan -->
                    <div class="card-hover bg-white border-2 border-gray-200 rounded-3xl p-8 text-center relative">
                        <h3 class="font-poppins text-2xl font-bold text-gray-800 mb-2">Cuci Kering</h3>
                        <div class="text-4xl font-black text-gray-800 mb-6">
                            Rp 8K<span class="text-lg font-normal text-gray-500">/kg</span>
                        </div>
                        <ul class="space-y-4 mb-8 text-left">
                            <li class="flex items-center text-gray-600">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                Cuci + Kering + Lipat
                            </li>
                            <li class="flex items-center text-gray-600">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                Deterjen Premium
                            </li>
                            <li class="flex items-center text-gray-600">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                Selesai 2-3 hari
                            </li>
                            <li class="flex items-center text-gray-600">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                Antar jemput gratis
                            </li>
                        </ul>
                        <button class="w-full bg-gray-800 text-white py-3 rounded-full font-bold hover:bg-gray-900 transition">
                            Pilih Paket
                        </button>
                    </div>

                    <!-- Popular Plan -->
                    <div class="card-hover bg-gradient-to-br from-primary to-secondary rounded-3xl p-8 text-center relative text-white transform scale-105">
                        <div class="absolute -top-4 left-1/2 transform -translate-x-1/2 bg-yellow-400 text-primary px-4 py-2 rounded-full text-sm font-bold">
                            TERPOPULER
                        </div>
                        <h3 class="font-poppins text-2xl font-bold mb-2">Cuci Setrika</h3>
                        <div class="text-4xl font-black mb-6">
                            Rp 12K<span class="text-lg font-normal opacity-75">/kg</span>
                        </div>
                        <ul class="space-y-4 mb-8 text-left">
                            <li class="flex items-center">
                                <i class="fas fa-check text-yellow-400 mr-3"></i>
                                Cuci + Kering + Setrika + Lipat
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-yellow-400 mr-3"></i>
                                Deterjen + Pelembut Premium
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-yellow-400 mr-3"></i>
                                Selesai 2-3 hari
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-yellow-400 mr-3"></i>
                                Antar jemput gratis
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check text-yellow-400 mr-3"></i>
                                Packaging premium
                            </li>
                        </ul>
                        <button class="w-full bg-gradient-to-r from-orange-400 to-red-500 text-white py-3 rounded-full font-bold hover:bg-gray-100 transition">
                            Pilih Paket
                        </button>
                    </div>

                    <!-- Premium Plan -->
                    <div class="card-hover bg-white border-2 border-gray-200 rounded-3xl p-8 text-center relative">
                        <h3 class="font-poppins text-2xl font-bold text-gray-800 mb-2">Express</h3>
                        <div class="text-4xl font-black text-gray-800 mb-6">
                            Rp 18K<span class="text-lg font-normal text-gray-500">/kg</span>
                        </div>
                        <ul class="space-y-4 mb-8 text-left">
                            <li class="flex items-center text-gray-600">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                Cuci + Kering + Setrika + Lipat
                            </li>
                            <li class="flex items-center text-gray-600">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                Deterjen + Pelembut Premium
                            </li>
                            <li class="flex items-center text-gray-600">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                Selesai 6 jam
                            </li>
                            <li class="flex items-center text-gray-600">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                Priority pickup & delivery
                            </li>
                            <li class="flex items-center text-gray-600">
                                <i class="fas fa-check text-green-500 mr-3"></i>
                                24/7 customer support
                            </li>
                        </ul>
                        <button class="w-full bg-gray-800 text-white py-3 rounded-full font-bold hover:bg-gray-900 transition">
                            Pilih Paket
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- CONTACT SECTION -->
        <section id="kontak" class="py-32 bg-gray-50">
            <div class="container mx-auto px-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <div>
                        <div class="inline-block bg-secondary/20 text-primary px-4 py-2 rounded-full text-sm font-semibold mb-6">
                            <i class="fas fa-phone mr-2"></i>Hubungi Kami
                        </div>
                        <h2 class="font-poppins text-5xl font-black text-gray-800 mb-6">
                            Ada Pertanyaan?<br>
                            <span class="text-gradient">Kami Siap Membantu</span>
                        </h2>
                        <p class="text-xl text-gray-600 mb-8">
                            Tim customer service kami siap membantu 24/7. Hubungi kami kapan saja untuk konsultasi
                            gratis.
                        </p>

                        <div class="space-y-6">
                            <div class="flex items-center">
                                <div class="bg-secondary/20 w-12 h-12 rounded-xl flex items-center justify-center mr-4">
                                    <i class="fas fa-phone text-primary"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800">Telepon</h4>
                                    <p class="text-gray-600">+62 812-3456-7890</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="bg-green-100 w-12 h-12 rounded-xl flex items-center justify-center mr-4">
                                    <i class="fab fa-whatsapp text-green-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800">WhatsApp</h4>
                                    <p class="text-gray-600">+62 812-3456-7890</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="bg-primary/10 w-12 h-12 rounded-xl flex items-center justify-center mr-4">
                                    <i class="fas fa-envelope text-primary"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800">Email</h4>
                                    <p class="text-gray-600">info@cleanfast.co.id</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <div class="bg-red-100 w-12 h-12 rounded-xl flex items-center justify-center mr-4">
                                    <i class="fas fa-map-marker-alt text-red-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800">Alamat</h4>
                                    <p class="text-gray-600">Jl. Sudirman No. 123, Jakarta Pusat</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-8 rounded-3xl shadow-lg">
                        <h3 class="font-poppins text-2xl font-bold text-gray-800 mb-6">Kirim Pesan</h3>
                        <form id="contact-form" class="space-y-6">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Nama Lengkap</label>
                                <input type="text" name="name" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                    placeholder="Masukkan nama Anda">
                            </div>
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Email</label>
                                <input type="email" name="email" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                    placeholder="nama@email.com">
                            </div>
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">No. Telepon</label>
                                <input type="tel" name="phone"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                    placeholder="+62 812-3456-7890">
                            </div>
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">Pesan</label>
                                <textarea name="message" rows="4" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                    placeholder="Tulis pesan Anda..."></textarea>
                            </div>
                            <button type="submit"
                                class="w-full bg-gradient-to-r from-primary to-secondary text-white font-bold py-3 px-6 rounded-xl hover:shadow-lg transition transform hover:scale-105">
                                <i class="fas fa-paper-plane mr-2"></i>Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- FOOTER MODERN -->
        <footer class="bg-gray-900 text-white relative overflow-hidden">
            <!-- Background Pattern -->
            <div class="absolute inset-0 opacity-5">
                <div class="absolute top-0 left-0 w-full h-full"
                    style="background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.1"%3E%3Ccircle cx="30" cy="30" r="4" /%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
            </div>

            <div class="relative z-10">
                <!-- Main Footer Content -->
                <div class="container mx-auto px-6 py-16">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                        <!-- Company Info -->
                        <div class="lg:col-span-2">
                            <a href="#" class="font-poppins text-3xl font-black text-white mb-6 block">
                                Clean<span class="text-gradient">Fast</span>
                            </a>
                            <p class="text-gray-300 text-lg mb-6 max-w-md">
                                Solusi laundry premium untuk kehidupan modern. Teknologi terdepan, pelayanan terbaik,
                                dan kepuasan dijamin.
                            </p>

                            <!-- Social Media -->
                            <div class="flex space-x-4 mb-8">
                                <a href="#"
                                    class="bg-gray-800 hover:bg-blue-600 w-12 h-12 rounded-full flex items-center justify-center transition-colors duration-300">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#"
                                    class="bg-gray-800 hover:bg-blue-400 w-12 h-12 rounded-full flex items-center justify-center transition-colors duration-300">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#"
                                    class="bg-gray-800 hover:bg-pink-600 w-12 h-12 rounded-full flex items-center justify-center transition-colors duration-300">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="#"
                                    class="bg-gray-800 hover:bg-green-600 w-12 h-12 rounded-full flex items-center justify-center transition-colors duration-300">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                                <a href="#"
                                    class="bg-gray-800 hover:bg-primary w-12 h-12 rounded-full flex items-center justify-center transition-colors duration-300">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                            </div>

                            <!-- App Download -->
                            <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4">
                                <a href="#"
                                    class="bg-gray-800 hover:bg-gray-700 px-4 py-3 rounded-xl flex items-center space-x-3 transition-colors duration-300">
                                    <i class="fab fa-google-play text-2xl text-green-400"></i>
                                    <div>
                                        <div class="text-xs text-gray-400">Download di</div>
                                        <div class="font-semibold">Google Play</div>
                                    </div>
                                </a>
                                <a href="#"
                                    class="bg-gray-800 hover:bg-gray-700 px-4 py-3 rounded-xl flex items-center space-x-3 transition-colors duration-300">
                                    <i class="fab fa-apple text-2xl text-white"></i>
                                    <div>
                                        <div class="text-xs text-gray-400">Download di</div>
                                        <div class="font-semibold">App Store</div>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <!-- Quick Links -->
                        <div>
                            <h3 class="font-bold text-xl mb-6 text-white">Layanan</h3>
                            <ul class="space-y-3">
                                <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-300">Cuci Kering</a></li>
                                <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-300">Cuci Setrika</a></li>
                                <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-300">Express Service</a></li>
                                <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-300">Dry Cleaning</a></li>
                                <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-300">Wedding Dress</a></li>
                                <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-300">Sepatu & Tas</a></li>
                            </ul>
                        </div>

                        <!-- Company Links -->
                        <div>
                            <h3 class="font-bold text-xl mb-6 text-white">Perusahaan</h3>
                            <ul class="space-y-3">
                                <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-300">Tentang Kami</a></li>
                                <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-300">Karir</a></li>
                                <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-300">Mitra Bisnis</a></li>
                                <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-300">Blog</a></li>
                                <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-300">Press Release</a></li>
                                <li><a href="#" class="text-gray-300 hover:text-white transition-colors duration-300">Investor</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Newsletter Section -->
                <div class="border-t border-gray-800">
                    <div class="container mx-auto px-6 py-8">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                            <div>
                                <h3 class="font-poppins text-2xl font-bold text-white mb-2">
                                    Dapatkan <span class="text-gradient">Promo Eksklusif</span>
                                </h3>
                                <p class="text-gray-300">
                                    Berlangganan newsletter untuk mendapatkan promo menarik dan tips perawatan pakaian.
                                </p>
                            </div>
                            <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4">
                                <form id="newsletter-form"
                                    class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4 w-full">
                                    <input type="email" name="newsletter_email" placeholder="Masukkan email Anda"
                                        required
                                        class="flex-1 px-4 py-3 bg-gray-800 border border-gray-700 rounded-xl text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <button type="submit"
                                        class="bg-gradient-to-r from-primary to-secondary text-white font-bold py-3 px-6 rounded-xl hover:shadow-lg transition transform hover:scale-105">
                                        <i class="fas fa-paper-plane mr-2"></i>Subscribe
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bottom Footer -->
                <div class="border-t border-gray-800">
                    <div class="container mx-auto px-6 py-6">
                        <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                            <div class="text-gray-400 text-center md:text-left">
                                <p>&copy; 2025 CleanFast. All rights reserved. Made with <i class="fas fa-heart text-red-500"></i> in Indonesia</p>
                            </div>
                            <div class="flex flex-wrap justify-center md:justify-end space-x-6 text-sm">
                                <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">Privacy Policy</a>
                                <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">Terms of Service</a>
                                <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">Cookie Policy</a>
                                <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">Sitemap</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </main>

    <!-- EmailJS SDK -->
    <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- Inisialisasi EmailJS dengan Public Key Anda ---
            emailjs.init("T9NgY0dJzIeGn5Vfj");

            // --- Deklarasi Elemen ---
            const contactForm = document.getElementById('contact-form');
            const newsletterForm = document.getElementById('newsletter-form');
            const navbar = document.getElementById('navbar');
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');
            const closeMobileMenu = document.getElementById('close-mobile-menu');

            // --- Fungsi Notifikasi ---
            const showNotification = (message, type = 'success') => {
                const notification = document.createElement('div');
                notification.className =
                    `fixed top-5 right-5 z-[100] px-6 py-4 rounded-lg shadow-lg text-white transition-all duration-300 transform translate-x-full ${type === 'success' ? 'bg-green-500' : 'bg-red-500'}`;
                notification.innerHTML =
                    `<div class="flex items-center"><i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle'} mr-3"></i><span>${message}</span></div>`;
                document.body.appendChild(notification);
                setTimeout(() => {
                    notification.classList.remove('translate-x-full');
                }, 100);
                setTimeout(() => {
                    notification.classList.add('translate-x-full');
                    setTimeout(() => {
                        notification.remove();
                    }, 300);
                }, 5000);
            };

            // --- FORM KONTAK ---
            if (contactForm) {
                const submitBtn = contactForm.querySelector('button[type="submit"]');
                const originalBtnHTML = submitBtn.innerHTML;
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = `<i class="fas fa-spinner fa-spin mr-2"></i>Mengirim...`;

                    const formData = new FormData(this);
                    const currentTime = new Date().toLocaleString('id-ID', {
                        timeZone: 'Asia/Jakarta',
                        dateStyle: 'full',
                        timeStyle: 'long'
                    });

                    const templateParams = {
                        title: `Pesan Baru dari Website CleanFast oleh ${formData.get('name')}`,
                        name: formData.get('name'),
                        email: formData.get('email'),
                        time: currentTime,
                        message: `Telepon: ${formData.get('phone') || 'Tidak diisi'}\n\nPesan:\n${formData.get('message')}`
                    };

                    emailjs.send('service_4r5utar', 'template_5flx1ba', templateParams)
                        .then(() => {
                            showNotification('Terima kasih! Pesan Anda telah dikirim.', 'success');
                            contactForm.reset();
                        }, (error) => {
                            console.error('FAILED...', error);
                            showNotification('Oops! Gagal mengirim pesan. Silakan coba lagi.', 'error');
                        })
                        .finally(() => {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalBtnHTML;
                        });
                });
            }

            // --- FORM SUBSCRIBE ---
            if (newsletterForm) {
                const submitBtn = newsletterForm.querySelector('button[type="submit"]');
                const emailInput = newsletterForm.querySelector('input[name="newsletter_email"]');
                const originalBtnHTML = submitBtn.innerHTML;
                newsletterForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = `<i class="fas fa-spinner fa-spin mr-2"></i>`;

                    const currentTime = new Date().toLocaleString('id-ID', {
                        timeZone: 'Asia/Jakarta',
                        dateStyle: 'full',
                        timeStyle: 'long'
                    });
                    const subscriberEmail = emailInput.value;

                    const templateParams = {
                        title: `Langganan Newsletter Baru`,
                        name: `Subscriber (${subscriberEmail})`,
                        email: subscriberEmail,
                        time: currentTime,
                        message: `Email ${subscriberEmail} telah mendaftar untuk berlangganan newsletter.`
                    };

                    emailjs.send('service_4r5utar', 'template_5flx1ba', templateParams)
                        .then(() => {
                            showNotification('Terima kasih telah berlangganan!', 'success');
                            newsletterForm.reset();
                        }, (error) => {
                            console.error('FAILED...', error);
                            showNotification('Oops! Gagal berlangganan. Silakan coba lagi.', 'error');
                        })
                        .finally(() => {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalBtnHTML;
                        });
                });
            }

            // --- Logika UI Lainnya (Navbar, Menu, Scroll) ---
            window.addEventListener('scroll', () => {
                if (window.scrollY > 20) {
                    navbar.classList.add('bg-white', 'shadow-xl');
                } else {
                    navbar.classList.remove('bg-white', 'shadow-xl');
                }
            });

            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.remove('translate-x-full');
            });

            closeMobileMenu.addEventListener('click', () => {
                mobileMenu.classList.add('translate-x-full');
            });

            document.addEventListener('click', (e) => {
                if (!mobileMenu.contains(e.target) && !mobileMenuBtn.contains(e.target)) {
                    mobileMenu.classList.add('translate-x-full');
                }
            });

            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                        mobileMenu.classList.add('translate-x-full');
                    }
                });
            });
        });
    </script>
</body>

</html>
