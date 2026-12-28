# Koreksi Rencana Final Pengembangan MuazaGo

Pembanding: keputusan yang diambil di sesi pengembangan, dokumen progress Day 1 (20 Des 2026), hasil uji 3B.3A sampai 3B.3C, dan `SHOW CREATE TABLE order_items`.
Disusun 27 Desember 2026, diperbarui 28 Desember 2026 dengan hasil pemeriksaan skema dan keputusan yang sudah diambil.

Cara baca: Bagian A sudah ada buktinya. Bagian B masih dugaan dan perlu dicek dulu. Bagian C memetakan tahap mana yang sedang dikerjakan.

---

## A. Koreksi yang sudah ada buktinya

### A1. Tarif komisi: 5% di dokumen, 10% di keputusan
Dokumen bagian 8.1, 8.2, dan skenario uji nomor 20 memakai 5%, dengan contoh USD 100 menjadi komisi USD 5.
Keputusan yang diambil kemudian: default **10% per item**, bisa diubah admin.
**DIPUTUSKAN 28 Des 2026: komisi 10%.** Ganti semua angka 5% di bagian 8.1, 8.2, dan skenario uji 20. Contohnya jadi USD 100 → komisi USD 10 → Seller Earnings USD 90.

### A2. Alur status pesanan perlu dijabarkan, bukan diganti
Dokumen bagian 6.3 menyarankan: New/Awaiting Shipment → Shipped → Delivered → Completed → Cancelled.

**Klarifikasi 28 Des 2026:** versi ringkas itu tidak salah, hanya belum menjabarkan dua langkah di awal. Alur penuhnya:

| Status | Dipicu oleh | Keterangan |
|---|---|---|
| Pending Approval | Buyer checkout | Menunggu seller |
| Awaiting Payment | Seller setujui + isi ongkir | Ongkir ditentukan di sini |
| Paid | Buyer bayar | Stok berkurang sekali di titik ini |
| Shipped | Seller kirim + isi nomor resi | Pengiriman ditangani ekspedisi (JNE dan sejenisnya) |
| Completed | Buyer konfirmasi terima | |
| Cancelled | Sesuai aturan pembatalan | Belum dirinci |

**Catatan penting soal Delivered:** dokumen bagian 10 menyatakan integrasi ekspedisi sungguhan tidak masuk scope. Artinya sistem **tidak bisa tahu sendiri** kapan paket sampai. Nomor resi hanya disimpan sebagai teks, dan pelacakannya dilakukan buyer di situs ekspedisi.

Konsekuensinya, status Delivered tidak bisa diisi otomatis. Dua pilihan:
1. Hilangkan Delivered, langsung dari Shipped ke Completed oleh buyer. Lebih sederhana dan jujur terhadap kemampuan sistem.
2. Pertahankan Delivered, tapi harus ada yang menekan tombolnya secara manual. Perlu diputuskan siapa.

**Klarifikasi dari pemilik proyek:** pengiriman memang ditangani pihak ketiga (JNE dan sejenisnya), dan Completed dikonfirmasi buyer. Saran saya pakai pilihan 1 dan tulis di dokumen bahwa pelacakan pengiriman berada di luar sistem. **Belum final.**

### A3. Ongkos kirim diisi seller, tapi tidak disebut di dokumen
Dokumen bagian 6.2, 6.4, dan 10 menyatakan pengaturan ongkos kirim tidak masuk scope.
Kenyataannya **seller mengisi ongkir secara manual saat menyetujui pesanan**. Yang tidak masuk scope itu tabel tarif per wilayah, bukan ongkirnya.
**Saran:** perjelas bedanya. Tulis "ongkir diisi manual oleh seller per pesanan" sebagai fitur yang dipakai, dan "tabel tarif pengiriman per wilayah" sebagai yang tidak dibuat.

### A4. Varian warna sudah dibatalkan
Dokumen menyebut "ukuran atau warna" di bagian 6.2, 11, dan beberapa tempat lain.
Keputusan 3B.2: **tanpa warna**. Tabel `product_variants` hanya menyimpan ukuran dan jumlah, tanpa harga per varian.
**Saran:** hapus semua kata "warna" dari rancangan varian.

### A5. Tipe dan kondisi produk belum masuk dokumen
Dokumen bagian 6.2 hanya menyebut "kondisi produk jika atribut tersebut tersedia". Padahal ini sudah jadi aturan inti:

| Kondisi | Tipe | Sumber stok |
|---|---|---|
| preloved | single | `products.stock`, boleh lebih dari satu |
| ready_stock | single | `products.stock` |
| ready_stock | variant | jumlah `product_variants.quantity`, `products.stock` NULL |

Kombinasi preloved dengan varian ditolak. Produk tanpa ukuran memakai varian **"One Size"**.
**Saran:** masukkan tabel ini ke bagian 6.2 sebagai data produk wajib, bukan opsional.

### A6. Batas foto belum tertulis
Dokumen hanya bilang "unggah foto produk". Yang sudah berlaku di kode: **maksimal 5 foto, JPEG atau PNG, maksimal 2 MiB dan 3000 x 3000 piksel per foto**.
**Saran:** tulis batas ini di bagian 6.2 dan di bagian 12 nomor 8.

### A7. Draft versus terbit langsung
Dokumen bagian 6.2 menyebut simpan sebagai draft lalu publikasikan. Catatan Day 1 menyebut **produk langsung terbit setelah validasi**, dan Draft diartikan sebagai produk tidak aktif.
Dua pernyataan ini belum satu suara.
**TERKONFIRMASI:** `SHOW CREATE TABLE products` membuktikan **tidak ada kolom status atau draft**. Kolom yang ada hanya `is_vintage` dan `is_featured`.
**Saran:** hapus fitur Draft dari dokumen, atau buat migration kolom status. Kalau waktu PKL terbatas, hapus saja.

### A8. `order_items` belum punya kolom komisi
Dokumen bagian 11 menyarankan `order_items` menyimpan snapshot `commission_rate`, `commission_amount`, dan `seller_earnings`.
Hasil `SHOW CREATE TABLE order_items` yang sebenarnya hanya punya: `id`, `order_id`, `product_id`, `variant_id`, `quantity`, `price`, `created_at`.
**Artinya tiga kolom itu belum ada dan butuh migration.** Tabel `commission_settings` juga belum ada.
**Saran:** tandai di dokumen bahwa ini masih rencana, belum terpasang.

### A9. Menghapus produk akan merusak riwayat pesanan
Dokumen bagian 6.2 dan skenario uji mencantumkan "menghapus listing". Keputusannya: hapus boleh permanen, tapi riwayat pesanan harus tetap ada.
Kenyataan skema: `order_items.product_id` dan `order_items.variant_id` dua-duanya **ON DELETE CASCADE**. Tabel itu juga tidak menyimpan nama produk.
Jadi dua hal itu **tidak bisa berlaku bersamaan** dengan `DELETE` biasa. Menghapus produk pasti ikut menghapus baris pesanan.
**DIPUTUSKAN 28 Des 2026: pakai soft delete (Pilihan 1).** Produk tidak pernah benar-benar dihapus. Ada kolom `is_active` untuk tombol aktif dan nonaktif, serta `deleted_at` untuk hapus. Rinciannya di `MuazaGo_3B3E_Rencana.md`. Perbandingan ketiga pilihan tetap disimpan di Bagian E sebagai bahan laporan.

### A10. `order_items` tidak menyimpan seller
Dokumen bagian 8.3 meminta komisi dihitung per order item beserta seller pemiliknya. Tabel itu tidak punya kolom toko atau seller, jadi harus lewat join `order_items` → `products` → `stores`.
**Saran:** tulis jalur join ini di bagian 11 supaya tidak ada yang membuat kolom baru tanpa perlu.

### A11. Rencana pengujian hanya menguji tampilan
Bagian 14 semuanya skenario klik: "Buyer menekan tombol Sell Now", "Seller menambahkan produk valid".
Pengujian yang sedang berjalan justru di level backend, lewat request langsung, karena tampilannya memang belum ada. Uji ini membuktikan hal yang tidak bisa dibuktikan uji tampilan, misalnya server tetap menolak walaupun `store_id` dikirim paksa.
**Saran:** pecah bagian 14 jadi dua lapis. Lapis 1 uji backend (yang sudah berjalan), lapis 2 uji tampilan (nanti). Jangan hapus yang sudah lulus.

### A12. Penomoran ganda
Ada dua subbagian bernomor **4.6**: "My Profile dan Logout" dan "Menu Admin yang Tidak Dikembangkan".
**Saran:** ubah yang kedua jadi 4.7, dan geser "Referensi Visual Menu Admin" jadi 4.8.

### A13. Aturan yang sudah diputuskan tapi belum masuk dokumen
- Pelamar yang ditolak boleh mendaftar lagi, tapi hanya satu pengajuan Pending dalam satu waktu. Bagian 11 masih menulis "sesuai aturan bisnis yang ditetapkan", terlalu kabur.
- Seller lama Autentic Fashion dihitung sebagai Approved.
- Pembeli masuk lewat magic link tanpa password, admin masuk dengan email dan password. Ini sama sekali belum disebut, padahal memengaruhi Tahap 3 dan 4.
- Kolom nomor resi di pesanan sifatnya opsional.
- Target: stok berkurang sekali saat status Paid, dalam satu transaksi bersama perubahan status.

---

## B. Hasil pemeriksaan skema (28 Des 2026)

### B1. Tidak ada tabel `seller_applications`
`SHOW TABLES LIKE '%application%'` kosong. Data pengajuan ternyata **menyatu di tabel `stores`**: kolom `approval_status` (default Pending), `approved_by`, `approved_at`, dan `rejection_reason`.

Rancangan ini punya dua akibat yang perlu disadari:
- Kolom `user_id` di `stores` bersifat **UNIQUE**, jadi satu akun hanya bisa punya satu toko. Aturan "satu pengajuan Pending dalam satu waktu" otomatis terjaga oleh struktur, tidak perlu kode tambahan.
- Tapi mendaftar ulang setelah ditolak berarti **menimpa baris yang sama**. Riwayat penolakan sebelumnya hilang, hanya satu `rejection_reason` terakhir yang tersimpan.

**Saran:** ganti nama entitas `seller_applications` di bagian 11 dokumen menjadi penjelasan bahwa pengajuan disimpan di `stores`. Kalau riwayat penolakan dibutuhkan, baru buat tabel log terpisah.

### B2. `stores` belum mendukung data pendaftaran di dokumen
Kolom yang ada: `id`, `user_id`, `store_name`, `store_username`, `created_at`, `updated_at`, `approval_status`, `show_sold_items`, `approved_by`, `approved_at`, `rejection_reason`.

| Data yang diminta dokumen (bagian 5.2) | Status |
|---|---|
| Shop Display Name | Ada (`store_name`) |
| Shop URL Handle | Ada (`store_username`, UNIQUE) |
| Shop Country | **Tidak ada** |
| Street Address, City, State, Postal Code | **Tidak ada** |
| Shop Description | **Tidak ada** |
| Contact Phone Number | **Tidak ada** |

**Saran:** Tahap 3 butuh migration untuk kolom-kolom ini. Kalau waktu terbatas, pangkas formulir pendaftaran jadi Shop Name, URL Handle, Country, dan Description saja, lalu tulis pemangkasan itu di dokumen. Shop Country sebaiknya tetap ada karena jadi salah satu bukti karakter internasional di bagian 9.

### B3. BAHAYA: menghapus kategori ikut menghapus produk dan pesanan
`products.category_id` berelasi ke `categories` dengan **ON DELETE CASCADE**. Rantainya:

```
hapus kategori → hapus semua produk kategori itu → hapus order_items → riwayat pesanan hilang
```

Dokumen bagian 4.4 sudah benar menyarankan kategori dinonaktifkan, bukan dihapus. Masalahnya **tidak ada yang menegakkan aturan itu di database**. Satu klik hapus di menu admin bisa menghancurkan riwayat transaksi.

Rantai serupa juga berlaku lewat toko dan pengguna:
```
hapus user → hapus stores → hapus products → hapus order_items
```

**Saran:** ini lebih mendesak daripada masalah hapus produk, karena dampaknya lebih luas dan menu Categories belum dibuat. Tangani sebelum membangun Tahap 4.

### B4. `cart_items` dan `wishlists` aman
Keduanya berelasi ke `products` dengan ON DELETE CASCADE. Untuk kedua tabel ini perilaku tersebut **justru benar**: kalau produk hilang, isi keranjang dan wishlist memang harus ikut bersih. Tidak perlu diubah.

### B5. `products` tidak punya kolom status
Sudah dibahas di A7. Fitur Draft belum didukung database.

## C. Pemetaan: tahap mana yang sedang dikerjakan

Urutan di dokumen bagian 13 adalah: Tahap 3 Pendaftaran Seller → Tahap 4 Admin → Tahap 5 Seller.
Urutan yang sebenarnya dijalankan **tidak begitu**. Yang dikerjakan duluan adalah Tahap 5, khususnya Listings, dan baru bagian backend-nya.

| Tahap dokumen | Bagian | Status sebenarnya |
|---|---|---|
| Tahap 1 Pemeriksaan proyek | Struktur, routes, database | Sebagian jalan, skema diperiksa saat dibutuhkan |
| Tahap 2 Perancangan | Use case, activity, ERD | Dokumen proses bisnis ada; ERD belum dikonfirmasi |
| Tahap 3 Pendaftaran seller | Sell Now sampai status Pending | **Belum** |
| Tahap 4 Admin | Dashboard sampai Commission | **Belum** |
| Tahap 5 Seller — Listings | Tambah, lihat, ubah, hapus, foto | **Sedang dikerjakan**, backend saja |
| Tahap 5 Seller — lainnya | Dashboard, Orders, Shop Profile | Belum |
| Tahap 6 Integrasi | Termasuk komisi dan snapshot | Belum |
| Tahap 7 Pengujian | Uji tampilan | Belum; uji backend sudah berjalan |

Rincian Listings:

| Sub-tahap | Isi | Status |
|---|---|---|
| 3B.2 | Penataan stok dan varian | Lulus |
| 3B.3A | Daftar dan detail produk | Lulus |
| 3B.3B | Tambah produk dan foto | Lulus |
| 3B.3C | Edit produk | Lulus |
| 3B.3D | Kelola foto | Kode siap, belum diuji |
| Berikutnya | Hapus atau nonaktifkan produk | Menunggu keputusan A9 |
| Setelahnya | Form dan halaman Listings | Belum |

**Catatan untuk laporan:** urutan yang menyimpang ini wajar dan bisa dijelaskan, asal ditulis alasannya, bukan dibiarkan terlihat seperti tidak mengikuti rencana. Alasannya: modul produk adalah inti yang dipakai hampir semua modul lain, aturan stok dan kepemilikannya paling rumit, dan pengamanannya harus dipastikan di server sebelum ada form yang bisa dilewati.

**Saran konkret:** tambahkan satu subbagian baru di dokumen, misalnya 13.0 "Urutan pelaksanaan aktual", yang menjelaskan bahwa Tahap 5 Listings dikerjakan lebih dulu dan kenapa.

---

## D. Yang sudah sesuai, tidak perlu diubah

- Dasar perhitungan komisi: harga item saja, tanpa ongkir. Sesuai.
- Hanya pesanan Completed yang dihitung komisi final. Sesuai.
- Snapshot tarif komisi per item pesanan. Sesuai, tinggal kolomnya belum dibuat.
- Menu admin 6 item dan menu seller 4 item. Sesuai.
- Seller hanya boleh menyentuh data tokonya sendiri. Sesuai, dan sudah terbukti lewat uji 404 di 3B.3A dan 3B.3C.
- Validasi di backend dan CSRF. Sesuai, sudah terpasang dan diuji dengan `filter:check`.
- Harga dalam USD. Sesuai dengan data uji.
- Batasan scope di bagian 10. Tidak ada yang bertabrakan dengan pekerjaan sekarang.

---

## E. Tiga pilihan untuk hapus produk — plus minus

Masalahnya (dari A9): `order_items.product_id` memakai ON DELETE CASCADE dan tabel itu tidak menyimpan nama produk. Jadi menghapus produk pasti menghapus riwayat pesanan.

### Pilihan 1 — Nonaktifkan produk (soft delete)
Tambah kolom penanda di `products`, misalnya `deleted_at` atau `is_active`. Tombol hapus hanya mengisi kolom itu. Barisnya tidak pernah benar-benar hilang.

**Plus**
- Riwayat pesanan utuh, nama dan harga produk tetap bisa ditampilkan.
- Seller tetap merasa produknya "terhapus", tidak ada penolakan yang membingungkan.
- Bisa dibatalkan kalau salah hapus.
- Pola yang lazim dipakai marketplace sungguhan, enak dijelaskan di laporan.

**Minus**
- **Setiap query yang menampilkan produk harus ditambah filter.** Katalog publik, detail produk, pencarian, daftar Listings seller, keranjang, wishlist, dashboard. Satu saja terlewat, produk yang sudah dihapus muncul lagi.
- Butuh migration.
- Data menumpuk, walau untuk skala PKL tidak masalah.
- `store_username` dan nama produk tetap terpakai, jadi tidak bisa dipakai ulang kalau ada aturan unik.

**Perkiraan kerja:** sedang. Migration kecil, tapi harus menyisir banyak query.

### Pilihan 2 — Tolak hapus kalau produk sudah pernah dipesan
Sebelum menghapus, hitung dulu di `order_items`. Kalau ada, tolak dengan 422 dan pesan jelas.

**Plus**
- Paling cepat dibuat. Satu query hitung, tanpa migration sama sekali.
- Tidak menyentuh query yang sudah ada, jadi risikonya paling kecil.
- Riwayat pesanan dijamin aman.
- Produk yang belum pernah laku tetap bisa dihapus bersih, termasuk fotonya.

**Minus**
- **Seller tidak punya jalan keluar.** Produk yang pernah laku sekali akan menempel selamanya di daftar Listings.
- Terasa seperti sistem belum selesai dibuat, dan kemungkinan besar ditanya pembimbing.
- Cepat atau lambat tetap butuh cara menyembunyikan produk lama, jadi akhirnya kembali ke Pilihan 1.

**Perkiraan kerja:** paling ringan.

### Pilihan 3 — Simpan snapshot di `order_items` lalu ubah relasinya
Tambah kolom `product_name` dan `product_price` di `order_items`, isi saat pesanan dibuat, lalu ubah relasi `product_id` dari CASCADE menjadi SET NULL atau RESTRICT.

**Plus**
- Paling benar secara data. Riwayat pesanan berdiri sendiri, tidak bergantung pada produk yang masih ada.
- Nama dan harga pada nota lama tidak ikut berubah kalau seller mengganti nama atau harga produk. Ini masalah nyata yang tiga pilihan lain tidak selesaikan.
- Produk benar-benar bisa dihapus bersih beserta fotonya.
- Nilainya bagus untuk laporan, karena menunjukkan pemahaman soal snapshot data transaksi.

**Minus**
- Paling berat. Butuh migration, mengubah foreign key yang sudah ada, dan menyesuaikan proses checkout agar mengisi kolom baru.
- Mengubah foreign key pada tabel berisi data perlu hati-hati, dan harus ada backup.
- Perlu mengisi kolom baru untuk pesanan yang sudah ada (backfill), kalau mau rapi.
- Checkout belum disesuaikan dengan aturan stok baru, jadi akan ada dua perubahan sekaligus di modul yang sama.
- Tetap tidak menyelesaikan masalah daftar Listings yang penuh, karena produk terhapus memang hilang.

**Perkiraan kerja:** paling berat, dan menyentuh modul checkout yang belum diuji.

### Perbandingan singkat

| | Pilihan 1 | Pilihan 2 | Pilihan 3 |
|---|---|---|---|
| Butuh migration | Ya, ringan | Tidak | Ya, berat |
| Menyentuh checkout | Tidak | Tidak | Ya |
| Riwayat pesanan aman | Ya | Ya | Ya |
| Nama di nota lama tidak berubah | Tidak | Tidak | Ya |
| Seller bisa membersihkan daftar | Ya | Tidak | Ya |
| Risiko salah | Sedang, banyak query | Rendah | Tinggi |

### Saran saya

**Gabungkan Pilihan 2 dan Pilihan 1**, dikerjakan dua langkah:

1. **Sekarang:** pasang Pilihan 2. Produk yang belum pernah dipesan boleh dihapus permanen beserta fotonya. Yang sudah pernah dipesan ditolak. Ini cepat, aman, dan bisa langsung diuji dengan pola uji yang sudah berjalan.
2. **Setelah itu:** tambahkan Pilihan 1 sebagai jalan keluarnya. Produk yang tidak bisa dihapus bisa dinonaktifkan supaya hilang dari katalog dan daftar Listings.

Alasannya: keduanya berdiri sendiri, jadi langkah 1 tetap berguna walaupun langkah 2 tidak sempat dikerjakan. Dan keduanya tidak menyentuh checkout, yang belum siap.

Pilihan 3 saya sarankan ditunda. Masalah yang dipecahkannya (nama di nota lama ikut berubah) memang nyata, tapi bisa dicatat di laporan sebagai saran pengembangan di BAB V, tanpa harus dikerjakan sekarang.

Ini pendapat saya, bukan satu-satunya jawaban benar. Kalau pembimbingmu lebih menekankan kerapian struktur data, Pilihan 3 punya alasan kuat.
