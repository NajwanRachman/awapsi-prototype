# AGENTS.md — Aturan Proyek AWAPSI (Aplikasi Pengelolaan Surat Tugas Wasit AWAPSI Kabupaten Bandung)

## Aturan Bahasa
1. Gunakan **bahasa Indonesia** untuk semua jawaban, penjelasan, laporan progres, dokumentasi, dan komunikasi selama mengerjakan proyek ini.
2. Jangan mengubah kode yang sudah berfungsi hanya untuk mengganti bahasa. Pertahankan sintaks, nama fungsi, dan konfigurasi teknis yang memang harus menggunakan bahasa Inggris (seperti konvensi Laravel: `Controller`, `Model`, `Migration`, `Seeder`, `Middleware`, `Policy`, `FormRequest`).
3. Label antarmuka pengguna (UI), pesan validasi/error untuk pengguna, dan data domain AWAPSI menggunakan **bahasa Indonesia** sesuai dokumen Requirement & Design.

## Aturan Teknis & Operasional
1. Tech stack: Laravel 13 + MySQL (`awapsi_db`) + Blade + Tailwind CSS / Vite.
2. Jangan menjalankan `migrate:fresh` secara otomatis setelah aplikasi memiliki data produksi/penting tanpa izin eksplisit.
3. Jangan melakukan operasi Git apa pun (`git init`, `commit`, `push`, `pull`, dll.). Semua pekerjaan dilakukan secara lokal.
4. Ikuti Business Rules (BR-01 s.d. BR-14), Functional Requirements (FR-01 s.d. FR-16), dan Role Access Control (Ketua, Manager, Wasit) pada dokumen Requirement & Design.
