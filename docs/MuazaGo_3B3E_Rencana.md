# MuazaGo 3B.3E — Nonaktifkan dan Hapus Produk (rencana)

Keputusan 28 Desember 2026: pakai **soft delete**. Produk yang dihapus tidak benar-benar hilang dari database, sehingga riwayat pesanan tetap utuh. Seller juga bisa mengaktifkan dan menonaktifkan produk.

Dokumen ini rencana, bukan laporan hasil. Kodenya sudah dibuat, hasil ujinya ada di `MuazaGo_3B3E_Progress.md`.

---

## 1. Dua hal yang berbeda

Dari kalimatmu ada dua kebutuhan, dan sebaiknya dipisah karena artinya beda:

| Kebutuhan | Maksud | Siapa yang melihat |
|---|---|---|
| Nonaktif | Produk disembunyikan sementara, misal stok habis atau belum siap dijual | Hilang dari katalog publik, **tetap terlihat seller** |
| Hapus | Seller sudah tidak mau menjual produk itu lagi | Hilang dari katalog **dan** dari daftar Listings seller |

Kalau digabung jadi satu kolom, seller tidak punya cara membedakan "sedang disembunyikan" dan "sudah dibuang". Jadi saya usulkan dua kolom.

**Kalau menurutmu cukup satu tombol saja (nonaktif merangkap hapus), bilang sebelum migration dibuat, karena rancangannya berubah.**

## 2. Rancangan kolom

Tambahan di tabel `products`:

| Kolom | Tipe | Arti |
|---|---|---|
| `is_active` | TINYINT(1) NOT NULL DEFAULT 1 | 1 aktif, 0 nonaktif. Ini sekaligus menggantikan fitur Draft di dokumen rencana |
| `deleted_at` | DATETIME NULL DEFAULT NULL | Terisi berarti sudah dihapus seller |

Kombinasinya:

| `deleted_at` | `is_active` | Katalog publik | Daftar Listings seller |
|---|---|---|---|
| NULL | 1 | Tampil | Tampil, label Active |
| NULL | 0 | Tidak tampil | Tampil, label Inactive |
| terisi | apa pun | Tidak tampil | Tidak tampil |

Tidak perlu kolom di `product_variants`. Menonaktifkan produk sudah menyembunyikan seluruh ukurannya.

Catatan: CodeIgniter 4 punya fitur soft delete bawaan lewat `$useSoftDeletes` dan `$deletedField` di Model. Tapi kode produk saat ini memakai Query Builder langsung (`$db->table('products')`), bukan Model, jadi fitur itu **tidak berlaku otomatis**. Filternya harus ditulis manual di tiap query.

## 3. Query yang harus ditambah filter

Ini bagian paling berisiko. Satu saja terlewat, produk yang sudah dihapus muncul lagi di katalog. Daftar berikut hasil pemeriksaan isi repo per commit 9 Desember 2026, jadi **harus dicek ulang terhadap kode terbaru di laptop**, karena folder Seller belum ada di repo.

| File | Fungsi | Filter yang dibutuhkan |
|---|---|---|
| `app/Models/ProductModel.php` | `getCatalogProducts()` | aktif saja |
| `app/Models/ProductModel.php` | `getProductDetail()` | aktif saja |
| `app/Models/ProductModel.php` | `getHomepageProducts()` | aktif saja |
| `app/Models/WishlistModel.php` | `getProductsForUser()` | aktif saja, atau tandai tidak tersedia |
| `app/Controllers/WishlistController.php` | sekitar baris 32 | tolak menambah produk tidak aktif |
| `app/Libraries/CartService.php` | `resolve()` | tolak menambah produk tidak aktif |
| `app/Libraries/CartService.php` | `items()` | tandai atau keluarkan produk tidak aktif |
| `app/Libraries/CartService.php` | `productItem()` | sama seperti di atas |
| `app/Controllers/Seller/SellerProductController.php` | `index()` | sembunyikan yang `deleted_at` terisi |
| `app/Controllers/Seller/SellerProductController.php` | `show()`, `update()`, foto | tolak kalau `deleted_at` terisi |
| `app/Controllers/OrderController.php` | baris 43 | **jangan difilter.** Riwayat pesanan justru harus tetap menampilkan produk yang sudah dihapus |

**Tambahan 29 Des 2026.** Daftar di atas ternyata belum lengkap. File dan query berikut ditemukan saat menyisir kode terbaru, dan semuanya sudah dikerjakan:

| File | Fungsi | Penanganan |
|---|---|---|
| `app/Models/StorefrontModel.php` | `getStoreProductCount()` | aktif saja |
| `app/Models/StorefrontModel.php` | `getStoreCategories()` | aktif saja |
| `app/Models/StorefrontModel.php` | `countStoreProducts()` | aktif saja |
| `app/Models/StorefrontModel.php` | `productBuilder()`, dipakai halaman toko dan produk terkait | aktif saja |
| `app/Models/WishlistModel.php` | `countForUser()` | aktif saja, supaya angka di header cocok dengan isinya |
| `app/Models/SellerProductModel.php` | `inventory()`. Query `index()` dan `show()` seller sebenarnya ada di sini, bukan di controller | sembunyikan yang `deleted_at` terisi, tambah label status |
| `app/Controllers/CartController.php` | `variants()` | 404 untuk produk tidak aktif |
| `app/Controllers/CartController.php` | `update()`, `checkout()` | tolak item yang tidak tersedia, `remove()` tetap boleh |
| `app/Controllers/CheckoutController.php` | `index()`, `place()` | tolak, cek ulang di dalam transaksi dengan baris terkunci |
| `app/Views/cart/index.php` | tampilan dan JavaScript | tandai, kunci, dan keluarkan dari subtotal |

Keputusan untuk pilihan yang masih terbuka di tabel pertama: wishlist **disembunyikan**, keranjang **ditandai**.

Dashboard seller dan admin belum ada. Saat dibuat nanti, hitungan jumlah produknya juga harus memakai filter ini.

## 4. Efek samping yang harus ditangani

Karena barisnya tidak benar-benar dihapus, relasi ON DELETE CASCADE **tidak jalan**. Akibatnya:

- Produk yang sudah dihapus **tetap nyangkut di keranjang** pembeli lain. Dulu otomatis bersih, sekarang tidak.
- Hal yang sama berlaku untuk wishlist.

**DIPUTUSKAN 28 Des 2026:** barisnya dibiarkan, tapi saat keranjang ditampilkan item itu **diberi tanda** (misalnya "No longer available") dan **tidak bisa dilanjutkan ke checkout**. Berlaku untuk produk nonaktif maupun yang sudah dihapus.

Isi keranjang orang tidak dihapus diam-diam, jadi pembeli tahu barangnya yang mana yang bermasalah.

Pemeriksaan di checkout **wajib** ada. Tanpa itu, pembeli masih bisa menyelesaikan pembelian produk yang sudah dihapus. Ini titik paling rawan di tahap ini dan harus ikut diuji.

## 5. Endpoint yang dibuat

| Alamat | Fungsi |
|---|---|
| `POST seller/products/(:num)/toggle-active` | Ganti status aktif atau nonaktif |
| `POST seller/products/(:num)/delete` | Isi `deleted_at` |

Keduanya memakai filter `auth`, `seller`, `csrf`, dan hanya boleh menyentuh produk milik toko sendiri.

Foto produk **tidak dihapus** dari folder, karena produknya masih ada di database dan riwayat pesanan bisa saja perlu menampilkannya.

## 6. Rencana uji

Uji negatif, semua harus ditolak dan data tidak berubah:

| Uji | Target |
|---|---|
| Nonaktifkan produk toko lain | 404 |
| Hapus produk toko lain | 404 |
| Hapus produk yang sudah dihapus | 404 atau 422 |
| Edit produk yang sudah dihapus | 404 |
| Tambah produk nonaktif ke keranjang | ditolak |

Uji positif:

| Uji | Target |
|---|---|
| Nonaktifkan produk 8 | 200, hilang dari katalog publik, tetap ada di daftar seller dengan label Inactive |
| Aktifkan lagi produk 8 | 200, muncul lagi di katalog |
| Hapus produk 6 | 200, hilang dari katalog dan dari daftar seller |
| Cek riwayat pesanan yang memuat produk 6 | baris pesanan **tetap ada**, nama produk masih tampil |
| Cek folder unggahan | file foto produk 6 **tetap ada**, tidak terhapus |
| Hitung `SELECT COUNT(*) FROM products` | jumlahnya tidak berkurang |
| Masukkan produk ke keranjang, lalu nonaktifkan produknya | item di keranjang tertandai, checkout **ditolak** |
| Masukkan produk ke keranjang, lalu hapus produknya | sama, checkout ditolak |

Uji terakhir itu yang paling penting, karena membuktikan riwayat pesanan tidak mungkin rusak.

## 7. Sudah diputuskan (28 Des 2026)

- Produk yang sudah dihapus apakah perlu bisa dikembalikan? **Tidak.** Tidak ada Trash atau restore.
- Produk nonaktif yang sudah ada di keranjang orang: **ditandai dan tidak bisa lanjut checkout.**
- Apakah admin perlu melihat produk yang sudah dihapus? **Tidak.**
