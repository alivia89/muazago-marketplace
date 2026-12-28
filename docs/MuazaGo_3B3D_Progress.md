# MuazaGo · Progress & Handoff 3B.3D (Kelola Foto Produk)

Untuk lanjut di chat baru: unggah file ini, MuazaGo_3B3D.zip, dan hasil Console, lalu bilang "lanjutkan".

## Status
| Tahap | Status |
|---|---|
| 3B.3B tambah produk | Lulus |
| 3B.3C edit produk | Lulus semua uji (negatif 6, positif 4). Total toko 2: 13 unit, 6 foto |
| 3B.3D kelola foto | LULUS semua uji (negatif 4, positif 2) 28 Des 2026 |

## Keputusan
- Maksimal 5 foto per produk (sama seperti saat tambah produk). Satu request boleh menambah 1 sampai sisa slot.
- Foto terakhir BOLEH dihapus (produk tanpa foto diizinkan; tampilan publik nanti harus punya gambar pengganti).
- Jenis dan ukuran file sama seperti 3B.3B: JPEG/PNG, maks 2 MiB, maks 3000 x 3000.
- Hapus foto: baris dihapus dulu dalam transaksi, file dihapus setelah commit.
- Atur foto utama TIDAK dikerjakan: tabel foto belum punya kolom urutan, jadi butuh perubahan database. Tunda sampai diputuskan.

## Temuan skema order_items (dari SHOW CREATE TABLE)
- product_id: foreign key ke products dengan ON DELETE CASCADE.
- variant_id: foreign key ke product_variants dengan ON DELETE CASCADE.
- Artinya menghapus produk (atau varian) dengan DELETE akan ikut menghapus baris order_items, jadi riwayat pesanan hilang.
- order_items tidak menyimpan nama produk, hanya price dan quantity. Tampilan riwayat bergantung pada baris produk.
- Karena itu "hapus produk" jangan pakai DELETE biasa. Pilihan: nonaktifkan produk (kolom penanda) atau tolak hapus bila produk sudah pernah dipesan. Diputuskan di tahap berikutnya.
- Tabel cart_items dan wishlists belum dicek.

## Pasang
1. Cadangkan controller dan Routes.php, dan database (export .sql).
2. Timpa app/Controllers/Seller/SellerProductController.php.
3. Tambah dua baris dari routes.txt ke grup seller (yang sama dengan route 3B.3C).
4. Jalankan:
```powershell
php -l app/Controllers/Seller/SellerProductController.php
php -l app/Config/Routes.php
php spark routes | Select-String 'seller/products'
php spark filter:check post seller/products/6/images
php spark filter:check post seller/products/6/images/7/delete
```
Target: tanpa error sintaks; dua route POST baru muncul (addImages/$1 dan deleteImage/$1/$2); filter auth seller csrf di keduanya.
5. Login user 5 di localhost:8080, tempel test.js di Console, jalankan mzPhoto satu per satu.

## Uji (semua pada produk 6, kondisi awal: 2 foto)
Uji negatif dulu. Foto produk harus tetap 2, dan folder public/uploads/products harus tetap 6 file:
| Perintah | Target status | Hasil asli | Lulus? |
|---|---|---|---|
| await mzPhoto("badfile") | 422 | 422 Use JPEG or PNG up to 3000 x 3000. Foto tetap 2 | Ya |
| await mzPhoto("otherstore") | 404 | 404 Product not found. Foto tetap 2 | Ya |
| await mzPhoto("foreignimage") | 404 | 404 Image not found. Foto tetap 2 | Ya |
| await mzPhoto("toomany") | 422 | 422 Upload 1 to 3 image(s); a product can have at most 5. Foto tetap 2 | Ya |

Uji positif (berurutan, masing-masing sekali):
| Perintah | Target | Hasil asli | Lulus? |
|---|---|---|---|
| await mzPhoto("add") | 200, foto 2 jadi 3, folder jadi 7 file | 200 Images added. Foto 2 jadi 3, foto baru ID 13 | Ya |
| await mzPhoto("delete") | 200, foto 3 jadi 2; file lama status 200 sebelum dan 404 sesudah; folder kembali 6 file | 200 Image deleted. Foto 3 jadi 2; file ID 13 status 200 sebelum dan 404 sesudah | Ya |

Cek akhir: foto produk 6 tinggal 2, total foto 6, folder upload 6 file.

## Langkah berikutnya
- Semua lulus: tahap hapus produk (butuh keputusan: nonaktifkan atau tolak bila sudah pernah dipesan; kirim juga SHOW CREATE TABLE untuk cart_items dan wishlists).
- Ada yang gagal: kirim status, pesan, dan log terbaru di writable/logs. Jangan lanjut.
