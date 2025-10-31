Tentu saja. Anda memerlukan sebuah dokumentasi yang sangat mendalam, yang tidak hanya menjelaskan "apa" yang dibuat, tetapi juga "bagaimana" dan "mengapa" setiap bagian bekerja. Ini adalah dokumen yang sempurna untuk presentasi teknis atau serah terima proyek.

Berikut adalah dokumentasi yang sangat lengkap, panjang, detail, dan jelas.

Dokumentasi Proyek Akhir: Sistem Informasi Manajemen Laundry

Versi: 1.0.0
Proyek oleh: [Nama Anda]
Asisten AI: Gemini (Google)

1. Pendahuluan & Tujuan Proyek

Sistem Informasi Manajemen (SIM) Laundry ini adalah aplikasi web komprehensif yang dirancang untuk mendigitalkan dan mengoptimalkan seluruh proses bisnis laundry. Proyek ini dibangun untuk mengatasi tantangan operasional manual, seperti pencatatan transaksi yang rentan kesalahan, kesulitan dalam memantau performa cabang, dan kurangnya akuntabilitas dalam manajemen data.

Tujuan utamanya adalah menciptakan platform terpusat yang aman, efisien, dan analitis, dengan memisahkan tanggung jawab melalui sistem multi-peran yang ketat: Admin, Kasir, dan Owner.

2. Analisis Fitur Berdasarkan Peran Pengguna

Setiap peran memiliki dasbor, hak akses, dan alur kerja yang dirancang khusus untuk memenuhi tanggung jawabnya.

2.1. Peran: Admin (role: admin)

Admin adalah superuser sistem dengan hak akses tertinggi. Mereka bertanggung jawab atas konfigurasi awal dan pemeliharaan data inti aplikasi.

Fungsi Utama:

Dashboard Analitik Global:

Tujuan: Memberikan gambaran 360 derajat tentang kesehatan sistem dan operasional.

Metrik (Cards): Total Outlet, Total Pelanggan, Total Pemasukan (keseluruhan), dan Jumlah Transaksi Baru.

Visualisasi (Charts):

Grafik Garis: Tren pemasukan harian selama 7 hari terakhir.

Diagram Donat: 5 Paket cucian paling populer berdasarkan jumlah transaksi.

Manajemen Master Data (CRUD Penuh):

Manajemen Outlet: Menambah, mengubah, dan menghapus data cabang laundry.

Manajemen Pengguna: Membuat, mengedit, dan menghapus akun untuk semua peran (termasuk Admin lain, Kasir, dan Owner).

Manajemen Paket Cucian: Menentukan layanan dan harga yang tersedia di setiap outlet.

Akses Operasional & Laporan:

Memiliki semua kemampuan yang dimiliki oleh Kasir (misalnya, membuat transaksi untuk outlet mana pun).

Memiliki semua kemampuan yang dimiliki oleh Owner (misalnya, melihat laporan dari semua cabang).

Akses Terbatas:

Tidak ada. Admin memiliki akses penuh ke semua fitur.

2.2. Peran: Kasir (role: kasir)

Kasir adalah ujung tombak operasional harian. Antarmuka untuk Kasir dirancang untuk kecepatan dan efisiensi dalam melayani pelanggan.

Fungsi Utama:

Dashboard Operasional Spesifik Outlet:

Tujuan: Memberikan informasi real-time tentang status pekerjaan di outlet tempat mereka bekerja.

Metrik (Cards): Pemasukan Hari Ini (outletnya), Total Pemasukan Outlet, Jumlah Transaksi Diproses, dan Jumlah Transaksi Selesai.

Aksi Cepat: Tombol besar untuk langsung menuju ke fitur yang paling sering digunakan: "Entri Transaksi" dan "Manajemen Pelanggan".

Manajemen Pelanggan:

CRUD penuh untuk data pelanggan. Pelanggan yang didaftarkan bersifat global (dapat dilayani di semua cabang).

Alur Transaksi Lengkap:

Entri Transaksi: Form dinamis untuk membuat transaksi baru, di mana outlet sudah terkunci sesuai penempatan kasir.

Daftar Transaksi: Melihat antrian transaksi di outletnya, lengkap dengan kemampuan:

Update Status Pengerjaan: Mengubah status dari baru -> proses -> selesai -> diambil melalui dropdown interaktif.

Konfirmasi Pembayaran: Mengubah status dari belum_dibayar menjadi dibayar.

Cetak Struk (PDF): Men-generate invoice transaksi menjadi file PDF.

Laporan Terbatas:

Dapat mengakses halaman laporan, tetapi data yang ditampilkan secara otomatis difilter hanya untuk outlet tempat mereka bekerja.

Akses Terbatas:

Tidak bisa mengakses menu atau halaman "Master Data" (Outlet, Pengguna, Paket).

Tidak bisa melihat atau memfilter laporan dari outlet lain.

Tidak bisa melihat dashboard analitik global milik Admin/Owner.

2.3. Peran: Owner (role: owner)

Owner adalah pembuat keputusan bisnis. Mereka membutuhkan akses ke data analitik tingkat tinggi untuk memantau performa dan merencanakan strategi, tanpa terlibat dalam operasional harian.

Fungsi Utama:

Dashboard Analitik Bisnis:

Tujuan: Menyajikan KPI (Key Performance Indicators) yang paling penting untuk kesehatan dan pertumbuhan bisnis.

Metrik (Cards): Total Outlet, Pemasukan Bulan Ini, Persentase Transaksi Lunas, Pelanggan Baru Bulan Ini, Rata-Rata Pemasukan per Transaksi, dan Paket Paling Menguntungkan.

Visualisasi (Charts):

Grafik Batang Horizontal: Perbandingan performa pemasukan antar outlet (5 teratas).

Grafik Garis: Tren pemasukan harian selama 7 hari terakhir.

Diagram Donat: 5 Paket cucian paling populer.

Akses Laporan Penuh:

Dapat mengakses halaman laporan dengan kemampuan memfilter data dari semua outlet untuk melakukan analisis komparatif.

Dapat mengekspor hasil laporan ke Excel.

Sistem Logging Aktivitas (Fitur Lanjutan):

Mencatat setiap tindakan krusial yang dilakukan oleh pengguna (login, logout, create, update, delete) ke dalam tabel activity_logs.

Kolom Kunci: user_id, aktivitas (deskripsi), ipv4_address, user_agent.

Tujuan: Meningkatkan keamanan, akuntabilitas, dan menyediakan jejak audit (audit trail).

Akses Terbatas:

Mode Baca-Saja (Read-Only): Tidak dapat melakukan operasi tulis (Create, Update, Delete) pada data apa pun (Outlet, User, Paket, Pelanggan, Transaksi).

Tidak bisa mengakses halaman entri transaksi atau halaman manajemen data master.

3. Tumpukan Teknologi & Arsitektur
Backend

Framework: Laravel 12

Bahasa: PHP 8.2+

Database: MySQL

Manajemen Dependensi: Composer

Arsitektur:

MVC (Model-View-Controller): Pola arsitektur utama yang memisahkan logika, data, dan tampilan.

Repository Pattern (Implisit): Model Eloquent bertindak sebagai lapisan abstraksi data.

Trait untuk Logging: Menggunakan Trait LogActivity untuk menyuntikkan fungsionalitas logging secara bersih ke dalam controller tanpa duplikasi kode.

Library Kunci:

barryvdh/laravel-dompdf: Untuk konversi HTML (Blade) ke PDF.

maatwebsite/excel: Untuk ekspor koleksi data ke format Excel.

Frontend

Templating Engine: Blade

CSS Framework: Tailwind CSS 3.x (dengan JIT Engine)

JavaScript:

Runtime: Node.js (via npm)

Bundler: Vite (untuk kompilasi aset CSS & JS)

Library:

Vanilla JavaScript (ES6+): Untuk semua logika interaktif (Fetch API, DOM Manipulation).

Chart.js: Untuk membuat chart yang dinamis dan responsif.

SweetAlert2: Untuk notifikasi dan dialog konfirmasi yang modern.

Select2 & jQuery: Untuk membuat elemen <select> menjadi input pencarian yang interaktif.

Desain & Aset:

Tipografi: Google Fonts (Poppins untuk Judul, Nunito untuk Teks).

Ikonografi: FontAwesome.

4. Struktur Database (Model Fisik)

Struktur database terdiri dari 7 tabel utama yang saling berelasi untuk memastikan integritas dan efisiensi data.

outlets: id, name, alamat, tlp

Menyimpan data cabang laundry.

users: id, nama, username, password, outlet_id (FK), role (enum)

Menyimpan data pengguna yang bisa login. Terhubung ke outlets.

customers: id, nama, alamat, jenis_kelamin (enum), tlp

Menyimpan data pelanggan. Bersifat global, tidak terikat ke satu outlet.

packages (Model: Packages.php): id, outlet_id (FK), jenis (enum), nama_paket, harga

Menyimpan daftar layanan/paket. Setiap paket terikat ke satu outlet.

transactions: id, outlet_id (FK), customer_id (FK), user_id (FK), kode_invoice, batas_waktu, tgl_bayar, dll.

Tabel utama yang mencatat setiap transaksi.

transaction_details: id, transaction_id (FK), package_id (FK), qty, keterangan

Tabel pivot yang menyimpan item-item dalam satu transaksi.

activity_logs: id, user_id (FK), aktivitas, ipv4_address, user_agent

Tabel untuk mencatat semua aktivitas penting pengguna.

5. Alur Kerja & File Kunci
Autentikasi & Otorisasi:

Alur: Request -> routes/web.php -> RoleMiddleware -> LoginController -> DashboardController.

File Kunci:

app/Http/Controllers/Auth/LoginController.php: Menangani logika validasi, login, dan logout.

app/Http/Middleware/RoleMiddleware.php: "Penjaga gerbang" yang memeriksa peran pengguna sebelum memberikan akses ke sebuah route.

bootstrap/app.php: Tempat mendaftarkan alias untuk RoleMiddleware.

routes/web.php: Mendefinisikan grup route yang dilindungi oleh middleware auth dan role.

Alur CRUD Interaktif (AJAX):

Alur: Interaksi Pengguna (klik tombol) -> JavaScript (Fetch API) -> routes/web.php -> Controller (misal: OutletController) -> Model (misal: Outlet.php) -> Database.

File Kunci:

View (misal: admin/outlets.blade.php): Berisi HTML untuk tabel dan modal, serta seluruh kode JavaScript di dalam @push('scripts') yang menangani semua interaksi.

Controller (misal: admin/OutletController.php): Berisi method-method CRUD (index, store, show, update, destroy, search) yang mengembalikan response dalam format JSON. index memiliki logika untuk membedakan antara request browser (mengembalikan view) dan request AJAX (mengembalikan JSON).

Route (routes/web.php): Menggunakan Route::resource untuk membuat semua endpoint CRUD secara otomatis, dan route GET tambahan untuk search.

Alur Entri Transaksi Dinamis:

Alur: Kasir memilih outlet -> JavaScript memfilter paket -> Kasir menambah item -> JavaScript menghitung total -> Kasir menyimpan -> TransactionController@store menjalankan Database Transaction -> Redirect ke halaman cetak PDF.

File Kunci:

operasional/transactions/create.blade.php: Tampilan form yang sangat interaktif. Berisi <template> untuk baris item dan JavaScript kompleks yang menangani kalkulasi real-time.

app/Http/Controllers/TransactionController.php: Method create() menyiapkan data awal. Method store() menjalankan validasi kompleks dan menggunakan DB::transaction() untuk memastikan data di tabel transactions dan transaction_details tersimpan secara atomik (semua atau tidak sama sekali).

6. Instalasi & Setup Lokal

Clone repository proyek.

Jalankan composer install untuk menginstal dependensi PHP.

Salin .env.example menjadi .env dan konfigurasikan koneksi database (DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD).

Jalankan php artisan key:generate.

Jalankan php artisan migrate --seed untuk membuat semua tabel dan mengisinya dengan data awal.

Jalankan npm install untuk menginstal dependensi frontend.

Buka dua terminal:

Di terminal 1, jalankan php artisan serve untuk memulai server Laravel.

Di terminal 2, jalankan npm run dev untuk meng-compile aset frontend.

Akses aplikasi melalui URL yang diberikan oleh php artisan serve (biasanya http://127.0.0.1:8000).

Gunakan akun default dari UserSeeder untuk login:

Admin: admin / password

Kasir: kasir / password

Owner: owner / password

7. Struktur Folder Kunci

Controller:

app/Http/Controllers/Admin/: Controller khusus untuk fitur Admin.

app/Http/Controllers/Auth/: Controller untuk autentikasi.

app/Http/Controllers/: Controller yang digunakan bersama (Customer, Transaction, Dashboard).

app/Http/Controllers/LogActivity.php: Trait untuk fungsionalitas logging.

View:

resources/views/layouts/: Berisi file-file layout utama (base, panel, guest).

resources/views/layouts/partials/: Berisi bagian-bagian kecil dari layout (sidebar).

resources/views/admin/: View untuk fitur-fitur Admin.

resources/views/kasir/: View untuk dashboard Kasir.

resources/views/owner/: View untuk dashboard Owner.

resources/views/operasional/: View untuk fitur yang digunakan bersama (Customer, Transaction).

resources/views/laporan/: View untuk halaman laporan.

resources/views/prints/: View Blade yang didesain untuk dicetak sebagai PDF.

code
Code
download
content_copy
expand_less
