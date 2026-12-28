# MuazaGo · Progress 3B.3E (Nonaktifkan dan Hapus Produk)

Terakhir diperbarui: 29 Desember 2026.

## Status
**LULUS 29 Desember 2026.** Satu catatan: `cartdeleted` sudah dijalankan di database asli, tetapi hasil Console-nya tidak tersimpan. Bukti tertulisnya dari salinan database.

| Bagian | Salinan database | Database asli |
|---|---|---|
| Migration | Lulus, termasuk rollback | Terpasang 28 Des 2026 |
| Endpoint toggle-active | Lulus | Lulus 28 Des 2026 |
| Sisi pembeli (katalog, keranjang, checkout) untuk produk nonaktif | Lulus | Lulus 29 Des 2026 (katalog, keranjang, checkout) |
| Label Active/Inactive di daftar seller | Lulus | Lulus 29 Des 2026 |
| Hapus produk dan lanjutannya | Lulus | Lulus 29 Des 2026, dengan catatan `cartdeleted` di atas |

"Salinan database" adalah dump `ecommerce_db` yang dipulihkan ke database sementara, diuji lewat HTTP, lalu dihapus lagi.

## Yang dibuat

### Kolom di tabel `products`
Migration: `app/Database/Migrations/2026-12-28-160000_AddProductActiveAndSoftDelete.php`

| Kolom | Tipe | Arti |
|---|---|---|
| `is_active` | TINYINT UNSIGNED NOT NULL DEFAULT 1 | 1 aktif, 0 disembunyikan seller |
| `deleted_at` | DATETIME NULL | Terisi berarti sudah dihapus seller |

Peringatan: rollback membuang tanda hapus, sehingga produk yang sudah dihapus akan muncul lagi.

### Endpoint
| Alamat | Kiriman | Hasil |
|---|---|---|
| `POST seller/products/(:num)/toggle-active` | `is_active` = 0 atau 1 | 200. Nilai lain 422 |
| `POST seller/products/(:num)/delete` | - | 200, `deleted_at` terisi |

- Filter keduanya: `auth`, `seller`, `csrf`.
- Produk toko lain, produk yang sudah dihapus, dan ID yang tidak ada: 404.
- `toggle-active` menerima nilai, bukan membalik status, supaya klik dua kali tidak mengembalikan status.
- Baris produk dan file foto tidak dihapus.

## File yang diubah
| File | Perubahan |
|---|---|
| `app/Database/Migrations/2026-12-28-160000_AddProductActiveAndSoftDelete.php` | Baru: dua kolom |
| `app/Config/Routes.php` | Dua route baru |
| `app/Controllers/Seller/SellerProductController.php` | `toggleActive()`, `delete()`, `changeStatus()`. `update()`, `addImages()`, `deleteImage()` menolak produk terhapus |
| `app/Models/SellerProductModel.php` | `inventory()` menyembunyikan produk terhapus, `formatRow()` menambah `status` Active/Inactive |
| `app/Models/ProductModel.php` | Filter di `getCatalogProducts()`, `getProductDetail()`, `getHomepageProducts()` |
| `app/Models/StorefrontModel.php` | Filter di `getStoreProductCount()`, `getStoreCategories()`, `countStoreProducts()`, `productBuilder()` |
| `app/Models/WishlistModel.php` | Filter di `getProductsForUser()` dan `countForUser()` |
| `app/Controllers/WishlistController.php` | `toggle()`: menambah produk tidak aktif ditolak, melepas tetap boleh |
| `app/Libraries/CartService.php` | `resolve()` difilter. `baseQuery()` tidak difilter, item diberi tanda `available` |
| `app/Controllers/CartController.php` | `variants()` 404, `update()` 422, `checkout()` ditolak untuk item tidak tersedia |
| `app/Controllers/CheckoutController.php` | `index()` kembali ke keranjang, `place()` cek ulang dengan baris terkunci (`FOR UPDATE`) |
| `app/Views/cart/index.php` | Label "No longer available", checkbox dan jumlah terkunci, tidak ikut subtotal, tempat pesan error |
| `app/Controllers/LoginController.php` | Perbaikan bug: pesan "link invalid" tersimpan walaupun login berhasil |
| `docs/MuazaGo_3B3E_test.js` | Baru: skrip uji Console |

`app/Controllers/OrderController.php` sengaja **tidak diubah**, supaya riwayat pesanan tetap menampilkan produk yang sudah dihapus.

## Hasil uji
Pembagian langkah: **D** uji endpoint, **E** filter query, **F** keranjang dan checkout.
Kolom "Di mana": **Asli** = Console browser di database asli, **Salinan** = salinan database.

### Langkah D: endpoint
| Uji | Target | Hasil asli | Di mana | Lulus? |
|---|---|---|---|---|
| `othertoggle` (produk 1, toko lain) | 404, data tetap | 404 Product not found, tetap | Asli | Ya |
| `otherdelete` (produk 1, toko lain) | 404, data tetap | 404 Product not found, tetap | Asli | Ya |
| `badvalue` (`is_active` = 2) | 422, data tetap | 422 Send is_active as 0 or 1, tetap | Asli | Ya |
| `is_active` kosong atau array | 422 | 422 | Salinan | Ya |
| Toggle tanpa login | Ditolak | 303 ke halaman login | Salinan | Ya |
| Toggle dan delete tanpa CSRF | 403 | 403 | Salinan | Ya |
| `deactivate` produk 8 | 200, `is_active` 0, label Inactive | Sesuai | Asli | Ya |
| `activate` produk 8 | 200, `is_active` 1, label Active | Sesuai | Asli | Ya |
| `delete` produk 6 | 200, `deleted_at` terisi, hilang dari katalog dan toko | Sesuai. Di database asli dicek dari database dan halaman publik, karena hasil Console-nya tidak tersimpan | Asli + Salinan | Ya |
| `deleteagain` | 404 | 404 | Asli | Ya |
| `photos`: file foto produk 6 setelah dihapus | 200 | 200 (2 foto) | Asli | Ya |
| Jumlah baris `products` setelah hapus | Tetap 8 | 8 | Asli | Ya |

### Langkah E: filter query
| Uji | Target | Hasil asli | Di mana | Lulus? |
|---|---|---|---|---|
| Katalog setelah produk 8 dinonaktifkan | Tidak tampil | Tidak tampil | Asli | Ya |
| Katalog setelah produk 8 diaktifkan | Tampil lagi | Tampil | Asli | Ya |
| Katalog, beranda, Ready Stock, Vintage (8 nonaktif, 6 terhapus) | 6 dan 8 tidak tampil | Tidak tampil | Salinan | Ya |
| Detail produk 6 dan 8 | 404 | 404 | Salinan | Ya |
| Halaman toko, jumlah item, kategori, pencarian | Hanya produk aktif | Sesuai | Salinan | Ya |
| Produk lain dari toko di halaman detail | Hanya produk aktif | Sesuai | Salinan | Ya |
| Wishlist: halaman, angka header, dropdown | Produk 6 dan 8 hilang, angka cocok | Sesuai | Salinan | Ya |
| Wishlist setelah produk 8 aktif lagi | Muncul lagi | Muncul | Salinan | Ya |
| Tambah produk nonaktif atau terhapus ke wishlist | 404 | 404 | Salinan | Ya |
| Lepas produk nonaktif atau terhapus dari wishlist | 200 | 200 | Salinan | Ya |
| Daftar seller | 8 Inactive, 6 tidak ada | Sesuai | Salinan | Ya |
| `editdeleted` | 404 | 404 | Asli | Ya |
| Tambah dan hapus foto produk terhapus | 404, foto tetap 2 | 404, tetap 2 | Salinan | Ya |
| Edit produk nonaktif | 200 | 200 | Salinan | Ya |
| Tambah dan hapus foto produk aktif | 200 | 200 | Salinan | Ya |
| `orderhistory`: pesanan berisi produk 6 terhapus | 200, nama tetap tampil | Sesuai (pesanan nomor 4) | Asli | Ya |

### Langkah F: keranjang dan checkout
| Uji | Target | Hasil asli | Di mana | Lulus? |
|---|---|---|---|---|
| `addinactive` | 422 | 422 This product is no longer available | Asli | Ya |
| `cartinactive` | Ditandai, checkout ditolak, baris tetap ada | Sesuai | Asli | Ya |
| `placeinactive`: dinonaktifkan saat di halaman checkout | Ditolak, pesan tampil, pesanan baru 0 | Sesuai | Asli | Ya |
| `buynowinactive`: sama, lewat Buy Now | Ditolak, pesan tampil, pesanan baru 0 | Sesuai | Asli | Ya |
| Place Order setelah produk 6 dihapus | Ditolak, pesanan baru 0 | Sesuai | Salinan | Ya |
| `cartdeleted` | Baris tetap ada dan ditandai, checkout ditolak, bisa dikeluarkan | Sesuai. Di database asli sudah dijalankan, hasil Console tidak tersimpan | Salinan | Ya |
| Dinonaktifkan tepat saat Place Order diproses | Menunggu, lalu ditolak | Sesuai | Salinan | Ya |
| Place Order dengan produk aktif | Pesanan terbuat, keranjang kosong | Sesuai | Salinan | Ya |
| Ubah jumlah item tidak tersedia | 422, jumlah tetap | Sesuai | Salinan | Ya |
| Tampilan keranjang: "Select all", subtotal, tombol | Item tidak tersedia tidak ikut | Sesuai (Edge headless) | Salinan | Ya |

Pembanding: `placeinactive` dan `buynowinactive` dijalankan juga dengan `CheckoutController` versi lama. Hasilnya GAGAL dan pesanan benar-benar terbuat, jadi kedua uji ini terbukti bisa menangkap masalahnya.

### Migration
| Uji | Target | Hasil asli | Di mana | Lulus? |
|---|---|---|---|---|
| `migrate` | Dua kolom ada, 8 produk aktif, jumlah data tetap | Sesuai | Asli | Ya |
| `migrate:rollback` lalu `migrate` lagi | Kolom hilang lalu ada lagi, 8 produk dan 3 `order_items` tetap | Sesuai | Salinan | Ya |

## Belum teruji
- **Di database asli, tanpa bukti tertulis:** `cartdeleted`, dan cek Place Order di dalam uji `delete`. Keduanya lulus di salinan database.
- **`ProductModel::getHomepageProducts()`**: filternya sudah dipasang, tetapi tidak ditemukan kode yang memanggil fungsi ini. Beranda memakai `getCatalogProducts()`.
- Pop-up pilih ukuran di browser saat produknya baru saja dinonaktifkan. Yang diuji baru balasan 404 dari servernya.
- Balapan antara Place Order dan **hapus**. Yang diuji baru balapan dengan nonaktif, walaupun penguncian barisnya sama.
- Tampilan keranjang di ponsel dan di browser selain Edge.

## Kondisi data setelah uji
- Produk 6 sudah terhapus (soft delete) di database asli, jadi uji `delete` tidak bisa diulang dengan produk ini.
- Pesanan nomor 4 (user 5, Cancelled) memuat produk 6. Jangan dihapus, ini bukti riwayat pesanan tetap utuh.
- Backup sebelum tahap ini: `C:\laragon\backup_muazago\ecommerce_db_sebelum_3B3E_20261228_230136.sql`.
- Kode belum di-commit saat dokumen ini ditulis.

## Temuan di luar tahap ini (belum diperbaiki)
- Nama produk di detail pesanan adalah link. Untuk produk nonaktif atau terhapus, link itu 404.
- Route `orders/(:num)/pay` dan `profile/cards/(:num)/default` tidak ada, padahal form-nya ada. Pembayaran belum bisa jalan.
- `app/Config/Routes.php`: dua route foto seller ikut tersalin ke grup `admin`.
- Stok produk `single` belum dicek di keranjang dan checkout, masih memakai batas 99.
- CSRF belum aktif untuk keranjang, checkout, profil, dan persetujuan admin.
