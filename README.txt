WEBSITE PEMESANAN WISATA SITU CIBURUY

Persyaratan: XAMPP (Apache, PHP, MariaDB/MySQL) dan browser.

CARA MENJALANKAN:
1. Ekstrak folder Website_Wisata_Ciburuy ke C:\xampp\htdocs\
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka http://localhost/phpmyadmin
4. Pilih menu Import, pilih file database.sql, lalu klik Import/Go.
5. Buka http://localhost/Website_Wisata_Ciburuy/
6. Halaman admin/daftar pesanan: http://localhost/Website_Wisata_Ciburuy/admin/

FITUR:
- Beranda dan daftar paket wisata.
- Form pemesanan dan perhitungan tagihan otomatis.
- Simpan data pemesanan ke MariaDB.
- Daftar pesanan, edit, dan hapus dengan konfirmasi.

ATURAN HITUNG:
Harga paket = penginapan (Rp1.000.000) + transportasi (Rp1.200.000) + makanan (Rp500.000), sesuai layanan yang dipilih.
Total tagihan = durasi hari x jumlah peserta x harga paket.

GAMBAR:
Simpan foto wisata milik Anda ke folder gambar dengan nama situ-ciburuy.jpg, rekreasi.jpg, tepi-danau.jpg, dan fotografi.jpg. Jika foto belum tersedia, website tetap menampilkan ilustrasi pengganti.

CATATAN:
- Ganti URL YouTube contoh pada tabel paket_wisata dengan tautan video promosi yang benar.
- Pengaturan database default di koneksi.php: host localhost, database wisata_ciburuy, user root, password kosong. Sesuaikan bila konfigurasi XAMPP berbeda.
- Halaman admin ini belum menggunakan login; untuk demo lokal tugas, jangan dipasang terbuka di internet sebelum menambahkan autentikasi.
