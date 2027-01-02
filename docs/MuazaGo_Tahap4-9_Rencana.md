# MuazaGo: rencana tahap 4 sampai 9

Disusun 29 Desember 2026 dari pemeriksaan kode dan database, diperbarui di hari yang sama setelah diskusi keputusan. Belum ada kode yang ditulis.
Status dan hasil uji dicatat di `MuazaGo_Tahap4-9_Progress.md`. Kalau bertentangan dengan `CLAUDE.md`, `CLAUDE.md` yang menang.

## 1. Ringkasan

### Urutan pengerjaan
Nomor tahap mengikuti dokumen v2, tetapi tahap 7 dipecah. Alasannya: pesanan baru bisa dikirim dan selesai setelah dibayar, sedangkan pembayaran ada di tahap 8.

| Urutan | Tahap | Isi | Migration |
|---|---|---|---|
| 1 | 4.0 | Perbaikan kecil yang sudah ketahuan | Tidak |
| 2 | 4 | Halaman dan form Listings seller | Tidak |
| 3 | 5 | Pendaftaran seller | Ya |
| 4 | 6 | Menu admin, tanpa komisi | Ya, kalau K5 disetujui |
| 5 | 7A | Seller menyetujui pesanan dan mengisi ongkir | Ya, kalau K7 disetujui (kolom alasan) |
| 6 | 8 | Stok dan pembayaran | Ya (tarif komisi) |
| 7 | 7B | Pengiriman, resi, dan pesanan selesai | Ya |
| 8 | 7C | Komisi, termasuk menu Commission admin | Ya |
| 9 | 7D | Dashboard dan Shop Profile seller | Tidak |
| 10 | 9 | Pengujian menyeluruh | Tidak |

Dashboard dan Shop Profile seller ada di rancangan menu v2, tetapi belum masuk tahap mana pun. Di sini ditempatkan di 7D.

### Yang ternyata sudah ada
Beberapa bagian sudah punya backend, jadi tidak dimulai dari nol.

| Bagian | Sudah ada | Belum ada |
|---|---|---|
| Pendaftaran seller | `SellerApplicationController`: cek status, daftar, dan daftar ulang | Halaman, CSRF, kolom tambahan |
| Admin | `SellerApprovalController`: daftar Pending, detail, approve, reject, dan catatan di `approval_logs` | Halaman, login password, CSRF, menu lain |
| Pembayaran | `OrderController::pay()` (simulasi) | Route dan pengurangan stok |
| Kartu utama | `ProfileController::setDefaultCard()` | Route |
| Pesanan | Kolom `orders.shipping_cost`, pembatalan oleh pembeli | Semua aksi seller, kolom resi |

Semuanya dibaca dari kode. Belum diuji ulang di pemeriksaan ini.

## 2. Daftar masalah

Tingkat: **Tinggi** bisa merusak data atau keamanan, **Sedang** membuat fitur salah atau tidak jalan, **Rendah** mengganggu saja.

| No | Masalah | Lokasi | Tingkat | Diperbaiki di |
|---|---|---|---|---|
| M1 | CSRF belum aktif untuk keranjang, checkout, wishlist, profil, alamat, pembatalan pesanan, pendaftaran seller, dan persetujuan admin | `Routes.php` | Tinggi | 4.0, 5, 6 |
| M2 | Stok produk `single` tidak dicek. Batasnya selalu 99, jadi bisa dipesan melebihi stok, termasuk saat stok 0 | `CartService`, `CheckoutController::place()` | Tinggi | 8 |
| M3 | Stok tidak pernah berkurang. `pay()` hanya mengubah status dan mencatat pembayaran | `OrderController::pay()` | Tinggi | 8 |
| M4 | Pembayaran tidak bisa jalan karena route `orders/(:num)/pay` tidak ada | `Routes.php` | Sedang | 8 |
| M5 | Route `profile/cards/(:num)/default` tidak ada, padahal tombolnya ada | `Routes.php` | Rendah | 4.0 |
| M6 | Dua route foto seller tersalin ke grup `admin` | `Routes.php` | Rendah | 4.0 |
| M7 | Link produk di detail pesanan 404 kalau produknya nonaktif atau terhapus | `order/show.php` | Rendah | 4.0 |
| M8 | Seller bisa membeli produknya sendiri | Keranjang, Buy Now, checkout | Sedang | 8, menunggu K1 |
| M9 | Filter `seller` dan `admin` selalu membalas JSON. Kalau halaman dibuka di browser, pengguna yang ditolak melihat teks JSON | `SellerFilter`, `AdminFilter` | Sedang | 4, 6 |
| M10 | Token CSRF berganti setiap POST (`$regenerate = true`). Kalau respons tidak mengirim token baru, atau JavaScript tidak menyimpannya, aksi kedua di halaman yang sama ditolak 403. Berlaku untuk sisi pembeli dan seller, rinciannya di tahap 4.0b | `Config/Security.php`, `wishlist.js`, `SellerProductController::reply()` | Sedang | 4.0 (pembeli), 4 (seller) |
| M11 | Daftar produk seller belum memuat foto utama dan nama kategori | `SellerProductModel` | Rendah | 4 |
| M12 | Foto terakhir produk bisa dihapus, padahal tambah produk mewajibkan minimal 1 foto | `deleteImage()` | Rendah | 4 |
| M13 | Role akun menjadi `seller` begitu mendaftar, sebelum disetujui. Aksesnya tetap ditolak filter, tetapi role-nya tidak sesuai rancangan | `SellerApplicationController::apply()` | Sedang | 5 |
| M14 | Katalog tidak mengecek status toko. Produk dari toko yang dinonaktifkan akan tetap tampil dan bisa dibeli | `ProductModel`, `StorefrontModel`, `CartService` | Tinggi | 6 |
| M15 | Admin belum punya login password. Magic link juga berlaku untuk akun admin | `LoginController` | Tinggi | 6 |
| M16 | `auth` tidak mengecek status akun. Akun yang diblokir tetap bisa belanja sampai sesinya habis | `AuthFilter` | Sedang | 6 |
| M17 | `approval_logs` ikut terhapus kalau akun admin dihapus | Relasi database | Sedang | 6 |
| M18 | Seller tidak punya cara memproses pesanan. Tiga pesanan Pending Approval saat ini tidak bisa dilanjutkan | Belum ada controller | Sedang | 7A |
| M19 | Komentar di checkout menyebut stok berkurang saat seller menyetujui, padahal keputusannya saat Paid | `CheckoutController::place()` | Rendah | 8 |
| M20 | View login ada di folder `Auth`, tetapi dipanggil sebagai `auth/login`. Jalan di Windows, bisa gagal di server Linux | `LoginController` | Rendah | 4.0 |
| M21 | File migration pertama, `CreateEcommerceTables`, tidak ada di folder maupun riwayat git. Database tidak bisa dibuat dari nol lewat migration, misalnya di laptop lain. Sementara tertangani lewat database/schema.sql. Migration yang benar dan data awal tetap dikerjakan di tahap 9. | `app/Database/Migrations` | Sedang | 4.0f, 9 |
| M22 | Halaman toko memuat `assets/js/storefront.js`, tetapi filenya tidak ada (404). Tab Reviews dan tombol Message, Follow, serta Share toko tidak bereaksi. Pilihan Sort by baru berlaku setelah tombol cari ditekan | `app/Views/store/show.php` | Rendah | 7D |
| M23 | Menu kategori di header dan beranda ditulis langsung di view, tidak dibaca dari tabel `categories`. Kategori baru tidak muncul di sana, dan link Clothes atau Jacket kosong kalau kategorinya diganti nama | `components/header.php`, `home/partials/category.php` | Sedang | Belum ditentukan |

### Catatan M12: peninjauan ulang keputusan 3B.3D
Ini bukan temuan baru. Di tahap 3B.3D diputuskan foto terakhir boleh dihapus. Keputusan itu ditinjau ulang karena ada bukti baru: form tambah produk mewajibkan minimal 1 foto, jadi tidak konsisten kalau edit boleh menghapus semuanya. Keputusan barunya ada di K10.

### Catatan M14: tetap di tahap 6
Endpoint seller mensyaratkan toko Approved lewat `approvedStoreId()`, jadi toko Pending tidak bisa menambah produk. Yang terdampak hanya toko yang dinonaktifkan, dan fitur itu baru dibuat di tahap 6. Saat dicek 29 Desember 2026, satu-satunya toko yang tidak Approved (toko 3) tidak punya produk.

### Koreksi untuk dokumen lama
- `CLAUDE.md` dan v2 menyebut riwayat penolakan hilang saat mendaftar ulang. Kolom di `stores` memang tertimpa, tetapi alasannya juga dicatat di `approval_logs`.
- v2 membahas satu pesanan berisi produk dari beberapa seller. Di database, setiap pesanan punya satu `store_id` dan checkout membuat pesanan per toko. Jadi hak seller cukup dicek dari `orders.store_id`.

## 3. Yang perlu diputuskan

K4, K10, dan K12 sudah disetujui 29 Desember 2026, lalu K8, K13, dan K14 tanggal 2 Januari 2027. Yang lain masih berupa saran. Tidak ada lagi keputusan yang menahan tahap 4.0 dan 4.

| No | Pertanyaan | Saran atau keputusan | Sebelum tahap |
|---|---|---|---|
| K1 | Boleh seller membeli? | Boleh di toko lain, tidak boleh produknya sendiri | 8 |
| K2 | Isi form pendaftaran | Nama toko, URL toko, negara, deskripsi. Alamat dan telepon tidak dibuat | 5 |
| K3 | Status Delivered | Dihilangkan, dari Shipped langsung Completed | 7B |
| K4 | Login admin | **Disetujui.** Email dan password. Magic link ditolak untuk akun admin | 6 |
| K5 | Cara menonaktifkan seller | Kolom aktif di `stores`, bukan `users.account_status`, supaya orangnya tetap bisa berbelanja | 6 |
| K6 | Kategori bisa dinonaktifkan? | Tidak. Cukup boleh dihapus kalau kosong | 6 |
| K7 | Status saat seller menolak pesanan | Status `Rejected` dengan alasan, supaya beda dari Cancelled oleh pembeli. Halaman pesanan pembeli sudah mengenali status ini, tetapi `orders` belum punya kolom alasan | 7A |
| K8 | Kapan tarif komisi disimpan | **Disetujui.** Saat Paid, lalu dihitung sebagai komisi final saat Completed. Kolom tarifnya dibuat di tahap 8 | 8 |
| K9 | Produk dinonaktifkan setelah pesanan disetujui | Pembeli tetap boleh membayar selama stok cukup | 8 |
| K10 | Foto terakhir boleh dihapus? | **Disetujui.** Tidak boleh, minimal 1 foto per produk. Meninjau ulang keputusan 3B.3D, lihat catatan M12 | 4 |
| K11 | Pembeli boleh batal saat Awaiting Payment? | Boleh, karena stok belum berkurang | 7A |
| K12 | Produk perlu persetujuan admin satu per satu? | **Disetujui.** Tidak, produk terbit langsung. Yang dicek status tokonya, bukan produknya | 6 |
| K13 | Konsep aliran uang | **Disetujui.** Uang lewat MuazaGo dulu, diteruskan ke seller setelah Completed dipotong komisi, ongkir utuh untuk seller. Bukan split payment. Di sistem hanya simulasi: dihitung dan dicatat, tanpa saldo, transfer, atau data rekening seller | 7C |
| K14 | Mata uang | **Disetujui.** USD saja, tanpa konversi. QRIS dibiarkan dulu, ditinjau lagi di tahap 8 karena QRIS asli memakai rupiah | 8 |

## 4. Aturan untuk semua tahap
- Satu file dulu, tunjukkan diff, lalu berhenti sebelum lanjut.
- Uji negatif dulu, baru uji positif. Uji yang mengubah data dijalankan di salinan database.
- Backup database sebelum migration. Rollback juga diuji.
- `OrderController` tidak boleh menyaring produk nonaktif atau terhapus.
- Antarmuka berbahasa Inggris dan memakai component serta variabel warna yang sudah ada. Halaman pembeli memakai header marketplace, halaman seller memakai kerangka sendiri (bagian 6).
- Semua data dari pengguna ditampilkan dengan `esc()`. Di JavaScript memakai `textContent`, bukan `innerHTML`.

---

## 5. Tahap 4.0: perbaikan kecil

| Langkah | Isi | Masalah |
|---|---|---|
| 4.0a | Hapus dua route foto dari grup `admin` | M6 |
| 4.0b | Bereskan pembaruan token di sisi pembeli, **baru** pasang filter `csrf` di keranjang, checkout, wishlist, profil, alamat, dan pembatalan pesanan | M1, M10 |
| 4.0c | Tambah route `profile/cards/(:num)/default` | M5 |
| 4.0d | Nama produk di detail pesanan jadi teks biasa kalau produknya tidak tersedia. `OrderController` hanya menambah kolom yang dibaca, **bukan** filter | M7 |
| 4.0e | Samakan nama folder view login | M20 |
| 4.0f | Export struktur database ke `database/schema.sql`. **Selesai**, dikerjakan manual: 21 `CREATE TABLE`, nol `INSERT`. Lolos uji impor | M21 |

### Rincian 4.0b
Dua bagian, dikerjakan berurutan:
1. **Token.** Setiap respons JSON mengirim token baru, dan JavaScript di halaman menyimpannya, termasuk saat aksinya ditolak.
2. **Filter.** Pasang `csrf` di route setelah bagian 1 selesai.

Hasil membaca kode sisi pembeli (belum diuji dengan filter terpasang):

| Bagian | Kondisi |
|---|---|
| Respons `CartController`, `WishlistController`, dan penolakan login di `AuthFilter` | Sudah mengirim `csrfHash` |
| `cart/index.php`, `wishlist/index.php`, `cart-actions.js` | Sudah menyimpan token baru, termasuk saat ditolak |
| `wishlist.js` | **Perlu diperbaiki.** Token hanya disimpan kalau aksinya berhasil. Setelah satu penolakan, aksi berikutnya kena 403 |
| Dua aksi hampir bersamaan, atau halaman terbuka di dua tab | **Berisiko.** Permintaan kedua memakai token lama dan ditolak 403. Minimal harus muncul pesan untuk memuat ulang halaman |

### Catatan 4.0f
Export pertama tersimpan sebagai UTF-16 karena memakai `>` di PowerShell, dan ditolak MySQL. Export ulang memakai `--result-file`, dan hasilnya lolos uji impor dengan struktur sama seperti database asli. Pakai cara ini juga untuk export berikutnya, dan ekspor ulang setiap kali ada migration baru.

Route `orders/(:num)/pay` **sengaja tidak ditambahkan di sini**. Kalau dibuka sebelum tahap 8, pesanan bisa dibayar tanpa mengurangi stok.

### Uji
| No | Jenis | Uji | Target |
|---|---|---|---|
| 1 | Negatif | POST ke tiap route di 4.0b tanpa token | 403, data tetap |
| 2 | Negatif | POST foto lewat alamat `admin/products/...` | 404 |
| 3 | Negatif | Jadikan utama kartu milik user lain | Kartu user lain tidak berubah |
| 4 | Negatif | Wishlist ditolak server (produk nonaktif), lalu aksi lain di halaman yang sama | Aksi kedua berhasil, bukan 403 |
| 5 | Negatif | Aksi dari tab lama setelah tab lain mengirim POST | 403, data tetap, ada pesan untuk memuat ulang |
| 6 | Negatif | Dua tombol wishlist diklik hampir bersamaan | Tidak ada yang gagal diam-diam |
| 7 | Positif | Tambah, ubah, dan hapus isi keranjang berturut-turut tanpa memuat ulang halaman | Semua berhasil |
| 8 | Positif | Tambah lalu lepas wishlist, lalu tambah ke keranjang, di halaman yang sama | Semua berhasil |
| 9 | Positif | Wishlist, alamat, profil, checkout, dan batal pesanan lewat browser | Semua tetap jalan |
| 10 | Positif | Ganti kartu utama | Kartu utama berpindah |
| 11 | Positif | Buka pesanan 4 (produk 6 terhapus) | Nama produk tampil, tidak ada link mati |
| 12 | Positif | Buka halaman login | Tampil |
| 13 | Positif | Impor `database/schema.sql` ke database kosong | 21 tabel, 7 relasi RESTRICT dan 13 CASCADE |

---

## 6. Tahap 4: halaman dan form Listings seller

### Tujuan
Seller bisa mengelola produk lewat browser. Aturan produknya sudah ada di server, jadi form hanya memanggil endpoint yang sudah lulus uji.

### Halaman
| Alamat | Isi |
|---|---|
| `GET seller/listings` | Tabel produk, pencarian, filter Active/Inactive, tombol aksi |
| `GET seller/listings/new` | Form tambah |
| `GET seller/listings/(:num)/edit` | Form edit dan kelola foto |

Alamat `seller/products` tetap untuk data JSON. Halaman memakai alamat lain supaya uji lama tidak rusak.

### File
| File | Perubahan |
|---|---|
| `app/Config/Routes.php` | Tiga route halaman |
| `app/Controllers/Seller/SellerListingController.php` | Baru, hanya menampilkan halaman |
| `app/Filters/SellerFilter.php` | Halaman yang dibuka di browser dialihkan dengan pesan. Permintaan data tetap dibalas JSON |
| `app/Controllers/Seller/SellerProductController.php` | Balasan menyertakan token CSRF baru. Hapus foto terakhir ditolak (K10) |
| `app/Models/SellerProductModel.php` | Tambah nama kategori dan foto utama |
| `app/Views/seller/` | Baru: kerangka halaman, daftar, dan form |
| `public/assets/css/seller.css`, `public/assets/js/seller-listings.js` | Baru |
| `app/Views/components/seller-sidebar.php`, `seller-topbar.php` | Baru: kerangka halaman seller |
| `app/Views/components/account-menu.php`, `page-scripts.php` | Baru, dipindah dari `header.php`: menu akun, skrip dropdown, dan kunci form. Dipakai bersama marketplace dan seller |
| `app/Views/components/header.php` | Memanggil dua component bersama itu. Link Shop Manager untuk seller ada di `account-menu.php` |

### Langkah
| Langkah | Isi | Selesai kalau |
|---|---|---|
| 4.1 | Kerangka halaman terpisah, menu seller, dan penolakan akses | Seller bisa membuka halaman, akun lain ditolak dengan rapi |
| 4.2 | Daftar produk | Produk, stok, dan status sesuai database |
| 4.3 | Form tambah | Produk `single` dan `variant` tersimpan |
| 4.4 | Form edit | Data berubah, kondisi, tipe, dan nama ukuran lama terkunci |
| 4.5 | Kelola foto | Tambah dan hapus foto jalan |
| 4.6 | Aktif/nonaktif dan hapus | Status berubah, hapus meminta konfirmasi |
| 4.7 | Uji menyeluruh | Semua uji di bawah lulus |

Menu yang belum dibuat (Dashboard, Orders & Delivery, Shop Profile) tidak ditampilkan dulu supaya tidak ada link mati.

### Tampilan terpisah (disetujui 30 Des 2026)
Acuannya tangkapan layar halaman seller versi dev MuazaGo.
- Halaman seller tidak memakai header, menu kategori, dan footer marketplace. Aplikasi, login, dan alamatnya tetap satu, tanpa subdomain.
- Sidebar kiri setinggi layar: nama toko, View my shop, menu, dan **Back to MuazaGo** di paling bawah. Di layar kecil dibuka-tutup lewat tombol Menu.
- Bar atas: judul halaman dan menu akun (My Profile, Sign Out).
- **Back to MuazaGo** hanya pindah halaman, akun tetap login. **Sign Out** mengakhiri sesi, dan hanya ada di menu akun supaya tidak tertukar.
- Halaman penolakan tetap memakai header marketplace, karena yang melihatnya bukan seller aktif.
- Halaman seller berikutnya (7A, 7B, 7D) memakai kerangka ini. Halaman admin (6.2) bisa memakai pola yang sama.

### Yang dipakai dan dilewati dari acuan
- Dipakai: menu Listings, Orders & Delivery (7A), Dashboard (7D). Settings diganti Shop Profile (7D).
- Form memakai tiga bagian: Photos, Item Details, Price & Stock.
- Dilewati: Save draft (digantikan aktif/nonaktif), video, tags, brand, item specifics, varian selain ukuran, size chart, custom options, SKU, offers, discount, return policy, ongkir per wilayah, pencarian menu, dan mode gelap.

### Perilaku form
- Memilih Preloved mengunci tipe ke `single`. Pilihan kondisi dan tipe menentukan apakah yang muncul kolom stok atau daftar ukuran.
- Tombol simpan terkunci selama proses, supaya klik dua kali tidak membuat dua produk.
- Kalau server menolak, pesannya tampil dan isian tidak hilang.
- Foto diperiksa di browser untuk jumlah, tipe, dan ukuran. Pemeriksaan server tetap yang menentukan.
- Pesan konfirmasi hapus menyebut bahwa produk tidak bisa dikembalikan.

### Uji negatif
| No | Uji | Target |
|---|---|---|
| 1 | Buka halaman tanpa login | Diarahkan ke login, lalu kembali ke halaman tujuan |
| 2 | Pembeli membuka halaman seller | Ditolak dengan halaman biasa, bukan teks JSON |
| 3 | Seller dengan toko Pending atau Rejected | Ditolak, statusnya dijelaskan |
| 4 | Buka edit produk 1 (toko lain) | 404 |
| 5 | Buka edit produk 6 (terhapus) | 404 |
| 6 | Simpan tanpa nama, harga 0, atau stok negatif | Pesan tampil, tidak ada produk baru |
| 7 | Tambah tanpa foto, 6 foto, file bukan gambar, atau lebih dari 2 MiB | Ditolak, tidak ada file tersisa |
| 8 | Ukuran sama dua kali | Ditolak |
| 9 | Nama produk berisi `<script>` | Tampil sebagai teks, tidak dijalankan |
| 10 | Klik simpan dua kali cepat | Hanya satu produk |
| 11 | Hapus foto terakhir | 422, foto tetap 1 |
| 12 | Batalkan konfirmasi hapus | Produk tetap ada |

### Uji positif
| No | Uji | Target |
|---|---|---|
| 13 | Daftar produk | Produk 7 dan 8 tampil, stok 8 dan 3, produk 6 tidak ada |
| 14 | Tambah produk `single` dan `variant` | Tersimpan, tampil di daftar dan katalog |
| 15 | Edit nama, harga, kategori, dan stok | Berubah di database dan katalog |
| 16 | Tambah ukuran baru | Bertambah, ID ukuran lama tetap |
| 17 | Tambah lalu hapus foto tanpa memuat ulang halaman | Keduanya berhasil (bukti M10 sisi seller beres) |
| 18 | Nonaktifkan, aktifkan, lalu hapus | Sesuai aturan 3B.3E |
| 19 | Jalankan ulang uji 3B.3E | Tetap lulus |
| 20 | Tampilan ponsel dan keyboard | Bisa dipakai, setiap isian punya label |

---

## 7. Tahap 5: pendaftaran seller

### Pekerjaan
| Langkah | Isi | Masalah |
|---|---|---|
| 5.1 | Migration kolom `country` dan `description` di `stores`, sesuai K2 | |
| 5.2 | `apply()` memvalidasi kolom baru. Role baru diubah ke `seller` saat disetujui admin | M13 |
| 5.3 | Pasang `csrf` di `POST seller/application` | M1 |
| 5.4 | Halaman form dan status pengajuan | |
| 5.5 | Tampilkan tombol Sell Now. Link-nya sudah ada di `account-menu.php`, tetapi disembunyikan | |

Catatan 5.2: perubahan role menyentuh `apply()` dan `approve()`. Akun yang tokonya sekarang Rejected sudah ber-role seller, jadi perlu diputuskan mau dikembalikan ke buyer atau dibiarkan.

### Uji
| No | Jenis | Uji | Target |
|---|---|---|---|
| 1 | Negatif | Buka form tanpa login | Diarahkan ke login |
| 2 | Negatif | Data kosong atau URL toko tidak valid | 422, tidak ada toko baru |
| 3 | Negatif | URL toko sudah dipakai | 409 |
| 4 | Negatif | Mendaftar saat Pending atau Approved | 409 |
| 5 | Negatif | Akun admin mendaftar | 403 |
| 6 | Negatif | Kirim `approval_status=Approved` | Diabaikan, tetap Pending |
| 7 | Negatif | Kirim tanpa token | 403 |
| 8 | Negatif | Buka Listings saat masih Pending | Ditolak |
| 9 | Positif | Pembeli mendaftar | Tersimpan Pending, role masih buyer |
| 10 | Positif | Seller yang ditolak mendaftar ulang | Pending lagi, alasan lama masih ada di `approval_logs` |
| 11 | Positif | Migration lalu rollback | Data toko lama tetap |

---

## 8. Tahap 6: menu admin

### Pekerjaan
| Langkah | Isi | Masalah |
|---|---|---|
| 6.1 | Login admin dengan password, pembatasan percobaan, magic link ditolak untuk admin | M15 |
| 6.2 | Kerangka halaman admin (pola halaman seller), `AdminFilter` untuk halaman, dan `csrf` | M9, M1 |
| 6.3 | Seller Applications: daftar, detail, setujui, tolak | |
| 6.4 | Seller Management: daftar, cari, aktifkan, nonaktifkan | |
| 6.5 | Produk toko yang tidak aktif disembunyikan dari pembeli, dan ditolak di keranjang serta checkout. `AuthFilter` mengecek status akun | M14, M16 |
| 6.6 | Categories: lihat, tambah, ubah, hapus kalau kosong | |
| 6.7 | Dashboard dan My Profile | |
| 6.8 | Relasi `approval_logs.acted_by` menjadi RESTRICT | M17 |

- Commission Management dikerjakan di 7C karena tabelnya belum ada.
- Sebelum 6.1, pastikan admin punya password yang diketahui. Kalau belum, dibuat lewat perintah di terminal. Password tidak ditulis di kode atau dokumen.
- Di 6.5, `OrderController` tetap tidak difilter.
- Hitungan produk per kategori harus menyertakan produk soft delete.

### Uji
| No | Jenis | Uji | Target |
|---|---|---|---|
| 1 | Negatif | Pembeli dan seller membuka halaman admin | Ditolak |
| 2 | Negatif | Password salah berulang kali | Ditolak, lalu dibatasi sementara |
| 3 | Negatif | Admin meminta magic link | Tidak bisa masuk. Pesannya tidak membocorkan bahwa akun itu admin |
| 4 | Negatif | Setujui pengajuan yang sudah diputuskan | 409 |
| 5 | Negatif | Tolak tanpa alasan | 422 |
| 6 | Negatif | Hapus kategori yang dipakai, termasuk yang isinya hanya produk terhapus | Ditolak dengan pesan jelas |
| 7 | Negatif | Kategori kosong namanya atau sudah ada | 422 |
| 8 | Negatif | Checkout produk dari toko yang dinonaktifkan | Ditolak, pesanan baru 0 |
| 9 | Positif | Setujui dan tolak pengajuan | Status berubah, tercatat di `approval_logs` |
| 10 | Positif | Nonaktifkan seller | Produk hilang dari katalog, akses seller ditolak, riwayat pesanan tetap utuh |
| 11 | Positif | Aktifkan kembali | Semua kembali |
| 12 | Positif | Tambah, ubah, dan hapus kategori kosong | Berhasil |
| 13 | Positif | Angka dashboard | Sama dengan hitungan database |

---

## 9. Tahap 7A: seller menyetujui pesanan

### Pekerjaan
| Langkah | Isi |
|---|---|
| 7A.1 | Daftar dan detail pesanan toko sendiri |
| 7A.2 | Setujui dan isi ongkir: Pending Approval ke Awaiting Payment |
| 7A.3 | Tolak dengan alasan, sesuai K7 |
| 7A.4 | Pembeli boleh batal saat Awaiting Payment, sesuai K11 |
| 7A.5 | Halaman Orders & Delivery |

Stok dicek saat disetujui, tetapi **belum dikurangi**. Status hanya berubah kalau status sebelumnya masih sesuai, supaya dua aksi bersamaan tidak saling menimpa.

### Uji
| No | Jenis | Uji | Target |
|---|---|---|---|
| 1 | Negatif | Buka atau setujui pesanan toko lain | 404, data tetap |
| 2 | Negatif | Ongkir kosong, negatif, atau bukan angka | 422 |
| 3 | Negatif | Setujui dua kali | Yang kedua ditolak |
| 4 | Negatif | Setujui pesanan yang sudah dibatalkan | Ditolak |
| 5 | Negatif | Setujui saat stok kurang | Ditolak dengan pesan jelas |
| 6 | Positif | Setujui dengan ongkir, termasuk ongkir 0 | Awaiting Payment, ongkir tersimpan, stok tetap |
| 7 | Positif | Tolak pesanan | Status dan alasan terlihat pembeli |
| 8 | Positif | Pesanan berisi produk terhapus | Nama tetap tampil di sisi seller |

---

## 10. Tahap 8: stok dan pembayaran

### Pekerjaan
| Langkah | Isi | Masalah |
|---|---|---|
| 8.1 | `CartService` membaca stok asli: `products.stock` untuk `single`, `product_variants.quantity` untuk `variant` | M2 |
| 8.2 | Halaman detail, katalog, keranjang, dan checkout menampilkan stok yang benar dan Sold Out | M2 |
| 8.3 | `place()` mengecek stok `single` | M2, M19 |
| 8.4 | `pay()` mengurangi stok dalam transaksi yang sama dengan perubahan status | M3 |
| 8.5 | Tolak pembelian produk sendiri, sesuai K1 | M8 |
| 8.6 | Migration tabel `commission_settings` (isi awal 10%) dan kolom `commission_rate` di `order_items`. `pay()` menyimpan tarif yang berlaku ke setiap item, dalam transaksi yang sama | K8 |
| 8.7 | Terakhir: tambah route `pay` dengan filter `csrf` | M4 |

Tarif disimpan di tahap ini, bukan 7C, supaya pesanan yang dibayar sebelum 7C selesai tetap punya tarif.

Stok dikurangi dengan syarat stoknya masih cukup. Kalau salah satu item kurang, seluruh pembayaran dibatalkan: status tetap Awaiting Payment, tidak ada baris di `payments`, dan stok semua item tetap. Baris stok dikunci dengan urutan yang sama untuk mengurangi risiko dua transaksi saling menunggu.

### Uji
| No | Jenis | Uji | Target |
|---|---|---|---|
| 1 | Negatif | Masukkan `single` melebihi stok | 422 |
| 2 | Negatif | Beli produk `single` dengan stok 0 | Ditolak, tampil Sold Out |
| 3 | Negatif | Bayar pesanan orang lain | 404 |
| 4 | Negatif | Bayar sebelum disetujui | Ditolak |
| 5 | Negatif | Bayar tanpa token | 403 |
| 6 | Negatif | Bayar dua kali bersamaan | Satu berhasil, satu baris `payments`, stok berkurang sekali |
| 7 | Negatif | Dua pembeli berebut satu unit terakhir | Satu berhasil, satu ditolak, stok 0 dan tidak minus |
| 8 | Negatif | Pesanan dua item, satu stoknya kurang | Semua dibatalkan |
| 9 | Negatif | Seller membeli produknya sendiri lewat keranjang dan Buy Now | Ditolak, kalau K1 disetujui |
| 10 | Positif | Bayar produk `single` | Paid, stok `products` berkurang sesuai jumlah |
| 11 | Positif | Bayar produk `variant` | Hanya ukuran yang dibeli yang berkurang |
| 12 | Positif | Jumlah bayar | Harga item ditambah ongkir |
| 13 | Positif | Bayar pesanan dua item saat tarif 10% | `commission_rate` 10 tersimpan di kedua item |
| 14 | Positif | Migration, rollback, lalu migrate lagi | Tabel dan kolom tarif hilang lalu ada lagi, `order_items` lama tetap, tarif awal 10% |

---

## 11. Tahap 7B: pengiriman

### Pekerjaan
Migration kolom nomor resi di `orders` (teks, boleh kosong). Seller mengubah Paid ke Shipped, pembeli mengubah Shipped ke Completed.

### Uji
| No | Jenis | Uji | Target |
|---|---|---|---|
| 1 | Negatif | Kirim pesanan yang belum dibayar | Ditolak |
| 2 | Negatif | Kirim pesanan toko lain | 404 |
| 3 | Negatif | Pembeli lain menekan pesanan diterima | 404 |
| 4 | Negatif | Seller menyelesaikan pesanan sendiri | Ditolak |
| 5 | Positif | Kirim dengan dan tanpa resi | Shipped, resi terlihat pembeli |
| 6 | Positif | Pembeli konfirmasi | Completed, stok tidak berubah lagi |
| 7 | Positif | Migration, rollback, lalu migrate lagi | Kolom resi hilang lalu ada lagi, jumlah dan status pesanan tetap |

---

## 12. Tahap 7C: komisi

### Pekerjaan
- Tabel `commission_settings` (tarif, tanggal mulai, admin yang mengubah) dan kolom `commission_rate` sudah dibuat di 8.6.
- Migration kolom `commission_amount` dan `seller_earnings` di `order_items`, boleh kosong untuk pesanan lama.
- Kedua kolom diisi saat pesanan Completed, dari tarif yang tersimpan di item. Pesanan yang sudah Completed sebelum 7C dihitung juga dari tarifnya.
- Menu Commission admin: Settings dan Transactions.
- Sebelum menulis kode, tetapkan aturan pembulatan ke dua angka desimal.

### Uji
| No | Jenis | Uji | Target |
|---|---|---|---|
| 1 | Negatif | Selain admin mengubah tarif | Ditolak |
| 2 | Negatif | Tarif di bawah 0 atau di atas 100 | 422 |
| 3 | Negatif | Pesanan belum Completed atau dibatalkan | Tidak masuk komisi final |
| 4 | Negatif | Seller melihat komisi toko lain | Ditolak |
| 5 | Positif | Item USD 100, tarif 10% | Komisi 10, Seller Earnings 90 |
| 6 | Positif | Ongkir USD 20 | Tidak ikut dihitung |
| 7 | Positif | Tarif diubah setelah transaksi | Transaksi lama tetap |
| 8 | Positif | Harga dengan pembulatan | Komisi ditambah pendapatan sama persis dengan nilai penjualan |
| 9 | Positif | Migration, rollback, lalu migrate lagi | Kolom komisi hilang lalu ada lagi, `order_items` lama dan tarifnya tetap |

---

## 13. Tahap 7D: Dashboard dan Shop Profile seller

### Pekerjaan
Dashboard berisi jumlah produk, pesanan baru dan selesai, Total Sales, Platform Fee, dan Seller Earnings. Shop Profile untuk mengubah nama toko, URL toko, negara, dan deskripsi.

Bereskan juga skrip halaman toko (M22): Sort by, Share, dan tab Reviews. Putuskan dulu apakah tombol Message dan Follow disembunyikan, karena fiturnya belum ada.

### Uji
| No | Jenis | Uji | Target |
|---|---|---|---|
| 1 | Negatif | Kirim `store_id` toko lain | Diabaikan, toko lain tetap |
| 2 | Negatif | URL toko milik orang lain | Ditolak |
| 3 | Positif | Angka dashboard | Sama dengan hitungan database |
| 4 | Positif | Ubah profil | Tampil di halaman toko |

---

## 14. Tahap 9: pengujian menyeluruh

1. **Alur penuh:** daftar seller, disetujui admin, tambah produk, dibeli, disetujui, dibayar, dikirim, selesai, komisi muncul.
2. **29 skenario** di bagian 14.2 dan 14.3 dokumen v2.
3. **Hak akses:** setiap alamat dicoba sebagai tamu, pembeli, seller, seller toko lain, dan admin.
4. **CSRF:** setiap route POST dicoba tanpa token.
5. **Tampilan:** Chrome, Edge, dan ukuran ponsel.
6. **Sisa data:** tidak ada stok minus, foto tanpa produk, atau pesanan tanpa item.
7. **Database kosong (M21):** pastikan database bisa dibuat dari nol. Sementara tertangani lewat `database/schema.sql` (4.0f). Di tahap ini dibuat migration yang benar dan data awal, misalnya kategori, metode bayar, dan mata uang.

Yang belum pernah diuji dari tahap sebelumnya juga diselesaikan di sini: tampilan keranjang di ponsel, pop-up ukuran, dan balapan Place Order dengan hapus produk.
