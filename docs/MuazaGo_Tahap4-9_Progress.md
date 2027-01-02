# MuazaGo: progress tahap 4 sampai 9

Dibuat 29 Desember 2026. Rencananya ada di `MuazaGo_Tahap4-9_Rencana.md`.
**Posisi sekarang:** tahap 4.0 lulus 30 Des 2026. Tahap 4 lulus 2 Jan 2027. Tahap 5 lulus 2 Jan 2027. Tahap 6 lulus 2 Jan 2027, perbaikan sebelum 7A selesai. Berikutnya tahap 7A.

## Cara mengisi
- Status: **Belum**, **Berjalan**, atau **Lulus** dengan tanggalnya.
- Kolom "Hasil asli" diisi dengan hasil yang benar-benar terlihat, bukan salinan target.
- Kolom "Di mana" diisi Asli atau Salinan (database).
- Bagian Perubahan diisi setiap kali satu file selesai, bukan di akhir tahap, supaya bisa dilanjutkan di sesi lain.
- Tahap baru Lulus kalau semua ujinya lulus. Uji yang dilewati ditulis alasannya.

## Ringkasan
| Urutan | Tahap | Isi | Uji negatif | Uji positif | Status |
|---|---|---|---|---|---|
| 1 | 4.0 | Perbaikan kecil | 6 / 6 | 7 / 7 | Lulus 30 Des 2026 |
| 2 | 4 | Halaman dan form Listings seller | 12 / 12 | 8 / 8 | Lulus 2 Jan 2027 |
| 3 | 5 | Pendaftaran seller | 8 / 8 | 3 / 3 | Lulus 2 Jan 2027 |
| 4 | 6 | Menu admin tanpa komisi | 8 / 8 | 5 / 5 | Lulus 2 Jan 2027 |
| 5 | 7A | Seller menyetujui pesanan | 0 / 5 | 0 / 3 | Belum |
| 6 | 8 | Stok dan pembayaran | 0 / 9 | 0 / 5 | Belum |
| 7 | 7B | Pengiriman | 0 / 4 | 0 / 3 | Belum |
| 8 | 7C | Komisi | 0 / 4 | 0 / 5 | Belum |
| 9 | 7D | Dashboard dan Shop Profile seller | 0 / 2 | 0 / 2 | Belum |
| 10 | 9 | Pengujian menyeluruh | lihat bagian Tahap 9 | | Belum |

Total uji tahap 4.0 sampai 7D: 99 (58 negatif, 41 positif).

## Keputusan
| No | Pertanyaan | Dibutuhkan sebelum tahap | Keputusan | Tanggal |
|---|---|---|---|---|
| K1 | Boleh seller membeli? | 8 | Belum | |
| K2 | Isi form pendaftaran | 5 | Disetujui: nama toko, URL toko, negara, dan deskripsi. Alamat dan telepon tidak dibuat | 2 Jan 2027 |
| K3 | Status Delivered | 7B | Belum | |
| K4 | Login admin | 6 | Disetujui: email dan password, magic link ditolak untuk admin | 29 Des 2026 |
| K5 | Cara menonaktifkan seller | 6 | Disetujui: kolom aktif di `stores`, bukan `users.account_status`, supaya orangnya tetap bisa berbelanja | 2 Jan 2027 |
| K6 | Kategori bisa dinonaktifkan? | 6 | Disetujui: tidak, cukup boleh dihapus kalau kosong | 2 Jan 2027 |
| K7 | Status saat seller menolak pesanan | 7A | Disetujui: status `Rejected` dengan alasan, beda dari Cancelled oleh pembeli. Butuh kolom alasan di `orders` | 2 Jan 2027 |
| K8 | Kapan tarif komisi disimpan | 8 | Disetujui: saat Paid, lalu dihitung sebagai komisi final saat Completed. Kolom tarifnya dibuat di tahap 8 | 2 Jan 2027 |
| K9 | Produk dinonaktifkan setelah pesanan disetujui | 8 | Belum | |
| K10 | Foto terakhir boleh dihapus? | 4 | Disetujui: tidak boleh, minimal 1 foto. Peninjauan ulang keputusan 3B.3D | 29 Des 2026 |
| K11 | Pembeli boleh batal saat Awaiting Payment? | 7A | Disetujui: boleh, karena stok belum berkurang | 2 Jan 2027 |
| K12 | Produk perlu persetujuan admin satu per satu? | 6 | Disetujui: tidak, produk terbit langsung. Yang dicek status tokonya | 29 Des 2026 |
| K13 | Konsep aliran uang | 7C | Disetujui: uang lewat MuazaGo dulu, diteruskan ke seller setelah Completed dipotong komisi, ongkir utuh untuk seller. Bukan split payment. Di sistem hanya simulasi: angkanya dihitung dan dicatat, tanpa saldo, transfer, atau data rekening seller | 2 Jan 2027 |
| K14 | Mata uang | 8 | Disetujui: USD saja, tanpa konversi. QRIS dibiarkan dulu, ditinjau lagi di tahap 8 karena QRIS asli memakai rupiah | 2 Jan 2027 |
| K15 | Pesanan di toko yang dinonaktifkan | 7A | Disetujui: seller tidak bisa memproses, pembeli boleh membatalkan, dan pesanan bisa diproses lagi kalau tokonya diaktifkan | 2 Jan 2027 |

## Masalah
| No | Tingkat | Diperbaiki di | Status |
|---|---|---|---|
| M1 | Tinggi | 4.0, 5, 6 | Sisi pembeli terpasang 30 Des 2026. Pendaftaran seller (5) dan admin (6.2) 2 Jan 2027. Selesai |
| M2 | Tinggi | 8 | Belum |
| M3 | Tinggi | 8 | Belum |
| M4 | Sedang | 8 | Belum |
| M5 | Rendah | 4.0 | Selesai 30 Des 2026 |
| M6 | Rendah | 4.0 | Selesai 29 Des 2026 |
| M7 | Rendah | 4.0 | Selesai 30 Des 2026 |
| M8 | Sedang | 8, menunggu K1 | Belum |
| M9 | Sedang | 4, 6 | Selesai. Sisi seller 30 Des 2026, admin 2 Jan 2027 (6.2) |
| M10 | Sedang | 4.0 (pembeli), 4 (seller) | Selesai 1 Jan 2027. Pembeli 30 Des 2026, seller lewat 4.3 sampai 4.5 |
| M11 | Rendah | 4 | Selesai 30 Des 2026 |
| M12 | Rendah | 4 | Selesai 1 Jan 2027 |
| M13 | Sedang | 5 | Selesai 2 Jan 2027. Role user 7 di `ecommerce_db` sudah dikembalikan ke buyer |
| M14 | Tinggi | 6 | Selesai 2 Jan 2027 (6.5) |
| M15 | Tinggi | 6 | Selesai 2 Jan 2027 |
| M16 | Sedang | 6 | Selesai 2 Jan 2027 (6.5) |
| M17 | Sedang | 6 | Selesai 2 Jan 2027 (6.8) |
| M18 | Sedang | 7A | Belum |
| M19 | Rendah | 8 | Belum |
| M20 | Rendah | 4.0 | Selesai 30 Des 2026 |
| M21 | Sedang | 4.0f, 9 | Sementara tertangani lewat database/schema.sql. Migration yang benar dan data awal tetap dikerjakan di tahap 9. |
| M22 | Rendah | 7D | Belum |
| M23 | Sedang | Sebelum 7A | Selesai 2 Jan 2027 |

Penjelasan tiap nomor ada di bagian 2 rencana.

---

## Tahap 4.0: Perbaikan kecil
Status: **Lulus** 30 Des 2026

### Langkah
- [x] 4.0a Hapus dua route foto dari grup admin (M6)
- [x] 4.0b bagian 1: token baru di respons dan JavaScript sisi pembeli (M10)
  - [x] `public/assets/js/wishlist.js`
  - [x] `public/assets/js/cart-actions.js` (satu antrean dengan `wishlist.js`)
  - [x] `app/Views/cart/index.php` (ubah jumlah, hapus, dan checkout lewat satu antrean)
  - [x] `app/Views/wishlist/index.php` (antrean, pesan 403, klik dobel, dan muat ulang setelah hapus menunggu aksi lain)
- [x] 4.0b bagian 2: filter CSRF (M1)
  - [x] Filter `csrf` di 15 route pembeli
  - [x] `app/Views/components/header.php`: form POST terkunci setelah kiriman pertama
  - [x] `app/Filters/CsrfFilter.php`: form dari tab lama dikembalikan ke halaman asalnya dengan pesan
  - [x] `app/Views/profile/index.php`: tampilkan pesan error
  - [x] `app/Views/address/index.php`: tampilkan pesan error
- [x] 4.0c Route kartu utama (M5)
- [x] 4.0d Link produk di detail pesanan (M7)
- [x] 4.0e Folder view login (M20)
- [x] 4.0f Export struktur database (M21), manual, versi pertama di-commit
- [x] 4.0f lanjutan: simpan ulang `database/schema.sql` sebagai UTF-8, sudah di-commit (`581e6a3`)

### Perubahan
- File diubah: `app/Config/Routes.php` (4.0a, 4.0b, 4.0c), `public/assets/js/wishlist.js` (4.0b), `public/assets/js/cart-actions.js` (4.0b), `app/Views/cart/index.php` (4.0b), `app/Views/wishlist/index.php` (4.0b), `app/Views/components/header.php` (4.0b), `app/Config/Filters.php` (4.0b), `app/Views/profile/index.php` (4.0b), `app/Views/address/index.php` (4.0b), `public/assets/css/addresses.css` (4.0b, warna pesan error), `app/Controllers/OrderController.php` (4.0d, hanya menambah kolom yang dibaca), `app/Views/order/show.php` (4.0d), `app/Controllers/LoginController.php` (4.0e, `auth/login` jadi `Auth/login`, foldernya tidak diganti nama)
- File baru: `database/schema.sql` (4.0f), `app/Filters/CsrfFilter.php` (4.0b)
- Kolom atau tabel baru:
- Endpoint baru: `POST profile/cards/(:num)/default` (4.0c)

### Hasil uji
| No | Jenis | Uji | Target | Hasil asli | Di mana | Lulus? |
|---|---|---|---|---|---|---|
| 1 | Negatif | POST ke tiap route di 4.0b tanpa token | 403, data tetap | 15 dari 15 route 403, data tetap. Token salah juga 403. Route lama: 0 dari 15 | Salinan | Ya |
| 2 | Negatif | POST foto lewat alamat `admin/products/...` | 404 | 404, jumlah foto tetap. Alamat `seller/products/...` tetap jalan | Salinan | Ya |
| 3 | Negatif | Jadikan utama kartu milik user lain | Kartu user lain tidak berubah | Kartu user lain dan kartu sendiri tetap. Pesannya tetap "Default card updated." Tanpa token 403, tamu 401, lewat GET 404 | Salinan | Ya |
| 4 | Negatif | Wishlist ditolak server (produk nonaktif), lalu aksi lain di halaman yang sama | Aksi kedua berhasil, bukan 403 | Aksi kedua berhasil. Versi lama: 403 | Salinan, route asli | Ya |
| 5 | Negatif | Aksi dari tab lama setelah tab lain mengirim POST | 403, data tetap, ada pesan untuk memuat ulang | Aksi JavaScript: 403, data tetap, ada pesan muat ulang. Form biasa: data tetap, dikembalikan ke halaman asal dengan pesan | Salinan, route asli | Ya |
| 6 | Negatif | Dua tombol wishlist diklik hampir bersamaan | Tidak ada yang gagal diam-diam | Dua-duanya tersimpan. Versi lama: hanya 1 dari 2 | Salinan, route asli | Ya |
| 7 | Positif | Tambah, ubah, dan hapus isi keranjang berturut-turut tanpa memuat ulang halaman | Semua berhasil | Semua berhasil. Tambah dilakukan di detail produk, ubah dan hapus di halaman keranjang | Salinan, route asli | Ya |
| 8 | Positif | Tambah lalu lepas wishlist, lalu tambah ke keranjang, di halaman yang sama | Semua berhasil | Semua berhasil di katalog | Salinan, route asli | Ya |
| 9 | Positif | Wishlist, alamat, profil, checkout, dan batal pesanan lewat browser | Semua tetap jalan | Semua jalan, termasuk kartu, hubungkan pembayaran, Buy Now, dan Place order | Salinan, route asli | Ya, klik dobel juga lulus |
| 10 | Positif | Ganti kartu utama | Kartu utama berpindah | Berpindah, bisa dipindah lagi, klik dobel aman. Versi lama: tidak berpindah | Salinan | Ya |
| 11 | Positif | Buka pesanan 4 (produk 6 terhapus) | Nama produk tampil, tidak ada link mati | Nama tampil sebagai teks. Produk nonaktif juga teks, produk aktif tetap ber-link (200) dan link kembali saat diaktifkan lagi. Versi lama: link 404 | Salinan | Ya |
| 12 | Positif | Buka halaman login | Tampil | Tampil, dan alur kirim link sampai masuk jalan. Diuji juga di folder yang peka huruf besar-kecil seperti Linux: versi lama error 500, versi baru jalan | Salinan | Ya |
| 13 | Positif | Impor `database/schema.sql` ke database kosong | 21 tabel, 7 relasi RESTRICT dan 13 CASCADE | Export pertama gagal (UTF-16). Export ulang berhasil: 21 tabel, 7 RESTRICT, 13 CASCADE, struktur sama dengan database asli | Database sementara | Ya |

### Hasil uji `app/Views/wishlist/index.php` (4.0b bagian 1)
Edge headless, salinan database, filter CSRF dipasang khusus uji. Versi lama diambil dari git HEAD (`581e6a3`).

| No | Jenis | Uji | Target | Versi lama | Versi baru | Lulus? |
|---|---|---|---|---|---|---|
| W1 | Negatif | POST hapus dan tambah tanpa token | 403, data tetap | Sesuai | Sesuai | Ya |
| W2 | Negatif | Tambah ditolak (produk nonaktif), lalu hapus produk lain | Aksi kedua berhasil | Sesuai | Sesuai | Ya |
| W3 | Negatif | Hapus dari tab lama | 403, data tetap, pesan muat ulang | Data tetap, pesan bawaan CI4 | Sesuai | Ya |
| W4 | Negatif | Tambah tanpa ukuran dari tab lama | Sama dengan W3 | Data tetap, pesan bawaan CI4 | Sesuai | Ya |
| W5 | Negatif | Tambah dengan ukuran dari tab lama | Sama dengan W3 | Data tetap, pesan bawaan CI4 | Sesuai | Ya |
| W6 | Negatif | Klik beruntun tombol hapus | Terhapus sekali, tanpa pesan gagal | Terhapus, tetapi muncul pesan gagal | Sesuai | Ya |
| W7 | Negatif | Klik beruntun Add to Cart tanpa ukuran | Jumlah 1, satu POST | Jumlah 1, 3 POST, pesan gagal. Tanpa filter CSRF: jumlah 3 | Jumlah 1, satu POST | Ya |
| W8 | Negatif | Klik beruntun konfirmasi sambil ganti ukuran | Jumlah 1, satu POST | Jumlah 1, 2 POST, pesan gagal | Jumlah 1, satu POST | Ya |
| W9 | Negatif | Tambah dua produk bersamaan | Dua-duanya masuk | Hanya 1 dari 2 | Dua-duanya masuk | Ya |
| W10 | Negatif | Hapus dua produk bersamaan | Dua-duanya terhapus | Hanya 1 dari 2 | Dua-duanya terhapus | Ya |
| W11 | Negatif | Hapus, lalu langsung tambah produk lain | Dua-duanya berhasil | Keranjang kosong | Dua-duanya berhasil | Ya |
| W12 | Negatif | Hapus, lalu tambah produk nonaktif | Terhapus, alasan penolakan tampil | Terhapus, tetapi pesannya 403 | Sesuai | Ya |
| W13 | Positif | Tambah ukuran L jumlah 2 | Jumlah 2, angka keranjang 2 | Sesuai | Sesuai | Ya |
| W14 | Positif | Tambah, hapus, tambah berturut-turut | Semua berhasil | Sesuai | Sesuai | Ya |
| W15 | Positif | Hapus, lalu buka pilihan ukuran | Pop-up tetap terbuka, daftar diperbarui setelah ditutup | Pop-up tertutup sendiri | Sesuai | Ya |
| W16 | Positif | Hapus produk terakhir | Tampilan wishlist kosong | Sesuai | Sesuai | Ya |

W2 dan W6 sampai W16 juga lulus dengan route asli (tanpa filter CSRF). Yang belum diuji: tombol Back di halaman wishlist dan tampilan ponsel.

### Catatan
**Form biasa setelah filter CSRF terpasang (30 Des 2026).** Keadaan sebelum diperbaiki, datanya aman tetapi yang dilihat pembeli belum baik:

| Kejadian | Sebelum filter | Sesudah filter |
|---|---|---|
| Form dikirim dari tab lama, mode development | Tetap diproses | Data tetap, tampil halaman error 403 bawaan CI4 |
| Form dikirim dari tab lama, mode production | Belum diuji | Data tetap, pindah ke halaman yang terakhir dibuka, tanpa pesan |
| Klik dobel (jeda 40 dan 120 ms) simpan alamat | Alamat tersimpan 2 kali | Tersimpan 1 kali, tetapi tampil halaman error 403 |
| Klik dobel hubungkan pembayaran | Terhubung lalu terputus lagi | Terhubung, tetapi tampil halaman error 403 |
| Klik dobel simpan profil | Tersimpan, tampil normal | Tersimpan, tetapi tampil halaman error 403 |

**Tiga baris klik dobel di atas sudah beres (30 Des 2026)** lewat kunci form di `components/header.php`. Edge headless, salinan database, filter CSRF terpasang:

| No | Jenis | Uji | Target | Sebelum kunci | Sesudah kunci | Lulus? |
|---|---|---|---|---|---|---|
| F1 | Negatif | Klik dobel simpan profil, simpan alamat, dan hubungkan pembayaran, jeda 40 dan 120 ms | Tersimpan sekali, tanpa halaman error | Halaman error 403 di 6 dari 6 | Sesuai, 6 dari 6 | Ya |
| F2 | Negatif | Enter dua kali di form alamat | Tersimpan sekali, tanpa halaman error | Halaman error 403 | Sesuai | Ya |
| F3 | Negatif | Dua form berbeda diklik berurutan cepat | Yang pertama diproses, tanpa halaman error | Halaman error 403 | Sesuai, klik kedua diabaikan | Ya |
| F4 | Negatif | Konfirmasi hapus dibatalkan, lalu disetujui | Tombol tidak ikut terkunci | Sesuai | Sesuai | Ya |
| F5 | Negatif | Halaman dipulihkan tombol Back | Dimuat ulang, tidak terkunci | Tidak dimuat ulang | Sesuai | Ya, lewat simulasi |
| F6 | Positif | Pencarian di header | Tetap jalan | Sesuai | Sesuai | Ya |
| F7 | Positif | Profil, kartu, pembayaran, alamat, checkout, Buy Now, batal pesanan, keranjang, wishlist, logout | Semua jalan | Sesuai | Sesuai | Ya |

**Form dari tab lama (30 Des 2026)** ditangani `CsrfFilter`. Edge headless, salinan database:

| No | Jenis | Uji | Target | Hasil asli | Lulus? |
|---|---|---|---|---|---|
| G1 | Negatif | Batal pesanan, checkout, dan lanjut dari keranjang, mode development dan production | Data tetap, kembali ke halaman asal, pesan tampil | Sesuai di kedua mode | Ya |
| G2 | Negatif | Profil dan alamat, kedua mode | Sama dengan G1 | Sesuai di kedua mode, kotak merah, muat di layar 375 piksel | Ya |
| G3 | Negatif | POST tanpa token ke 15 route, fetch biasa, AJAX, dan endpoint seller | Tetap 403, data tetap | Sesuai | Ya |
| G4 | Negatif | Referer kosong, situs lain, dan alamat yang mirip | Dialihkan ke beranda, bukan ke situs lain | Sesuai | Ya |
| G5 | Negatif | Isian form alamat setelah ditolak | Tidak hilang, tidak tersimpan | Sesuai | Ya |
| G6 | Positif | Ulangi aksi setelah pesan muncul | Berhasil | Pesanan 4 dibatalkan | Ya |
| G7 | Positif | Buka lagi halaman yang sama | Pesan tidak muncul lagi | Sesuai | Ya |

Add to Cart di katalog dari tab lama tetap berhasil, karena tombolnya mengambil daftar ukuran dulu dan respons itu membawa token baru. Ini bukan celah.
`login` dan `logout` tidak dipasangi filter karena di luar daftar 4.0b.

---

## Tahap 4: Halaman dan form Listings seller
Status: **Lulus** 2 Jan 2027

### Langkah
- [x] 4.1 Kerangka halaman dan penolakan akses (M9)
- [x] 4.2 Daftar produk (M11)
- [x] 4.3 Form tambah
- [x] 4.4 Form edit
- [x] 4.5 Kelola foto (M10 sisi seller, M12)
- [x] 4.6 Aktif/nonaktif dan hapus
- [x] 4.7 Uji menyeluruh

### Perubahan
- File diubah: `app/Config/Routes.php`, `app/Filters/SellerFilter.php`, `app/Views/components/header.php` (4.1), `app/Models/SellerProductModel.php` (4.2, kolom `category_name` dan `main_image`, pencarian nama), `app/Controllers/Seller/SellerProductController.php` (4.3, `csrfHash` di semua balasan POST dan pesan sukses; 4.4, pesan sukses setelah edit; 4.5, foto terakhir tidak bisa dihapus dan balasan foto memuat daftar foto terbaru; 4.6, pesan sukses setelah aktif/nonaktif dan hapus), `app/Views/seller/listings/index.php` (4.3, tombol Add a listing; 4.4, link Edit; 4.6, tombol Deactivate/Activate dan Delete), `app/Controllers/Seller/SellerListingController.php`, `app/Views/seller/listings/form.php`, `public/assets/js/seller-listings.js`, `public/assets/css/seller.css` (4.4, form tambah dipakai juga untuk edit; tiga file terakhir juga diubah di 4.5, dua terakhir di 4.6, `seller.css` juga di 4.7)
- File baru: `app/Controllers/Seller/SellerListingController.php`, `app/Views/components/seller-sidebar.php`, `app/Views/components/seller-topbar.php`, `app/Views/components/account-menu.php`, `app/Views/components/page-scripts.php`, `app/Views/seller/listings/index.php`, `app/Views/seller/denied.php`, `public/assets/css/seller.css` (4.1), `app/Views/seller/listings/form.php`, `public/assets/js/seller-listings.js` (4.3)
- Kolom atau tabel baru:
- Endpoint baru: `GET seller/listings` (4.1, halaman), `GET seller/listings/new` (4.3, halaman), `GET seller/listings/(:num)/edit` (4.4, halaman)

### Hasil uji
| No | Jenis | Uji | Target | Hasil asli | Di mana | Lulus? |
|---|---|---|---|---|---|---|
| 1 | Negatif | Buka halaman tanpa login | Diarahkan ke login, lalu kembali ke halaman tujuan | Diarahkan ke login dengan tujuan `/seller/listings`, setelah masuk halaman terbuka. AJAX 401 JSON | Salinan | Ya |
| 2 | Negatif | Pembeli membuka halaman seller | Ditolak dengan halaman biasa, bukan teks JSON | Halaman 403 biasa. Admin dan akun tanpa toko juga. `seller/products` tetap JSON 403 | Salinan | Ya |
| 3 | Negatif | Seller dengan toko Pending atau Rejected | Ditolak, statusnya dijelaskan | Halaman 403 berisi statusnya, Rejected juga menampilkan alasannya | Salinan | Ya |
| 4 | Negatif | Buka edit produk 1 (toko lain) | 404 | 404, form tidak tampil. Kirim langsung ke server juga 404 | Salinan | Ya |
| 5 | Negatif | Buka edit produk 6 (terhapus) | 404 | 404, form tidak tampil. Kirim langsung ke server juga 404 | Salinan | Ya |
| 6 | Negatif | Simpan tanpa nama, harga 0, atau stok negatif | Pesan tampil, tidak ada produk baru | Pesan tampil di isian yang salah, tidak ada produk baru. Dikirim langsung ke server: 422 | Salinan | Ya |
| 7 | Negatif | Tambah tanpa foto, 6 foto, file bukan gambar, atau lebih dari 2 MiB | Ditolak, tidak ada file tersisa | Ditolak di browser dengan alasannya, dan 422 di server. File tersisa 0 | Salinan | Ya |
| 8 | Negatif | Ukuran sama dua kali | Ditolak | Ditolak di browser dan server (422), `m` dan `M` dianggap sama | Salinan | Ya |
| 9 | Negatif | Nama produk berisi `<script>` | Tampil sebagai teks, tidak dijalankan | Tampil sebagai teks di daftar, detail produk, dan katalog | Salinan | Ya |
| 10 | Negatif | Klik simpan dua kali cepat | Hanya satu produk | Satu produk, di jeda 0, 40, dan 150 ms, ditambah Enter | Salinan | Ya |
| 11 | Negatif | Hapus foto terakhir | 422, foto tetap 1 | 422, foto tetap 1. Dua foto terakhir dihapus bersamaan dari 2 sesi: satu berhasil, satu 422 (10 dari 10) | Salinan | Ya |
| 12 | Negatif | Batalkan konfirmasi hapus | Produk tetap ada | Produk tetap ada, tidak ada kiriman ke server | Salinan | Ya |
| 13 | Positif | Daftar produk | Produk 7 dan 8 tampil, stok 8 dan 3, produk 6 tidak ada | Sesuai target. Kategori, harga, foto utama, status, pencarian, dan filter juga benar. Produk toko lain tidak tampil | Salinan | Ya |
| 14 | Positif | Tambah produk `single` dan `variant` | Tersimpan, tampil di daftar dan katalog | Tersimpan dan tampil. Preloved juga masuk Vintage Archive. Foto pertama jadi foto utama | Salinan | Ya |
| 15 | Positif | Edit nama, harga, kategori, dan stok | Berubah di database dan katalog | Berubah di database, daftar, detail produk, dan katalog. Kondisi, tipe, status, dan foto tetap | Salinan | Ya |
| 16 | Positif | Tambah ukuran baru | Bertambah, ID ukuran lama tetap | XXL bertambah (dikirim `xxl`), ID 22 sampai 25 tetap | Salinan | Ya |
| 17 | Positif | Tambah lalu hapus foto tanpa memuat ulang halaman | Keduanya berhasil (bukti M10 sisi seller beres) | Tambah, hapus, tambah 2, hapus, lalu Save changes berhasil semua. Isian teks tidak hilang | Salinan | Ya |
| 18 | Positif | Nonaktifkan, aktifkan, lalu hapus | Sesuai aturan 3B.3E | Sesuai di daftar seller, katalog, detail produk, wishlist, dan keranjang pembeli. Baris produk dan file foto tetap ada setelah dihapus | Salinan | Ya |
| 19 | Positif | Jalankan ulang uji 3B.3E | Tetap lulus | 15 dari 15 uji di `MuazaGo_3B3E_test.js` lulus (produk 6 dikembalikan dulu di salinan) | Salinan | Ya |
| 20 | Positif | Tampilan ponsel dan keyboard | Bisa dipakai, setiap isian punya label | Tidak melebar di 320, 375, dan 768 piksel, semua isian dan tombol punya nama, tambah produk bisa lewat keyboard saja, tombol bisa disentuh. Sempat gagal, lihat 4.7 | Salinan | Ya |

### Hasil uji form edit (4.4)
Edge headless, 30 Des 2026, salinan database dan folder foto terpisah. 38 uji lulus (24 negatif, 14 positif).

| No | Jenis | Uji | Target | Hasil asli | Lulus? |
|---|---|---|---|---|---|
| E1 | Negatif | Buka edit tanpa login | Ke login, lalu kembali ke form | Sesuai | Ya |
| E2 | Negatif | Buka edit sebagai pembeli, admin, dan toko Rejected | 403, halaman biasa | Sesuai, 3 dari 3 | Ya |
| E3 | Negatif | Buka edit produk 1, 6, dan 99999 | 404 | Sesuai, 3 dari 3 | Ya |
| E4 | Negatif | 20 kiriman salah langsung ke server (produk 1 dan 6, ubah kondisi, tipe, toko, status, nama ukuran lama, ID ukuran produk lain, dan lainnya) | 404 atau 422, data tetap | Sesuai, 20 dari 20 | Ya |
| E5 | Negatif | Kirim tanpa token | 403, data tetap | Sesuai | Ya |
| E6 | Negatif | Nama kosong, harga 0, stok negatif, kategori kosong | Pesan di tiap isian, tidak dikirim | Sesuai | Ya |
| E7 | Negatif | Ukuran `m` padahal M ada, nama ukuran kosong, jumlah -1 | Pesan tampil, tidak dikirim | Sesuai | Ya |
| E8 | Negatif | Klik kondisi dan tipe, ketik di nama ukuran lama | Tidak berubah | Tidak berubah, ukuran lama tidak punya tombol hapus | Ya |
| E9 | Negatif | Cancel setelah mengubah isian | Data tetap | Sesuai | Ya |
| E10 | Negatif | Simpan dari tab lama, sesi habis, koneksi putus, atau produk dihapus sesi lain | Ada pesan yang sesuai, data tetap | Sesuai, 4 dari 4 | Ya |
| E11 | Negatif | Ditolak server, lalu simpan ulang tanpa memuat ulang | Isian tidak hilang, lalu tersimpan | Sesuai | Ya |
| E12 | Negatif | Klik simpan dua kali (0, 40, 150 ms) dan Enter dua kali | Satu kiriman | Satu kiriman di keempatnya | Ya |
| E13 | Negatif | Nama dan deskripsi berisi HTML dan skrip | Tampil sebagai teks | Sesuai di form, daftar, dan detail produk | Ya |
| E14 | Positif | Isi awal form produk 7, 8, dan 9 | Sama dengan database | Sesuai, foto tampil | Ya |
| E15 | Positif | Edit semua isian produk `single` | Lihat uji 15 | Sesuai | Ya |
| E16 | Positif | Ubah jumlah dan tambah ukuran | Lihat uji 16 | Sesuai | Ya |
| E17 | Positif | Semua ukuran diisi 0 | Sold Out, baris ukuran tetap ada | Sesuai | Ya |
| E18 | Positif | Edit produk nonaktif | Tersimpan, tetap nonaktif | Sesuai | Ya |
| E19 | Positif | Simpan tanpa mengubah apa pun | Hanya `updated_at` berubah | Sesuai | Ya |
| E20 | Positif | Tombol Back setelah simpan | Form memuat data terbaru | Sesuai | Ya |
| E21 | Positif | Layar 375 piksel, label, dan tombol Tab | Tidak melebar, semua isian berlabel | Sesuai | Ya |
| E22 | Keduanya | Uji ulang form tambah 4.3: kosong, preloved, dan dengan ukuran | Tetap jalan | Sesuai, produk baru langsung bisa diedit | Ya |

Tabel ini menggabungkan uji yang sejenis. Sisanya: tidak ada error JavaScript, pesan sukses hanya tampil sekali, dan foto beralamat URL penuh tampil benar.

### Hasil uji kelola foto (4.5)
Edge headless, 1 Jan 2027, salinan database dan folder foto terpisah. 29 uji lulus (20 negatif, 9 positif).

| No | Jenis | Uji | Target | Hasil asli | Lulus? |
|---|---|---|---|---|---|
| P1 | Negatif | Tambah dan hapus foto produk toko lain, terhapus, tidak ada, atau foto milik produk lain | 404, data dan file tetap | Sesuai, 8 dari 8 | Ya |
| P2 | Negatif | Kiriman kosong, melebihi sisa tempat, bukan gambar, lebih dari 2 MiB, atau campuran bagus dan rusak | 422, tidak ada file tersisa | Sesuai, 5 dari 5 | Ya |
| P3 | Negatif | Tanpa token, dan akun pembeli | 403, data tetap | Sesuai | Ya |
| P4 | Negatif | Hapus foto terakhir, lewat form dan langsung ke server | Ditolak, foto tetap 1 | Sesuai | Ya |
| P5 | Negatif | Dua foto terakhir dihapus bersamaan (2 sesi, 2 server) | Sisa 1 | Sisa 1, 10 dari 10 | Ya |
| P6 | Negatif | Dua sesi menambah saat sisa 1 tempat | Maksimal 5 | Tetap 5, 5 dari 5 | Ya |
| P7 | Negatif | Konfirmasi hapus dibatalkan | Foto tetap, tidak ada kiriman | Sesuai | Ya |
| P8 | Negatif | Pilih file salah di form edit | Alasan tampil, tidak dikirim | Sesuai, 4 jenis | Ya |
| P9 | Negatif | Pilih 5 file saat sisa 3 | 3 tersimpan, 2 ditolak dengan alasan | Sesuai | Ya |
| P10 | Negatif | Tab lama, koneksi putus, sesi habis, produk atau foto sudah dihapus sesi lain | Ada pesan yang sesuai, data tetap | Sesuai, 5 dari 5 | Ya |
| P11 | Negatif | Klik hapus beruntun dan Save changes saat foto diproses | Satu kiriman | Satu kiriman | Ya |
| P12 | Positif | Lihat uji 17 | Semua berhasil | Sesuai | Ya |
| P13 | Positif | Hapus foto utama | Foto berikutnya jadi utama | Sesuai di form, daftar, katalog, dan detail produk | Ya |
| P14 | Positif | JPEG, PNG, dan foto beralamat URL penuh | Tampil, urutan tetap setelah dimuat ulang | Sesuai | Ya |
| P15 | Positif | Keyboard dan layar 375 piksel | Fokus tidak hilang, tidak melebar | Sesuai | Ya |
| P16 | Keduanya | Uji ulang form tambah (4.3) dan simpan edit (4.4) | Tetap jalan | Sesuai | Ya |
| P17 | Positif | File di folder foto dibandingkan dengan `product_images` | Sama persis | Sama persis, tanpa error JavaScript | Ya |

Tabel ini menggabungkan uji yang sejenis.

### Hasil uji aktif/nonaktif dan hapus (4.6)
Edge headless, 2 Jan 2027, salinan database dan folder foto terpisah. 39 uji lulus (24 negatif, 15 positif), termasuk 15 uji dari skrip 3B.3E.

| No | Jenis | Uji | Target | Hasil asli | Lulus? |
|---|---|---|---|---|---|
| H1 | Negatif | Kiriman langsung: toko lain, terhapus, tidak ada, `is_active` salah | 404 atau 422, data tetap | Sesuai, 8 dari 8 | Ya |
| H2 | Negatif | Tanpa token, dan akun pembeli | 403, data tetap | Sesuai | Ya |
| H3 | Negatif | Konfirmasi hapus dibatalkan | Produk tetap | Sesuai | Ya |
| H4 | Negatif | Tab lama, koneksi putus, sesi habis, sudah dihapus sesi lain, toko dicabut | Ada pesan yang sesuai, data tetap | Sesuai, 5 dari 5 | Ya |
| H5 | Negatif | Klik beruntun di beberapa tombol | Satu kiriman | Satu kiriman | Ya |
| H6 | Negatif | Menonaktifkan produk yang sudah dinonaktifkan tab lain | Tetap nonaktif | Sesuai | Ya |
| H7 | Negatif | Nama berisi kutip dan skrip | Tampil sebagai teks di konfirmasi | Sesuai | Ya |
| H8 | Positif | Nonaktifkan lalu aktifkan | Hilang lalu muncul lagi untuk pembeli, di keranjang ditandai | Sesuai | Ya |
| H9 | Positif | Nonaktifkan dari tab Active dengan pencarian | Tetap di halaman yang sama, angka tab berubah | Sesuai | Ya |
| H10 | Positif | Hapus produk | Hilang dari semua halaman, baris dan foto tetap ada | Sesuai | Ya |
| H11 | Positif | Hapus semua produk | Tampilan kosong | Sesuai | Ya |
| H12 | Positif | Keyboard dan layar 375 piksel | Bisa dipakai, nama tombol jelas | Sesuai | Ya |
| H13 | Positif | Uji ulang tambah, edit, dan foto | Tetap jalan | Sesuai | Ya |

Tabel ini menggabungkan uji yang sejenis.

### Hasil uji menyeluruh (4.7)
Edge headless, 2 Jan 2027, salinan database dan folder foto terpisah. Uji 1 sampai 20 di tabel atas dijalankan ulang dengan kode akhir: 31 uji lulus (19 negatif, 12 positif, beberapa nomor dipecah). Yang ditambahkan dibanding uji sebelumnya:

| No | Jenis | Uji | Target | Hasil asli | Lulus? |
|---|---|---|---|---|---|
| S1 | Negatif | Halaman daftar, tambah, dan edit dibuka tanpa login, pembeli, admin, toko Pending, dan Rejected | Ditolak di ketiga halaman | Sesuai | Ya |
| S2 | Negatif | Akun seller dinonaktifkan di tengah sesi | Dikembalikan ke login | Sesuai | Ya |
| S3 | Negatif | Semua alamat POST seller untuk produk toko lain dan terhapus, lalu tanpa token | 404, lalu 403, data tetap | Sesuai | Ya |
| S4 | Negatif | Error JavaScript di semua halaman seller | Tidak ada | Tidak ada | Ya |
| S5 | Positif | Pindah isian dengan Tab di ponsel | Isian tidak tertutup bar | Awalnya gagal: 3 isian berhenti di balik bar simpan. Diperbaiki dengan `scroll-padding` di `seller.css`, lalu 24 dari 24 terlihat | Ya |

Setelah perbaikan S5, uji 13 sampai 20 diulang dan lulus. Uji 1 sampai 12 tidak diulang, karena yang berubah hanya satu aturan CSS.

### Catatan
- **Kondisi produk tetap dikunci setelah terbit (diputuskan 1 Jan 2027).** Salah pilih kondisi: buat listing baru, lalu hapus yang lama.
- Deactivate dan Activate tanpa konfirmasi karena bisa dibalik. Delete selalu minta konfirmasi karena tidak bisa dikembalikan.
- Di form edit, perubahan foto langsung tersimpan, tidak menunggu Save changes. Cancel tidak membatalkannya. Ini tertulis di form.
- Urutan foto belum bisa diatur. Foto utama berganti hanya kalau foto pertama dihapus.
- Halaman 404 memakai halaman bawaan CI4, sama seperti halaman lain.
- Stok yang disimpan dari form edit menimpa angka di database. Setelah `pay()` mengurangi stok (tahap 8), form yang sudah lama terbuka bisa mengembalikan stok yang baru terjual. Perlu diputuskan di tahap 8.
- Yang belum diuji di tahap 4: ponsel sungguhan dan pembaca layar.

---

## Tahap 5: Pendaftaran seller
Status: **Lulus** 2 Jan 2027

### Langkah
- [x] 5.1 Migration kolom toko, dijalankan di `ecommerce_db` 2 Jan 2027
- [x] 5.2 Validasi dan role (M13), termasuk mengembalikan akun yang ditolak ke role buyer
- [x] 5.3 CSRF pengajuan (M1)
- [x] 5.4 Halaman form dan status
- [x] 5.5 Tombol Sell Now

### Perubahan
- File diubah: `app/Controllers/SellerApplicationController.php`, `app/Controllers/Admin/SellerApprovalController.php` (5.2), `app/Config/Routes.php` dan lagi `SellerApplicationController.php` (5.3, filter `csrf` dan `csrfHash` di semua balasan POST). 5.4: dua file itu lagi, `public/assets/js/seller-listings.js` (hanya teks pesan cadangan), `public/assets/css/seller.css`, `public/assets/css/storefront.css` (deskripsi toko). 5.5: `app/Views/components/account-menu.php`, `app/Views/components/header.php` (hanya komentar), `app/Views/components/footer.php`, `app/Views/seller/denied.php`, `seller.css`
- File baru: `app/Database/Migrations/2027-01-02-080000_AddStoreProfileFields.php` (5.1), `app/Views/seller/apply.php`, `public/assets/js/seller-apply.js` (5.4)
- File diekspor ulang: `database/schema.sql` (5.1)
- Kolom atau tabel baru: `stores.country` (varchar 80, boleh NULL) dan `stores.description` (text, boleh NULL) (5.1)
- Endpoint baru:

### Hasil uji
| No | Jenis | Uji | Target | Hasil asli | Di mana | Lulus? |
|---|---|---|---|---|---|---|
| 1 | Negatif | Buka form tanpa login | Diarahkan ke login | Ke login dengan tujuan `/seller/apply` | Salinan | Ya |
| 2 | Negatif | Data kosong atau URL toko tidak valid | 422, tidak ada toko baru | 26 isian salah 422, data tetap | Salinan | Ya |
| 3 | Negatif | URL toko sudah dipakai | 409 | 409, huruf besar juga dianggap sama | Salinan | Ya |
| 4 | Negatif | Mendaftar saat Pending atau Approved | 409 | 409 di keduanya | Salinan | Ya |
| 5 | Negatif | Akun admin mendaftar | 403 | 403 | Salinan | Ya |
| 6 | Negatif | Kirim `approval_status=Approved` | Diabaikan, tetap Pending | Diabaikan, tetap Pending. `role`, `user_id`, dan `approved_by` juga diabaikan | Salinan | Ya |
| 7 | Negatif | Kirim tanpa token | 403 | 403, data tetap. Token salah, bekas pakai, dan milik akun lain juga 403 | Salinan | Ya |
| 8 | Negatif | Buka Listings saat masih Pending | Ditolak | Halaman 403 "under review" | Salinan | Ya |
| 9 | Positif | Pembeli mendaftar | Tersimpan Pending, role masih buyer | Sesuai | Salinan | Ya |
| 10 | Positif | Seller yang ditolak mendaftar ulang | Pending lagi, alasan lama masih ada di `approval_logs` | Sesuai | Salinan | Ya |
| 11 | Positif | Migration lalu rollback | Data toko lama tetap | Data 3 toko dan semua tabel lain sama persis, struktur kembali seperti semula | Salinan | Ya |

### Hasil uji migration kolom toko (5.1)
Edge headless, 2 Jan 2027, dua salinan database: satu tanpa migration sebagai pembanding, satu dengan migration.

| No | Jenis | Uji | Target | Hasil asli | Lulus? |
|---|---|---|---|---|---|
| D1 | Negatif | Migration terhenti di tengah (`country` sudah ada, `description` belum), lalu dijalankan lagi | Selesai tanpa error | Sesuai | Ya |
| D2 | Negatif | Migration dijalankan dua kali | Tidak ada perubahan | Sesuai | Ya |
| D3 | Negatif | Rollback saat satu kolom sudah tidak ada | Selesai tanpa error, struktur dan data seperti semula | Sesuai | Ya |
| D4 | Negatif | `country` 81 huruf langsung ke database | Ditolak | Ditolak di mode strict. Di mode non-strict, seperti koneksi aplikasi (`strictOn` false), **terpotong jadi 80 tanpa error** | Ya, dengan catatan untuk 5.2 |
| D5 | Negatif | Buka Listings sebagai tamu, pembeli, toko Rejected, dan toko Pending | Ke login, lalu 403 berupa halaman. Rejected menampilkan alasannya | Sesuai, 4 dari 4 | Ya |
| D6 | Negatif | Toko yang tidak ada, edit produk 1 dan 6 | 404 | Sesuai | Ya |
| D7 | Negatif | Negara dan deskripsi berisi skrip | Tampil sebagai teks | Sesuai, termasuk di meta description | Ya |
| D8 | Negatif | Negara dan deskripsi kosong atau hanya spasi | Tidak tampil | Sesuai | Ya |
| D9 | Negatif | Deskripsi berisi kata atau link panjang tanpa spasi, layar 320, 375, dan 768 | Halaman tidak melebar | **Melebar.** Teks biasa 1000 huruf aman di 375 dan 768 | **Tidak**, sudah diperbaiki di 5.4 (A12) |
| D10 | Positif | Migration, rollback (kolom terisi), lalu migration lagi | Data lama tetap, struktur sama | Sesuai. Relasi tetap 7 RESTRICT dan 13 CASCADE | Ya |
| D11 | Positif | HTML dan JSON dari 38 alamat dibandingkan, dengan dan tanpa migration (toko, katalog, detail produk, keranjang, wishlist, checkout, pesanan, Listings, penolakan, admin) | Sama | 38 dari 38 sama | Ya |
| D12 | Positif | Halaman toko setelah kolom diisi | Negara dan deskripsi tampil, toko lain tidak berubah | Sesuai, tanpa mengubah view | Ya |
| D13 | Positif | Listings toko 2, dan edit setelah kolom diisi | Produk 7, 8, dan 9 tampil, edit terbuka | Sesuai | Ya |
| D14 | Positif | `POST seller/application` yang lama: daftar baru dan daftar ulang | Tetap jalan, kolom baru NULL | 201 dan 200. Data kosong tetap 422 | Ya |

Tidak ada error JavaScript. Satu-satunya file yang tidak ditemukan adalah `storefront.js` (M22).

### Hasil uji validasi dan role (5.2)
2 Jan 2027, salinan database. Endpoint diuji lewat HTTP, halaman lewat Edge headless. 31 uji lulus. Uji 1 (buka form) selesai di 5.4.

| No | Jenis | Uji | Target | Hasil asli | Lulus? |
|---|---|---|---|---|---|
| R1 | Negatif | 26 isian salah: kosong, kepanjangan, format URL, negara di luar daftar, deskripsi 501 huruf, array, JSON rusak, UTF-8 rusak | 422, data tetap | Sesuai, 26 dari 26 | Ya |
| R2 | Negatif | Mendaftar sebagai tamu, admin, dan toko Approved | 401, 403, 409 | Sesuai | Ya |
| R3 | Negatif | Approve oleh pembeli dan seller, tolak tanpa alasan, putuskan toko yang sudah Approved | 403, 403, 422, 409, role tetap | Sesuai | Ya |
| R4 | Negatif | Dua kiriman bersamaan: akun sama, URL sama, daftar ulang | Satu diterima, satu 409 | Sesuai, 30 dari 30 | Ya |
| R5 | Negatif | Kiriman daftar ulang terlambat, toko sudah disetujui admin | 409, toko tetap Approved | Sesuai | Ya |
| R6 | Negatif | Tolak pengajuan yang pemiliknya sudah jadi admin | Role tetap admin | Sesuai | Ya |
| R7 | Positif | Ditolak admin | Role buyer, alasan tetap tampil di halaman penolakan | Sesuai | Ya |
| R8 | Positif | Daftar ulang, lalu disetujui | Role seller, Listings terbuka tanpa login ulang | Sesuai | Ya |
| R9 | Positif | Akun 7 (Rejected, masih seller) daftar ulang lalu ditolak | Role jadi buyer | Sesuai | Ya |
| R10 | Positif | Nama 100 huruf, deskripsi 500 emoji, baris baru | Tersimpan utuh | Sesuai | Ya |
| R11 | Positif | Dikirim sebagai form biasa | 201 | 201. Versi lama: error 500 | Ya |
| R12 | Positif | Profil, form tambah, halaman toko, dan Listings seller lama | Tetap jalan | Sesuai, tanpa error JavaScript | Ya |

Tabel ini menggabungkan uji yang sejenis.

### Hasil uji CSRF pengajuan (5.3)
2 Jan 2027, salinan database, HTTP dan Edge headless. 12 uji lulus.

| No | Jenis | Uji | Target | Hasil asli | Lulus? |
|---|---|---|---|---|---|
| U1 | Negatif | Tanpa token, token salah, token akun lain, token kosong, token array | 403, data tetap | Sesuai, 6 dari 6 | Ya |
| U2 | Negatif | Token yang sudah dipakai | 403 | Sesuai | Ya |
| U3 | Negatif | Tamu, lewat AJAX dan form biasa | 401 JSON dengan `csrfHash`, atau ke login | Sesuai | Ya |
| U4 | Negatif | Form dari tab lama | Data tetap, kembali ke halaman asal dengan pesan | Sesuai, diulang lalu tersimpan | Ya |
| U5 | Negatif | Akun admin dengan token benar | 403 dari controller, dengan `csrfHash` | Sesuai | Ya |
| U6 | Positif | Ditolak 422, 409, 422, lalu berhasil, tanpa memuat ulang halaman | Semua diproses, bukan 403 | Sesuai, juga lewat `fetch` di Edge | Ya |
| U7 | Positif | Form biasa dengan token | Tersimpan | Sesuai | Ya |
| U8 | Positif | Cek status pengajuan (GET), Listings, dan form tambah | Tetap jalan | Sesuai | Ya |

Tabel ini menggabungkan uji yang sejenis.

### Hasil uji halaman form dan status (5.4)
Edge headless, 2 Jan 2027, salinan database. 26 uji lulus, ditambah 8 uji endpoint 5.3 yang diulang.

| No | Jenis | Uji | Target | Hasil asli | Lulus? |
|---|---|---|---|---|---|
| A1 | Negatif | Buka sebagai tamu, admin, dan toko Approved | Ke login, keterangan tanpa form, ke Listings | Sesuai, 3 dari 3 | Ya |
| A2 | Negatif | Kosong, nama 1 huruf, URL salah, deskripsi 501 huruf | Pesan di tiap isian, tidak dikirim | Sesuai, fokus ke isian pertama yang salah | Ya |
| A3 | Negatif | URL toko sudah dipakai | Pesan di isian URL, isian lain tidak hilang | Sesuai | Ya |
| A4 | Negatif | Tab lama, koneksi putus, sesi habis | Ada pesan yang sesuai, data tetap | Sesuai, 3 dari 3 | Ya |
| A5 | Negatif | Klik dan Enter beruntun | Satu kiriman, satu toko | Sesuai | Ya |
| A6 | Negatif | Sudah mendaftar di tab lain | 409 dengan pesan | Sesuai | Ya |
| A7 | Negatif | Nama, deskripsi, dan alasan berisi HTML | Tampil sebagai teks | Sesuai | Ya |
| A8 | Negatif | Tanpa JavaScript, token lama | Kembali ke form dengan pesan, isian tetap | Sesuai | Ya |
| A9 | Positif | Mendaftar lewat form, juga lewat keyboard saja | Langsung tampil status Pending | Sesuai, semua isian berlabel | Ya |
| A10 | Positif | Toko Pending | Ringkasan pengajuan, tanpa form | Sesuai | Ya |
| A11 | Positif | Toko Rejected | Alasan dan form berisi data lama, bisa dikirim ulang | Sesuai | Ya |
| A12 | Positif | Kata 120 huruf di form, status, dan halaman toko | Tidak melebar | Form dan status aman di 320, 375, dan 768. Halaman toko aman di 375 dan 768, baris baru juga tampil | Ya |
| A13 | Positif | Listings: daftar, Deactivate, tambah, dan edit | Tetap jalan | Sesuai | Ya |

Tabel ini menggabungkan uji yang sejenis. Belum diuji di ponsel sungguhan dan pembaca layar.

### Hasil uji tombol Sell Now (5.5)
Edge headless, 2 Jan 2027, salinan database. 16 uji lulus (8 negatif, 8 positif).

| No | Jenis | Uji | Target | Hasil asli | Lulus? |
|---|---|---|---|---|---|
| B1 | Negatif | Menu akun tamu, admin, dan di halaman seller | Tanpa link toko | Sesuai, 3 dari 3 | Ya |
| B2 | Negatif | Start Selling di footer sebagai tamu | Ke login dengan tujuan `seller/apply` | Sesuai | Ya |
| B3 | Negatif | Toko Approved tetapi role bukan seller | Tanpa Shop Manager | Sesuai | Ya |
| B4 | Negatif | Akun dihapus di tengah sesi | Halaman tetap terbuka | Sesuai | Ya |
| B5 | Negatif | Halaman penolakan saat Pending, dan lebarnya di 320 dan 375 | Tanpa Apply again, tidak melebar | Sesuai. Tombolnya sempat menempel di ponsel, sudah diperbaiki dan dicek ulang | Ya |
| B6 | Positif | Alur penuh tanpa login ulang: Sell now, daftar, ditolak, Apply again, daftar ulang, disetujui | Link jadi My application, lalu Shop Manager, dan Listings terbuka | Sesuai. Keputusan admin dikirim lewat endpoint, karena halamannya belum ada | Ya |
| B7 | Positif | Seller lama | Hanya Shop Manager | Sesuai | Ya |
| B8 | Positif | 10 halaman pembeli | Tetap terbuka | Sesuai, 10 dari 10 | Ya |

Tabel ini menggabungkan uji yang sejenis.

### Catatan
- Kalau JavaScript mati dan datanya benar, pengajuan tetap tersimpan tetapi yang tampil teks JSON.
- **Isi form (2 Jan 2027):** negara wajib dengan daftar yang sama seperti form alamat, deskripsi opsional maksimal 500 huruf.
- **Untuk 6.3:** `reject()` admin masih memakai `getJSON()` tanpa cek jenis isi, jadi kiriman form biasa akan error 500 seperti `apply()` versi lama. Detail pengajuan admin juga belum memuat negara dan deskripsi.
- **Keputusan 2 Jan 2027:** akun yang pengajuannya ditolak dikembalikan ke role buyer dan tetap boleh mendaftar ulang. Role baru jadi seller setelah disetujui admin. Dikerjakan di 5.2. User 7 (toko 3, Rejected) sudah diubah ke buyer di `ecommerce_db` 2 Jan 2027, backup sebelumnya `ecommerce_db_sebelum_role_user7_20270102_145348.sql`.
- Di 320 piksel halaman toko melebar 10 piksel karena sidebar kategori, sudah ada sebelum 5.1. Belum diperbaiki, bisa sekalian di 7D.
- **Migration dijalankan di `ecommerce_db` 2 Jan 2027** (batch 9). Data 3 toko lama tetap, relasi tetap 7 RESTRICT dan 13 CASCADE. `database/schema.sql` diekspor ulang dan lolos uji impor: 21 tabel, struktur sama.
- Rollback menghapus isi `country` dan `description`. Jalankan rollback sekali saja, karena yang berikutnya membatalkan `ProtectOrderHistoryForeignKeys` dan mengembalikan CASCADE.
- Backup tepat sebelum migration: `C:\laragon\backup_muazago\ecommerce_db_sebelum_migrate_5_1_20270102_144143.sql`.

---

## Tahap 6: Menu admin tanpa komisi
Status: **Lulus 2 Jan 2027**

### Langkah
- [x] 6.1 Login admin (M15)
- [x] 6.2 Kerangka halaman dan CSRF (M9, M1)
- [x] 6.3 Seller Applications
- [x] 6.4 Seller Management
- [x] 6.5 Toko nonaktif dan status akun (M14, M16)
- [x] 6.6 Categories
- [x] 6.7 Dashboard dan My Profile
- [x] 6.8 Relasi approval_logs (M17)

### Perubahan
- File diubah: `app/Config/Routes.php`, `app/Controllers/LoginController.php` (magic link ditolak untuk admin), `app/Filters/AuthFilter.php` (tamu di alamat `admin/` ke `admin/login`), `app/Filters/CsrfFilter.php` (isian form berpassword tidak disimpan di sesi), `public/assets/css/login.css` (6.1)
- File diubah (6.2): `app/Config/Routes.php`, `app/Filters/AdminFilter.php` (`admin:page`), `app/Filters/AuthFilter.php` (alamat `admin` juga ke `admin/login`), `app/Controllers/Admin/SellerApprovalController.php` (`csrfHash`, tolak lewat form biasa tidak lagi 500), `app/Controllers/Admin/AdminLoginController.php` (setelah masuk ke `admin`), `app/Views/components/account-menu.php` (link Admin Panel), `app/Views/components/seller-topbar.php`, `public/assets/css/seller.css`
- File baru: `app/Controllers/Admin/AdminLoginController.php`, `app/Views/admin/login.php`, `app/Commands/AdminPassword.php` (6.1)
- File baru (6.2): `app/Controllers/Admin/DashboardController.php`, `app/Views/admin/dashboard.php`, `app/Views/admin/denied.php`, `app/Views/components/admin-sidebar.php`
- File diubah (6.3): `app/Config/Routes.php`, `app/Controllers/Admin/SellerApprovalController.php` (pesan sukses, negara dan deskripsi di endpoint data), `app/Views/admin/dashboard.php` (tombol Review applications), `app/Views/components/admin-sidebar.php`, `public/assets/css/seller.css`
- File baru (6.3): `app/Controllers/Admin/SellerApplicationsController.php`, `app/Views/admin/applications/index.php`, `app/Views/admin/applications/show.php`, `public/assets/js/admin-decisions.js`
- File diubah (6.4): `app/Config/Routes.php`, `app/Filters/SellerFilter.php`, `app/Models/SellerProductModel.php`, `app/Controllers/StoreController.php`, `app/Controllers/Admin/SellerApplicationsController.php`, `app/Views/seller/denied.php`, `app/Views/components/admin-sidebar.php`, `app/Views/admin/applications/show.php`, `public/assets/js/admin-decisions.js`, `database/schema.sql`
- File baru (6.4): `app/Database/Migrations/2027-01-02-100000_AddStoreActiveFlag.php`, `app/Models/AdminStoreModel.php`, `app/Controllers/Admin/SellerManagementController.php`, `app/Views/admin/shops/index.php`, `app/Views/admin/shops/show.php`
- File diubah (6.5): `app/Models/ProductModel.php`, `app/Models/StorefrontModel.php`, `app/Models/WishlistModel.php`, `app/Libraries/CartService.php`, `app/Controllers/CartController.php`, `app/Controllers/WishlistController.php`, `app/Controllers/CheckoutController.php`, `app/Controllers/OrderController.php`, `app/Controllers/LoginController.php`, `app/Filters/AuthFilter.php`, `app/Views/order/show.php`, `app/Views/seller/denied.php`, `app/Views/admin/shops/show.php`, `app/Views/admin/applications/show.php`
- File diubah (6.6): `app/Config/Routes.php`, `app/Views/components/admin-sidebar.php`, `public/assets/css/seller.css`
- File baru (6.6): `app/Controllers/Admin/CategoryController.php`, `app/Views/admin/categories/index.php`, `public/assets/js/admin-categories.js`
- File diubah (6.7): `app/Config/Routes.php`, `app/Controllers/Admin/DashboardController.php`, `app/Controllers/ProfileController.php` (dipakai bersama profil admin, isian berupa array atau bukan UTF-8 ditolak dengan pesan), `app/Models/AdminStoreModel.php` (`totals()`), `app/Views/admin/dashboard.php`, `app/Views/components/account-menu.php`, `app/Views/components/admin-sidebar.php`, `public/assets/css/seller.css`
- File baru (6.7): `app/Controllers/Admin/AdminProfileController.php`, `app/Views/admin/profile.php`
- File baru (6.8): `app/Database/Migrations/2027-01-02-120000_ProtectApprovalLogs.php`
- File diekspor ulang (6.8): `database/schema.sql`
- Kolom atau tabel baru: `stores.is_active` (6.4)
- Relasi diubah: `approval_logs.acted_by` ke `users`, dari CASCADE menjadi RESTRICT (6.8)
- Endpoint baru: `GET` dan `POST admin/login` (6.1), `GET admin` (6.2), `GET admin/applications` dan `GET admin/applications/{id}` (6.3), `GET admin/shops`, `GET admin/shops/{id}`, dan `POST admin/sellers/{id}/toggle-active` (6.4), `GET` dan `POST admin/categories`, `POST admin/categories/{id}`, dan `POST admin/categories/{id}/delete` (6.6), `GET` dan `POST admin/profile` (6.7). Setujui dan tolak sekarang wajib token CSRF (6.2)

### Hasil uji
| No | Jenis | Uji | Target | Hasil asli | Di mana | Lulus? |
|---|---|---|---|---|---|---|
| 1 | Negatif | Pembeli dan seller membuka halaman admin | Ditolak | 403, tampil sebagai halaman penolakan | Salinan | Ya |
| 2 | Negatif | Password salah berulang kali | Ditolak, lalu dibatasi sementara | 5 kali ditolak, percobaan ke-6 dan seterusnya dibatasi, termasuk dengan password benar | Salinan | Ya |
| 3 | Negatif | Admin meminta magic link | Tidak bisa masuk. Pesannya tidak membocorkan bahwa akun itu admin | Halamannya sama persis dengan pembeli, link tidak dibuat, batas permintaannya juga sama | Salinan | Ya |
| 4 | Negatif | Setujui pengajuan yang sudah diputuskan | 409 | 409, data tetap, pesannya tampil di halaman | Salinan | Ya |
| 5 | Negatif | Tolak tanpa alasan | 422 | 422, data tetap, pesannya tampil di isian | Salinan | Ya |
| 6 | Negatif | Hapus kategori yang dipakai, termasuk yang isinya hanya produk terhapus | Ditolak dengan pesan jelas | 409, pesannya menyebut jumlah produk | Salinan | Ya |
| 7 | Negatif | Kategori kosong namanya atau sudah ada | 422 | 422, termasuk nama yang terlalu mirip | Salinan | Ya |
| 8 | Negatif | Checkout produk dari toko yang dinonaktifkan | Ditolak, pesanan baru 0 | Ditolak, pesanan baru 0, juga saat dinonaktifkan tepat ketika Place order | Salinan | Ya |
| 9 | Positif | Setujui dan tolak pengajuan | Status berubah, tercatat di `approval_logs` | Sesuai, lewat tombol di halaman detail | Salinan | Ya |
| 10 | Positif | Nonaktifkan seller | Produk hilang dari katalog, akses seller ditolak, riwayat pesanan tetap utuh | Sesuai | Salinan | Ya |
| 11 | Positif | Aktifkan kembali | Semua kembali | Sesuai | Salinan | Ya |
| 12 | Positif | Tambah, ubah, dan hapus kategori kosong | Berhasil | Berhasil | Salinan | Ya |
| 13 | Positif | Angka dashboard | Sama dengan hitungan database | Kelima angka sama, juga setelah status toko dan produk diubah | Salinan | Ya |

### Hasil uji login admin (6.1)
2 Jan 2027, salinan database, HTTP dan Edge headless. 29 uji lulus.

| No | Jenis | Uji | Target | Hasil asli | Lulus? |
|---|---|---|---|---|---|
| J1 | Negatif | Password salah, email tidak ada, pembeli dan seller dengan password benar, admin nonaktif | Tidak masuk, pesannya sama | Sesuai, 5 dari 5 | Ya |
| J2 | Negatif | Isian kosong, bukan email, atau array | Pesan tampil, tidak masuk | Sesuai | Ya |
| J3 | Negatif | Token salah, tab lama, AJAX tanpa token | Ditolak, password tidak tersimpan di sesi | Sesuai | Ya |
| J4 | Negatif | Salah 7 kali untuk satu akun | 5 ditolak, lalu dibatasi | Sesuai, email lain belum ikut dibatasi | Ya |
| J5 | Negatif | 24 email berbeda dari satu IP | Dibatasi setelah 20 | Sesuai. Jatahnya kembali 1 tiap 30 detik | Ya |
| J6 | Negatif | Magic link untuk admin, diminta atau memakai token yang masih berlaku | Tidak bisa masuk, tidak ketahuan admin | Sesuai, link juga tidak dicatat di log | Ya |
| J7 | Negatif | Tamu membuka alamat admin, pembeli membuka alamat admin | Ke `admin/login`, 403 | Sesuai | Ya |
| J8 | Negatif | `php spark admin:password`: tidak sama, pendek, lebih dari 72 huruf, bukan akun admin | Ditolak, password lama tetap | Sesuai, 5 dari 5 | Ya |
| J9 | Positif | Ganti password lewat perintah, lalu masuk | Masuk, ID sesi berganti | Sesuai | Ya |
| J10 | Positif | 4 kali salah lalu benar | Masuk, hitungan akun kembali nol | Sesuai | Ya |
| J11 | Positif | Klik beruntun saat masuk | Masuk tanpa halaman error | Sesuai | Ya |
| J12 | Positif | Pembeli dan seller lewat magic link | Tetap bisa masuk | Sesuai | Ya |
| J13 | Positif | Tampilan di 320 dan 375, label isian | Tidak melebar, semua berlabel | Sesuai | Ya |

Tabel ini menggabungkan uji yang sejenis.

### Hasil uji kerangka halaman admin (6.2)
2 Jan 2027, salinan database, HTTP dan Edge headless. 37 uji lulus (26 HTTP, 11 Edge).

| No | Jenis | Uji | Target | Hasil asli | Lulus? |
|---|---|---|---|---|---|
| H1 | Negatif | Tamu membuka `admin`, biasa dan AJAX | Ke `admin/login`, AJAX 401 JSON | Sesuai | Ya |
| H2 | Negatif | Pembeli dan seller membuka `admin` | 403, tampil sebagai halaman | Sesuai | Ya |
| H3 | Negatif | Pembeli dan seller memanggil endpoint data dan setujui | 403 JSON | Sesuai | Ya |
| H4 | Negatif | Admin menyetujui atau menolak tanpa token, atau token salah | 403, data tetap | Sesuai | Ya |
| H5 | Negatif | Form biasa tanpa token | Kembali ke halaman asal, data tetap | Sesuai. Pesannya belum ditampilkan di Dashboard, karena halaman itu belum punya form | Ya |
| H6 | Negatif | Tolak tanpa alasan, berisi spasi, array, 2001 huruf, JSON rusak, lewat form | 422 dengan token baru | Sesuai, 8 dari 8 | Ya |
| H7 | Negatif | Pengajuan yang sudah diputuskan, dan yang tidak ada | 409 dan 404 | Sesuai | Ya |
| H8 | Negatif | Admin diturunkan atau diblokir saat sesinya masih terbuka | 403, atau ke login dengan pesan | Sesuai | Ya |
| H9 | Positif | Setujui dan tolak berurutan memakai token dari balasan sebelumnya | Berhasil, role dan `approval_logs` benar | Sesuai | Ya |
| H10 | Positif | Alur lengkap: daftar, disetujui, Listings terbuka | 403 sebelum disetujui, 200 sesudahnya | Sesuai | Ya |
| H11 | Positif | Jumlah pengajuan di Dashboard | Sama dengan database | Sesuai | Ya |
| H12 | Positif | Login, logout, dan link Admin Panel | Masuk langsung ke `admin`, link hanya untuk admin | Sesuai | Ya |
| H13 | Positif | Tampilan di 320, 375, 768, dan 1280, tombol Menu | Tidak melebar, menu bisa dibuka tutup | Sesuai | Ya |
| H14 | Positif | Listings seller | Tetap tampil | Sesuai | Ya |

Tabel ini menggabungkan uji yang sejenis.

### Hasil uji Seller Applications (6.3)
2 Jan 2027, salinan database, HTTP dan Edge headless. 31 uji lulus (20 HTTP, 11 Edge).

| No | Jenis | Uji | Target | Hasil asli | Lulus? |
|---|---|---|---|---|---|
| S1 | Negatif | Tamu, pembeli, seller, dan pelamar membuka daftar dan detail | Login admin atau 403, data tidak bocor | Sesuai | Ya |
| S2 | Negatif | ID tidak ada, filter dan kata pencarian ngawur | 404, halaman tidak error | Sesuai | Ya |
| S3 | Negatif | Cari `%`, `_`, `!`, dan potongan SQL | Dicari apa adanya | Sesuai | Ya |
| S4 | Negatif | Nama, deskripsi, dan alasan berisi HTML | Tampil sebagai teks | Sesuai | Ya |
| S5 | Negatif | Tolak tanpa alasan atau 2001 huruf | Pesan di isian, data tetap | Sesuai | Ya |
| S6 | Negatif | Konfirmasi dibatalkan | Data tetap | Sesuai | Ya |
| S7 | Negatif | Token lama, atau sudah diputuskan di tab lain | Pesan tampil, tombol aktif lagi | Sesuai | Ya |
| S8 | Positif | Daftar, angka tab, pencarian | Sama dengan database, Pending di atas | Sesuai | Ya |
| S9 | Positif | Setujui, termasuk klik beruntun | Satu keputusan, role seller, riwayat tercatat | Sesuai | Ya |
| S10 | Positif | Tolak dengan alasan | Alasan tampil di admin dan pelamar | Sesuai | Ya |
| S11 | Positif | Pelamar mendaftar ulang | Pending lagi dengan data baru, riwayat lama tetap | Sesuai | Ya |
| S12 | Positif | Tampilan 320 sampai 1280 dengan nama dan email panjang | Tidak melebar | Awalnya melebar karena nama pelamar panjang, diperbaiki, lalu sesuai | Ya |
| S13 | Positif | Listings seller, termasuk tombol aktif/nonaktif | Tetap jalan | Sesuai | Ya |

Tabel ini menggabungkan uji yang sejenis.

### Hasil uji Seller Management (6.4)
2 Jan 2027. Migration diuji di salinan (migrate, rollback, migrate lagi), lalu dijalankan di `ecommerce_db` setelah disetujui. Halamannya diuji di salinan, HTTP dan Edge headless: 33 uji lulus (23 HTTP, 10 Edge). Uji 6.3 diulang dan tetap lulus.

| No | Jenis | Uji | Target | Hasil asli | Lulus? |
|---|---|---|---|---|---|
| M1 | Negatif | Tamu, pembeli, dan seller membuka halaman atau menekan tombol | Login admin atau 403 | Sesuai | Ya |
| M2 | Negatif | Toko yang ditolak atau tidak ada | 404 | Sesuai | Ya |
| M3 | Negatif | Tanpa token, token salah, atau tab lama | 403, toko tetap aktif | Sesuai | Ya |
| M4 | Negatif | `is_active` selain 0 dan 1 | 422 | Sesuai, 5 dari 5 | Ya |
| M5 | Negatif | Status yang sama dikirim dua kali, klik beruntun | 409, tercatat satu kali | Sesuai | Ya |
| M6 | Negatif | Seller nonaktif dengan sesi yang masih terbuka: halaman toko, tambah, ubah, hapus produk | 403, data tetap | Sesuai | Ya |
| M7 | Negatif | Seller nonaktif mendaftar ulang | 409 | Sesuai | Ya |
| M8 | Positif | Daftar, tab, pencarian, jumlah produk dan pesanan | Sama dengan database | Sesuai | Ya |
| M9 | Positif | Nonaktifkan, lalu aktifkan lagi | Akses seller hilang lalu kembali, tercatat di `approval_logs` | Sesuai | Ya |
| M10 | Positif | Seller nonaktif berbelanja | Beranda, keranjang, wishlist, pesanan tetap terbuka | Sesuai | Ya |
| M11 | Positif | Produk, pesanan, dan toko lain | Tidak berubah | Sesuai | Ya |
| M12 | Positif | Tampilan 320 sampai 1280, pesan sukses terlihat | Tidak melebar, pesan terlihat | Pesan awalnya tertutup bar atas, diperbaiki, lalu sesuai | Ya |
| M13 | Positif | 74 halaman pembeli dan seller dibanding kode commit terakhir | Sama | Hanya `/admin` yang berbeda (dulu belum ada). Perbandingan ini diulang di 6.5, lihat koreksinya di sana | Ya |
| M14 | Positif | Migration dan rollback, impor `schema.sql` | Data lama tetap, 21 tabel | Sesuai | Ya |

Tabel ini menggabungkan uji yang sejenis.

### Hasil uji toko tutup dan status akun (6.5)
2 Jan 2027, salinan database, HTTP dan Edge headless. 43 uji lulus (34 HTTP, 9 Edge). Uji 6.3 dan 6.4 lewat HTTP diulang dan tetap lulus.

| No | Jenis | Uji | Target | Hasil asli | Lulus? |
|---|---|---|---|---|---|
| T1 | Negatif | Toko nonaktif, ditolak, atau menunggu: beranda, katalog, Vintage Archive, pencarian | Produknya hilang | Sesuai | Ya |
| T2 | Negatif | Halaman toko (nama dan ID), produk, pilihan ukuran | 404 | Sesuai | Ya |
| T3 | Negatif | Tambah ke keranjang, Buy Now, tambah ke wishlist | Ditolak | Sesuai | Ya |
| T4 | Negatif | Barang lama di keranjang | Ditandai, tidak bisa diubah atau checkout, bisa dihapus | Sesuai | Ya |
| T5 | Negatif | Place order dari checkout yang sudah terbuka | Ditolak, pesanan baru 0 | Sesuai | Ya |
| T6 | Negatif | Toko dinonaktifkan tepat saat Place order | Menunggu, lalu ditolak | Sesuai, pesanan baru 0 | Ya |
| T7 | Negatif | Akun pembeli, seller, dan admin diblokir saat sesinya terbuka | Keluar, ke login dengan pesan, data tetap | Sesuai, halaman biasa dan AJAX | Ya |
| T8 | Negatif | Akun diblokir meminta magic link baru, akun sudah dihapus | Tidak bisa masuk, tanpa error | Sesuai | Ya |
| T9 | Positif | Riwayat pesanan dari toko nonaktif | Utuh, nama produk tanpa link | Sesuai | Ya |
| T10 | Positif | Toko diaktifkan lagi | Katalog, wishlist, halaman toko, dan link kembali | Sesuai | Ya |
| T11 | Positif | Checkout lewat Buy Now dan keranjang saat toko buka | Pesanan berhasil | Sesuai | Ya |
| T12 | Positif | 87 halaman dibanding kode commit terakhir | Sama | Hanya halaman toko yang ditolak yang berubah, dari 200 ke 404 | Ya |

Tabel ini menggabungkan uji yang sejenis.

### Hasil uji Categories (6.6)
2 Jan 2027, salinan database, HTTP dan Edge headless. 37 uji lulus (23 HTTP, 14 Edge). Uji 6.4 lewat HTTP diulang dan tetap lulus.

| No | Jenis | Uji | Target | Hasil asli | Lulus? |
|---|---|---|---|---|---|
| C1 | Negatif | Tamu, pembeli, dan seller: halaman, tambah, ubah, hapus | Login admin atau 403 | Sesuai | Ya |
| C2 | Negatif | Tanpa token atau token salah | 403, data tetap | Sesuai | Ya |
| C3 | Negatif | Nama kosong, array, 51 huruf, simbol saja, huruf non-latin, karakter tersembunyi, bukan UTF-8 | 422 saat tambah dan ubah | Sesuai, 20 dari 20 | Ya |
| C4 | Negatif | Nama sama (beda huruf besar atau spasi), atau mirip seperti "T Shirts" | 422 | Sesuai | Ya |
| C5 | Negatif | Hapus kategori berisi produk, atau yang isinya hanya produk terhapus | 409 dengan jumlah produknya | Sesuai | Ya |
| C6 | Negatif | Dua tambah bersamaan, produk ditambah tepat saat kategori dihapus | Yang kedua ditolak | Sesuai | Ya |
| C7 | Negatif | ID tidak ada, hapus dua kali | 404 | Sesuai | Ya |
| C8 | Positif | Tambah, lalu pilih di form seller | Langsung tersedia | Sesuai | Ya |
| C9 | Positif | Ganti nama | Produk tetap, filter katalog ikut berganti | Sesuai | Ya |
| C10 | Positif | Hapus yang kosong | Terhapus | Sesuai | Ya |
| C11 | Positif | Jumlah produk per kategori | Sama dengan database | Sesuai | Ya |
| C12 | Positif | Klik beruntun, Escape, Enter, batal konfirmasi | Sesuai perintah, tersimpan sekali | Sesuai | Ya |
| C13 | Positif | Nama 50 huruf di 320 sampai 1280 | Tidak melebar | Sesuai | Ya |
| C14 | Positif | Produk dan pesanan, 87 halaman dibanding commit terakhir | Sama | Hanya halaman toko yang ditolak yang berbeda (dari 6.5) | Ya |

Tabel ini menggabungkan uji yang sejenis.

### Hasil uji Dashboard dan My Profile (6.7)
2 Jan 2027, salinan database, HTTP (20) dan Edge headless (8). 28 uji lulus, ditambah perbandingan 87 halaman.

| No | Jenis | Uji | Target | Hasil asli | Lulus? |
|---|---|---|---|---|---|
| D1 | Negatif | Tamu, pembeli, dan seller membuka Dashboard dan profil admin, atau mengirim form-nya | Login admin atau 403 | Sesuai | Ya |
| D2 | Negatif | Token salah | Ditolak, data tetap | Sesuai | Ya |
| D3 | Negatif | 11 isian salah: nama kosong atau terlalu panjang, username salah bentuk atau sudah dipakai | Pesan di isian, data tetap | Sesuai | Ya |
| D4 | Negatif | Kiriman berupa array, bukan UTF-8, atau kosong, di profil admin dan marketplace | Pesan di isian, bukan error 500 | Sesuai | Ya |
| D5 | Negatif | Menitipkan email, password, role, status, atau ID | Diabaikan | Sesuai | Ya |
| D6 | Positif | Simpan nama dan username | Tersimpan, sidebar dan menu akun ikut berganti, login tetap bisa | Sesuai | Ya |
| D7 | Positif | Link My Profile | Admin ke `admin/profile`, pembeli dan seller tetap ke `profile` | Sesuai | Ya |
| D8 | Positif | Angka dashboard, termasuk setelah toko dinonaktifkan, Pending, ditolak, dan produk dihapus | Sama dengan database | Sesuai | Ya |
| D9 | Positif | Klik tiap angka | Jumlah baris daftarnya sama | Sesuai, 4 dari 4 | Ya |
| D10 | Positif | Database tanpa toko dan produk | Semua 0, tanpa error | Sesuai | Ya |
| D11 | Positif | Lebar 320 sampai 1280, nama 120 huruf | Tidak melebar | Sesuai | Ya |
| D12 | Positif | 87 halaman publik, pembeli, dan seller dibanding commit terakhir | Sama | Sama semua | Ya |

### Hasil uji relasi approval_logs (6.8)
2 Jan 2027. R1 sampai R7 di dua salinan database, R8 lewat HTTP di salinan, R9 dan R10 setelah migration dijalankan di `ecommerce_db`.

| No | Jenis | Uji | Target | Hasil asli | Lulus? |
|---|---|---|---|---|---|
| R1 | Negatif | Sebelum migration: hapus akun admin yang punya riwayat | Riwayatnya ikut hilang (membuktikan M17) | 1 catatan menjadi 0 | Ya |
| R2 | Negatif | Setelah migration: hapus akun yang sama | Ditolak, akun dan riwayat tetap | Error 1451, keduanya tetap | Ya |
| R3 | Positif | Hapus user tanpa riwayat | Tetap bisa | Terhapus | Ya |
| R4 | Positif | Migrate, rollback, migrate lagi | RESTRICT, CASCADE, RESTRICT | Sesuai | Ya |
| R5 | Positif | Migrate saat tidak ada yang baru | Tidak ada perubahan | Sesuai | Ya |
| R6 | Positif | Migration terputus setelah relasi lama dihapus, lalu dijalankan lagi | Relasi terpasang | Sesuai | Ya |
| R7 | Positif | Isi semua tabel dan relasi lain | Data sama, 8 RESTRICT dan 12 CASCADE | Sesuai | Ya |
| R8 | Positif | Uji ulang 6.3 dan 6.4: setujui, tolak, aktif dan nonaktif | Semua lulus, tetap tercatat | 20 dan 23 uji lulus | Ya |
| R9 | Positif | `ecommerce_db` setelah migration | Data sama, 8 RESTRICT dan 12 CASCADE | Sesuai | Ya |
| R10 | Positif | Impor `database/schema.sql` ke database kosong | 21 tabel, struktur sama | Sesuai | Ya |

### Catatan
- **Migration 6.8 dijalankan di `ecommerce_db` 2 Jan 2027** setelah disetujui (batch 11). Backup dibuat dulu di luar folder proyek.
- Akun admin yang pernah memutuskan pengajuan tidak bisa dihapus lagi. Kalau perlu dihentikan, ubah `users.account_status`, jangan hapus barisnya.
- Arti angka Dashboard: Total applications = semua baris `stores` (mendaftar ulang tidak menambah angka), Active sellers = Approved dan `is_active = 1`, Total products = semua produk termasuk yang nonaktif, tanpa yang terhapus.
- Email dan password admin tidak bisa diganti di My Profile. Password tetap lewat `php spark admin:password`.
- **Koreksi cara uji:** `vendor` di salinan uji semula hanya link ke `vendor` asli, sehingga class dimuat dari proyek asli. Uji fitur tetap sah karena isinya sama, tetapi perbandingan dengan kode commit lama di 6.4 (M13) tidak sah. Perbandingan itu diulang dengan autoloader salinan sendiri (87 halaman dibanding commit `b26c57c`): yang berbeda hanya `/admin`, halaman toko yang ditolak, dan label "Active" yang memang dihapus.
- Akun yang diblokir keluar saat membuka halaman atau menekan tombol yang butuh login. Halaman publik, termasuk keranjang dan wishlist miliknya, masih bisa dilihat sampai saat itu.
- Login sekarang menolak semua status selain `active`, supaya sama dengan filter.
- Pesanan yang sudah ada dari toko nonaktif tetap ada, tetapi sellernya tidak bisa memprosesnya. Diputuskan di K15.
- Keranjang melebar di ponsel (404 di layar 375 piksel), sudah ada sebelum 6.5. Untuk tahap 9.
- `StoreController` dulu sudah mencari kolom `is_active` di toko. Dengan kolom baru, label "Active" akan muncul di halaman toko, termasuk toko yang ditolak. Pembacaannya dihapus.
- Kolom Last updated memakai `updated_at`, karena tanggal kirim ulang tidak disimpan terpisah.
- Perintah `admin:password` menampilkan password saat diketik, lalu membersihkan layar. Diuji dengan masukan otomatis, belum diketik langsung di terminal.
- Hitungan percobaan disimpan di cache file (`writable/cache`). Kalau cache dibersihkan, hitungannya mulai lagi dari nol.
- Sesi admin yang sudah terbuka sebelum 6.1 tetap berlaku sampai habis atau logout.

---

## Perbaikan sebelum 7A
Status: **Selesai 2 Jan 2027**

- **M23:** menu kategori di header, kartu kategori di beranda, dan pilihan Category di katalog dibaca dari tabel `categories` lewat `CategoryModel::menu()`. Kolom subkategori di menu header dihapus karena isinya ditulis langsung dan subkategori tidak ada di skema. Gambar dipilih dari kata di nama kategori, sisanya memakai gambar umum.
- **Tanda petik:** `esc(old(...))` mengamankan teks dua kali. Diperbaiki di profil, alamat, dan login.
- **Fitur chat dihapus dari semua tampilan**, karena di luar ruang lingkup: ikon Messages di header, Chat Seller di halaman produk, Message di halaman toko, link Messages di menu akun yang selama ini tersembunyi, serta skrip dan CSS-nya. Kalimat "contact the seller" di tab Shipping & Returns ikut diubah, dan ikon bagian review diganti bintang supaya tidak terlihat seperti chat.

File diubah: `app/Controllers/Home.php`, `app/Controllers/StoreController.php`, `app/Controllers/Admin/CategoryController.php` (ketiganya memakai `CategoryModel::slug()`), `app/Views/components/header.php`, `app/Views/components/account-menu.php`, `app/Views/home/partials/category.php`, `app/Views/catalog/index.php`, `app/Views/product/detail.php`, `app/Views/store/show.php`, `app/Views/profile/index.php`, `app/Views/address/index.php`, `app/Views/Auth/login.php`, `public/assets/js/product-detail.js`, `public/assets/css/homepage.css`, `public/assets/css/product-detail.css`, `public/assets/css/product-marketplace.css`. File baru: `app/Models/CategoryModel.php`.

### Hasil uji
2 Jan 2027, salinan database, HTTP (12) dan Edge headless (8), ditambah uji ulang Categories 6.6 (23). Semua lulus.

| No | Jenis | Uji | Target | Hasil asli | Lulus? |
|---|---|---|---|---|---|
| F1 | Negatif | Cari chat atau Messages di 34 halaman (tamu, pembeli, seller, admin) | Tidak ada | Tidak ada | Ya |
| F2 | Negatif | Isian bertanda petik dan HTML ditolak di profil, alamat, dan login | Teks kembali utuh, data tetap | Sesuai | Ya |
| F3 | Negatif | Buka kategori yang tidak punya produk | Kosong dengan pesan, bukan semua produk | Sesuai, 4 kategori | Ya |
| F4 | Positif | Kirim ulang nama bertanda petik | Tersimpan benar | Sesuai | Ya |
| F5 | Positif | Menu, beranda, dan filter katalog | Sama dengan database | Sama, 10 kategori | Ya |
| F6 | Positif | Tambah, ganti nama, dan hapus kategori lewat admin | Ketiganya langsung ikut | Sesuai | Ya |
| F7 | Positif | Jumlah produk tiap kategori di katalog | Sama dengan database | Sama | Ya |
| F8 | Positif | Add to Cart dan Buy Now setelah Chat Seller dihapus | Sejajar, Add to Cart berfungsi | Sesuai. Buy Now hanya dicek tampilannya | Ya |
| F9 | Positif | 23 kategori dan nama 50 huruf, lebar 320 sampai 1280 | Tidak melebar, daftar menu bisa digulir | Sesuai | Ya |
| F10 | Positif | 87 halaman dibanding commit terakhir | Hanya menu kategori dan chat yang berbeda | Sesuai | Ya |

### Catatan
- Kategori tanpa produk tetap tampil di menu.
- Kategori di footer (T-Shirts, Shirts, dan seterusnya) masih ditulis langsung, di luar M23.

---

## Tahap 7A: Seller menyetujui pesanan
Status: **Belum**

### Langkah
- [ ] 7A.1 Daftar dan detail pesanan toko (M18)
- [ ] 7A.2 Setujui dan isi ongkir
- [ ] 7A.3 Tolak dengan alasan
- [ ] 7A.4 Pembatalan saat Awaiting Payment
- [ ] 7A.5 Halaman Orders & Delivery

### Perubahan
- File diubah:
- File baru:
- Kolom atau tabel baru:
- Endpoint baru:

### Hasil uji
| No | Jenis | Uji | Target | Hasil asli | Di mana | Lulus? |
|---|---|---|---|---|---|---|
| 1 | Negatif | Buka atau setujui pesanan toko lain | 404, data tetap | | | |
| 2 | Negatif | Ongkir kosong, negatif, atau bukan angka | 422 | | | |
| 3 | Negatif | Setujui dua kali | Yang kedua ditolak | | | |
| 4 | Negatif | Setujui pesanan yang sudah dibatalkan | Ditolak | | | |
| 5 | Negatif | Setujui saat stok kurang | Ditolak dengan pesan jelas | | | |
| 6 | Positif | Setujui dengan ongkir, termasuk ongkir 0 | Awaiting Payment, ongkir tersimpan, stok tetap | | | |
| 7 | Positif | Tolak pesanan | Status dan alasan terlihat pembeli | | | |
| 8 | Positif | Pesanan berisi produk terhapus | Nama tetap tampil di sisi seller | | | |

### Catatan
Belum ada.

---

## Tahap 8: Stok dan pembayaran
Status: **Belum**

### Langkah
- [ ] 8.1 CartService membaca stok asli (M2)
- [ ] 8.2 Tampilan stok dan Sold Out (M2)
- [ ] 8.3 Cek stok di place() (M2, M19)
- [ ] 8.4 Pengurangan stok di pay() (M3)
- [ ] 8.5 Tolak pembelian produk sendiri (M8)
- [ ] 8.6 Migration tarif komisi, dan pay() menyimpan tarif ke item (K8)
- [ ] 8.7 Route pay (M4), paling akhir

### Perubahan
- File diubah:
- File baru:
- Kolom atau tabel baru:
- Endpoint baru:

### Hasil uji
| No | Jenis | Uji | Target | Hasil asli | Di mana | Lulus? |
|---|---|---|---|---|---|---|
| 1 | Negatif | Masukkan `single` melebihi stok | 422 | | | |
| 2 | Negatif | Beli produk `single` dengan stok 0 | Ditolak, tampil Sold Out | | | |
| 3 | Negatif | Bayar pesanan orang lain | 404 | | | |
| 4 | Negatif | Bayar sebelum disetujui | Ditolak | | | |
| 5 | Negatif | Bayar tanpa token | 403 | | | |
| 6 | Negatif | Bayar dua kali bersamaan | Satu berhasil, satu baris `payments`, stok berkurang sekali | | | |
| 7 | Negatif | Dua pembeli berebut satu unit terakhir | Satu berhasil, satu ditolak, stok 0 dan tidak minus | | | |
| 8 | Negatif | Pesanan dua item, satu stoknya kurang | Semua dibatalkan | | | |
| 9 | Negatif | Seller membeli produknya sendiri lewat keranjang dan Buy Now | Ditolak, kalau K1 disetujui | | | |
| 10 | Positif | Bayar produk `single` | Paid, stok `products` berkurang sesuai jumlah | | | |
| 11 | Positif | Bayar produk `variant` | Hanya ukuran yang dibeli yang berkurang | | | |
| 12 | Positif | Jumlah bayar | Harga item ditambah ongkir | | | |
| 13 | Positif | Bayar pesanan dua item saat tarif 10% | `commission_rate` 10 tersimpan di kedua item | | | |
| 14 | Positif | Migration, rollback, lalu migrate lagi | Tabel dan kolom tarif hilang lalu ada lagi, `order_items` lama tetap, tarif awal 10% | | | |

### Catatan
- **Harus diputuskan sebelum 8.7 (ditemukan di 4.4):** form edit seller menyimpan stok sebagai angka jadi. Contoh: form dibuka saat stok 3, lalu 1 terjual (stok 2), lalu seller menyimpan form itu, stok kembali jadi 3. Berlaku untuk `products.stock` dan jumlah per ukuran. Usulan: form ikut mengirim stok saat dibuka, dan server menolak dengan pesan kalau stoknya sudah berubah. Tambahkan juga ujinya.

---

## Tahap 7B: Pengiriman
Status: **Belum**

### Langkah
- [ ] Migration nomor resi
- [ ] Seller: Paid ke Shipped
- [ ] Pembeli: Shipped ke Completed

### Perubahan
- File diubah:
- File baru:
- Kolom atau tabel baru:
- Endpoint baru:

### Hasil uji
| No | Jenis | Uji | Target | Hasil asli | Di mana | Lulus? |
|---|---|---|---|---|---|---|
| 1 | Negatif | Kirim pesanan yang belum dibayar | Ditolak | | | |
| 2 | Negatif | Kirim pesanan toko lain | 404 | | | |
| 3 | Negatif | Pembeli lain menekan pesanan diterima | 404 | | | |
| 4 | Negatif | Seller menyelesaikan pesanan sendiri | Ditolak | | | |
| 5 | Positif | Kirim dengan dan tanpa resi | Shipped, resi terlihat pembeli | | | |
| 6 | Positif | Pembeli konfirmasi | Completed, stok tidak berubah lagi | | | |
| 7 | Positif | Migration, rollback, lalu migrate lagi | Kolom resi hilang lalu ada lagi, jumlah dan status pesanan tetap | | | |

### Catatan
Belum ada.

---

## Tahap 7C: Komisi
Status: **Belum**

### Langkah
- [ ] Aturan pembulatan
- [ ] Migration kolom hasil hitungan: `commission_amount` dan `seller_earnings`
- [ ] Hitung komisi saat Completed, termasuk pesanan yang sudah Completed sebelum 7C
- [ ] Menu Commission admin

### Perubahan
- File diubah:
- File baru:
- Kolom atau tabel baru:
- Endpoint baru:

### Hasil uji
| No | Jenis | Uji | Target | Hasil asli | Di mana | Lulus? |
|---|---|---|---|---|---|---|
| 1 | Negatif | Selain admin mengubah tarif | Ditolak | | | |
| 2 | Negatif | Tarif di bawah 0 atau di atas 100 | 422 | | | |
| 3 | Negatif | Pesanan belum Completed atau dibatalkan | Tidak masuk komisi final | | | |
| 4 | Negatif | Seller melihat komisi toko lain | Ditolak | | | |
| 5 | Positif | Item USD 100, tarif 10% | Komisi 10, Seller Earnings 90 | | | |
| 6 | Positif | Ongkir USD 20 | Tidak ikut dihitung | | | |
| 7 | Positif | Tarif diubah setelah transaksi | Transaksi lama tetap | | | |
| 8 | Positif | Harga dengan pembulatan | Komisi ditambah pendapatan sama persis dengan nilai penjualan | | | |
| 9 | Positif | Migration, rollback, lalu migrate lagi | Kolom komisi hilang lalu ada lagi, `order_items` lama dan tarifnya tetap | | | |

### Catatan
Belum ada.

---

## Tahap 7D: Dashboard dan Shop Profile seller
Status: **Belum**

### Langkah
- [ ] Dashboard
- [ ] Shop Profile
- [ ] Skrip halaman toko (M22)

### Perubahan
- File diubah:
- File baru:
- Kolom atau tabel baru:
- Endpoint baru:

### Hasil uji
| No | Jenis | Uji | Target | Hasil asli | Di mana | Lulus? |
|---|---|---|---|---|---|---|
| 1 | Negatif | Kirim `store_id` toko lain | Diabaikan, toko lain tetap | | | |
| 2 | Negatif | URL toko milik orang lain | Ditolak | | | |
| 3 | Positif | Angka dashboard | Sama dengan hitungan database | | | |
| 4 | Positif | Ubah profil | Tampil di halaman toko | | | |

### Catatan
Belum ada.

---

## Tahap 9: Pengujian menyeluruh
Status: **Belum**

- [ ] Alur penuh dari daftar seller sampai komisi
- [ ] 29 skenario di dokumen v2
- [ ] Hak akses untuk setiap peran
- [ ] CSRF untuk setiap route POST
- [ ] Tampilan di Chrome, Edge, dan ukuran ponsel
- [ ] Sisa data
- [ ] Database bisa dibuat dari nol lewat migration dan data awal (M21)
- [ ] Sisa uji 3B.3E: keranjang di ponsel, pop-up ukuran, balapan Place Order dengan hapus

### Perubahan
- File diubah:
- File baru:
- Kolom atau tabel baru:
- Endpoint baru:

---

## Riwayat
| Tanggal | Yang dikerjakan |
|---|---|
| 29 Des 2026 | Rencana dan file progress dibuat. Belum ada kode |
| 29 Des 2026 | K4, K10, K12 disetujui. M14 tetap di tahap 6. 4.0b diperluas ke token sisi pembeli, 4.0f ditambahkan, uji rollback ditambah di 7B dan 7C |
| 29 Des 2026 | 4.0f: `schema.sql` diekspor ulang dalam UTF-8 dan lolos uji impor. 4.0a selesai |
| 29 Des 2026 | 4.0b bagian 1: `wishlist.js` diperbaiki dan diuji di Edge. Filter CSRF belum dipasang di aplikasi |
| 29 Des 2026 | 4.0b bagian 1: `cart-actions.js` diperbaiki. Di Edge, dua Add to Cart bersamaan dan hati bersama Add to Cart gagal di versi lama, berhasil di versi baru |
| 29 Des 2026 | 4.0b bagian 1: `cart/index.php` diperbaiki dan lulus 9 uji di Edge. Di versi lama, klik + tiga kali cepat hanya menambah 1, dan checkout tepat setelah + gagal |
| 29 Des 2026 | 4.0b bagian 1: tombol Back dari checkout ke keranjang diuji di Edge (salinan), lulus. Edge memuat halaman dari server, jadi pemulihan dari ingatan browser hanya diuji lewat simulasi |
| 29 Des 2026 | 4.0b bagian 1: `wishlist/index.php` diperbaiki dan lulus 16 uji di Edge (salinan). Versi lama gagal 11 dari 16. Bagian 1 selesai, filter CSRF belum dipasang di aplikasi |
| 30 Des 2026 | 4.0b bagian 2: filter `csrf` dipasang di 15 route pembeli dan diuji di Edge (salinan). Pesan untuk form biasa belum sesuai |
| 30 Des 2026 | 4.0b bagian 2: form POST dikunci setelah kiriman pertama lewat `components/header.php`, lulus di Edge (salinan) |
| 30 Des 2026 | 4.0b bagian 2: `CsrfFilter` mengembalikan form dari tab lama ke halaman asalnya dengan pesan. Halaman profil dan alamat belum menampilkannya |
| 30 Des 2026 | 4.0b selesai: halaman profil dan alamat menampilkan pesan error, lulus di Edge (salinan) mode development dan production |
| 30 Des 2026 | 4.0c: route `profile/cards/(:num)/default` ditambahkan dengan filter `csrf`, lulus 8 uji di Edge (salinan) |
| 30 Des 2026 | 4.0d: nama produk di detail pesanan hanya ber-link kalau produknya aktif dan tidak terhapus, lulus 9 uji di Edge (salinan). Versi lama gagal 3 dari 9 |
| 30 Des 2026 | 4.0e: nama view login disamakan jadi `Auth/login`, lulus 8 uji di folder peka huruf besar-kecil dan di folder proyek (Edge, salinan database). Belum diuji di server Linux sungguhan. Tahap 4.0 selesai |
| 30 Des 2026 | 4.1: halaman `seller/listings` (kerangka), sidebar seller, dan halaman penolakan. Filter `seller:page` untuk halaman, `seller` tetap JSON. Lulus 15 uji di Edge (salinan). Component yang ada dipakai ulang, yang baru hanya `seller-sidebar`. Tombol Save draft dilewati, disetujui |
| 30 Des 2026 | 4.1 revisi: halaman seller dipisah dari header dan footer marketplace. Back to MuazaGo di sidebar (tetap login), Sign Out di menu akun. Menu akun, skrip dropdown, dan kunci form dipindah dari `header.php` ke component bersama. Lulus 29 uji di Edge (salinan), termasuk uji ulang 4.1, 12 halaman pembeli, dan klik dobel form |
| 30 Des 2026 | 4.2: daftar produk seller dengan pencarian nama dan filter Active/Inactive, lulus 13 uji di Edge (salinan), uji halaman 4.1 tetap lulus. Isi JSON `seller/products` yang lama tidak berubah, hanya bertambah dua kolom. Belum ada pembagian halaman |
| 30 Des 2026 | 4.3: form tambah produk (`seller/listings/new`) lulus 18 uji di Edge (salinan database dan folder foto terpisah), uji daftar produk 4.2 tetap lulus. Kalau ditolak server, isian dan foto tidak hilang |
| 30 Des 2026 | 4.4: form edit produk (`seller/listings/{id}/edit`) memakai ulang form dan skrip 4.3, lulus 38 uji di Edge (salinan database dan folder foto terpisah), termasuk uji ulang form tambah |
| 1 Jan 2027 | 4.5: tambah dan hapus foto di form edit, minimal 1 foto (K10, M12), lulus 29 uji di Edge (salinan database dan folder foto terpisah), termasuk uji ulang form tambah dan edit |
| 2 Jan 2027 | 4.6: tombol Deactivate/Activate dan Delete di daftar Listings, lulus 39 uji di Edge (salinan database dan folder foto terpisah), termasuk 15 uji skrip 3B.3E. Kondisi produk diputuskan tetap dikunci |
| 2 Jan 2027 | 4.7: uji 1 sampai 20 dijalankan ulang di Edge (salinan), 31 uji lulus. Satu masalah ditemukan dan diperbaiki: isian tertutup bar simpan saat pindah dengan Tab di ponsel. Tahap 4 selesai |
| 2 Jan 2027 | K8, K13 (aliran uang), dan K14 (USD saja) disetujui. Hanya dicatat, belum ada kode |
| 2 Jan 2027 | Rencana diubah: tabel dan kolom tarif komisi dipindah dari 7C ke tahap 8 (langkah 8.6), route `pay` jadi 8.7, uji tahap 8 bertambah 2. Belum ada kode |
| 2 Jan 2027 | K2 dan role akun yang ditolak diputuskan. 5.1: migration `AddStoreProfileFields` dibuat dan diuji di salinan (14 uji, 13 lulus). Yang gagal soal tampilan deskripsi panjang, diperbaiki di 5.4. Belum dijalankan di `ecommerce_db` |
| 2 Jan 2027 | 5.1 selesai: migration dijalankan di `ecommerce_db` setelah disetujui, `database/schema.sql` diekspor ulang dan lolos uji impor |
| 2 Jan 2027 | 5.2: negara dan deskripsi divalidasi, role jadi seller saat disetujui dan kembali ke buyer saat ditolak. Error 500 untuk form biasa dan kiriman bersamaan dibereskan. Lulus 31 uji di salinan |
| 2 Jan 2027 | Role user 7 di `ecommerce_db` diubah ke buyer setelah disetujui. 5.3: filter `csrf` dipasang di `POST seller/application`, lulus 12 uji di salinan |
| 2 Jan 2027 | 5.4: halaman `seller/apply` berisi form, status Pending, dan pengajuan ulang, lulus 26 uji di Edge (salinan). Deskripsi panjang tidak lagi melebarkan halaman toko |
| 2 Jan 2027 | 5.5: link Sell now, My application, dan Shop Manager mengikuti status toko di database, tombol Apply again di halaman penolakan, dan Start Selling di footer. Lulus 16 uji di Edge (salinan). Tahap 5 selesai |
| 2 Jan 2027 | K5 dan K6 disetujui. 6.1: login admin dengan password di `admin/login`, magic link ditolak untuk admin, perintah `admin:password`. Lulus 29 uji di salinan |
| 2 Jan 2027 | 6.2: kerangka halaman admin di `admin`, halaman penolakan, link Admin Panel, dan CSRF untuk setujui dan tolak. Lulus 37 uji di salinan |
| 2 Jan 2027 | 6.3: halaman Seller Applications (daftar, cari, filter, detail, setujui, tolak, riwayat). Lulus 31 uji di salinan |
| 2 Jan 2027 | 6.4: kolom `stores.is_active` (migration dijalankan di `ecommerce_db` setelah disetujui) dan halaman Seller Management. Lulus 33 uji di salinan |
| 2 Jan 2027 | 6.5: produk dan halaman toko yang nonaktif, ditolak, atau menunggu tidak bisa dilihat dan dibeli. Akun yang diblokir langsung dikeluarkan. Lulus 43 uji di salinan |
| 2 Jan 2027 | 6.6: halaman Categories (tambah, ganti nama, hapus kalau kosong). Ditemukan M23. Lulus 37 uji di salinan |
| 2 Jan 2027 | 6.7: lima angka di Dashboard dan halaman My Profile admin. Lulus 28 uji di salinan |
| 2 Jan 2027 | 6.8: `approval_logs.acted_by` menjadi RESTRICT, migration dijalankan di `ecommerce_db` setelah disetujui, `database/schema.sql` diekspor ulang. Tahap 6 lulus |
| 2 Jan 2027 | Sebelum 7A: M23 dan bug tanda petik diperbaiki, fitur chat dihapus dari semua tampilan. K7, K11, dan K15 disetujui |
