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

<!-- antislop:start -->
## antislop
For UI, copy, people, mobile layout, code comments, or a pixel clone from a reference, read these installed skill files directly (use these paths even if a same-named global skill exists):
- Core filter, always on: `antislop`: `.agents/skills/antislop/SKILL.md`
Before starting, follow the core's "Two Usage Modes" section in strict order: explicit session instruction first, then global preference, then ask. A session instruction always wins. For a resolved mode, say `antislop active: <mode> (session override).` or `antislop active: <mode> (global preference).` once before presenting findings or making edits, using the actual mode and source. Acknowledging the user's request without naming the source does not replace this notice.
Only an explicit choice of antislop during or after selects a session mode. A request to review, audit, or avoid file edits does not select a mode; read the global preference in that case. Another skill's mode does not select antislop's mode.
If the mode is unresolved, ask during/after and end the response; wait for the answer before any UI review, planning, or concept. For read-only tasks, put the active-mode notice only at the start of the final answer, never in progress messages. For editing tasks, announce before the first edit and omit it from the final answer.
To update antislop later: `npx antislop-ai --update`, or run `npx antislop-ai` and pick Overwrite them.
<!-- antislop:end -->
