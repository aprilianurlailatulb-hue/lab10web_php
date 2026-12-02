CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS artikel (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(200) NOT NULL,
  kategori_id INT NULL,
  status ENUM('draft','terbit') NOT NULL DEFAULT 'draft',
  tag VARCHAR(100) NOT NULL DEFAULT '',
  isi TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL
);


-- Data contoh

-- Kategori dan artikel contoh
INSERT INTO kategori (nama)
SELECT * FROM (SELECT 'Teknologi' AS nama) x WHERE NOT EXISTS (SELECT 1 FROM kategori WHERE nama=x.nama);
INSERT INTO kategori (nama)
SELECT * FROM (SELECT 'Pendidikan' AS nama) x WHERE NOT EXISTS (SELECT 1 FROM kategori WHERE nama=x.nama);
INSERT INTO kategori (nama)
SELECT * FROM (SELECT 'Tutorial' AS nama) x WHERE NOT EXISTS (SELECT 1 FROM kategori WHERE nama=x.nama);
INSERT INTO kategori (nama)
SELECT * FROM (SELECT 'Keamanan' AS nama) x WHERE NOT EXISTS (SELECT 1 FROM kategori WHERE nama=x.nama);
INSERT INTO kategori (nama)
SELECT * FROM (SELECT 'Database' AS nama) x WHERE NOT EXISTS (SELECT 1 FROM kategori WHERE nama=x.nama);
INSERT INTO kategori (nama)
SELECT * FROM (SELECT 'Tips & Trik' AS nama) x WHERE NOT EXISTS (SELECT 1 FROM kategori WHERE nama=x.nama);

INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES
('Mengenal PHP OOP untuk Pemula',(SELECT id FROM kategori WHERE nama='Tutorial' LIMIT 1),'terbit','php,oop','Object-Oriented Programming mengelompokkan data dan perilaku dalam class. Dengan OOP, kode menjadi lebih rapi, mudah dipakai ulang, dan lebih mudah dirawat pada aplikasi yang terus berkembang.'),
('Membangun Router Sederhana dengan PATH_INFO',(SELECT id FROM kategori WHERE nama='Tutorial' LIMIT 1),'terbit','php,web','Front controller menerima semua request lalu memilih halaman berdasarkan PATH_INFO. Dengan whitelist route, hanya halaman yang terdaftar yang dapat dibuka dan sisanya menampilkan halaman 404.'),
('Perbedaan Class dan Object',(SELECT id FROM kategori WHERE nama='Pendidikan' LIMIT 1),'terbit','php,oop','Class adalah cetak biru, sedangkan object adalah hasil nyata dari cetak biru tersebut. Satu class dapat menghasilkan banyak object dengan nilai property yang berbeda-beda.'),
('Memahami Visibility: Public, Private, Protected',(SELECT id FROM kategori WHERE nama='Pendidikan' LIMIT 1),'terbit','php,oop','Visibility mengatur siapa yang boleh mengakses property dan method. Property internal sebaiknya private agar perubahan dilakukan lewat method yang disediakan class.'),
('Cara Kerja Constructor di PHP',(SELECT id FROM kategori WHERE nama='Tutorial' LIMIT 1),'terbit','php,oop','Constructor adalah method khusus bernama __construct yang dijalankan otomatis ketika object dibuat. Gunakan untuk mengisi nilai awal property agar object siap dipakai.'),
('Mencegah SQL Injection dengan Prepared Statement',(SELECT id FROM kategori WHERE nama='Keamanan' LIMIT 1),'terbit','php,mysql','SQL injection terjadi saat input pengguna digabung langsung ke query. Prepared statement memisahkan struktur query dari data sehingga input hanya dianggap nilai, bukan perintah SQL.'),
('Melindungi Form dari XSS dengan htmlspecialchars',(SELECT id FROM kategori WHERE nama='Keamanan' LIMIT 1),'terbit','php,web','Cross-site scripting memasukkan skrip berbahaya lewat input. Selalu escape data sebelum dicetak ke halaman menggunakan htmlspecialchars dengan flag ENT_QUOTES dan UTF-8.'),
('Validasi Input di Sisi Server',(SELECT id FROM kategori WHERE nama='Keamanan' LIMIT 1),'terbit','php,web','Validasi di browser mudah dilewati, sehingga server wajib memeriksa ulang setiap data. Cek field wajib, format email, panjang teks, dan nilai yang diizinkan sebelum disimpan.'),
('Mengapa Kredensial Database Tidak Boleh di Repository Publik',(SELECT id FROM kategori WHERE nama='Keamanan' LIMIT 1),'terbit','php,mysql','File konfigurasi berisi username dan password database. Pisahkan konfigurasi, masukkan ke .gitignore bila perlu, dan jangan pernah mengunggah kredensial produksi ke repository publik.'),
('Dasar-Dasar Operasi CRUD dengan MySQLi',(SELECT id FROM kategori WHERE nama='Database' LIMIT 1),'terbit','php,mysql','CRUD adalah Create, Read, Update, dan Delete. Keempat operasi ini menjadi fondasi hampir semua aplikasi web yang berinteraksi dengan database.'),
('Merancang Tabel Relasi dengan Foreign Key',(SELECT id FROM kategori WHERE nama='Database' LIMIT 1),'terbit','mysql','Foreign key menjaga hubungan antar tabel tetap konsisten, misalnya artikel yang terhubung ke kategori. Opsi ON DELETE SET NULL mencegah artikel rusak saat kategori dihapus.'),
('Mengenal JOIN pada MySQL',(SELECT id FROM kategori WHERE nama='Database' LIMIT 1),'terbit','mysql','JOIN menggabungkan data dari beberapa tabel dalam satu query. LEFT JOIN tetap menampilkan baris utama meskipun data pasangannya tidak ditemukan.'),
('Pagination: Menampilkan Data Sedikit demi Sedikit',(SELECT id FROM kategori WHERE nama='Database' LIMIT 1),'terbit','php,mysql','Menampilkan ribuan baris sekaligus membuat halaman lambat. Gunakan LIMIT dan OFFSET untuk memecah data menjadi beberapa halaman yang ringan dimuat.'),
('Mengapa Memakai UTF-8 (utf8mb4) pada Database',(SELECT id FROM kategori WHERE nama='Database' LIMIT 1),'terbit','mysql','Charset utf8mb4 mendukung seluruh karakter Unicode termasuk emoji. Atur charset pada database, tabel, dan koneksi agar teks tidak rusak saat disimpan.'),
('Struktur Folder Aplikasi PHP yang Rapi',(SELECT id FROM kategori WHERE nama='Teknologi' LIMIT 1),'terbit','php,web','Pisahkan folder class, module, template, dan config. Struktur yang konsisten memudahkan kolaborasi dan membuat fitur baru cukup ditambahkan sebagai modul.'),
('Mengenal Pola Front Controller',(SELECT id FROM kategori WHERE nama='Teknologi' LIMIT 1),'terbit','php,web','Semua request masuk lewat satu pintu, yaitu index.php. Dari sana aplikasi memuat library, menentukan route, memasang template, lalu menampilkan hasilnya.'),
('Apa Itu Framework dan Mengapa Dibutuhkan',(SELECT id FROM kategori WHERE nama='Teknologi' LIMIT 1),'terbit','php,web','Framework menyediakan kerangka siap pakai seperti routing, template, dan akses database. Dengan memahami framework modular sederhana, belajar Laravel atau CodeIgniter jadi lebih mudah.'),
('Memahami mod_rewrite dan .htaccess',(SELECT id FROM kategori WHERE nama='Teknologi' LIMIT 1),'terbit','web','Dengan mod_rewrite, URL bersih seperti /artikel/tambah diteruskan ke index.php. Pastikan modul aktif dan AllowOverride diizinkan pada konfigurasi Apache.'),
('Tren Pengembangan Web Modern',(SELECT id FROM kategori WHERE nama='Teknologi' LIMIT 1),'draft','web','Pengembangan web terus bergerak ke arah komponen yang dapat digunakan ulang, API, dan kinerja. Prinsip modular yang dipelajari di PHP tetap relevan di semua teknologi.'),
('Membuat Class Form Dinamis',(SELECT id FROM kategori WHERE nama='Tutorial' LIMIT 1),'terbit','php,oop','Class Form menyimpan daftar field lalu mencetaknya menjadi HTML. Tambahkan tipe text, select, radio, checkbox, dan textarea agar form dapat dibuat hanya dengan beberapa baris kode.'),
('Membuat Template Header, Sidebar, dan Footer',(SELECT id FROM kategori WHERE nama='Tutorial' LIMIT 1),'terbit','php,web','Template menyimpan layout yang dipakai bersama sehingga setiap modul hanya berisi kontennya. Perubahan tampilan cukup dilakukan di satu tempat.'),
('Menampilkan Pesan Flash setelah Redirect',(SELECT id FROM kategori WHERE nama='Tutorial' LIMIT 1),'terbit','php,web','Pesan flash disimpan di session, ditampilkan sekali, lalu dihapus. Teknik ini cocok untuk memberi tahu pengguna bahwa data berhasil disimpan setelah proses redirect.'),
('Tips Debugging: Class Not Found dan Cannot Redeclare',(SELECT id FROM kategori WHERE nama='Tips & Trik' LIMIT 1),'terbit','php','Class not found biasanya karena file belum dimuat atau path salah. Cannot redeclare class muncul bila file dimuat berulang, gunakan require_once dan __DIR__.'),
('Tips Belajar Pemrograman Web Lebih Cepat',(SELECT id FROM kategori WHERE nama='Tips & Trik' LIMIT 1),'terbit','web','Kerjakan latihan secara berurutan, ketik ulang kode sendiri, dan ubah sedikit contoh untuk melihat efeknya. Praktik langsung jauh lebih efektif daripada hanya membaca.'),
('Kebiasaan Baik Saat Menulis Commit Git',(SELECT id FROM kategori WHERE nama='Tips & Trik' LIMIT 1),'terbit','web','Tulis pesan commit yang singkat dan jelas, lakukan commit secara berkala, dan jangan menyertakan file rahasia. Riwayat yang rapi memudahkan pelacakan perubahan.'),
('Menguji Aplikasi dengan Input Karakter Khusus',(SELECT id FROM kategori WHERE nama='Tips & Trik' LIMIT 1),'terbit','php,mysql','Uji form menggunakan tanda kutip, simbol, dan teks panjang, misalnya O''Brien atau "tes". Aplikasi yang aman harus menyimpan dan menampilkannya tanpa error.'),
('Cara Memilih Antara XAMPP dan Laragon',(SELECT id FROM kategori WHERE nama='Tips & Trik' LIMIT 1),'draft','php,web','XAMPP populer dan mudah dipakai, sedangkan Laragon ringan dengan fitur virtual host otomatis. Keduanya cukup untuk menjalankan praktikum PHP dan MySQL.'),
('Strategi Belajar OOP lewat Proyek Kecil',(SELECT id FROM kategori WHERE nama='Pendidikan' LIMIT 1),'terbit','php,oop','Mulailah dari class sederhana seperti Mahasiswa atau Produk, lalu kembangkan menjadi class library dan aplikasi modular. Proyek kecil membuat konsep terasa nyata.'),
('Pentingnya Dokumentasi README pada Proyek',(SELECT id FROM kategori WHERE nama='Pendidikan' LIMIT 1),'terbit','web','README menjelaskan tujuan proyek, cara instalasi, konfigurasi, dan pengujian. Dokumentasi yang baik membuat orang lain, termasuk dosen, mudah menjalankan proyek Anda.');
