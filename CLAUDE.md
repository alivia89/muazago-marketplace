# MuazaGo — konteks proyek untuk Claude Code

Simpan di root proyek dengan nama `CLAUDE.md`. Claude Code membacanya otomatis tiap sesi.
Terakhir diperbarui: 2 Januari 2027.

## Proyek
Marketplace fashion MuazaGo, CodeIgniter 4, PHP, MySQL. Proyek PKL D-III Manajemen Informatika.
Dev lokal: http://localhost:8080 (`php spark serve`). Repo: github.com/alivia89/muazago-marketplace (publik).
Komunikasi: bahasa Indonesia informal. Teks di antarmuka: bahasa Inggris. Komentar kode: Indonesia.

## Perintah
```bash
composer install
php spark serve                              # http://localhost:8080
php spark routes                             # semua route dan filternya
php spark filter:check POST seller/products  # filter yang benar-benar jalan untuk satu route
php spark migrate:status
php spark admin:password                     # ganti password admin, diketik di terminal
php vendor/bin/phpunit --no-coverage                                # semua test
php vendor/bin/phpunit --no-coverage tests/unit/HealthTest.php      # satu file
php vendor/bin/phpunit --no-coverage --filter testIsDefinedAppPath  # satu test
```
- PHP minimal 8.2. Tidak ada npm, bundler, atau linter: JS dan CSS di `public/assets` disajikan apa adanya.
- `tests/` masih contoh bawaan CI4, belum ada test untuk kode MuazaGo. Per 29 Des 2026 dua test di `ExampleDatabaseTest` error karena ekstensi `sqlite3` tidak aktif, bukan karena kode aplikasi.
- Pengujian fitur dilakukan lewat browser dan salinan database, hasilnya dicatat di file progress. `docs/MuazaGo_3B3E_test.js` ditempel di Console browser.
- **Database baru tidak bisa dibuat lewat `php spark migrate` saja**, karena migration pertama (`CreateEcommerceTables`) hilang. Impor `database/schema.sql` (struktur saja, tanpa data). Ekspor ulang setiap ada migration baru dengan `mysqldump --result-file`, jangan `>` di PowerShell karena hasilnya UTF-16 dan ditolak MySQL.
- Magic link di mode development tampil di halaman login dan dicatat di `writable/logs`, tidak dikirim lewat email.

## Arsitektur
Alurnya `app/Config/Routes.php` -> filter -> controller -> model, library, atau query builder langsung -> view PHP atau JSON. Auto-route mati, jadi setiap alamat harus didaftarkan di `Routes.php`.

### Hak akses
- Login memakai kode sendiri (`LoginController`, tabel `login_tokens`). Shield ada di `composer.json` tetapi tidak dipakai. Isi sesi: `user_id`, `username`, `email`, `full_name`, `role`.
- `auth` mengecek sesi dan membaca ulang status akun dari database. Akun yang tidak `active` atau sudah tidak ada langsung dikeluarkan. Yang belum login dialihkan ke login, atau dibalas JSON 401 berisi `loginUrl` kalau AJAX.
- `seller` dan `admin` membaca ulang role dan status akun dari database, dan membalas JSON. `seller` juga mensyaratkan toko Approved dan `stores.is_active = 1`. Route halaman seller memakai `seller:page`, supaya penolakan tampil sebagai halaman (`seller/denied`). Halaman admin memakai `admin:page` (`admin/denied`), endpoint datanya tetap `admin`.
- Grup `seller` dan `admin` bersarang di dalam grup `auth`. `csrf` dipasang per route, tidak global.
- ID pemilik selalu diambil dari sesi, bukan dari input. Data milik orang lain dibalas 404, kecuali hapus dan jadikan utama untuk kartu (`ProfileController`) dan alamat (`AddressController`): data orang lain tidak berubah, tetapi tetap redirect dengan pesan sukses. Toko seller diambil lewat `SellerProductModel::approvedStoreId()`.

### Belanja (pembeli)
- `Home` melayani beranda dan semua halaman katalog lewat `renderListing()`. Promotions, men's, women's, dan streetwear memang selalu kosong karena datanya belum ada di skema.
- `StorefrontModel` melayani halaman toko dan produk terkait. Kolom profil toko yang belum ada (logo, banner, lokasi) dilewati lewat `firstValue()`.
- `CartService` dipakai bersama oleh keranjang, Buy Now, checkout, dan header. Buy Now menyimpan `buy_now` di sesi, keranjang menyimpan `checkout_items`. Keduanya saling menghapus dan bertemu di `CheckoutController::loadItems()`.
- Satu pesanan berisi satu toko (`orders.store_id`). `cart/checkout` menolak item dari lebih dari satu toko.
- Perubahan status pesanan memakai `UPDATE ... WHERE status = <status lama>` lalu mengecek `affectedRows()`, supaya dua aksi bersamaan tidak saling menimpa. Ikuti pola ini.

### Produk (seller)
- `SellerProductInput` memvalidasi input (`parse()` untuk tambah, `parseUpdate()` untuk edit) dan melempar `InvalidArgumentException`, yang dibalas 422. Kolom yang tidak dikenal saat edit ditolak.
- Form tambah dan edit memakai satu view (`seller/listings/form.php`, `$product` null berarti tambah) dan satu skrip (`seller-listings.js`, mode edit dibaca dari `data-editing`). Perubahan di salah satunya harus diuji di kedua form.
- Di form edit, tambah dan hapus foto langsung tersimpan lewat `seller/products/{id}/images`, terpisah dari Save changes. Semua kiriman di `seller-listings.js` lewat `sellerPost()` dan dikunci `sending`, jadi bergiliran tanpa antrean. File ini juga menangani tombol Deactivate/Activate dan Delete di daftar Listings.
- Operasi tulis: transaksi, kunci produk dengan `SELECT ... FOR UPDATE` yang menyertakan `store_id`, lalu commit. File foto yang sudah tersimpan dihapus kalau transaksinya gagal.
- `is_vintage` diisi otomatis: preloved = 1. Label "Vintage" dan Vintage Archive membaca kolom ini.
- Pencarian dengan `like()`: CI4 tidak mengamankan `%`, `_`, dan `!` di kata pencarian. Contoh cara mengamankannya ada di `SellerProductModel::listForStore()`.
- Foto utama adalah baris `product_images` dengan ID terkecil. `image_url` bisa berupa path relatif ke `public/` atau URL penuh.

### View dan JavaScript
- Tidak ada layout induk. Tiap view adalah halaman HTML lengkap yang memanggil `components/header` dan komponen lain, serta memuat CSS dan JS-nya sendiri. Ikon memakai Ionicons dari CDN.
- `cart-actions.js` menangani tombol `data-cart-action` di semua kartu produk, `wishlist.js` menangani `data-wishlist-toggle`. Alamat server dibaca dari `window.MZ`, dicetak di `components/header.php`.
- Menu kategori di header, kartu kategori beranda, dan filter katalog dibaca dari tabel `categories` lewat `CategoryModel::menu()`. Alamat `?category=` selalu dibuat dengan `CategoryModel::slug()`.
- `old()` sudah mengamankan teks. Di dalam `esc()` pakai `old('nama', $awal, false)`, supaya tanda petik tidak berubah.
- Halaman keranjang dan wishlist punya skrip inline sendiri dan tidak memuat dua file itu.
- `public/src/` tidak dimuat view mana pun.
- Pendaftaran seller ada di `seller/apply` (`seller/apply.php`, `seller-apply.js`), memakai header marketplace. Isinya mengikuti status toko, toko Approved dialihkan ke Listings. Skripnya memakai `sellerPost()`, jadi `seller-listings.js` harus dimuat lebih dulu. Link-nya ada di menu akun, footer, dan halaman penolakan.
- Halaman seller punya tampilan sendiri, tanpa `components/header` dan `components/footer`: `components/seller-sidebar`, `components/seller-topbar`, dan `components/page-scripts`, gayanya di `seller.css`. Menu baru ditambahkan di sidebar hanya kalau halamannya sudah ada. Halaman ini tidak punya `window.MZ`.
- Halaman admin memakai kerangka dan `seller.css` yang sama, dengan `components/admin-sidebar` dan `components/seller-topbar`. Menunya juga hanya untuk halaman yang sudah ada. Contohnya `admin/dashboard.php` (alamat `admin`, angkanya dari `AdminStoreModel::totals()`). My Profile admin (`admin/profile`, `AdminProfileController`) mewarisi `ProfileController::update()`, jadi perubahan aturan nama dan username berlaku untuk admin dan pembeli.
- Seller Applications ada di `admin/applications` (`SellerApplicationsController`, hanya menampilkan). Seller Management ada di `admin/shops` (`SellerManagementController`, hanya toko Approved), tombolnya `POST admin/sellers/{id}/toggle-active` yang menerima `is_active` 0 atau 1. Data keduanya dari `AdminStoreModel`. Setujui, tolak, dan aktif/nonaktif dikirim `admin-decisions.js` lewat `sellerPost()`, jadi `seller-listings.js` harus dimuat lebih dulu.
- `components/account-menu` (menu akun) dan `components/page-scripts` (dropdown dan kunci form POST) dipakai bersama oleh header marketplace dan halaman seller. `header.php` sudah memanggil keduanya, jadi jangan dipanggil dua kali. Link toko dan Admin Panel di menu akun (Sell now, My application, Shop Manager, Admin Panel) membaca role dan status toko dari database, bukan sesi.
- Nama view di `view()` harus sama persis dengan nama folder dan filenya, termasuk huruf besar (`Auth/login`). Windows tidak membedakannya, server Linux membedakan.
- Harga di view katalog sudah berupa teks `$1,234.00`. Data dari pengguna ditampilkan dengan `esc()`, di JavaScript dengan `textContent`.

### Token CSRF
Token disimpan di sesi dan **berganti setiap POST yang lolos filter `csrf`** (`$regenerate = true`). Aturan untuk JavaScript yang mengirim POST:
1. Kirim bergiliran lewat antrean. `wishlist.js` dan `cart-actions.js` berbagi `wishlistQueue`, `cart/index.php` dan `wishlist/index.php` masing-masing memakai `inTurn`.
2. Simpan `csrfHash` dari respons **sebelum** mengecek berhasil atau tidak.
3. Status 403 menampilkan "This page is out of date. Please reload it and try again."

Keempat file itu sudah mengikuti aturan ini dan lulus uji di Edge (4.0b bagian 1, 29 Des 2026). Filter `csrf` sudah terpasang di semua route POST pembeli sejak 30 Des 2026 (kecuali `login` dan `logout`; `admin/login` sudah memakainya). Route POST baru wajib memakainya. Form POST biasa dikunci setelah kiriman pertama oleh skrip di `components/page-scripts.php`, berlaku untuk seluruh halaman. Alias `csrf` memakai `App\Filters\CsrfFilter`: form biasa dengan token lama dikembalikan ke halaman asalnya (Referer) dengan flash `error`, sedangkan AJAX dan fetch tetap 403. Halaman yang punya form POST harus menampilkan `session('error')`. Tahap 4.0b selesai 30 Des 2026.

Endpoint JSON pembeli harus selalu mengirim `csrfHash`, termasuk saat menolak. `SellerProductController::reply()` juga mengirimnya sejak 4.3, dan `SellerApprovalController` untuk setujui dan tolak sejak 6.2. Halaman seller membaca token dari `<meta name="csrf-token">`, contohnya `seller-listings.js`.

## Dokumen proyek dan urutan prioritasnya
Kalau ada yang bertentangan, yang di atas menang:

1. **File ini** — keputusan terbaru, paling ringkas
2. **`docs/MuazaGo_Tahap4-9_Rencana.md`** (rencana dan daftar masalah M1-M23) dan **`docs/MuazaGo_Tahap4-9_Progress.md`** (posisi terakhir dan keputusan K1-K15). **Baca file progress dulu sebelum melanjutkan pekerjaan.**
3. **`docs/Rencana_Pengembangan_MuazaGo_v2.md`** — dokumen induk: ruang lingkup, rancangan menu, struktur data aktual, rencana pengujian, struktur laporan
4. **`docs/MuazaGo_Alur_Pengembangan.md`** dan file progress tahap 3B — riwayat dan hasil pengujian
5. **`docs/MuazaGo_Koreksi_Rencana_Final.md`** — jejak koreksi terhadap rencana versi 1
6. **`docs/Rencana_Final_Pengembangan_MuazaGo_Update.md`** — **rencana versi 1, sebagian sudah TIDAK BERLAKU.** Simpan hanya untuk referensi visual dan rancangan awal. Yang sudah kedaluwarsa: komisi 5% (sekarang 10%), tabel `seller_applications` (tidak ada, menyatu di `stores`), varian warna (dibatalkan), alur status pesanan, dan fitur Draft (digantikan `is_active`)

Catatan: `docs/MuazaGo_Alur_Pengembangan.md` belum sempat diperbarui setelah 3B.3D lulus. Isinya sudah tercakup di dokumen induk v2. Dokumen Alur masih menulis foto terakhir boleh dihapus, dan itu tidak berlaku lagi sejak K10 (29 Des 2026).

## Cara kerja yang diinginkan
- Kerjakan satu tahap kecil, uji sampai lulus, baru lanjut tahap berikutnya.
- Tiap tahap: kode, daftar langkah uji, dan target hasil tiap uji.
- Setelah uji, buat tabel hasil (target vs hasil asli vs lulus atau tidak), lalu langkah berikutnya.
- Uji negatif dulu (harus ditolak), baru uji positif (yang mengubah data).
- Jangan klaim sesuatu sudah teruji kalau baru dicek sintaksnya. Sebut jelas apa yang sudah dan belum diverifikasi.
- Backup kode dan database sebelum tahap yang mengubah data atau skema.
- Sebutkan kalau ada yang tidak yakin, jangan menebak lalu menyajikannya sebagai fakta.

## Status tahap
| Tahap | Isi | Status |
|---|---|---|
| 3B.2 | Penataan stok dan varian | Lulus |
| 3B.3A | Daftar dan detail produk seller | Lulus |
| 3B.3B | Tambah produk dan foto | Lulus |
| 3B.3C | Edit produk | Lulus 27 Des 2026 |
| 3B.3D | Kelola foto produk | Lulus 28 Des 2026 |
| 3B.3E | Nonaktifkan dan hapus produk (soft delete) | Lulus 29 Des 2026 (catatan soal `cartdeleted` ada di file progress) |
| 3B.4 | Cegah hapus kategori merusak riwayat pesanan | Lulus 29 Des 2026 |
| 4.0 | Perbaikan kecil (token CSRF, route, schema) | Lulus 30 Des 2026, rinciannya di file progress tahap 4-9 |
| 4 | Halaman dan form Listings seller | Lulus 2 Jan 2027, rinciannya di file progress tahap 4-9 |
| 5 | Pendaftaran seller | Lulus 2 Jan 2027, rinciannya di file progress tahap 4-9 |
| 6 | Menu admin | Lulus 2 Jan 2027, rinciannya di file progress tahap 4-9. Berikutnya 7A |
| 7 sampai 9 | Pesanan, pembayaran, komisi | Belum |

File inti: `app/Controllers/Seller/SellerProductController.php`, `app/Libraries/SellerProductInput.php`, `app/Models/SellerProductModel.php`.
Semua endpoint `seller/products` dilindungi filter `auth` dan `seller`, yang POST juga `csrf`. `POST seller/application` dilindungi `auth` dan `csrf`, balasannya selalu membawa `csrfHash`.

## Aturan produk

### Kondisi dan tipe
| Kondisi | Tipe | Sumber stok |
|---|---|---|
| preloved | single | `products.stock`, boleh lebih dari satu |
| ready_stock | single | `products.stock` |
| ready_stock | variant | jumlah `product_variants.quantity`, `products.stock` NULL |

Preloved dengan varian ditolak. Stok negatif ditolak. **Tidak ada varian warna**, hanya ukuran.

Produk tanpa pilihan ukuran:
- Biasanya disimpan sebagai `single`. Stoknya di `products.stock`, tanpa baris di `product_variants`, dan kiriman `variants` ditolak.
- "One Size" hanya untuk produk ready stock bertipe `variant` yang ukurannya memang cuma satu. Ukuran ini harus dikirim seller, tidak dibuat otomatis, dan tersimpan sebagai `ONE SIZE` karena `SellerProductInput` mengubah nama ukuran jadi huruf besar.

### Edit produk (3B.3C)
Boleh diubah: nama, deskripsi, kategori, harga, stok, jumlah per ukuran, tambah ukuran baru.
Tidak boleh: kondisi (dipastikan tetap dikunci, 1 Jan 2027), tipe, toko, nama ukuran lama, foto, hapus ukuran. Ukuran habis diisi 0 supaya ID varian tetap, karena dipakai riwayat pesanan.

### Foto
Maksimal 5 per produk, JPEG atau PNG, maks 2 MiB dan 3000 x 3000 piksel.
Minimal 1 foto per produk (K10, 29 Des 2026). Sejak 4.5 `deleteImage()` menolak hapus foto terakhir dengan 422.

## Bahaya di skema database

### 1. Hapus kategori menghancurkan riwayat pesanan (SUDAH DITANGANI, 3B.4)
Dulu semua relasi memakai ON DELETE CASCADE, jadi hapus kategori ikut menghapus produk dan `order_items`.
**Keputusan 29 Des 2026:** migration `ProtectOrderHistoryForeignKeys` mengubah 7 relasi menjadi ON DELETE RESTRICT: `products.category_id`, `products.store_id`, `order_items.product_id`, `order_items.variant_id`, `orders.store_id`, `orders.buyer_id`, `stores.user_id`.

Aturan untuk kode baru:
- Menghapus kategori, produk, ukuran, toko, atau user yang masih dipakai ditolak MySQL (error 1451). Menu admin harus mengecek dulu dan menampilkan pesan yang jelas.
- Kategori yang isinya hanya produk soft delete tetap tidak bisa dihapus. Hitung produknya **tanpa** filter `deleted_at`.
- **Masih CASCADE:** `order_items` dan `payments` ke `orders`, `payments` ke `payment_methods` dan `currencies`. Jangan hapus baris induknya. Tinjau di tahap pembayaran.
- `approval_logs.acted_by` ke `users` juga RESTRICT sejak 6.8 (`ProtectApprovalLogs`). Admin yang pernah memutuskan pengajuan tidak bisa dihapus, cukup ubah `account_status`.
- Urutan argumen `addForeignKey()` di CI4: `onUpdate` dulu, baru `onDelete`.
- Rollback migration ini mengembalikan CASCADE.

Hasil uji ada di `docs/MuazaGo_3B4_Progress.md`.

### 2. Hapus produk memakai soft delete
Saat keputusan ini dibuat, `order_items.product_id` dan `variant_id` masih ON DELETE CASCADE (sejak 3B.4 sudah RESTRICT), dan `order_items` tidak menyimpan nama produk.
**Keputusan 28 Des 2026: pakai soft delete.** Produk tidak pernah benar-benar dihapus dari database. Dua kolom baru di `products`: `is_active` (tombol aktif/nonaktif, sekaligus menggantikan Draft) dan `deleted_at` (hapus).
Keputusan turunan: produk terhapus **tidak bisa dikembalikan** (tidak ada Trash atau restore); produk nonaktif atau terhapus yang sudah ada di keranjang **ditandai dan tidak bisa lanjut checkout**; admin **tidak perlu** melihat produk terhapus.
Rinciannya di `docs/MuazaGo_3B3E_Rencana.md`, hasil uji dan sisa pekerjaannya di `docs/MuazaGo_3B3E_Progress.md`.

Aturan yang wajib diikuti kode baru:
- Query produk untuk **pembeli**: `is_active = 1 AND deleted_at IS NULL`, dan tokonya `approval_status = 'Approved' AND is_active = 1` (6.5). Untuk mengecek satu produk pakai `ProductModel::isAvailable()`. `StorefrontModel::findStoreById()` dan `findStoreByIdentifier()` hanya mengembalikan toko yang buka. Untuk **seller**: `deleted_at IS NULL`. Ditulis manual, `$useSoftDeletes` tidak dipakai.
- **`OrderController` jangan difilter**, supaya riwayat pesanan tetap menampilkan produk terhapus.
- `CartService::items()` dan `productItem()` sengaja tidak difilter. Pakai tanda `available` di tiap item.
- `CheckoutController::place()` mengecek ulang produk dan tokonya dengan `FOR UPDATE` di dalam transaksi. Jangan dihapus.
- Wishlist menyembunyikan produk nonaktif, barisnya tetap ada, jadi muncul lagi saat diaktifkan.
- `toggle-active` menerima `is_active` 0 atau 1, bukan membalik status.
- Rollback migration `AddProductActiveAndSoftDelete` membuat produk terhapus muncul lagi.

### 3. `cart_items` dan `wishlists` aman
Keduanya CASCADE ke produk, dan itu memang benar. Tidak perlu diubah. Tapi dengan soft delete, CASCADE tidak jalan, jadi barisnya akan nyangkut. Sudah ditangani di 3B.3E: ditandai di keranjang dan ditolak di checkout.

## Skema database
Struktur lengkap 21 tabel ada di `database/schema.sql`. Di bawah ini hanya tabel inti dan hal yang gampang terlewat.

`stores`: `id`, `user_id` (UNIQUE), `store_name`, `store_username` (UNIQUE), `created_at`, `updated_at`, `approval_status` (default Pending), `is_active` (default 1), `show_sold_items`, `approved_by`, `approved_at`, `rejection_reason`.
- Tidak ada tabel `seller_applications`. Data pengajuan menyatu di `stores`.
- Karena `user_id` UNIQUE, satu akun hanya bisa punya satu toko, dan aturan satu pengajuan Pending otomatis terjaga.
- `country` (varchar 80, nama negara) dan `description` (text), keduanya boleh NULL, ditambahkan migration `AddStoreProfileFields` (5.1). Sudah dijalankan di `ecommerce_db` dan masuk `database/schema.sql` sejak 2 Jan 2027.
- `is_active` ditambahkan migration `AddStoreActiveFlag` (6.4), sudah dijalankan di `ecommerce_db` dan masuk `schema.sql`. Namanya sama dengan `products.is_active`, jadi query yang menggabungkan keduanya wajib memakai alias tabel.
- Alamat dan nomor telepon toko tidak dibuat (K2).
- Koneksi aplikasi tidak strict, jadi teks yang kepanjangan dipotong MySQL tanpa error. Panjang isian harus divalidasi di PHP.

`products`: `id`, `store_id`, `category_id`, `name`, `description`, `price`, `product_type`, `product_condition`, `stock`, `is_active`, `is_vintage`, `is_featured`, timestamps, `deleted_at`.
- `is_active` dan `deleted_at` ditambahkan di 3B.3E. `is_active` menggantikan Draft.

`order_items`: `id`, `order_id`, `product_id`, `variant_id`, `quantity`, `price`, `created_at`.
- Tidak ada kolom komisi. `commission_rate` dibuat di tahap 8, `commission_amount` dan `seller_earnings` di tahap 7C.
- Tidak ada kolom seller. Pakai `orders.store_id`, karena satu pesanan selalu berisi satu toko.
- Tidak ada snapshot nama produk.

`categories`: `id`, `name` (tidak UNIQUE), `created_at`, `updated_at`. Tidak ada kolom status aktif.

`orders`: `id`, `buyer_id`, `store_id`, `shipping_address` (teks salinan alamat), `total_amount` (harga item saja), `shipping_cost` (NULL sampai diisi seller), `status` (varchar, default Pending Approval), timestamps.
- Belum ada kolom nomor resi dan alasan penolakan.

`product_variants`: `id`, `product_id`, `size`, `quantity`, timestamps. Ukuran tidak UNIQUE di database, duplikat hanya dicegah `SellerProductInput`.

`product_images`: `id`, `product_id`, `image_url`, `created_at`. Tidak ada kolom urutan atau foto utama.

`carts`: `id`, `buyer_id`, timestamps. `buyer_id` tidak UNIQUE, `CartService` memakai baris dengan ID terkecil.

`users`: `id`, `username` (UNIQUE), `email` (UNIQUE), `password`, `role` (enum admin, seller, buyer), `account_status` (default active), timestamps, `full_name`.
- `password` wajib diisi. Akun dari magic link diisi hash acak yang tidak dipakai login.

## Keputusan desain

- Login pembeli: magic link tanpa password. Admin: email dan password, magic link ditolak untuk admin (K4). Admin masuk lewat `admin/login` (`AdminLoginController`), percobaannya dibatasi 5 per akun dan 20 per IP dalam 10 menit. Permintaan magic link untuk email admin dibalas sama seperti email lain, jangan dibedakan.
- Password admin diisi lewat `php spark admin:password`, tidak pernah ditulis di kode, dokumen, atau chat.
- **Menonaktifkan seller (K5, 2 Jan 2027):** lewat kolom aktif di `stores`, bukan `users.account_status`, supaya orangnya tetap bisa belanja. Dibuat di 6.4: `stores.is_active`, perubahannya tercatat di `approval_logs`. Toko nonaktif tidak bisa membuka Shop Manager, `approval_status` tetap Approved.
- **Kategori (K6, 2 Jan 2027):** tidak ada fitur nonaktif, cukup bisa dihapus kalau kosong. Halamannya `admin/categories` (`CategoryController`, `admin-categories.js`). Nama maksimal 50 huruf, dan ditolak kalau slug-nya sama dengan kategori lain, karena filter katalog memakai slug dari nama.
- Produk terbit langsung tanpa persetujuan admin per produk. Yang dicek status tokonya (K12).
- **Komisi 10%** per item, bisa diubah admin, snapshot per order item, hanya pesanan Completed, dasar harga item saja tanpa ongkir. Tarif disimpan ke item saat Paid (tahap 8), komisi dihitung final saat Completed (7C) (K8).
- **Aliran uang (K13):** konsepnya uang lewat MuazaGo dulu, diteruskan ke seller setelah Completed dipotong komisi, ongkir utuh untuk seller. Bukan split payment. Di sistem hanya simulasi: dihitung dan dicatat, tanpa saldo, transfer, atau data rekening seller.
- **Mata uang (K14):** USD saja, tanpa konversi. Metode QRIS dibiarkan dulu, ditinjau lagi di tahap 8.
- Alur pesanan: Pending Approval -> (seller setujui + isi ongkir) -> Awaiting Payment -> Paid -> Shipped (seller isi nomor resi) -> Completed (buyer konfirmasi).
- Pengiriman ditangani ekspedisi luar (JNE dan sejenisnya). Sistem **tidak** terhubung API ekspedisi, hanya menyimpan nomor resi sebagai teks. Status Delivered sebaiknya dihilangkan karena tidak bisa diisi otomatis.
- **Tidak ada fitur chat** (2 Jan 2027): jangan tambahkan ikon, tombol, atau link Messages dan Chat Seller.
- **Penolakan dan pembatalan pesanan (K7, K11, K15, 2 Jan 2027):** seller menolak dengan status `Rejected` dan alasan. Pembeli boleh batal saat Awaiting Payment. Pesanan di toko nonaktif tidak bisa diproses seller, tetapi boleh dibatalkan pembeli.
- Ongkir diisi manual seller per pesanan. Tabel tarif per wilayah tidak dibuat.
- Stok berkurang sekali saat status Paid, dalam satu transaksi bersama perubahan status.
- **Form pendaftaran seller (K2, 2 Jan 2027):** nama toko, URL toko, negara, dan deskripsi. Alamat dan telepon tidak dibuat. Negara wajib, dikirim sebagai kode dari `AddressModel::COUNTRIES` dan disimpan sebagai nama. Deskripsi opsional, maksimal 500 huruf.
- **Role saat mendaftar (2 Jan 2027):** role baru jadi seller setelah disetujui admin. Akun yang ditolak dikembalikan ke buyer. Keduanya diatur di `SellerApprovalController::decide()`, `apply()` tidak mengubah role.
- Pelamar ditolak boleh mendaftar ulang, satu Pending dalam satu waktu. Catatan: mendaftar ulang menimpa baris `stores` yang sama, tetapi alasan penolakan lama tetap tercatat di `approval_logs`.
- Seller lama Autentic Fashion dihitung Approved.
- Kolom nomor resi di pesanan sifatnya opsional.
- Menu admin 6 item, menu seller 4 item.

## Data uji lokal (toko 2, user 5)
| Produk | Tipe | Stok | Foto |
|---|---|---|---|
| 6 | single | 2 | 2, **terhapus (soft delete) 29 Des 2026** |
| 7 | variant | S4 M1 L2 XL1 = 8 (ID varian 22-25) | 2 |
| 8 | single | 3 | 2 |
| 9 | single (preloved) | 1 | 3 |

Total toko 2 yang masih tampil: 12 unit, 7 foto (produk 7, 8, dan 9). Pesanan nomor 4 milik user 5 memuat produk 6, jangan dihapus. Folder `public/uploads/products` berisi tepat 9 file (termasuk 2 foto produk 6).
Produk 1 milik toko lain, dipakai menguji akses yang harus ditolak.

Login uji harus lewat `localhost:8080`, **bukan** `127.0.0.1:8080`, karena cookie sesinya berbeda.

## Belum dikerjakan
Daftar lengkap dan tahap perbaikannya ada di bagian 2 `docs/MuazaGo_Tahap4-9_Rencana.md`. Yang paling sering berpengaruh:
- Stok produk `single` belum dibaca di sisi pembeli: `CartService` memakai batas 99, dan `total_stock` di `ProductModel` serta `StorefrontModel` hanya menjumlah varian. `pay()` belum mengurangi stok.
- Form edit seller menyimpan stok sebagai angka jadi. Setelah `pay()` mengurangi stok (tahap 8), form yang sudah lama terbuka bisa mengembalikan stok yang baru terjual. Cara mencegahnya diputuskan di tahap 8, sebelum route `pay` dipasang.
- Hak seller sebagai pembeli belum diputuskan. Saat ini seller bisa membeli produknya sendiri.
- Route `orders/(:num)/pay` belum ada padahal form-nya ada, jadi pembayaran belum bisa jalan. Route `pay` **sengaja ditunda** sampai pengurangan stok dan penyimpanan tarif komisi selesai di tahap 8 (langkah 8.7).
- `store/show.php` memuat `assets/js/storefront.js`, tetapi filenya tidak ada. Tercatat sebagai M22.
- Halaman seller baru Listings (daftar, tambah, edit, foto, aktif/nonaktif, hapus). Dashboard, Orders & Delivery, dan Shop Profile belum ada. Halaman admin baru Dashboard, Seller Applications, Seller Management, Categories, dan My Profile.
