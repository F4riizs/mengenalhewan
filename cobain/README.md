# Dunia Hewan 🐾

Website edukasi untuk anak usia 4–8 tahun mengenal hewan: habitat, makanan, ciri-ciri, dan suaranya.
Dibuat dengan PHP biasa, **tanpa database**.

## Cara menjalankan

Buka terminal di folder ini (`cobain`), lalu ketik:

```
php -S localhost:8000
```

Setelah itu buka **http://localhost:8000** di browser.

## Struktur folder

```
cobain/
├── index.php                  ← PINTU MASUK. Mengatur halaman mana yang tampil
│                                 (Beranda, Kategori, Detail, Kuis, Tentang)
├── README.md                  ← file ini
│
├── data/
│   └── hewan.php              ← DAFTAR 10 HEWAN (nama, habitat, makanan, ciri, dll)
│
├── includes/                  ← potongan kode PHP yang dipanggil index.php
│   ├── fungsi.php             ← fungsi bantu kecil: h(), url(), asset(), foto()
│   ├── template.php           ← kerangka halaman: header/menu, footer, kartu hewan
│   ├── kuis-logika.php        ← logika kuis: acak soal, cek jawaban, hitung skor
│   ├── latar.php              ← gambar latar panggung (darat, air, udara)
│   └── karakter/              ← gambar SVG tiap hewan
│       ├── karakter.php       ← alat gambar umum + memanggil file hewan di bawah
│       ├── hewan-darat.php    ← anjing
│       ├── hewan-kucing.php   ← kucing
│       ├── hewan-ternak.php   ← ayam, kuda, sapi
│       ├── hewan-udara.php    ← elang, burung hantu, merpati
│       └── hewan-air.php      ← paus, lumba-lumba
│
└── assets/                    ← file yang langsung dikirim ke browser
    ├── css/style.css          ← tampilan (warna, ukuran, tata letak)
    ├── js/app.js              ← animasi, suara, efek interaktif
    └── audio/<slug>.mp3       ← suara tiap hewan (mis. merpati.mp3)
```

## Alur singkat

1. Browser membuka `index.php?p=...` (contoh: `?p=detail&id=kucing`).
2. `index.php` memuat data hewan dan semua file di `includes/`.
3. Sesuai nilai `p`, `index.php` menampilkan halaman yang diminta.
4. Di browser, `assets/js/app.js` menjalankan animasi dan memutar suara dari `assets/audio/`.

## Mau mengubah sesuatu? Buka file ini

| Ingin…                              | Edit file                                  |
|-------------------------------------|--------------------------------------------|
| Mengubah teks/info hewan            | `data/hewan.php`                           |
| Mengganti suara hewan               | taruh file di `assets/audio/<slug>.mp3`    |
| Memakai foto asli, bukan gambar SVG | taruh file di `assets/img/<slug>.jpg`      |
| Mengubah warna / tampilan           | `assets/css/style.css`                     |
| Mengubah animasi / efek klik        | `assets/js/app.js`                         |
| Mengubah menu atau footer           | `includes/template.php`                    |
| Mengubah jumlah soal kuis           | `includes/kuis-logika.php`                 |
| Mengubah isi suatu halaman          | `index.php` (cari `=== HALAMAN ...`)       |

`<slug>` adalah kunci hewan di `data/hewan.php`, misalnya `anjing`, `burung-hantu`, atau `lumba-lumba`.
