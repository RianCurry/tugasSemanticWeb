# Design System (Ringkas) — PAO Semantic

## Arah visual
- Bersih, profesional, kontras jelas, ramah mobile (tanpa framework CSS).
- Satu identitas: "PAO Semantic / Portal Administrasi Kependudukan".

## Token (CSS `:root` di `resources/views/layouts/app.blade.php`)
- Warna: `--bg #f6f7f9`, `--surface #ffffff`, `--ink #1f2937`, `--muted #5f6b7a`, `--primary #0f4c81`, `--border #dbe2ea`, status `--success/#b42318/#b45309`.
- Radius: `10px` (kartu/input/tombol), `999px` (badge). Shadow halus `--shadow`.
- Spasi dasar: 4/8/12/16/24/32px.
- Tipografi: system-ui stack; body 15px/1.55; judul page 1.65rem; label 0.88rem.

## Komponen
- **App shell**: topbar (brand + nav per peran + user menu), container max 1180px, footer.
- **Navigasi per peran**: Publik (Beranda,Pencarian,Masuk); User (Beranda,Pencarian,Dashboard,Akun); Admin (+Pengguna,Data Penduduk,Sumber,Status,Audit,Ontologi).
- **Button**: `.btn` (default), `.btn-primary`, `.btn-danger`, `.btn-sm`, `.btn-block`.
- **Form**: `.field` + label + input/select; focus ring biru; error `.error`.
- **Card**: `.card` / `.card-header` / `.card-body`; stat card `.stat-card`.
- **Table**: `.table-wrap` + `table` striped header, row hover.
- **Badge/Pill**: `.badge` varian success/danger/muted/info/warning.
- **Alert**: `.alert-success|error|info|warning`.
- **Pagination**: `.pager`.
- **State**: `.empty` (kosong), halaman error `resources/views/errors/403|404|500.blade.php`.

## Aksesibilitas & responsif
- Skip link, focus-visible, kontras teks utama tinggi, target sentuh >=44px.
- Breakpoint: <=980px nav kolaps, tabel scroll horizontal, grid menjadi 1 kolom.

## Ikon
- Inline SVG sederhana (tanpa dependensi ikon eksternal) untuk aksi/ilustrasi ringan.
