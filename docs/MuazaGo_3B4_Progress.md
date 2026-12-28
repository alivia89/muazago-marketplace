# MuazaGo 3B.4: cegah hapus kategori merusak riwayat pesanan

Status: **lulus 29 Desember 2026**.

## Masalah
Semua 20 relasi di database memakai ON DELETE CASCADE. Percobaan di salinan database sebelum perbaikan (isi awal 8 produk, 4 pesanan, 4 item):

| Yang dihapus | Ikut hilang |
|---|---|
| Kategori 1 | 3 produk, 1 item pesanan |
| Produk 6 | 1 item pesanan |
| Toko 2 | 3 produk, 1 pesanan, 1 item pesanan |
| User 5 | 1 toko, 3 produk, 1 pesanan, 1 item pesanan |

## Perubahan
Satu file baru: `app/Database/Migrations/2026-12-29-020000_ProtectOrderHistoryForeignKeys.php`. Tidak ada controller, model, data, atau kolom yang berubah.

| Relasi | Ke | ON DELETE | ON UPDATE (tetap) |
|---|---|---|---|
| `products.category_id` | `categories` | RESTRICT | RESTRICT |
| `order_items.product_id` | `products` | RESTRICT | RESTRICT |
| `order_items.variant_id` | `product_variants` | RESTRICT | SET NULL |
| `products.store_id` | `stores` | RESTRICT | CASCADE |
| `orders.store_id` | `stores` | RESTRICT | RESTRICT |
| `orders.buyer_id` | `users` | RESTRICT | RESTRICT |
| `stores.user_id` | `users` | RESTRICT | CASCADE |

13 relasi lain tetap CASCADE.

MySQL menolak lepas dan pasang relasi bernama sama dalam satu perintah (error 1826), jadi tiap relasi memakai dua perintah. Migration yang terputus bisa dijalankan ulang.

## Hasil uji di salinan database

| Uji | Target | Hasil | Lulus |
|---|---|---|---|
| **Negatif** | | | |
| Hapus kategori yang dipakai | Ditolak | Ditolak, jumlah data tetap | Ya |
| Hapus kategori yang isinya hanya produk soft delete | Ditolak | Ditolak | Ya |
| Hapus produk 6 | Ditolak | Ditolak | Ya |
| Hapus ukuran 22 yang pernah dipesan | Ditolak | Ditolak | Ya |
| Hapus toko 2 | Ditolak | Ditolak | Ya |
| Hapus user 5 | Ditolak | Ditolak | Ya |
| Toko yang hanya punya produk | Ditolak `products.store_id` | Sesuai | Ya |
| Toko yang hanya punya pesanan | Ditolak `orders.store_id` | Sesuai | Ya |
| Pembeli yang hanya punya pesanan | Ditolak `orders.buyer_id` | Sesuai | Ya |
| User yang hanya punya toko | Ditolak `stores.user_id` | Sesuai | Ya |
| **Positif** | | | |
| Hapus kategori kosong | Berhasil | Berhasil | Ya |
| Hapus produk tanpa pesanan | Berhasil, ukurannya ikut terhapus | Sesuai | Ya |
| Tambah, edit, soft delete produk | 201, 200, 200 | Sesuai | Ya |
| Wishlist tambah lalu lepas | 200, 200 | Sesuai | Ya |
| Tambah ke keranjang | 200 | 200 | Ya |
| Hapus baris keranjang (lewat SQL) | Berhasil | Berhasil | Ya |
| Checkout lewat Buy Now | Pesanan terbentuk | Pesanan terbentuk | Ya |
| Riwayat pesanan berisi produk terhapus | Tetap tampil | Tampil | Ya |
| Rollback | Semua aturan kembali seperti awal | Sesuai | Ya |
| Migrate ulang dari keadaan terputus | 20 relasi benar | Sesuai | Ya |

## Database asli

| Pengecekan | Target | Hasil | Lulus |
|---|---|---|---|
| Backup bisa di-restore dan sama dengan isi database | Sama | Sama | Ya |
| Migration | Berhasil | Berhasil, batch 8 | Ya |
| Aturan relasi | 7 RESTRICT, 13 CASCADE | Sesuai | Ya |
| Isi data | Tidak berubah | Tidak berubah | Ya |

Backup: `C:\laragon\backup_muazago\ecommerce_db_sebelum_FK_20261229_014040.sql`.

## Belum teruji
- Checkout berhasil lewat keranjang setelah perubahan ini (yang diuji lewat Buy Now).
- Percobaan hapus di database asli atau lewat phpMyAdmin. Penolakannya baru dibuktikan di salinan.

## Sisa pekerjaan
- Menu Categories: cek jumlah produk (termasuk yang soft delete) sebelum menghapus, lalu tampilkan pesan yang jelas.
- Rencana v2 menyebut kategori terpakai "hanya boleh dinonaktifkan", tapi tabel `categories` belum punya kolom status. Perlu diputuskan di tahap menu admin.
- Relasi `payments` ke metode bayar dan mata uang, serta `approval_logs` ke user, masih CASCADE.
