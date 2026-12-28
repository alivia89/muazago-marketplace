# MuazaGo — konteks proyek untuk Claude Code

Simpan di root proyek dengan nama `CLAUDE.md`. Claude Code membacanya otomatis tiap sesi.
Terakhir diperbarui: 29 Desember 2026.

## Proyek
Marketplace fashion MuazaGo, CodeIgniter 4, PHP, MySQL. Proyek PKL D-III Manajemen Informatika.
Dev lokal: http://localhost:8080 (`php spark serve`). Repo: github.com/alivia89/muazago-marketplace (publik).
Komunikasi: bahasa Indonesia informal.

## Dokumen proyek dan urutan prioritasnya
Kalau ada yang bertentangan, yang di atas menang:

1. **File ini** — keputusan terbaru, paling ringkas
2. **`docs/Rencana_Pengembangan_MuazaGo_v2.md`** — dokumen induk: ruang lingkup, rancangan menu, struktur data aktual, rencana pengujian, struktur laporan
3. **`docs/MuazaGo_Alur_Pengembangan.md`** dan file progress tiap tahap — riwayat dan hasil pengujian
4. **`docs/MuazaGo_Koreksi_Rencana_Final.md`** — jejak koreksi terhadap rencana versi 1
5. **`docs/Rencana_Final_Pengembangan_MuazaGo_Update.md`** — **rencana versi 1, sebagian sudah TIDAK BERLAKU.** Simpan hanya untuk referensi visual dan rancangan awal. Yang sudah kedaluwarsa: komisi 5% (sekarang 10%), tabel `seller_applications` (tidak ada, menyatu di `stores`), varian warna (dibatalkan), alur status pesanan, dan fitur Draft (database tidak mendukung)

Catatan: `docs/MuazaGo_Alur_Pengembangan.md` belum sempat diperbarui setelah 3B.3D lulus. Isinya sudah tercakup di dokumen induk v2.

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

File inti: `app/Controllers/Seller/SellerProductController.php`, `app/Libraries/SellerProductInput.php`, `app/Models/SellerProductModel.php`.
Semua endpoint seller dilindungi filter `auth`, `seller`, `csrf`, dicek dengan `php spark filter:check`.

## Aturan produk

### Kondisi dan tipe
| Kondisi | Tipe | Sumber stok |
|---|---|---|
| preloved | single | `products.stock`, boleh lebih dari satu |
| ready_stock | single | `products.stock` |
| ready_stock | variant | jumlah `product_variants.quantity`, `products.stock` NULL |

Preloved dengan varian ditolak. Stok negatif ditolak. **Tidak ada varian warna**, hanya ukuran. Produk tanpa ukuran memakai varian "One Size".

### Edit produk (3B.3C)
Boleh diubah: nama, deskripsi, kategori, harga, stok, jumlah per ukuran, tambah ukuran baru.
Tidak boleh: kondisi, tipe, toko, nama ukuran lama, foto, hapus ukuran. Ukuran habis diisi 0 supaya ID varian tetap, karena dipakai riwayat pesanan.

### Foto
Maksimal 5 per produk, JPEG atau PNG, maks 2 MiB dan 3000 x 3000 piksel.

## Bahaya di skema database

### 1. Hapus kategori menghancurkan riwayat pesanan (SUDAH DITANGANI, 3B.4)
Dulu semua relasi memakai ON DELETE CASCADE, jadi hapus kategori ikut menghapus produk dan `order_items`.
**Keputusan 29 Des 2026:** migration `ProtectOrderHistoryForeignKeys` mengubah 7 relasi menjadi ON DELETE RESTRICT: `products.category_id`, `products.store_id`, `order_items.product_id`, `order_items.variant_id`, `orders.store_id`, `orders.buyer_id`, `stores.user_id`.

Aturan untuk kode baru:
- Menghapus kategori, produk, ukuran, toko, atau user yang masih dipakai ditolak MySQL (error 1451). Menu admin harus mengecek dulu dan menampilkan pesan yang jelas.
- Kategori yang isinya hanya produk soft delete tetap tidak bisa dihapus. Hitung produknya **tanpa** filter `deleted_at`.
- **Masih CASCADE:** `order_items` dan `payments` ke `orders`, `payments` ke `payment_methods` dan `currencies`, `approval_logs` ke `users`. Jangan hapus baris induknya. Tinjau di tahap pembayaran dan admin.
- Urutan argumen `addForeignKey()` di CI4: `onUpdate` dulu, baru `onDelete`.
- Rollback migration ini mengembalikan CASCADE.

Hasil uji ada di `docs/MuazaGo_3B4_Progress.md`.

### 2. Hapus produk memakai soft delete
Saat keputusan ini dibuat, `order_items.product_id` dan `variant_id` masih ON DELETE CASCADE (sejak 3B.4 sudah RESTRICT), dan `order_items` tidak menyimpan nama produk.
**Keputusan 28 Des 2026: pakai soft delete.** Produk tidak pernah benar-benar dihapus dari database. Dua kolom baru di `products`: `is_active` (tombol aktif/nonaktif, sekaligus menggantikan Draft) dan `deleted_at` (hapus).
Keputusan turunan: produk terhapus **tidak bisa dikembalikan** (tidak ada Trash atau restore); produk nonaktif atau terhapus yang sudah ada di keranjang **ditandai dan tidak bisa lanjut checkout**; admin **tidak perlu** melihat produk terhapus.
Rinciannya di `docs/MuazaGo_3B3E_Rencana.md`, hasil uji dan sisa pekerjaannya di `docs/MuazaGo_3B3E_Progress.md`.

Aturan yang wajib diikuti kode baru:
- Query produk untuk **pembeli**: `is_active = 1 AND deleted_at IS NULL`. Untuk **seller**: `deleted_at IS NULL`. Ditulis manual, `$useSoftDeletes` tidak dipakai.
- **`OrderController` jangan difilter**, supaya riwayat pesanan tetap menampilkan produk terhapus.
- `CartService::items()` dan `productItem()` sengaja tidak difilter. Pakai tanda `available` di tiap item.
- `CheckoutController::place()` mengecek ulang produk dengan `FOR UPDATE` di dalam transaksi. Jangan dihapus.
- Wishlist menyembunyikan produk nonaktif, barisnya tetap ada, jadi muncul lagi saat diaktifkan.
- `toggle-active` menerima `is_active` 0 atau 1, bukan membalik status.
- Rollback migration `AddProductActiveAndSoftDelete` membuat produk terhapus muncul lagi.

### 3. `cart_items` dan `wishlists` aman
Keduanya CASCADE ke produk, dan itu memang benar. Tidak perlu diubah. Tapi dengan soft delete, CASCADE tidak jalan, jadi barisnya akan nyangkut. Sudah ditangani di 3B.3E: ditandai di keranjang dan ditolak di checkout.

## Skema yang sudah diperiksa (28 Des 2026)

`stores`: `id`, `user_id` (UNIQUE), `store_name`, `store_username` (UNIQUE), `created_at`, `updated_at`, `approval_status` (default Pending), `show_sold_items`, `approved_by`, `approved_at`, `rejection_reason`.
- Tidak ada tabel `seller_applications`. Data pengajuan menyatu di `stores`.
- Karena `user_id` UNIQUE, satu akun hanya bisa punya satu toko, dan aturan satu pengajuan Pending otomatis terjaga.
- Belum ada kolom negara, alamat, deskripsi toko, dan nomor telepon. Tahap pendaftaran seller butuh migration.

`products`: `id`, `store_id`, `category_id`, `name`, `description`, `price`, `product_type`, `product_condition`, `stock`, `is_active`, `is_vintage`, `is_featured`, timestamps, `deleted_at`.
- `is_active` dan `deleted_at` ditambahkan di 3B.3E. `is_active` menggantikan Draft.

`order_items`: `id`, `order_id`, `product_id`, `variant_id`, `quantity`, `price`, `created_at`.
- Tidak ada kolom komisi. `commission_rate`, `commission_amount`, `seller_earnings` belum ada.
- Tidak ada kolom seller. Komisi per seller harus lewat join `order_items -> products -> stores`.
- Tidak ada snapshot nama produk.

`categories`: `id`, `name` (tidak UNIQUE), `created_at`, `updated_at`. Tidak ada kolom status aktif.

Belum diperiksa: `orders`, `carts`, `product_images`, `product_variants`, `users`.

## Keputusan desain

- Login pembeli: magic link tanpa password. Admin: email dan password.
- **Komisi 10%** per item, bisa diubah admin, snapshot per order item, hanya pesanan Completed, dasar harga item saja tanpa ongkir.
- Alur pesanan: Pending Approval -> (seller setujui + isi ongkir) -> Awaiting Payment -> Paid -> Shipped (seller isi nomor resi) -> Completed (buyer konfirmasi).
- Pengiriman ditangani ekspedisi luar (JNE dan sejenisnya). Sistem **tidak** terhubung API ekspedisi, hanya menyimpan nomor resi sebagai teks. Status Delivered sebaiknya dihilangkan karena tidak bisa diisi otomatis.
- Ongkir diisi manual seller per pesanan. Tabel tarif per wilayah tidak dibuat.
- Stok berkurang sekali saat status Paid, dalam satu transaksi bersama perubahan status.
- Pelamar ditolak boleh mendaftar ulang, satu Pending dalam satu waktu. Catatan: mendaftar ulang menimpa baris yang sama, jadi riwayat penolakan lama hilang.
- Seller lama Autentic Fashion dihitung Approved.
- Kolom nomor resi di pesanan sifatnya opsional.
- Menu admin 6 item, menu seller 4 item.

## Data uji lokal (toko 2, user 5)
| Produk | Tipe | Stok | Foto |
|---|---|---|---|
| 6 | single | 2 | 2, **terhapus (soft delete) 29 Des 2026** |
| 7 | variant | S4 M1 L2 XL1 = 8 (ID varian 22-25) | 2 |
| 8 | single | 3 | 2 |

Total toko 2 yang masih tampil: 11 unit, 4 foto (produk 7 dan 8). Pesanan nomor 4 milik user 5 memuat produk 6, jangan dihapus. Folder `public/uploads/products` berisi tepat 6 file.
Produk 1 milik toko lain, dipakai menguji akses yang harus ditolak.

Login uji harus lewat `localhost:8080`, **bukan** `127.0.0.1:8080`, karena cookie sesinya berbeda.

## Belum dikerjakan
- Model publik, `CartService` (masih memakai fallback 99), dan pembayaran belum disesuaikan dengan aturan stok.
- Hak seller sebagai pembeli belum diputuskan. Saat ini seller bisa membeli produknya sendiri.
- Route `orders/(:num)/pay` dan `profile/cards/(:num)/default` belum ada padahal form-nya ada, jadi pembayaran belum bisa jalan.
- `Routes.php`: dua route foto seller tersalin ke grup `admin`, sebaiknya dihapus.
- Link produk di detail pesanan 404 kalau produknya nonaktif atau terhapus.
- CSRF belum aktif untuk keranjang, checkout, profil, dan persetujuan admin.
- Antarmuka seller belum dibuat sama sekali. Semua tahap sejauh ini backend.
- Tahap pendaftaran seller dan menu admin belum dimulai.
