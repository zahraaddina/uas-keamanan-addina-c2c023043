# UAS Keamanan Data & Informasi  
**Simulasi Website Rentan dan Versi Aman**

> ⚠️ **Catatan Penting**  
> Project ini dibuat **hanya untuk keperluan pendidikan dan praktikum akademik**  
> pada mata kuliah **Keamanan Data & Informasi**.  
> Seluruh simulasi kerentanan ditujukan untuk pembelajaran, **bukan untuk eksploitasi
> pada sistem nyata**.

---

## 📌 Deskripsi Project

Project ini merupakan simulasi aplikasi web sederhana yang terdiri dari dua versi:

- **Versi Rentan (vulnerable)**  
  Digunakan untuk mempelajari dan menguji kerentanan keamanan web seperti:
  - Brute Force Login
  - Cross-Site Scripting (XSS)
  - Local File Inclusion (LFI)

- **Versi Aman (secure)**  
  Merupakan versi hasil mitigasi dari kerentanan pada versi rentan dengan
  menerapkan praktik keamanan web yang baik.

Pengguna dapat memilih versi yang ingin diuji melalui halaman `index.php`.

---
## 🔓 Deskripsi Kerentanan (Versi Rentan)
1. Brute Force Login
- Login tidak membatasi jumlah percobaan
- Password disimpan tanpa hashing
-Penyerang dapat mencoba kredensial berulang kali

2. Cross-Site Scripting (XSS)
- Input komentar tidak difilter
- Script berbahaya dapat dieksekusi di browser pengguna lain

3. Local File Inclusion (LFI)
- Parameter file diambil langsung dari input user
- Penyerang dapat mengakses file sensitif server

## 🔐 Teknik Mitigasi (Versi Aman)
1. Keamanan Login
- Password di-hash menggunakan password_hash()
- Verifikasi menggunakan password_verify()
- Rate limiting & account lock sementara setelah gagal login
- Session management

2. Proteksi CSRF
- Implementasi CSRF Token pada form komentar
- Validasi token sebelum memproses request

3. Pencegahan XSS
- Output encoding menggunakan htmlspecialchars()

4. Pencegahan LFI
- Whitelist file menggunakan array allowed_pages
- Input user tidak langsung digunakan untuk include

## 📊 Analisis Risiko Singkat
1. Dampak
Kerentanan dapat menyebabkan pengambilalihan akun, manipulasi data,
dan kebocoran informasi apabila tidak dimitigasi.

2. Kemungkinan
Sangat mungkin terjadi pada aplikasi web sederhana tanpa pengamanan,
terutama pada fitur login dan input pengguna.

3. Prioritas Perbaikan
Prioritas utama diberikan pada mekanisme autentikasi dan validasi request,
diikuti dengan proteksi CSRF dan validasi input untuk mencegah serangan lanjutan.

---