# MuazaGo — Alur Pengembangan dan Pengujian

Dokumen gambaran menyeluruh: pendekatan yang dipakai, tahap yang sudah dilewati, cara mengujinya, dan apa yang belum dikerjakan.
Terakhir diperbarui: 28 Desember 2026.

Catatan kejujuran: dokumen ini disusun dari catatan yang ada di sesi pengembangan (dokumen progress Day 1 tanggal 20 Desember 2026, file progress 3B.3C dan 3B.3D, serta hasil Console yang dijalankan langsung). Tahap sebelum 3B.2 tidak punya catatan di sesi ini, jadi tidak dirinci di sini. Kalau ada catatan lamanya, sebaiknya digabungkan.

---

## 1. Tentang proyek

MuazaGo adalah marketplace fashion berbasis CodeIgniter 4 (PHP, MySQL), dikerjakan sebagai proyek PKL D-III Manajemen Informatika.
Ada tiga peran: pembeli, seller, dan admin.

- Pembeli masuk lewat magic link (email saja, tanpa password).
- Seller mendaftar lewat "Sell now", lalu disetujui admin.
- Admin masuk dengan email dan password.

Pengembangan lokal berjalan di `http://localhost:8080` lewat `php spark serve`.

---

## 2. Pendekatan: backend dulu, frontend menyusul

Tahap yang sedang dikerjakan adalah **modul produk seller**, dan semuanya dikerjakan di sisi backend dulu. Belum ada halaman atau form untuk seller.

Alasannya:

1. **Aturan bisnisnya rumit.** Stok bisa datang dari dua sumber (kolom `stock` atau jumlah per ukuran), kondisi produk membatasi tipe, dan kepemilikan toko harus dijaga. Aturan ini lebih mudah dikunci di server dulu.
2. **Keamanan tidak boleh bergantung pada tampilan.** Validasi di form bisa dilewati siapa pun lewat Console atau Postman. Jadi yang diuji adalah apakah server tetap menolak walaupun kiriman datanya "nakal".
3. **Form bisa dibuat belakangan dengan tenang** kalau kontrak datanya (field apa, respons apa, kode HTTP apa) sudah pasti.

Konsekuensinya, pengujian tidak dilakukan dengan mengklik tombol, tetapi dengan menempelkan skrip JavaScript di Console browser yang mengirim request langsung ke server, lalu membandingkan data sebelum dan sesudah.

---

## 3. Lapisan pengujian

Tiap tahap diuji berlapis, dari yang murah ke yang mahal:

| Lapis | Alat | Yang dibuktikan |
|---|---|---|
| 1. Sintaks | `php -l` | File tidak rusak secara penulisan |
| 2. Route | `php spark routes` | Alamat terdaftar dan mengarah ke method yang benar |
| 3. Filter | `php spark filter:check` | Endpoint terlindungi `auth`, `seller`, `csrf` |
| 4. Uji negatif | Skrip Console | Server menolak kiriman yang salah, dan data TIDAK berubah |
| 5. Uji positif | Skrip Console | Server menerima kiriman yang benar, dan data berubah persis seperti target |
| 6. Cek sisa | Query database, cek folder | Tidak ada file yatim atau baris menggantung |

Aturan yang dipegang:
- Uji negatif selalu dijalankan **sebelum** uji positif, karena uji positif mengubah data.
- Backup kode dan database sebelum tahap yang mengubah data.
- Lulus sintaks **bukan** berarti lulus uji. Keduanya dicatat terpisah.
- Tahap berikutnya tidak dimulai sebelum tahap sekarang lulus.

---

## 4. Peta tahap

| Tahap | Isi | Status |
|---|---|---|
| 3B.2 | Penataan data stok dan varian | Lulus (20 Des 2026) |
| 3B.3A | Daftar dan detail produk seller (baca) | Lulus |
| 3B.3B | Tambah produk, termasuk unggah foto | Lulus |
| 3B.3C | Edit produk | Lulus (27 Des 2026) |
| 3B.3D | Kelola foto produk | Kode siap, belum diuji |
| 3B.3E | Nonaktifkan dan hapus produk (soft delete) | Rencana saja, belum ada kode |
| Mendesak | Cegah hapus kategori merusak riwayat pesanan | Belum |
| Setelahnya | Penyesuaian stok saat pembayaran | Belum |
| Setelahnya | Antarmuka (form dan halaman seller) | Belum |

---

## 5. Riwayat tiap tahap

### 3B.2 — penataan stok dan varian
Toko 1 punya produk 1, 2, dan 4 bertipe `ready_stock variant`, masing-masing 3 ukuran dengan total 19 unit per produk. Produk 3 dan 5 bertipe `preloved single`, masing-masing 1 unit. Total 59 unit dan 9 baris varian. Query pemeriksaan pelanggaran menghasilkan 0 temuan.

Aturan stok yang ditetapkan di tahap ini:

| Kondisi | Tipe | Sumber stok |
|---|---|---|
| preloved | single | `products.stock`, boleh lebih dari satu |
| ready_stock | single | `products.stock` |
| ready_stock | variant | jumlah `product_variants.quantity`, `products.stock` NULL |

Produk `single` tidak punya varian. Kombinasi `preloved` dengan varian ditolak, begitu juga stok negatif. Belum ada pilihan warna. Total stok nol berarti Sold Out.

### 3B.3A — baca produk seller
Lulus pemeriksaan sintaks dan route dengan filter `auth` dan `seller`. Hasilnya: seller hanya melihat produk tokonya sendiri berdasarkan `user_id` di sesi, produk toko lain menghasilkan 404, pembeli ditolak, dan tamu diarahkan ke magic link. Kode HTTP-nya saat itu belum sempat dicatat.

### 3B.3B — tambah produk
Endpoint `GET seller/products/create-options` menyediakan daftar kategori dan token CSRF. `POST seller/products` memvalidasi kondisi, tipe, kategori, harga, stok, dan foto. Toko ditentukan server dari sesi, bukan dari kiriman. Produk, ukuran, dan gambar disimpan dalam satu transaksi. Batas foto: 1 sampai 5, JPEG atau PNG, maksimal 2 MiB dan 3000 x 3000 piksel.

Lima uji penolakan (A sampai E) berhasil: preloved dengan ukuran, ukuran ganda, kiriman `store_id`, tanpa foto, dan gambar rusak. Daftar produk tetap kosong setelah kelimanya.

Dua hal sempat menggantung dan baru diselesaikan tanggal 27 Desember: pembacaan 6 foto dan pengecekan file sisa. Keduanya lulus, folder `public/uploads/products` berisi tepat 6 file.

### 3B.3C — edit produk (27 Desember 2026)

Boleh diubah: nama, deskripsi, kategori, harga, stok, jumlah per ukuran, dan tambah ukuran baru.
Tidak boleh: kondisi, tipe produk, toko, nama ukuran lama, foto, serta menghapus ukuran. Ukuran yang habis diisi 0 supaya ID varian tetap, karena ID itu dipakai di riwayat pesanan.

Hasil pemeriksaan awal: tiga file lulus `php -l`; route POST `seller/products/([0-9]+)` terdaftar ke `update/$1` dengan filter `auth seller csrf`; `filter:check` menampilkan `forcehttps pagecache auth seller csrf`.

Enam uji negatif, semuanya lulus dan data tidak berubah:

| Uji | Hasil |
|---|---|
| Kirim `store_id` | 422, field tidak didukung |
| Ganti tipe produk | 422, field tidak didukung |
| Stok negatif | 422, harus bilangan bulat non-negatif |
| ID varian milik produk lain | 422, varian tidak dikenal |
| Ukuran ganda | 422, ukuran ganda |
| Edit produk toko lain | 404, produk tidak ditemukan |

Empat uji positif, semuanya lulus:

| Uji | Hasil |
|---|---|
| Ubah harga | 200, produk 6 dari 15.50 jadi 17.25 |
| Ubah stok single | 200, produk 8 dari 2 jadi 3 |
| Ubah jumlah per ukuran | 200, produk 7 jadi S4 M1 L2, ID varian 22-24 tetap |
| Tambah ukuran | 200, produk 7 dapat XL (ID 25) jumlah 1 |

Setelah semuanya: total toko 2 menjadi 13 unit, foto tetap 6.

### 3B.3E — nonaktifkan dan hapus produk (rencana)
Belum ada kode. Rancangan: dua kolom baru di `products`, yaitu `is_active` dan `deleted_at`. Produk nonaktif hilang dari katalog tapi tetap terlihat seller. Produk terhapus hilang dari keduanya, tapi barisnya tetap di database supaya riwayat pesanan utuh. Foto tidak ikut dihapus dari folder.

Risiko utamanya: ada sekitar 10 titik query yang harus ditambah filter. Satu terlewat, produk terhapus muncul lagi di katalog. Daftarnya ada di `MuazaGo_3B3E_Rencana.md`.

### 3B.3D — kelola foto (belum diuji)
Berisi tambah foto dan hapus foto. Baru dicek sintaks PHP dan JavaScript. Langkah dan target ujinya ada di `MuazaGo_3B3D_Progress.md`.

Keputusan: maksimal 5 foto per produk; foto terakhir boleh dihapus; validasi file sama seperti 3B.3B; saat hapus, baris database dihapus dalam transaksi lalu filenya dihapus setelah commit. Pengaturan foto utama ditunda karena tabel foto belum punya kolom urutan.

---

## 6. Temuan di skema database

Pemeriksaan skema tanggal 28 Desember menemukan tiga hal.

### 6.1 Hapus kategori menghancurkan riwayat pesanan (paling mendesak)
`products.category_id` berelasi ke `categories` dengan ON DELETE CASCADE. Rantainya:

```
hapus kategori -> hapus semua produk kategori itu -> hapus order_items -> riwayat pesanan hilang
```

Rantai serupa juga berlaku lewat `users -> stores -> products -> order_items`.

Rencana pengembangan sudah benar menyarankan kategori dinonaktifkan dan bukan dihapus, tapi tidak ada yang menegakkan aturan itu di database. Menu Categories belum dibuat, jadi ini harus ditangani sebelum menu admin dibangun.

### 6.2 Hapus produk, sudah diputuskan
Masalah yang sama berlaku untuk produk: `order_items.product_id` dan `variant_id` dua-duanya CASCADE, dan tabel itu tidak menyimpan nama produk.

**Keputusan 28 Desember: pakai soft delete.** Produk tidak pernah benar-benar dihapus dari database. Ada dua kolom baru, `is_active` untuk tombol aktif dan nonaktif, dan `deleted_at` untuk hapus. Rinciannya di `MuazaGo_3B3E_Rencana.md`.

Konsekuensi yang harus ditangani: karena barisnya tidak dihapus, relasi CASCADE tidak jalan, jadi produk yang dihapus akan nyangkut di keranjang dan wishlist orang. Checkout harus menolaknya.

### 6.3 Struktur pengajuan seller berbeda dari rencana
Tidak ada tabel `seller_applications`. Data pengajuan menyatu di tabel `stores` lewat kolom `approval_status`, `approved_by`, `approved_at`, dan `rejection_reason`. Karena `user_id` di situ UNIQUE, satu akun hanya bisa punya satu toko.

Tabel `stores` juga belum punya kolom negara, alamat, deskripsi toko, dan nomor telepon, padahal formulir pendaftaran di rencana memintanya. Tahap pendaftaran seller butuh migration.

### 6.4 Yang aman
`cart_items` dan `wishlists` berelasi CASCADE ke produk, dan perilaku itu memang benar. Tidak perlu diubah.

## 7. Data uji saat ini (toko 2, user 5)

| Produk | Kondisi | Tipe | Stok | Foto |
|---|---|---|---|---|
| 6 | preloved | single | 2 | 2 |
| 7 | ready_stock | variant | S4 M1 L2 XL1 = 8 (ID varian 22-25) | 2 |
| 8 | ready_stock | single | 3 | 2 |

Total 13 unit, 6 foto, dan 6 file di folder unggahan. Produk 1 milik toko lain, dipakai untuk menguji akses yang harus ditolak.

Catatan teknis: login harus lewat `localhost:8080`, bukan `127.0.0.1:8080`, karena cookie sesinya berbeda. Pernah muncul error 401 gara-gara ini.

---

## 8. Yang belum dikerjakan

- Model publik, `CartService` (yang masih memakai fallback 99), dan alur pembayaran belum disesuaikan dengan aturan stok baru.
- Target: stok berkurang sekali saat status Paid, dalam satu transaksi bersama perubahan status. Perlu diuji untuk kasus pembayaran ganda dan perebutan unit terakhir.
- Hak seller sebagai pembeli belum diputuskan.
- Antarmuka seller (form tambah, edit, kelola foto) belum dibuat sama sekali.
- Kode HTTP uji 3B.3A dan 3B.3B tidak tercatat di salinan dokumen.

---

## 9. Rencana antarmuka

Setelah modul produk seller selesai dan teruji, form dan halaman dibuat di atas endpoint yang sudah ada. Validasi di sisi tampilan nanti sifatnya hanya membantu pengguna, bukan pengaman, karena pengamanannya sudah dipastikan ada di server lewat uji negatif di atas.
