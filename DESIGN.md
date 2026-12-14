# DESIGN.md — Website Desa Camplong II

## Design Direction
- **Identity:** Portal Digital & Layanan Mandiri Pemerintah Desa Camplong II (Kec. Fatuleu, Kab. Kupang, NTT).
- **Visual Language:** *Civic-Precision Modern* — arsitektur antarmuka publik yang bersih, tegas, dan futuristik melalui grid struktural 1px, tipografi geometris-humanis yang mudah dibaca di ponsel warga di luar ruangan, serta penanda status yang jujur.
- **Dial:** `ENERGY 2 / RHYTHM 2 / MOTION 1`

## Color Tokens (Max 2 Core + 1 Accent + Neutrals)
- **Canvas & Surfaces (Neutrals):**
  - Canvas: `#F8FAFC` (`slate-50`)
  - Elevated Surface: `#FFFFFF`
  - Recessed Field: `#F1F5F9` (`slate-100`)
  - Ink Primary: `#0F172A` (`slate-900`)
  - Ink Muted: `#475569` (`slate-600`)
  - Structural Hairline: `#E2E8F0` (`slate-200`)
- **Core 1 — Civic Navy (`#0B1F3A` / `#102A4C`):** Header institusional, sidebar admin, dan anchor identitas desa.
- **Core 2 — Civic Cobalt (`#1D4ED8`):** Fokus input, tautan aktif, dan aksen navigasi sekunder.
- **Deliberate Accent — NTT Amber (`#D97706` / `#C2410C`):** Hanya dipakai pada tombol aksi utama warga (CTA), penanda aktif, dan sorotan penting agar tetap menjadi titik fokus.
- **Semantic Status:** Emerald (`#047857`) selesai/terpenuhi, Amber (`#B45309`) diproses, Rose (`#BE123C`) ditolak/laporan darurat.

## Typography
- **Display & UI:** `'Plus Jakarta Sans', system-ui, sans-serif` — bobot jelas (`600`–`800`), *sentence case* (hindari uppercase italic berlebih), `text-wrap: balance` pada heading dan `text-wrap: pretty` pada paragraf.
- **Data / Tabular:** `'JetBrains Mono'` / `font-variant-numeric: tabular-nums` untuk jam, NIK, kode tracking, statistik, dan nominal rupiah APBDesa.

## Elevation, Radius, & Motion Rules
- **Radius:** Card `1rem` (`rounded-2xl`), Input/Button `0.75rem` (`rounded-xl`), Badge `0.375rem` (`rounded-md`). Hindari radius ekstrem seragam (`rounded-[3rem]+`).
- **Elevation:** Gunakan border struktural `1px solid #E2E8F0` + `shadow-xs` sebagai dasar; `shadow-lg` hanya untuk popover, modal `<dialog>`, dan sticky topbar.
- **Glassmorphism:** Maksimal 1 elemen aktif (sticky desktop topbar `backdrop-blur-md`).
- **Motion (`MOTION 1`):** Transisi cepat `150ms–220ms` saat hover/focus/buka-tutup. Tanpa animasi loop (`animate-pulse`, `animate-ping`, `animate-flip`, `animate-bounce`). Patuhi `prefers-reduced-motion: reduce`.

