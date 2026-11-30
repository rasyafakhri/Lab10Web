# Praktikum 10: PHP OOP dan Framework Modular

**Nama:** Rasya Fakhri Akbar  
**NIM:** 312310626  
**Kelas:** I241b  
**Program Studi:** Teknik Informatika — Universitas Pelita Bangsa  

---

## 1. Deskripsi Project
Project ini merupakan implementasi pemrograman berorientasi objek (OOP) pada PHP dan pembangunan kerangka kerja (*framework*) aplikasi web modular sederhana. Aplikasi memisahkan konfigurasi database, *class library* (`Form` dan `Database`), *template* antarmuka bersama, modul fitur CRUD artikel, serta mekanisme *front controller* dengan *whitelist routing* dan *clean URL* menggunakan `.htaccess`.

## 2. Kebutuhan Perangkat
- **Web Server & PHP:** Laragon (Apache 2.4+ dengan `mod_rewrite` aktif, PHP 8.x)
- **Database:** MySQL 8.x / MariaDB + HeidiSQL
- **Code Editor:** Visual Studio Code
- **Browser:** Google Chrome / Microsoft Edge

## 3. Instalasi & Konfigurasi Database
1. Pastikan service **Apache** dan **MySQL** pada Laragon berjalan (**Start All**).
2. Letakkan folder project `lab10_php_oop` di dalam direktori `C:\laragon\www\`.
3. Buka **HeidiSQL** (tombol **Database** di Laragon) dan jalankan query SQL berikut:

```sql
CREATE DATABASE IF NOT EXISTS latihan_oop;
USE latihan_oop;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

CREATE TABLE artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

4. Sesuaikan pengaturan koneksi pada file `config.php`:

```php
<?php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop"
];
```

## 4. Struktur Folder
```text
lab10_php_oop/
├── .htaccess               # Konfigurasi URL rewrite Apache
├── config.php              # Konfigurasi kredensial database
├── index.php               # Front controller dan whitelist router
├── mobil.php               # Praktik dasar Class & Object
├── mahasiswa.php           # Latihan 1: Class Mahasiswa
├── form_input.php          # Latihan 2: Pengujian Class Form dinamis
├── test_db.php             # Latihan 3: Pengujian Class Database
├── class/
│   ├── Database.php        # Class library koneksi & CRUD MySQLi (Prepared Statement)
│   └── Form.php            # Class library generator form HTML dinamis
├── module/
│   └── artikel/
│       ├── index.php       # Halaman daftar artikel (Read)
│       ├── tambah.php      # Halaman tambah artikel (Create)
│       ├── ubah.php        # Halaman ubah artikel (Update)
│       └── hapus.php       # Proses hapus artikel (Delete)
└── template/
    ├── header.php          # Template header & CSS layout
    ├── sidebar.php         # Template navigasi samping
    └── footer.php          # Template penutup halaman
```

## 5. Daftar Route Aplikasi
| URL Route | File Modul Tujuan | Keterangan |
| :--- | :--- | :--- |
| `/lab10_php_oop/artikel/index` | `module/artikel/index.php` | Menampilkan seluruh data artikel |
| `/lab10_php_oop/artikel/tambah` | `module/artikel/tambah.php` | Form tambah data artikel baru |
| `/lab10_php_oop/artikel/ubah?id={id}` | `module/artikel/ubah.php` | Form ubah data artikel berdasarkan ID |
| `/lab10_php_oop/artikel/hapus?id={id}` | `module/artikel/hapus.php` | Menghapus data artikel berdasarkan ID |
| *(Route tidak terdaftar)* | HTTP 404 | Menampilkan pesan *404 Modul atau halaman tidak ditemukan* |

## 6. Langkah Pengujian
1. **Latihan Mandiri OOP:** Akses `http://localhost/lab10_php_oop/mobil.php`, `mahasiswa.php`, `form_input.php`, dan `test_db.php` untuk memastikan seluruh class dasar dan class library berjalan normal.
2. **Read Data:** Akses `http://localhost/lab10_php_oop/artikel/index` untuk melihat daftar artikel.
3. **Create Data:** Klik menu **Tambah Artikel**, isi judul dan isi artikel, lalu simpan.
4. **Update & Delete Data:** Klik tombol **Ubah** untuk memperbarui konten artikel dan tombol **Hapus** untuk menghapus data dari database.
5. **Pengujian Error 404:** Akses URL di luar whitelist seperti `http://localhost/lab10_php_oop/admin/rahasia` untuk memastikan router menampilkan respons 404.

## 7. Kendala dan Solusi
- **Kendala 1 (Perbedaan `PATH_INFO` dan `RewriteBase` pada Laragon):** Akses menggunakan virtual host `.test` membuat path dasar berbeda dengan `RewriteBase /lab10_php_oop/`, dan variabel `$_SERVER['PATH_INFO']` tidak selalu terisi otomatis pada beberapa konfigurasi Apache. **Solusi:** Mengakses aplikasi melalui `http://localhost/lab10_php_oop/` serta menambahkan fallback parsing dari `$_SERVER['REQUEST_URI']` di `index.php` apabila `PATH_INFO` kosong.
- **Kendala 2 (Keamanan Query SQL):** Penggabungan string langsung pada query berisiko menimbulkan SQL injection.  
  **Solusi:** Menggunakan *prepared statement* (`prepare()` dan `bind_param()`) pada seluruh operasi input dan manipulasi data di dalam `class/Database.php`.

---

## 8. Jawaban Pertanyaan Pemahaman

1. **Jelaskan perbedaan class dan object dengan contoh.**  
   **Class** adalah cetak biru (*blueprint*) yang mendefinisikan struktur data (*property*) dan perilaku (*method*), sedangkan **object** adalah perwujudan nyata (*instance*) yang dibuat dari class tersebut menggunakan operator `new`.  
   *Contoh:* `class Mobil` adalah cetak birunya, sedangkan `$mobilA = new Mobil("Biru", "BMW", 10000000);` dan `$mobilB = new Mobil("Hijau", "Toyota", 250000000);` adalah dua object berbeda yang masing-masing menyimpan data secara independen.

2. **Apa fungsi constructor dan kapan `__construct()` dijalankan?**  
   Constructor berfungsi untuk menginisialisasi nilai awal *property* atau menyiapkan kebutuhan awal object (seperti membuka koneksi database) saat object pertama kali dibuat. Method `__construct()` dijalankan secara otomatis tepat ketika operator `new` dipanggil.

3. **Jelaskan perbedaan `public`, `private`, dan `protected`.**  
   - `public`: Dapat diakses dari mana saja (dalam class, class turunan, maupun luar class).
   - `private`: Hanya dapat diakses dari dalam class yang mendeklarasikannya sendiri.
   - `protected`: Dapat diakses dari dalam class yang mendeklarasikannya dan class turunannya (*inheritance*), tetapi tidak dari luar class.

4. **Apa fungsi `$this` di dalam method class?**  
   `$this` adalah referensi khusus yang menunjuk pada instance object yang sedang aktif memanggil method tersebut, sehingga method dapat membaca atau mengubah *property* milik object itu sendiri (contoh: `$this->warna = $warnaBaru;`).  5. **Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?** Karena file class library (seperti `Form.php` dan `Database.php`) hanya berisi definisi class beserta *property* dan *method*-nya tanpa perintah instansiasi object atau pencetakan HTML langsung, sehingga dapat dimuat ulang (`require_once`) secara modular di berbagai halaman.  6. **Jelaskan alur penggunaan class `Form` dari membuat object hingga menampilkan form.** Memuat file class dengan `require_once 'class/Form.php';` $\rightarrow$ membuat instance object (`$form = new Form($action,$submit);`) $\rightarrow$ mendaftarkan field input melalui `$form->addField(...)` ke dalam array `$fields` $\rightarrow$ memanggil `$form->displayForm()` untuk merender tag HTML `<form>`, `<table>`, dan elemen inputnya.  7. **Apa tanggung jawab class `Database`?** Mengelola koneksi ke server MySQL/MariaDB (membuka koneksi di constructor, mengatur charset `utf8mb4`, menutup koneksi) serta menyediakan method terpusat untuk menjalankan operasi CRUD (`SELECT`, `INSERT`, `UPDATE`, `DELETE`).  8. **Mengapa konfigurasi koneksi dipisahkan dari class `Database`?** Agar kredensial database (`host`, `username`, `password`, `db_name`) mudah disesuaikan dengan lingkungan server yang berbeda tanpa harus mengubah kode logika di dalam class `Database`, sekaligus menjaga keamanan kredensial.  9. **Apa perbedaan `module` dan `template`?** `module/` berisi logika fitur dan konten spesifik per halaman aplikasi (seperti `artikel/index.php`, `tambah.php`, `ubah.php`), sedangkan `template/` berisi komponen antarmuka bersama yang digunakan berulang di seluruh halaman (`header.php`, `sidebar.php`, `footer.php`).  10. **Apa fungsi `index.php` sebagai front controller?** Menjadi satu-satunya pintu masuk utama (*single entry point*) bagi seluruh request aplikasi, memuat class library, memecah segmen URL menjadi rute modul dan halaman, mencocokkannya dengan daftar route, lalu merakit `template` dan file `module` yang sesuai.  11. **Bagaimana `.htaccess` meneruskan URL ke `index.php`?** Melalui modul `mod_rewrite` Apache: ketika URL yang diminta bukan file fisik (`!-f`) maupun direktori nyata (`!-d`), aturan `RewriteRule ^(.*)$ index.php/$1 [QSA,L]` meneruskan path URL tersebut secara internal ke `index.php` beserta query string-nya (`QSA`) tanpa mengubah tampilan URL bersih di browser.  12. **Mengapa router perlu whitelist route?** Untuk membatasi agar hanya pasangan `modul/halaman` yang terdaftar secara eksplisit yang dapat dieksekusi, sehingga mencegah celah keamanan akses file ilegal (*Path Traversal* / *Local File Inclusion*) melalui manipulasi URL.  13. **Apa risiko SQL injection dan bagaimana prepared statement membantu menguranginya?** SQL injection terjadi ketika input pengguna digabungkan langsung ke string SQL sehingga karakter khusus dapat memanipulasi struktur query. *Prepared statement* (`prepare()` dan `bind_param()`) memisahkan struktur perintah SQL dari nilai datanya, sehingga input pengguna selalu diperlakukan murni sebagai data literal, bukan kode perintah SQL.  14. **Jelaskan alur request browser hingga konten modul ditampilkan.** Browser mengirim request URL $\rightarrow$ Apache menerapkan rewrite `.htaccess` ke `index.php` $\rightarrow$ `index.php` memuat class library dan mem-parsing URL $\rightarrow$ memeriksa kecocokan rute di `$routes` $\rightarrow$ memuat `template/header.php` dan `sidebar.php` $\rightarrow$ mengeksekusi file `module` yang memanfaatkan `Form` dan `Database` $\rightarrow$ menutup dengan `template/footer.php` dan mengirimkan hasil HTML ke browser.

---