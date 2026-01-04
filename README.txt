DOKUMENTASI SISTEM INFORMASI POSYANDU (DIGITAL RECORD)
1. DESKRIPSI SISTEM Sistem ini adalah aplikasi berbasis web (Laravel) yang dirancang untuk mendigitalkan pencatatan data di Posyandu. Fokus utamanya adalah efisiensi kerja Kader dalam mengelola data warga (Ibu & Balita), memantau pertumbuhan anak, serta manajemen stok vaksin secara real-time.

2. FITUR UTAMA & FUNGSIONALITAS

Manajemen Data Master (CRUD):

Data Ibu: Mengelola informasi identitas ibu balita.

Data Balita: Mencatat identitas anak, termasuk NIK, tempat lahir, dan jenis kelamin.

Data Vaksin: Mengelola inventaris jenis vaksin dan jumlah stok yang tersedia.

Fitur Otomatisasi (Smart Features):

Perhitungan Usia Real-Time: Sistem menghitung usia balita secara otomatis dalam format (Tahun & Bulan) berdasarkan tanggal lahir. Data ini selalu update setiap hari tanpa perlu input manual.

Manajemen Stok Terintegrasi: Setiap kali data imunisasi diinput, sistem secara otomatis memotong jumlah stok vaksin yang bersangkutan (Decrement System).

Fitur Transaksi & Kesehatan:

Modul Penimbangan (Antropometri): Mencatat berat badan (BB) dan tinggi badan (TB) anak secara rutin.

Modul Imunisasi: Mencatat riwayat pemberian vaksin, dosis ke-berapa, dan tanggal pemberian.

Multimedia & Identitas:

Upload Foto Profil: Setiap balita memiliki foto profil untuk memudahkan identifikasi fisik oleh Kader di lapangan.

Dashboard & Monitoring:

Statistik Ringkas: Menampilkan total Ibu, total Balita, dan total Stok Vaksin yang tersedia dalam bentuk kartu informasi (Cards).

Riwayat Pertumbuhan: Menampilkan tabel kronologis perkembangan anak dari hasil penimbangan terakhir.

3. KEGUNAAN SISTEM (BENEFITS)

Akurasi Data: Menghindari kesalahan manusia dalam menghitung usia balita atau sisa stok vaksin.

Kecepatan Pelaporan: Kader dapat melihat laporan bulanan secara instan melalui dashboard tanpa harus merekap buku manual.

Integritas Data: Semua data saling terhubung (Relasi); misalnya, riwayat imunisasi terhubung langsung ke data balita dan stok vaksin.

Efisiensi Penyimpanan: Data tersimpan secara digital di database, mengurangi tumpukan berkas fisik dan memudahkan pencarian data lama.

Monitoring Gizi: Memudahkan pemantauan jika ada balita yang mengalami indikasi stunting melalui riwayat tinggi dan berat badan yang tercatat rapi.

4. TEKNOLOGI YANG DIGUNAKAN

Framework: Laravel 11/12

Bahasa: PHP 8.x

Database: MySQL

Library Pendukung: Carbon (untuk manipulasi waktu/usia)