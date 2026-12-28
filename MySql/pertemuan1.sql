/* LATIHAN MYSQL PERTEMUAN 1 */

-- Artinya membuat database dengan nama belajar_sql
CREATE DATABASE belajar_sql;

-- B. Memilih database yang akan digunakan 
USE belajar_sql;

-- C. Membuat tabel siswa
CREATE TABLE siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50),
    umur INT
);
/* 
Penjelasan:
Perintah.              Fungsi
CREATE TABLE       Membuat tabel
id                    Kolom identitas
INT                  Tipe data angka bulat
AUTO_INCREMENT   Nomor bertambah otomatis
PRIMARY KEY       Identitas unik
VARCHAR(50)       Teks maksimal 50 karakter
*/

-- D. Memasukkan data ke table siswa
INSERT INTO siswa (nama, umur)
VALUES
('Ali', 18),
('Budi', 17),
('Citra', 19);

-- E. Menampilkan data
SELECT * FROM siswa;

/* 
Contoh hasilnya:
id      nama     umur
1      Ali         18
2.     Budi       17
3.     Citra       19
*/