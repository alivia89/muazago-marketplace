# Rencana Pengembangan MuazaGo — Versi 2

## Modul Manajemen Penjual dan Katalog Produk pada Marketplace Fashion

**Jenis kegiatan:** Praktik Kerja Lapangan (PKL)
**Jenjang:** Diploma 3 (D3)
**Framework:** CodeIgniter 4
**Versi dokumen:** 2, disusun 28 Desember 2026, diperbarui 2 Januari 2027 (hasil tahap 3B.3E dan 3B.4, serta keputusan aliran uang dan mata uang)

---

## Tentang versi ini

Dokumen ini menggantikan `Rencana_Final_Pengembangan_MuazaGo_Update.md` sebagai acuan teknis. Strukturnya sengaja dibuat sama supaya mudah dibandingkan.

Versi lama tetap disimpan karena memuat referensi visual dan rancangan awal, tapi **jangan dipakai sebagai acuan teknis** karena beberapa bagiannya sudah tidak berlaku.

Yang berubah dari versi 1:

| Bagian | Versi 1 | Versi 2 |
|---|---|---|
| Tarif komisi | 5% | **10%** |
| Varian produk | Ukuran atau warna | **Hanya ukuran**, warna dibatalkan |
| Tabel pengajuan | `seller_applications` | **Tidak ada**, menyatu di `stores` |
| Alur pesanan | New → Shipped → Delivered → Completed | **Ditambah Pending Approval dan Awaiting Payment** |
| Ongkos kirim | Di luar ruang lingkup | **Diisi manual seller per pesanan** |
| Fitur Draft | Ada | **Dihapus**, digantikan tombol aktif/nonaktif (`is_active`) |
| Hapus produk | Hapus permanen | **Soft delete** |
| Rencana pengujian | Hanya uji tampilan | **Dua lapis**, backend dan tampilan |

Urutan prioritas kalau ada dokumen yang bertentangan:

1. `CLAUDE.md`
2. Dokumen ini
3. `MuazaGo_Koreksi_Rencana_Final.md` dan file progress tiap tahap
4. `Rencana_Final_Pengembangan_MuazaGo_Update.md`

---

## 1. Ringkasan Proyek

MuazaGo adalah marketplace fashion yang menampilkan produk dari berbagai penjual. Proyek PKL ini berfokus pada alur pendaftaran penjual secara mandiri, pemeriksaan pengajuan oleh administrator, serta pengelolaan toko, produk, dan pesanan oleh penjual yang telah disetujui.

Pembeli memulai proses menjadi penjual melalui tombol **Sell Now**. Administrator memeriksa pengajuan dan menentukan statusnya. Setelah disetujui, sistem memberikan akses penjual kepada akun pemohon.

Fitur buyer seperti katalog, detail produk, keranjang, dan checkout **sudah ada sebelum proyek ini dimulai** dan tidak dibangun ulang. Pengembangan ini menambahkan modul di atas sistem yang sudah berjalan.

Tidak termasuk ruang lingkup: KYC, verifikasi bank, PayPal, penarikan dana, chat, product offers, returns, laporan keuangan, dan integrasi payment gateway maupun ekspedisi sungguhan.

## 2. Tujuan Pengembangan

1. Menyediakan proses pengajuan penjual melalui tombol Sell Now.
2. Menyediakan fasilitas bagi administrator untuk memeriksa dan menyetujui pengajuan.
3. Menyediakan dashboard bagi penjual yang telah disetujui.
4. Memungkinkan penjual mengelola informasi toko.
5. Memungkinkan penjual mengelola katalog produk, termasuk dua skema stok yang berbeda.
6. Memastikan setiap penjual hanya dapat mengakses data tokonya sendiri.
7. Menjaga integritas riwayat pesanan ketika data produk berubah atau dihapus.
8. Memungkinkan penjual melihat pesanan dan memperbarui informasi pengiriman dasar.
9. Menghitung dan menampilkan komisi marketplace.

Tujuan nomor 6 dan 7 adalah tambahan dari versi 1, dan keduanya lahir dari temuan nyata selama pengerjaan.

## 3. Aktor dan Hak Akses

### 3.1 Pembeli atau Pemohon Penjual
Masuk lewat **magic link** (email saja, tanpa password). Dapat membuka halaman marketplace, memilih Sell Now, mengisi formulir pendaftaran, mengirim pengajuan, melihat statusnya, dan mengakses dashboard penjual setelah disetujui.

Karena kolom `user_id` di tabel `stores` bersifat UNIQUE, **satu akun hanya bisa memiliki satu toko**. Aturan satu pengajuan Pending dalam satu waktu otomatis terjaga oleh struktur database.

Pemohon yang ditolak boleh mendaftar ulang. Perlu diketahui: mendaftar ulang menimpa baris yang sama, sehingga alasan penolakan sebelumnya hilang.

### 3.2 Administrator
Masuk dengan **email dan password**, bukan magic link. Dapat melihat ringkasan dashboard, daftar dan detail pengajuan, menyetujui atau menolak, mengelola penjual yang sudah disetujui, mengelola kategori, dan mengatur komisi.

Administrator tidak mengelola produk penjual satu per satu.

### 3.3 Penjual
Pengguna yang pengajuannya disetujui. Dapat melihat dashboard toko, mengelola katalog produk, melihat pesanan yang memuat produknya, memperbarui status pesanan dan nomor resi, serta mengubah profil toko.

Penjual hanya dapat mengakses data toko, produk, dan pesanan miliknya. **Pembatasan ini ditegakkan di server dan sudah dibuktikan lewat pengujian**, bukan sekadar disembunyikan di tampilan.

## 4. Rancangan Menu Administrator

Enam menu: Dashboard, Seller Applications, Seller Management, Categories, Commission Management, dan My Profile.

### 4.1 Dashboard
Menampilkan total pengajuan, pengajuan menunggu pemeriksaan, penjual disetujui, penjual aktif, dan total produk terdaftar. Angka berasal dari database.

### 4.2 Seller Applications
Menampilkan daftar dan detail pengajuan, pencarian, serta tombol setujui dan tolak dengan alasan singkat.

Status: **Pending**, **Approved**, **Rejected**. Disimpan di kolom `approval_status` tabel `stores`, bukan di tabel terpisah.

Penjual lama Autentic Fashion dihitung sebagai Approved.

### 4.3 Seller Management
Menampilkan penjual yang sudah disetujui, pencarian, detail akun dan toko, serta tombol aktifkan dan nonaktifkan.

### 4.4 Categories
Melihat, menambah, dan mengubah kategori.

**Sudah ditangani di tahap 3B.4 (29 Desember 2026).** Sebelumnya `products.category_id` berelasi ke `categories` dengan ON DELETE CASCADE, sehingga:

```
hapus kategori -> hapus semua produk kategori itu -> hapus order_items -> riwayat pesanan hilang
```

Relasinya sekarang ON DELETE RESTRICT. Database menolak penghapusan kategori yang masih dipakai, termasuk kategori yang isinya hanya produk soft delete. Kategori kosong bisa dihapus.

Kalau menu ini nanti menyediakan tombol hapus, server harus menghitung produknya lebih dulu, **termasuk yang soft delete**, lalu menampilkan pesan yang jelas. Pilihan menonaktifkan kategori belum bisa dibuat karena `categories` tidak punya kolom status, lihat bagian 16.

### 4.5 Commission Management
**A. Commission Settings** — menampilkan dan mengubah tarif komisi, serta tanggal mulai berlaku.
**B. Commission Transactions** — rincian penjualan per produk dan penjual, beserta total.

Kedua bagian ini membutuhkan kolom dan tabel yang **belum ada**. Lihat bagian 11.

### 4.6 My Profile dan Logout
Fungsi pendukung.

### 4.7 Menu yang Tidak Dikembangkan
Transactions, Returns, Refunds, Disputes, Withdrawals, KYC, Bank Verification, Shipping Rates, Fee Settings, Exchange Rates, Couriers, Conversations, Help Tickets, Reviews, Promotions, Hero Banners, Blog, Monitoring, Activity Logs, dan Trash.

## 5. Alur Pendaftaran Penjual

### 5.1 Alur Utama
1. Pembeli membuka marketplace.
2. Memilih tombol Sell Now.
3. Sistem membuka halaman Seller Registration.
4. Pembeli mengisi informasi toko.
5. Memeriksa kembali data.
6. Mengirim pengajuan.
7. Sistem menyimpan dengan status Pending.
8. Admin membuka Seller Applications.
9. Admin memeriksa pengajuan.
10. Admin memilih Approve atau Reject.
11. Jika disetujui, hak akses penjual diaktifkan.
12. Penjual masuk ke dashboard.

### 5.2 Formulir Pendaftaran

**Data yang sudah didukung database:**
- Shop Display Name (`store_name`)
- Shop URL Handle (`store_username`, UNIQUE)

**Data yang diminta rancangan tapi kolomnya belum ada:**
- Shop Country
- Street Address, City, State, Postal Code
- Shop Description
- Contact Phone Number

Tahap ini **membutuhkan migration**. Kalau waktu PKL terbatas, formulir dipangkas menjadi Shop Name, URL Handle, Country, dan Description saja. Shop Country sebaiknya tetap ada karena menjadi salah satu penanda karakter internasional.

### 5.3 Yang Tidak Dikembangkan
Bank account, bank verification, PayPal payout, KYC, Seller Security PIN, dan payout management.

## 6. Rancangan Menu Penjual

Empat menu: Dashboard, Listings, Orders & Delivery, dan Shop Profile.

### 6.1 Dashboard
Menampilkan nama toko, tautan publik, jumlah produk, jumlah pesanan baru dan selesai, Total Sales, Platform Fee, dan Seller Earnings.

Tidak menampilkan saldo yang dapat ditarik, analitik penjualan, maupun informasi penarikan dana.

### 6.2 Listings

Modul utama, dan bagian yang paling banyak dikerjakan sejauh ini.

**Data produk:**
- Foto produk, **maksimal 5**, JPEG atau PNG, maksimal 2 MiB dan 3000 x 3000 piksel
- Kategori
- Judul dan deskripsi
- Harga dalam USD
- Kondisi produk: `preloved` atau `ready_stock`, **wajib diisi**
- Tipe produk: `single` atau `variant`
- Stok, sumbernya tergantung tipe
- Ukuran sebagai varian. **Tidak ada varian warna**

**Aturan stok:**

| Kondisi | Tipe | Sumber stok |
|---|---|---|
| preloved | single | `products.stock`, boleh lebih dari satu |
| ready_stock | single | `products.stock` |
| ready_stock | variant | jumlah `product_variants.quantity`, `products.stock` NULL |

Kombinasi preloved dengan varian ditolak. Stok negatif ditolak. Produk tanpa ukuran memakai varian **"One Size"**. Total stok nol berarti Sold Out.

**Aturan mengubah produk:**
Boleh diubah: nama, deskripsi, kategori, harga, stok, jumlah per ukuran, dan menambah ukuran baru.
Tidak boleh diubah: kondisi, tipe produk, toko, dan nama ukuran lama.
Ukuran tidak bisa dihapus. Ukuran yang habis diisi 0, supaya ID varian tetap, karena ID itu dipakai di riwayat pesanan.

**Menonaktifkan dan menghapus produk:**
Memakai soft delete, selesai di tahap 3B.3E. Dua kolom di `products`:
- `is_active` — 1 aktif, 0 nonaktif. Sekaligus menggantikan fitur Draft
- `deleted_at` — terisi berarti sudah dihapus penjual

| `deleted_at` | `is_active` | Katalog publik | Daftar Listings penjual |
|---|---|---|---|
| NULL | 1 | Tampil | Tampil, label Active |
| NULL | 0 | Tidak tampil | Tampil, label Inactive |
| terisi | apa pun | Tidak tampil | Tidak tampil |

Produk yang dihapus **tidak bisa dikembalikan** lewat aplikasi. Tidak ada halaman Trash. Barisnya tetap di database murni demi menjaga riwayat pesanan.

Produk nonaktif atau terhapus yang sudah berada di keranjang pembeli **ditandai** dengan label "No longer available" dan **tidak bisa dilanjutkan ke checkout**. Item itu tidak bisa dipilih dan tidak masuk subtotal, sedangkan item lain tetap bisa dibeli. Kalau produknya berubah saat pembeli sudah di halaman checkout, server menolak seluruh checkout itu dan mengembalikan pembeli ke keranjang.

Foto produk tidak ikut dihapus dari folder.

**Fitur yang tidak dipakai:** video produk, custom buyer options, size chart, accept offers, discount campaign, return policy per produk, dan ongkos kirim internasional per wilayah.

### 6.3 Orders & Delivery

**Alur status pesanan:**

| Status | Dipicu oleh | Keterangan |
|---|---|---|
| Pending Approval | Pembeli checkout | Menunggu penjual |
| Awaiting Payment | Penjual setujui dan isi ongkir | Ongkir ditentukan di sini |
| Paid | Pembeli bayar | **Stok berkurang sekali di titik ini**, dalam satu transaksi bersama perubahan status |
| Shipped | Penjual kirim dan isi nomor resi | |
| Completed | Pembeli konfirmasi terima | |
| Cancelled | Sesuai aturan pembatalan | Belum dirinci |

**Ongkos kirim diisi manual oleh penjual** saat menyetujui pesanan. Yang tidak dibuat adalah tabel tarif per wilayah, bukan ongkirnya.

**Pengiriman ditangani ekspedisi pihak ketiga** seperti JNE. Sistem tidak terhubung ke API ekspedisi, hanya menyimpan nomor resi sebagai teks, dan pelacakan dilakukan pembeli di situs ekspedisi.

Karena itu status **Delivered dihilangkan**, sebab sistem tidak punya cara mengetahui kapan paket sampai. Dari Shipped langsung ke Completed oleh pembeli. *Catatan: ini usulan, masih menunggu persetujuan.*

Penjual hanya boleh melihat pesanan tokonya sendiri. Satu pesanan selalu berisi produk dari satu toko, jadi pembatasan cukup dicek dari `orders.store_id`.

Kolom nomor resi sifatnya opsional.

### 6.4 Shop Profile
Mengelola Name, Username, Email, Shop Name, URL Handle, Shop Country, dan Shop Description. Sebagian kolomnya belum ada, lihat bagian 5.2.

Tidak dikembangkan: Shipping Rates, Security dan 2FA, PayPal, Security PIN, dan Sales Channels.

## 7. Ringkasan Menu Final

### 7.1 Admin
| Menu | Fungsi |
|---|---|
| Dashboard | Ringkasan penjual, pengajuan, dan produk |
| Seller Applications | Memeriksa, menyetujui, atau menolak pengajuan |
| Seller Management | Mengelola penjual yang disetujui |
| Categories | Mengelola kategori, tanpa hapus permanen |
| Commission Management | Settings dan Transactions |
| My Profile | Informasi akun |

### 7.2 Penjual
| Menu | Fungsi |
|---|---|
| Dashboard | Ringkasan produk, pesanan, dan pendapatan |
| Listings | Mengelola katalog produk |
| Orders & Delivery | Memproses pesanan dan melihat komisi |
| Shop Profile | Mengelola akun dan toko |

## 8. Mekanisme Komisi Marketplace

### 8.1 Tarif
- Tarif default: **10%**
- Dapat diubah admin lewat Commission Settings
- Tarif disimpan bersama tanggal mulai berlaku
- Setiap item transaksi menyimpan **snapshot** tarif yang dipakai, sehingga perubahan tarif tidak mengubah transaksi lama

### 8.2 Dasar Perhitungan
Dihitung per item produk, berdasarkan harga produk saja, **tanpa ongkos kirim**.

```
Platform Fee   = Nilai Penjualan x Tarif Komisi
Seller Earnings = Nilai Penjualan - Platform Fee
```

Contoh: nilai produk USD 100, tarif 10%, maka komisi MuazaGo USD 10 dan Seller Earnings USD 90.

Komisi marketplace bukan laba bersih perusahaan, dan Seller Earnings bukan laba bersih penjual.

### 8.3 Kriteria Transaksi
Hanya pesanan berstatus **Completed** yang dihitung sebagai komisi final. Pesanan Pending atau Cancelled tidak dihitung. Tarif disimpan ke setiap item saat pesanan dibayar (Paid), lalu komisinya dihitung final saat Completed. Satu pesanan selalu milik satu toko, tetapi komisi tetap dihitung per item.

### 8.4 Informasi untuk Admin
Commission Transactions menampilkan ID pesanan, tanggal, nama penjual dan toko, nama produk, jumlah, nilai penjualan, tarif, komisi, Seller Earnings, dan status.

### 8.5 Informasi untuk Penjual
Penjual tidak punya menu Sales atau Finance tersendiri. Dashboard menampilkan Total Sales, Platform Fee, dan Seller Earnings miliknya saja.

### 8.6 Konsep Aliran Uang
Secara konsep, pembeli membayar ke MuazaGo. Uangnya ditahan, lalu diteruskan ke penjual setelah pesanan Completed, dipotong komisi. Ongkos kirim diteruskan utuh karena penjual yang membayar ekspedisi. Konsep ini bukan split payment, karena uang tidak dibagi saat pembeli membayar.

Contoh: harga barang USD 100, ongkos kirim USD 10, tarif 10%.

| Kejadian | Konsep | Yang dilakukan sistem |
|---|---|---|
| Pembeli membayar | USD 110 diterima dan ditahan MuazaGo | Status Paid, tarif 10% disimpan ke item |
| Barang dikirim | Uang masih ditahan | Status Shipped |
| Pembeli mengonfirmasi | MuazaGo mengambil USD 10, USD 100 diteruskan ke penjual | Status Completed, komisi USD 10 dan Seller Earnings USD 90 dihitung final |

USD 100 untuk penjual terdiri dari Seller Earnings USD 90 dan ongkos kirim USD 10.

### 8.7 Batasan
Pembayarannya simulasi. Modul ini hanya menghitung dan menampilkan. Tidak ada saldo, payout, withdrawal, transfer dana, maupun integrasi pembayaran.

## 9. Karakter Internasional

Ditandai oleh antarmuka bahasa Inggris, harga dalam USD, URL publik toko, dan katalog bersama lintas penjual. Shop Country direncanakan tapi **kolomnya belum ada**.

Batasan yang perlu disebut jujur di laporan: sistem belum membuktikan dukungan penuh transaksi lintas negara. Tidak ada payment gateway internasional, konversi mata uang, bank settlement, maupun ongkos kirim internasional.

Semua harga, pembayaran, dan komisi dicatat dalam **USD** sebagai mata uang tunggal, supaya perhitungannya konsisten.

Karena buktinya masih tipis, **karakter internasional tidak dijadikan kata kunci di judul laporan**, melainkan ditulis sebagai konteks di BAB I.

## 10. Batasan Pengembangan

Tidak termasuk ruang lingkup: KYC, verifikasi bank, PayPal, withdrawal, laporan penjualan lanjutan, modul keuangan, chat, product offers, returns, refunds, disputes, promosi, tarif pengiriman per wilayah, Security PIN dan 2FA, monitoring dan audit, CMS dan blog, video produk, serta integrasi payment gateway dan ekspedisi sungguhan.

## 11. Struktur Data Aktual

Bagian ini **bukan rancangan**, melainkan hasil pemeriksaan database tanggal 28 Desember 2026. Kolom `products`, aturan relasi, dan tabel `categories` diperbarui 29 Desember 2026 setelah tahap 3B.3E dan 3B.4. Tabel `orders`, `carts`, `product_images`, `product_variants`, dan `users` dilengkapi 2 Januari 2027.

### 11.1 Tabel yang sudah diperiksa

**`stores`**
`id`, `user_id` (UNIQUE), `store_name`, `store_username` (UNIQUE), `created_at`, `updated_at`, `approval_status` (default Pending), `show_sold_items`, `approved_by`, `approved_at`, `rejection_reason`.
Relasi `user_id` ke `users` dengan ON DELETE RESTRICT.
**Tidak ada tabel `seller_applications`.** Data pengajuan menyatu di sini.

**`products`**
`id`, `store_id`, `category_id`, `name`, `description`, `price`, `product_type`, `product_condition`, `stock`, `is_active`, `is_vintage`, `is_featured`, timestamps, `deleted_at`.
Relasi `store_id` ke `stores` dan `category_id` ke `categories`, dua-duanya ON DELETE RESTRICT.
`is_active` (default 1) dan `deleted_at` (default NULL) ditambahkan di tahap 3B.3E. **Tidak ada kolom draft**, fungsinya digantikan `is_active`.

**`order_items`**
`id`, `order_id`, `product_id`, `variant_id`, `quantity`, `price`, `created_at`.
Relasi `product_id` dan `variant_id` dua-duanya ON DELETE RESTRICT. Relasi `order_id` ke `orders` masih ON DELETE CASCADE.
**Tidak menyimpan nama produk maupun penjual.**
**Tidak ada kolom komisi.**

**`cart_items`** dan **`wishlists`**
Dua-duanya ON DELETE CASCADE ke produk. Perilaku ini sudah benar dan tidak perlu diubah.

**`categories`**
`id`, `name` (tidak UNIQUE), `created_at`, `updated_at`.
**Tidak ada kolom status aktif.**

**`orders`**
`id`, `buyer_id`, `store_id`, `shipping_address`, `total_amount`, `shipping_cost`, `status` (default Pending Approval), timestamps.
Relasi `buyer_id` ke `users` dan `store_id` ke `stores`, dua-duanya ON DELETE RESTRICT.
`shipping_address` berupa teks salinan alamat. `total_amount` hanya harga item. `shipping_cost` kosong (NULL) sampai diisi penjual.
**Tidak ada kolom nomor resi dan alasan penolakan.**

**`product_variants`**
`id`, `product_id`, `size`, `quantity` (default 0, tidak bisa negatif), timestamps.
Relasi `product_id` ke `products` dengan ON DELETE CASCADE.
Ukuran tidak UNIQUE di database, jadi duplikat dicegah validasi server.

**`product_images`**
`id`, `product_id`, `image_url`, `created_at`.
Relasi `product_id` ke `products` dengan ON DELETE CASCADE.
**Tidak ada kolom urutan atau foto utama.** Foto utama adalah baris dengan ID terkecil.

**`carts`**
`id`, `buyer_id` (tidak UNIQUE), timestamps.
Relasi `buyer_id` ke `users` dengan ON DELETE CASCADE.

**`users`**
`id`, `username` (UNIQUE), `email` (UNIQUE), `password`, `role` (admin, seller, atau buyer, default buyer), `account_status` (default active), timestamps, `full_name`.
`password` wajib diisi. Akun dari magic link diisi hash acak yang tidak dipakai untuk masuk.

### 11.2 Perubahan database yang dibutuhkan

| Keperluan | Perubahan | Untuk tahap |
|---|---|---|
| Nonaktifkan dan hapus produk | **Selesai.** Kolom `is_active` dan `deleted_at` di `products` lewat migration `AddProductActiveAndSoftDelete` | 3B.3E |
| Cegah hapus kategori merusak pesanan | **Selesai.** 7 relasi diubah ke ON DELETE RESTRICT lewat migration `ProtectOrderHistoryForeignKeys` | 3B.4 |
| Formulir pendaftaran | Kolom negara, alamat, deskripsi, telepon di `stores` | Pendaftaran penjual |
| Tarif komisi | Tabel `commission_settings` dan kolom `commission_rate` di `order_items` | Pembayaran |
| Hasil hitungan komisi | Kolom `commission_amount` dan `seller_earnings` di `order_items` | Komisi |

### 11.3 Catatan relasi
Tabel `order_items` tidak punya kolom penjual. Komisi per penjual diambil lewat pesanannya, karena satu pesanan selalu milik satu toko:

```
order_items -> orders -> stores (orders.store_id)
```

Jangan menambah kolom penjual di `order_items` hanya untuk ini.

Setelah 3B.4, relasi berikut **masih** ON DELETE CASCADE dan perlu ditinjau di tahap pembayaran: `order_items` dan `payments` ke `orders`, serta `payments` ke `payment_methods` dan `currencies`. Relasi `approval_logs` ke `users` sudah RESTRICT sejak 6.8 (2 Jan 2027). Selama itu, baris `orders` jangan dihapus, karena item dan pembayarannya ikut hilang.

## 12. Aturan Akses dan Keamanan

1. Halaman admin hanya untuk akun berperan admin.
2. Penjual hanya dapat mengakses dashboard setelah disetujui.
3. Penjual hanya dapat mengubah toko dan produk miliknya. **Toko ditentukan server dari sesi, bukan dari kiriman pengguna.**
4. Penjual hanya dapat melihat item pesanan yang berkaitan dengan produknya.
5. Keputusan persetujuan hanya oleh admin.
6. Harga, stok, kondisi, tipe, dan status pesanan divalidasi di server.
7. Unggah foto membatasi tipe dan ukuran file.
8. Semua form memakai validasi server-side dan CSRF.
9. Hanya admin yang dapat mengubah tarif komisi.
10. Tarif komisi disimpan sebagai snapshot per item transaksi.
11. Operasi yang menyentuh beberapa tabel dijalankan dalam satu transaksi. Kalau gagal, semua dibatalkan dan file yang terlanjur tersimpan dihapus.
12. Jangan menyimpan nomor rekening, PIN, atau dokumen identitas.

## 13. Tahapan Pengerjaan

### 13.0 Urutan pelaksanaan aktual

Urutan di versi 1 adalah pendaftaran penjual, lalu admin, lalu penjual. **Pelaksanaan sebenarnya tidak begitu.** Modul Listings dikerjakan lebih dulu, dan hanya bagian backend-nya.

Alasannya:
1. Modul produk adalah inti yang dipakai hampir semua modul lain.
2. Aturan stok dan kepemilikannya paling rumit, sehingga perlu dikunci lebih dulu.
3. Validasi di formulir bisa dilewati lewat Console atau Postman, jadi pengamanannya harus dipastikan ada di server sebelum ada tampilan.
4. Formulir bisa dibuat belakangan dengan tenang kalau kontrak datanya sudah pasti.

### 13.1 Status tiap tahap

| Tahap | Isi | Status |
|---|---|---|
| 1 | Pemeriksaan proyek dan database | Berjalan, diperiksa saat dibutuhkan |
| 2 | Perancangan sistem | Dokumen proses bisnis ada, ERD belum dikonfirmasi |
| 3B.2 | Penataan stok dan varian | **Lulus** 20 Des 2026 |
| 3B.3A | Daftar dan detail produk | **Lulus** |
| 3B.3B | Tambah produk dan foto | **Lulus** |
| 3B.3C | Edit produk | **Lulus** 27 Des 2026 |
| 3B.3D | Kelola foto produk | **Lulus** 28 Des 2026 |
| 3B.3E | Nonaktifkan dan hapus produk | **Lulus** 29 Des 2026 |
| 3B.4 | Cegah hapus kategori merusak pesanan | **Lulus** 29 Des 2026 |
| 4 | Form dan halaman Listings | Belum |
| 5 | Pendaftaran penjual | Belum, butuh migration |
| 6 | Menu admin | Belum |
| 7 | Orders dan komisi | Belum, butuh migration |
| 8 | Penyesuaian stok saat pembayaran | Belum |
| 9 | Pengujian tampilan menyeluruh | Belum |

## 14. Rencana Pengujian

Pengujian dibagi dua lapis. Lapis pertama sudah berjalan, lapis kedua menyusul setelah tampilan dibuat.

### 14.1 Lapis 1 — pengujian backend

Dilakukan tanpa tampilan, dengan mengirim request langsung ke server lewat Console browser, lalu membandingkan data sebelum dan sesudah. Uji ini membuktikan hal yang tidak bisa dibuktikan uji tampilan, misalnya server tetap menolak walaupun `store_id` dikirim paksa.

Urutannya berlapis:

| Lapis | Alat | Yang dibuktikan |
|---|---|---|
| 1 | `php -l` | File tidak rusak secara penulisan |
| 2 | `php spark routes` | Alamat terdaftar ke method yang benar |
| 3 | `php spark filter:check` | Endpoint terlindungi `auth`, `seller`, `csrf` |
| 4 | Uji negatif | Server menolak kiriman salah dan data tidak berubah |
| 5 | Uji positif | Server menerima kiriman benar dan data berubah sesuai target |
| 6 | Cek sisa | Tidak ada file yatim atau baris menggantung |

Aturan: uji negatif selalu sebelum uji positif; lulus sintaks bukan berarti lulus uji; tahap berikutnya tidak dimulai sebelum tahap sekarang lulus.

**Hasil sejauh ini:**

| Tahap | Uji negatif | Uji positif |
|---|---|---|
| 3B.3A | Lulus | Lulus |
| 3B.3B | 5 lulus | Lulus |
| 3B.3C | 6 lulus | 4 lulus |
| 3B.3D | 4 lulus | 2 lulus |
| 3B.3E | 19 lulus | 21 lulus |
| 3B.4 | 10 lulus | 10 lulus |

Rincian tiap uji ada di file progress masing-masing tahap. Uji 3B.3E dijalankan sebagian di database asli dan sebagian di salinan database, dan hasil Console uji `cartdeleted` di database asli tidak tersimpan. Uji 3B.4 dijalankan di salinan database, sebagian lewat SQL langsung. Di database asli hanya migration dan pengecekan hasilnya.

### 14.2 Lapis 2 — pengujian tampilan

Dijalankan setelah form dan halaman dibuat.

| No | Modul | Skenario | Hasil yang diharapkan |
|---|---|---|---|
| 1 | Sell Now | Pembeli menekan tombol | Halaman registrasi terbuka |
| 2 | Registration | Mengirim data valid | Tersimpan dengan status Pending |
| 3 | Registration | Data tidak lengkap | Muncul pesan validasi |
| 4 | Seller Applications | Admin membuka daftar | Data tampil |
| 5 | Seller Applications | Admin menyetujui | Status Approved, akses penjual aktif |
| 6 | Seller Applications | Admin menolak | Status Rejected |
| 7 | Seller Management | Admin menonaktifkan penjual | Penjual tidak bisa mengakses fitur penjual |
| 8 | Categories | Admin menambah kategori | Kategori tersimpan |
| 9 | Categories | Admin mencoba menghapus kategori terpakai | **Ditolak** dengan pesan yang jelas, produk dan riwayat pesanan tetap utuh |
| 10 | Seller Dashboard | Penjual masuk | Dashboard tampil |
| 11 | Listings | Menambah produk valid | Produk tersimpan |
| 12 | Listings | Mengunggah foto | Foto tersimpan dan tampil |
| 13 | Listings | Mengubah produk sendiri | Data berubah |
| 14 | Listings | Mengubah produk penjual lain | Ditolak |
| 15 | Listings | Menonaktifkan produk | Hilang dari katalog, tetap di daftar penjual |
| 16 | Listings | Menghapus produk | Hilang dari keduanya, **riwayat pesanan tetap utuh** |
| 17 | Checkout | Checkout produk yang sudah dihapus | **Ditolak** |
| 18 | Orders | Penjual membuka daftar pesanan | Hanya item miliknya yang tampil |
| 19 | Orders | Memperbarui status | Status tersimpan |
| 20 | Shop Profile | Memperbarui data toko | Profil diperbarui |
| 21 | Authorization | Pembeli membuka URL dashboard penjual | Ditolak |
| 22 | Authorization | Penjual membuka URL admin | Ditolak |

### 14.3 Pengujian komisi

| No | Skenario | Hasil yang diharapkan |
|---|---|---|
| 23 | Admin mengubah tarif komisi | Tarif baru tersimpan dan berlaku sesuai tanggal |
| 24 | Item USD 100 dengan tarif 10% | Komisi USD 10, Seller Earnings USD 90 |
| 25 | Admin membuka rincian komisi | Data tampil per penjual, produk, dan item |
| 26 | Tarif berubah setelah transaksi lama | Transaksi lama tetap memakai tarif snapshot |
| 27 | Penjual membuka ringkasan pendapatan | Hanya datanya sendiri yang tampil |
| 28 | Penjual mencoba melihat komisi penjual lain | Ditolak |
| 29 | Pesanan belum selesai atau dibatalkan | Tidak dihitung sebagai komisi final |

Hasil aktual diisi setelah pengujian dijalankan. **Jangan menyatakan skenario berhasil sebelum benar-benar diuji.**

## 15. Struktur Laporan PKL

### Judul
**Sistem Informasi Manajemen Penjual dan Katalog Produk pada Marketplace Fashion**

*Masih menunggu persetujuan dosen pembimbing.*

### Rumusan masalah
1. Bagaimana mengembangkan modul pengelolaan produk yang mendukung dua skema stok, yaitu stok tunggal dan stok per ukuran?
2. Bagaimana memastikan setiap penjual hanya dapat mengakses dan mengubah data tokonya sendiri?
3. Bagaimana menjaga riwayat pesanan tetap utuh ketika penjual menghapus produk?

### BAB I Pendahuluan
Latar belakang, rumusan masalah, tujuan, manfaat, batasan masalah, metode pelaksanaan. Karakter internasional marketplace ditulis sebagai konteks di sini, bukan di judul.

### BAB II Gambaran Umum
Profil instansi, gambaran proyek, pembagian peran pengguna.

### BAB III Landasan Teori
Website, marketplace dan e-commerce, PHP, CodeIgniter 4, MySQL, Model View Controller, pengujian Black Box, serta integritas referensial dan transaksi basis data.

Dua topik terakhir adalah tambahan dari versi 1, dan dibutuhkan untuk menjelaskan temuan ON DELETE CASCADE di BAB IV.

### BAB IV Pelaksanaan dan Pembahasan
Analisis kebutuhan, perancangan sistem dan database, implementasi tiap modul, lalu pengujian.

Tiga bahasan yang paling layak ditonjolkan:
1. Dua skema stok dan validasinya di server.
2. Pemisahan data antar penjual, dibuktikan lewat uji penolakan.
3. Temuan ON DELETE CASCADE pada `order_items`, perbandingan tiga alternatif penyelesaian, dan alasan memilih soft delete.

Nomor tiga lahir dari temuan nyata selama pengerjaan, bukan dari teori, sehingga paling kuat untuk dibahas.

### BAB V Penutup
Kesimpulan dan saran pengembangan. Saran yang bisa diangkat: menyimpan snapshot nama dan harga produk di `order_items`, serta integrasi API ekspedisi agar status Delivered dapat diisi otomatis.

Struktur akhir mengikuti pedoman laporan PKL dari kampus.

## 16. Yang Masih Terbuka

1. Status Delivered dihilangkan atau dipertahankan dengan tombol manual.
2. Formulir pendaftaran dipangkas, atau kolom di `stores` dilengkapi.
3. *(Sudah diputuskan di 3B.3E.)* Produk bermasalah di keranjang diberi label "No longer available", pilihannya dan jumlahnya terkunci.
4. *(Sudah diputuskan di 3B.3E.)* Checkout yang memuat item bermasalah ditolak seluruhnya. Item lain di keranjang tetap bisa dibeli tanpa item itu.
5. Hak penjual sebagai pembeli.
6. Kategori perlu bisa dinonaktifkan atau tidak. Kalau perlu, `categories` harus ditambah kolom status. *(Cara mencegah hapus kategori sudah diputuskan di 3B.4: ubah relasi.)*

## 17. Catatan Implementasi

Dokumen ini acuan ruang lingkup, bukan bukti bahwa seluruh fitur sudah selesai.

Sebelum menulis kode:
- Periksa database aktual, jangan mengandalkan dokumen.
- Gunakan ulang model, controller, route, dan view yang sudah berjalan.
- Buat migration hanya kalau kebutuhan memang belum didukung.
- Backup kode dan database sebelum tahap yang mengubah data atau skema.

Yang tidak boleh dilakukan:
- Menyatakan sebuah tahap lulus hanya karena `php -l` berhasil.
- Mengerjakan dua tahap sekaligus, karena menyulitkan pelacakan kalau ada error.
- Menyalin seluruh fitur dari referensi tampilan di luar ruang lingkup.
