# DESIGN.md — Sistem Desain AWAPSI Kabupaten Bandung

Dokumen spesifikasi visual resmi untuk **Aplikasi Pengelolaan Surat Tugas & Laporan Wasit AWAPSI Kabupaten Bandung**, mengacu pada identitas visual organisasi olahraga Kabupaten Bandung bernuansa hijau.

---

## 1. Visual Theme & Atmosphere

AWAPSI Kabupaten Bandung mengusung estetika **Enterprise Sports Governance**: tegas seperti garis lapangan hijau, bersih seperti dokumen resmi federasi, dan terstruktur seperti sistem manajemen organisasi modern. Permukaan halaman menggunakan off-white lembut (`#F8FAF8`) dengan kartu putih (`#FFFFFF`) yang dibingkai garis tipis (`#E2E8F0`), dipadukan sidebar Forest Green (`#14532D`) sebagai jangkar navigasi dan aksen Gold (`#D4A017`) yang hemat untuk menandai elemen kehormatan atau prioritas tinggi.

- **Key attributes:** Otoritatif, Terstruktur, Lapangan Hijau Kab. Bandung, Tenang
- **Density:** Sedang — ruang bernapas yang cukup antar kartu dan baris tabel agar data perwasitan mudah dipindai
- **Personality:** Pengurus organisasi perwasitan tingkat kabupaten yang resmi, rapi, dan akuntabel

---

## 2. Color Palette & Roles

### Brand & Primary
| Name | Hex | Role |
|------|-----|------|
| Primary Forest Green | `#14532D` | Sidebar utama, header branding login, jangkar visual gelap |
| Primary Green | `#166534` | Primary CTA button, focus ring, tautan aksi utama |
| Emerald Green | `#16A34A` | Active navigation state, indikator positif, highlight progres |
| Light Green | `#86EFAC` | Aksen teks/ikon pada permukaan Forest Green |
| Soft Green | `#DCFCE7` | Latar lembut badge aktif/tersedia, sorotan baris |
| Gold Accent | `#D4A017` | Aksen kecil pada emblem `AW`, penanda prioritas/kehormatan |

### Neutral
| Name | Hex | Role |
|------|-----|------|
| Page Canvas | `#F8FAF8` | Latar belakang utama halaman |
| Surface White | `#FFFFFF` | Kartu, topbar, tabel, modal, input field |
| Text Primary | `#172B21` | Judul halaman, heading kartu, nilai KPI, teks utama |
| Text Secondary | `#64748B` | Label sekunder, metadata tabel, breadcrumb, caption |
| Border Subtle | `#E2E8F0` | Garis pembatas kartu, tabel, input, dan pemisah bagian |

### Semantic Status
| Name | Hex (Text / Bg) | Role |
|------|-----------------|------|
| Success / Terbit / Terdokumentasi | `#166534` / `#DCFCE7` | Surat Terbit, Terdokumentasi, Tersedia, Aktif |
| Warning / Diajukan / Terkirim | `#B45309` / `#FEF3C7` | Menunggu verifikasi, Diajukan, Terkirim, Berhalangan |
| Danger / Perlu Revisi / Nonaktif | `#BE123C` / `#FFE4E6` | Perlu Revisi, Akun Nonaktif, Kartu Merah, Aksi Hapus |
| Info / Disetujui / C2 | `#1D4ED8` / `#DBEAFE` | Keputusan verifikasi Disetujui, Status Ditinjau |

---

## 3. Typography Rules

### Font Stack
- **Display & Body:** `'Plus Jakarta Sans', 'Inter', ui-sans-serif, system-ui, sans-serif`
- **Monospace (Nomor Surat / Lisensi):** `ui-monospace, SFMono-Regular, Menlo, monospace`

### Type Scale
| Level | Size | Weight | Line Height | Letter Spacing | Font |
|-------|------|--------|-------------|----------------|------|
| H1 (Page Title) | 20px / 1.25rem | 700 | 1.30 | -0.015em | Sans |
| H2 (Section / Card Title) | 15px / 0.9375rem | 700 | 1.35 | -0.01em | Sans |
| H3 (KPI Value) | 28px / 1.75rem | 800 | 1.15 | -0.02em | Sans |
| Body | 14px / 0.875rem | 400 | 1.55 | 0 | Sans |
| Small (Table / Form) | 13px / 0.8125rem | 500 | 1.45 | 0 | Sans |
| Caption / Label | 12px / 0.75rem | 600 | 1.40 | 0.02em | Sans |

---

## 4. Component Stylings

### Buttons
- **Primary (`.btn-primary`):** Background `#166534`, text `#FFFFFF`, padding `8px 16px`, radius `8px`, weight `600`. Hover: `#14532D`. Focus: ring `2px rgba(22, 101, 52, 0.25)`. Disabled: `opacity: 0.6`.
- **Secondary (`.btn-secondary`):** Background `#FFFFFF`, border `1px solid #E2E8F0`, text `#172B21`, radius `8px`. Hover: `#F8FAF8`.
- **Emerald Action (`.btn-emerald`):** Background `#16A34A`, text `#FFFFFF`, radius `8px`. Hover: `#15803D`.
- **Danger (`.btn-danger`):** Background `#E11D48`, text `#FFFFFF`, radius `8px`. Hover: `#BE123C`.

### Inputs & Select
- Background `#FFFFFF`, border `1px solid #CBD5E1`, radius `8px`, padding `8px 12px`, text `#172B21`.
- Focus: border `#166534`, box-shadow `0 0 0 3px rgba(22, 101, 52, 0.14)`.

### Cards & Tables
- **Card (`.aw-card`):** Background `#FFFFFF`, border `1px solid #E2E8F0`, radius `12px`, shadow `0 1px 2px rgba(20, 83, 45, 0.04)`.
- **Table:** Header `#F8FAF8` dengan text `#475569` uppercase/semibold `12px`; baris hover `#F0FDF4/50`.

---

## 5. Layout Principles

- **Spacing Scale:** Kelipatan `4px` (`4, 8, 12, 16, 20, 24, 32px`).
- **Max Content Width:** `1280px` (`max-w-7xl`) dengan padding `16px` mobile, `24px` tablet, `32px` desktop.
- **Border Radius:** `6px` (badge/tag kecil), `8px` (button/input), `12px` (card/panel), `16px` (login container/modal).

---

## 6. Depth & Elevation

1. **Base:** `#F8FAF8` (latar halaman)
2. **Raised:** `#FFFFFF` + `shadow-xs` (`0 1px 2px rgba(20, 83, 45, 0.05)`)
3. **Sticky / Floating:** Topbar putih + `backdrop-blur` ringan, dropdown/toast `shadow-lg`
4. **Sidebar Anchor:** `#14532D` (Forest Green) tetap di sisi kiri desktop

---

## 7. Do's and Don'ts

- **DO:** Gunakan variabel CSS (`--aw-forest`, `--aw-primary`, `--aw-emerald`, `--aw-bg`, `--aw-text`) atau utility class konsisten di `app.css`.
- **DON'T:** Jangan memakai biru (`bg-blue-600`) sebagai warna tombol utama atau active nav.
- **DO:** Gunakan ruang putih/off-white yang lega di sekitar tabel dan grafik.
- **DON'T:** Jangan mewarnai seluruh latar kartu atau halaman dengan hijau pekat.

---

## 8. Responsive Behavior

- **Mobile (`< 640px`):** Sidebar menjadi drawer slide-over, KPI cards 1 kolom, tabel dibungkus `overflow-x-auto`, tombol aksi mudah disentuh (`min-height: 38px`).
- **Tablet (`640px – 1024px`):** KPI cards 2–3 kolom, filter grid 2 kolom.
- **Desktop (`>= 1024px`):** Sidebar permanen `256px` (`w-64`), konten utama fleksibel hingga `1280px`.

---

## 9. Agent Prompt Guide

- **Primary CTA:** `#166534` (hover `#14532D`)
- **Sidebar:** `#14532D` dengan active item `#16A34A` dan aksen `#D4A017`
- **Background:** `#F8FAF8`, **Card:** `#FFFFFF`, **Border:** `#E2E8F0`
- **Text:** `#172B21` (Primary), `#64748B` (Secondary)
- Semua perubahan visual harus menjaga seluruh route, policy, dan data aktual MySQL tetap utuh.
