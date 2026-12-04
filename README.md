# Safe Akademik — Studi Kasus Remediasi Keamanan Web (PHP/MySQL)

Versi aman dari aplikasi web Sistem Informasi Akademik setelah dilakukan audit dan perbaikan kode dari versi rentan ([`vuln-akademik`](https://github.com/DikyAriS/vuln-akademik)). Proyek ini mendemonstrasikan penerapan *secure coding* dasar untuk menutup celah OWASP Top 10 pada PHP native.

## Ringkasan Celah yang Diperbaiki

| Celah pada `vuln-akademik` | File Terdampak | Perbaikan pada `safe-akademik` |
| :--- | :--- | :--- |
| **SQL Injection (Login Bypass)** | `index.php` | Mengganti string concatenation query dengan `mysqli` Prepared Statements (`prepare` + `bind_param`). |
| **SQL Injection (CRUD & Pencarian)** | `siswa.php`, `detail.php`, `siswa_tambah.php`, `siswa_edit.php`, `siswa_hapus.php` | Menggunakan Prepared Statements pada seluruh query dinamis dan memaksa tipe parameter ID menjadi integer `(int)`. |
| **Reflected XSS** | `siswa.php` | Menerapkan *output encoding* menggunakan `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` pada parameter pencarian. |
| **Stored XSS** | `detail.php`, `siswa.php`, `siswa_edit.php`, `dashboard.php` | Melakukan *escaping* pada seluruh output data mahasiswa, catatan nilai, komentar dosen, dan username session. |
| **Plaintext Password & Session Fixation** | `index.php`, `config.php` | Menggunakan verifikasi hash (`password_verify`), `session_regenerate_id(true)` saat login, pemisahan kredensial lewat *environment variable*, serta menyembunyikan detail error database dari pengguna. |

## Catatan Pengembangan Lanjutan
Untuk pengerasan lebih lanjut di lingkungan produksi, langkah berikutnya mencakup penambahan CSRF token pada seluruh form serta mengubah aksi penghapusan data (`siswa_hapus.php`) dari `GET` menjadi `POST`.