# Automatic Caption Generator

Generator caption media sosial berbasis PHP native + JavaScript dengan pendekatan rule-based (template + kutipan + slang) yang menampilkan 3 opsi caption siap pakai. UI menggunakan Bootstrap, berjalan di `localhost` via XAMPP.

## Fitur
- Basis data SQLite untuk template caption, kutipan, dan slang.
- Rule-based generation: gabungkan vibe, keyword, CTA per platform, emoji, dan slang.
- 3–6 opsi caption unik setiap generate + tombol copy semua.
- Preset cepat untuk isi otomatis + fitur reshuffle.
- Rekomendasi hashtag otomatis berdasarkan vibe & keyword.
- UI minimalis dengan Bootstrap + custom glassmorphism.
- Copy-to-clipboard per caption.

## Prasyarat
- XAMPP (Apache + PHP). SQLite sudah built-in.

## Cara Menjalankan
1. Salin folder ini ke `C:\xampp\htdocs\Automatic-Caption-Generator`.
2. Jalankan Apache dari XAMPP Control Panel.
3. Buka browser ke `http://localhost/Automatic-Caption-Generator/`.
4. Isi form (vibe, keyword, platform) lalu tekan **Generate Caption**.

## Struktur Utama
- `index.php` – halaman utama + form + preset + seeding DB otomatis.
- `generate.php` – API sederhana yang membangun caption rule-based + hashtag.
- `db.php` – koneksi + inisialisasi/seed SQLite di `data/captions.db`.
- `assets/app.js` – logika front-end, fetch API, render, copy.
- `assets/style.css` – gaya minimalis + glass effect.

## Kustomisasi Cepat
- Tambah template: insert ke tabel `templates` (kolom `vibe`, `text`). Placeholder yang didukung: `{KEYWORD}`, `{VIBE}`, `{QUOTE}`, `{SLANG}`, `{CTA}`, `{EMOJI}`.
- Tambah slang: tabel `slang` kolom `text`.
- Tambah quote: tabel `quotes` kolom `text`, `author`.

## Catatan
- Jika butuh reset data, hapus file `data/captions.db` dan refresh halaman (akan reseed).

