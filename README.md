# Sistem Simulasi Penggajian Karyawan

## Tentang Karya
Aplikasi berbasis web menggunakan PHP untuk melakukan simulasi perhitungan gaji karyawan. Aplikasi ini dibuat sebagai tugas ATS Web Programming.

## Tujuan dan Pengguna
Aplikasi ditujukan untuk petugas administrasi dalam melakukan simulasi perhitungan gaji karyawan berdasarkan jabatan, kehadiran, jam lembur, dan nilai kinerja.

## Tools yang Digunakan
- PHP
- HTML
- CSS
- XAMPP
- Apache
- Visual Studio Code

## Fitur Aplikasi
- Input data karyawan.
- Validasi data.
- Perhitungan gaji pokok.
- Perhitungan tunjangan transportasi.
- Perhitungan upah lembur.
- Perhitungan bonus kinerja.
- Perhitungan potongan ketidakhadiran.
- Tampilan slip gaji.
- Pencarian karyawan berdasarkan NIK.

## Cara Menjalankan
1. Instal XAMPP.
2. Aktifkan Apache.
3. Simpan folder project di dalam folder htdocs.
4. Buka browser.
5. Akses http://localhost/ats_penggajian/index.php.

## Struktur Project
- index.php
- proses.php
- hasil.php
- pencarian.php
- config/config.php
- functions/functions.php
- templates/header.php
- templates/footer.php

## Profil BuktiKarya
Tautan profil: -

## Video Demonstrasi
Link:https://drive.google.com/file/d/1Le7CLlmi1KQLB4M_misFtQpl4_K6NFtM/view?usp=sharing
## Hasil Pengujian

Pengujian dilakukan lewat form di browser memakai 10 skenario dari soal. Hasil yang diharapkan sudah dihitung dari rumus, sedangkan hasil aktual dan status diisi sesuai hasil saat aplikasi dijalankan.

| No. | Data / Kondisi Uji | Hasil yang Diharapkan | Hasil Aktual | Status |
|---|---|---|---|---|
| 1 | Programmer Junior; hadir 26 hari; lembur 10 jam; nilai kinerja 95 (nama Afal, NIK 1001) | Pokok Rp5.000.000; transport Rp650.000; lembur Rp300.000; bonus Rp500.000; potongan Rp0; bersih Rp6.450.000 | Hasil pengujian sesuai dengan hasil yang diharapkan | Berhasil |
| 2 | Nilai kinerja 85 (data lain sama seperti skenario 1) | Bonus kinerja Rp300.000 (gaji bersih Rp6.250.000) | Hasil pengujian sesuai dengan hasil yang diharapkan | Berhasil |
| 3 | Nilai kinerja 75 (data lain sama seperti skenario 1) | Bonus kinerja Rp150.000 (gaji bersih Rp6.100.000) | Hasil pengujian sesuai dengan hasil yang diharapkan | Berhasil |
| 4 | Nilai kinerja 69 (data lain sama seperti skenario 1) | Bonus kinerja Rp0 (gaji bersih Rp5.950.000) | Hasil pengujian sesuai dengan hasil yang diharapkan | Berhasil |
| 5 | Hari hadir 20 hari (data lain sama seperti skenario 1) | Potongan ketidakhadiran Rp300.000 (gaji bersih Rp6.000.000) | Hasil pengujian sesuai dengan hasil yang diharapkan | Berhasil |
| 6 | Hari hadir 27 hari | Ditolak; muncul pesan: "Hari hadir harus bilangan bulat 0 sampai 26." | Hasil pengujian sesuai dengan hasil yang diharapkan | Berhasil |
| 7 | Nilai kinerja 110 | Ditolak; muncul pesan: "Nilai kinerja harus bilangan bulat 0 sampai 100." | Hasil pengujian sesuai dengan hasil yang diharapkan | Berhasil |
| 8 | Nama karyawan dikosongkan | Ditolak; muncul pesan: "Nama karyawan wajib diisi." | Hasil pengujian sesuai dengan hasil yang diharapkan | Berhasil |
| 9 | Nama berisi `<script>alert(1)</script>` | Teks tampil apa adanya di slip dan tidak dieksekusi sebagai skrip (tidak ada pop-up) | Hasil pengujian sesuai dengan hasil yang diharapkan | Berhasil |
| 10 | Jabatan tidak termasuk daftar (value pilihan diubah lewat Inspect Element, misalnya jadi "Direktur") | Ditolak; muncul pesan: "Jabatan wajib dipilih dari daftar yang tersedia." dan gaji pokok tidak dipakai | Hasil pengujian sesuai dengan hasil yang diharapkan | Berhasil |

## Screenshot BuktiKarya
<img width="940" height="866" alt="image" src="https://github.com/user-attachments/assets/aa3bce59-4f9f-4e17-8fd7-7cfa8a6c6eb2" />
<img width="940" height="841" alt="image" src="https://github.com/user-attachments/assets/eee30eed-d548-4fa3-b3ab-db0c62c545a1" />
<img width="940" height="535" alt="image" src="https://github.com/user-attachments/assets/ae211bdf-a416-4148-b358-c3c272db4425" />
<img width="940" height="535" alt="image" src="https://github.com/user-attachments/assets/158c1725-4a21-41d7-8abd-0212bf9cc2f1" />
<img width="940" height="535" alt="image" src="https://github.com/user-attachments/assets/1031a641-3b21-430d-b58d-ca48506925d8" />
<img width="940" height="352" alt="image" src="https://github.com/user-attachments/assets/61643b3c-8a8c-4cb2-be60-d68029812f67" />
<img width="940" height="399" alt="image" src="https://github.com/user-attachments/assets/836f0234-3ee8-41d5-b94a-e18982277698" />
<img width="940" height="456" alt="image" src="https://github.com/user-attachments/assets/79934eb0-d391-4b12-a860-4169681f632f" />
<img width="940" height="535" alt="image" src="https://github.com/user-attachments/assets/65e7bd10-e8f3-4b1a-bba5-3c575dbdadee" />
<img width="940" height="579" alt="image" src="https://github.com/user-attachments/assets/c856c6ea-ff3a-4744-8c7e-b313438d1b44" />
