# Website Sederhana Informasi Karakter Genshin Impact

Ini adalah proyek website sederhana yang menampilkan informasi beberapa karakter dari game Genshin Impact. Website ini dibuat menggunakan PHP, HTML, CSS (Bootstrap), dan data bersumber dari file JSON.

## Fitur

* **Halaman Utama (`header.php`):** Menampilkan daftar karakter yang tersedia (Albedo, Amber, Furina) dalam bentuk kartu.
* **Halaman Detail Karakter (`albedo.php`, `amber.php`, `furina.php`):**
    * Menampilkan gambar karakter.
    * Menampilkan daftar Talenta (Talents) karakter.
    * Menampilkan daftar Konstelasi (Constellations) karakter.
* **Data Dinamis:** Informasi karakter, talenta, dan konstelasi diambil secara dinamis dari file `.json` (`kuis.json`, `talent_albedo.json`, `talent_amber.json`, `talent_furina.json`).

## Struktur File

* `header.php`: Halaman utama yang menampilkan pilihan karakter.
* `albedo.php`: Halaman detail untuk karakter Albedo.
* `amber.php`: Halaman detail untuk karakter Amber.
* `furina.php`: Halaman detail untuk karakter Furina.
* `kuis.json`: Berisi data dasar (nama, gambar, deskripsi) untuk kartu karakter di halaman utama.
* `talent_albedo.json`: Berisi data talenta dan konstelasi Albedo.
* `talent_amber.json`: Berisi data talenta dan konstelasi Amber.
* `talent_furina.json`: Berisi data talenta dan konstelasi Furina.
* `Gambar/`: Direktori yang berisi semua aset gambar (gambar kartu, ikon talenta, ikon konstelasi).

## Teknologi yang Digunakan

* **PHP:** Digunakan untuk memuat data dari file JSON dan menampilkannya secara dinamis di halaman web.
* **HTML:** Sebagai struktur dasar halaman web.
* **Bootstrap 5:** Digunakan untuk styling CSS agar tampilan menjadi responsif dan modern.
* **JSON (JavaScript Object Notation):** Digunakan sebagai tempat penyimpanan data informasi karakter.
* **Google Fonts:** Menggunakan font "Rowdies" untuk tampilan judul.

## Cara Menjalankan Proyek

1.  Pastikan Anda memiliki web server lokal (seperti XAMPP, MAMP, atau WAMP) yang sudah terinstal dan berjalan.
2.  Letakkan semua file proyek ini (termasuk folder `Gambar/`) ke dalam direktori `C:\xampp\htdocs`.
3.  Buka browser Anda dan akses proyek melalui `localhost/nama_folder/header.php`. (Ganti `nama_folder` dengan nama folder tempat Anda menyimpan file-file ini).