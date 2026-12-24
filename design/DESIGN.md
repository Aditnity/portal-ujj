---
name: "Universitas Jarak Jauh — Design System"
description: "Sistem desain portal web informasi kampus daring Universitas Jarak Jauh yang terpercaya, modern, dan mudah diakses."
---

## Overview

Sistem desain **Universitas Jarak Jauh** dirancang untuk menghadirkan pengalaman informasi kampus daring yang profesional, ramah, terpercaya, dan inklusif. Gaya visual memadukan **Corporate / Modern** yang terstruktur dengan banyak ruang putih, sudut membulat yang lembut, serta motif halus berupa garis koneksi dan simpul jaringan (*network nodes*) yang melambangkan keterhubungan pembelajaran jarak jauh di seluruh Indonesia.

Seluruh komponen dirancang agar mudah dipindai, responsif pada ukuran **360 px**, **768 px**, dan **1280 px**, memenuhi standar kontras aksesibilitas WCAG AA, memiliki target sentuh minimal **44 px**, serta menampilkan indikator fokus keyboard yang jelas.

## Colors

Palet warna berakar pada biru tua kampus (`#0B2545`) sebagai warna utama yang memancarkan kredibilitas akademik, dipadukan dengan teal (`#0F766E`) sebagai warna pendukung dan tombol aksi utama. Kuning hangat (`#F59E0B`) digunakan secara hemat hanya untuk aksen dan sorotan dengan kontras teks gelap yang aman. Netral slate digunakan bertingkat dari terang ke gelap untuk latar, kartu, garis tepi, dan tipografi.

```yaml
colors:
  primary: "#0B2545"
  on-primary: "#FFFFFF"
  primary-hover: "#163B6B"
  primary-container: "#EBF1FF"
  on-primary-container: "#0B2545"
  secondary: "#0F766E"
  on-secondary: "#FFFFFF"
  secondary-hover: "#0D655E"
  secondary-container: "#CCFBF1"
  on-secondary-container: "#115E59"
  accent: "#F59E0B"
  on-accent: "#0F172A"
  accent-container: "#FEF3C7"
  on-accent-container: "#78350F"
  surface: "#F8FAFC"
  surface-card: "#FFFFFF"
  surface-subtle: "#F1F5F9"
  on-surface: "#0F172A"
  on-surface-muted: "#475569"
  outline: "#CBD5E1"
  outline-subtle: "#E2E8F0"
  slate-50: "#F8FAFC"
  slate-100: "#F1F5F9"
  slate-200: "#E2E8F0"
  slate-300: "#CBD5E1"
  slate-500: "#64748B"
  slate-700: "#334155"
  slate-900: "#0F172A"
  success: "#15803D"
  on-success: "#FFFFFF"
  success-container: "#DCFCE7"
  on-success-container: "#14532D"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  warning-container: "#FEF3C7"
  on-warning-container: "#78350F"
  error: "#DC2626"
  on-error: "#FFFFFF"
  error-hover: "#B91C1C"
  error-container: "#FEE2E2"
  on-error-container: "#7F1D1D"
  info: "#0369A1"
  on-info: "#FFFFFF"
  info-container: "#E0F2FE"
  on-info-container: "#0C4A6E"
```

## Typography

Sistem tipografi memadukan **Plus Jakarta Sans** untuk seluruh heading, navigasi, label, dan tombol guna memberi karakter modern dan tegas, serta **Inter** untuk paragraf, isi tabel, dan teks bantuan agar tetap nyaman dibaca pada ukuran kecil maupun layar lebar.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 34px
    fontWeight: 700
    lineHeight: 42px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.2px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 24px
    fontWeight: 600
    lineHeight: 32px
    letterSpacing: -0.15px
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Inter"
    fontSize: 18px
    fontWeight: 400
    lineHeight: 28px
    letterSpacing: 0px
  body-md:
    fontFamily: "Inter"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Inter"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 15px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0px
  label-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 13px
    fontWeight: 600
    lineHeight: 18px
    letterSpacing: 0.1px
  label-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  caption:
    fontFamily: "Inter"
    fontSize: 12px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak menggunakan **Fluid Grid** pada perangkat mobile (**360 px**) dan tablet (**768 px**), serta **Fixed-Max-Width Container** (`1280 px`) pada desktop. Ritme spasi memakai kelipatan dasar **8 px** dengan ruang putih yang lega antar bagian agar informasi akademik mudah dicerna. Seluruh elemen interaktif (tombol, input, tautan navigasi, toggle, dan aksi baris tabel) memiliki tinggi atau area sentuh minimal **44 px**.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 48px
  page-margin: 24px
  touch-target: 44px
```

## Elevation & Depth

Hierarki visual dibangun melalui lapisan permukaan putih di atas kanvas `slate-50` (`#F8FAFC`), dipadukan dengan garis tepi tipis `1px solid #E2E8F0` dan bayangan halus (*ambient shadow*) berwarna biru tua transparan (`0 4px 16px -2px rgba(11, 37, 69, 0.06)`). Fokus keyboard menggunakan cincin ganda yang kontras (`outline: 2px solid #0F766E; outline-offset: 2px`) atau cincin putih pada latar biru tua agar navigasi keyboard selalu terlihat jelas.

## Shapes

Bahasa bentuk bersifat ramah dan modern: seluruh kartu konten, dialog, dan panel admin menggunakan sudut membulat **16 px**, sedangkan tombol, input formulir, select, dan area unggah gambar menggunakan sudut **10 px**. Badge status memakai bentuk pil penuh (`9999px`).

```yaml
rounded:
  sm: 6px
  control: 10px
  DEFAULT: 10px
  card: 16px
  lg: 16px
  full: 9999px
```

## Motion & Micro-interaction

Transisi berlangsung cepat dan terukur agar antarmuka terasa responsif tanpa mengganggu fokus pembaca. Perubahan status tombol dan input selesai dalam `120ms`, sedangkan pembukaan accordion atau dialog masuk dalam `220ms`. Seluruh animasi menghormati `prefers-reduced-motion`.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

Seluruh teks antarmuka berbahasa Indonesia baku yang hangat, jelas, dan mudah dipahami calon mahasiswa, mahasiswa aktif, maupun pengelola portal admin.

- **Nada suara:** Informatif, ramah, dan terpercaya (mis. *"Belajar Tanpa Batas, Raih Masa Depan"*, *"Jelajahi Program Studi"*).
- **Kapitalisasi:** *Title Case* untuk judul bagian utama dan label menu navigasi; *Sentence case* untuk pesan bantuan, deskripsi kartu, dan pesan error.
- **Label tombol:** Gunakan frasa kata kerja yang menjelaskan hasil (*"Simpan Perubahan"*, *"Cari di Pusat Bantuan"*, *"Keluar"*), hindari label generik seperti *"OK"* atau *"Kirim"*.
- **Pesan error & status kosong:** Jelaskan penyebab secara spesifik dan arahkan ke langkah berikutnya (mis. *"Kategori tidak dapat dihapus karena masih memiliki 3 FAQ."*).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Accordion** → `@components/accordion.html` — `accordion-single`, `accordion-group`
- **Alert** → `@components/alert.html` — `alert-info`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
