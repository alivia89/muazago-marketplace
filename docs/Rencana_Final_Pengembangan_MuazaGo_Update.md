# Rencana Final Pengembangan MuazaGo

## Modul Pendaftaran Seller, Pengelolaan Toko, Produk, dan Pesanan dengan CodeIgniter 4

**Jenis kegiatan:** Praktik Kerja Lapangan (PKL)\
**Jenjang:** Diploma 3 (D3)\
**Platform:** International Fashion Marketplace MuazaGo\
**Framework:** CodeIgniter 4

------------------------------------------------------------------------

## 1. Ringkasan Proyek

MuazaGo merupakan marketplace fashion yang menampilkan produk dari
berbagai seller. Proyek PKL ini berfokus pada alur pendaftaran seller
secara mandiri, pemeriksaan pengajuan oleh administrator, serta
pengelolaan toko, produk, dan pesanan oleh seller yang telah memperoleh
persetujuan.

Buyer memulai proses menjadi seller melalui tombol **Sell Now** pada
halaman buyer. Buyer kemudian mengisi formulir pendaftaran toko.
Administrator memeriksa pengajuan tersebut dan menentukan statusnya.
Setelah administrator menyetujui pengajuan, sistem memberikan akses
seller kepada akun pemohon.

Pengembangan tidak mencakup seluruh fitur MuazaGo. Sistem hanya
menerapkan fungsi yang mendukung proses inti marketplace. Fitur seperti
KYC, verifikasi bank, PayPal, penarikan dana, chat, product offers,
returns, laporan penjualan, dan pengelolaan keuangan tidak termasuk
dalam ruang lingkup.

## 2. Tujuan Pengembangan

1.  Menyediakan proses pengajuan seller melalui tombol Sell Now pada
    halaman buyer.
2.  Menyediakan fasilitas bagi administrator untuk memeriksa dan
    menyetujui pengajuan seller.
3.  Menyediakan dashboard bagi seller yang telah disetujui.
4.  Memungkinkan seller mengelola informasi toko.
5.  Memungkinkan seller mengelola katalog produk.
6.  Memungkinkan seller melihat pesanan dan memperbarui informasi
    pengiriman dasar.
7.  Mempertahankan karakter internasional MuazaGo melalui pilihan negara
    toko, antarmuka berbahasa Inggris, dan harga produk dalam USD.

## 3. Aktor dan Hak Akses

### 3.1 Buyer atau Pemohon Seller

Buyer merupakan pengguna marketplace yang dapat mengajukan diri sebagai
seller.

Hak akses dalam proses ini: - Membuka halaman buyer. - Memilih tombol
Sell Now. - Mengisi formulir pendaftaran toko. - Mengirim pengajuan
seller. - Melihat status pengajuan, misalnya Pending, Approved, atau
Rejected. - Mengakses dashboard seller setelah pengajuan disetujui.

Pengajuan seller menggunakan akun pengguna yang sudah terdaftar pada
marketplace. Setelah admin menyetujui pengajuan, sistem mengaktifkan hak
akses seller pada akun tersebut.

### 3.2 Administrator

Administrator bertanggung jawab memeriksa pengajuan seller dan mengelola
data dasar marketplace.

Hak akses: - Melihat ringkasan pada dashboard admin. - Melihat daftar
pengajuan seller. - Membuka detail pengajuan. - Menyetujui atau menolak
pengajuan. - Melihat daftar seller yang sudah disetujui. - Mengaktifkan
atau menonaktifkan akun seller. - Mengelola kategori produk.

Administrator tidak perlu mengelola produk seller satu per satu. Seller
bertanggung jawab atas produk milik tokonya.

### 3.3 Seller

Seller merupakan pengguna yang pengajuannya telah disetujui oleh
administrator.

Hak akses: - Melihat dashboard toko. - Melihat dan membagikan tautan
toko. - Menambah, melihat, mengubah, dan menghapus listing produk. -
Melihat pesanan yang berisi produk miliknya. - Memperbarui status
pesanan dan informasi tracking sesuai fungsi yang tersedia. - Mengubah
informasi profil dan toko melalui Shop Profile.

Seller hanya dapat mengakses data toko, produk, dan pesanan yang menjadi
haknya.

## 4. Rancangan Menu Administrator

Menu admin disederhanakan dari referensi MuazaGo. Kelompok menu yang
tidak mendukung ruang lingkup PKL tidak perlu dibuat.

### 4.1 Dashboard

Dashboard admin menampilkan ringkasan: - Total pengajuan seller. -
Jumlah pengajuan yang menunggu pemeriksaan. - Jumlah seller yang
disetujui. - Jumlah seller aktif. - Total produk yang terdaftar.

Angka harus berasal dari data database. Dashboard tidak perlu
menampilkan statistik transaksi keuangan atau analitik lanjutan.

### 4.2 Seller Applications

Menu ini menjadi pusat pemeriksaan pengajuan seller.

Fungsi: - Menampilkan daftar pengajuan. - Menampilkan status
pengajuan. - Mencari pengajuan berdasarkan nama pemohon atau nama
toko. - Membuka detail data toko dan informasi kontak. - Menyetujui
pengajuan. - Menolak pengajuan dengan alasan singkat. - Menyimpan
tanggal dan status keputusan admin.

Status minimum: - **Pending:** pengajuan menunggu pemeriksaan. -
**Approved:** pengajuan disetujui. - **Rejected:** pengajuan ditolak.

Ketika admin menyetujui pengajuan, sistem mengaktifkan hak akses seller
pada akun pemohon. Ketika admin menolak pengajuan, akun buyer tetap
dapat menggunakan fungsi buyer yang tersedia.

### 4.3 Seller Management

Menu ini menampilkan seller yang sudah memperoleh persetujuan.

Fungsi: - Menampilkan daftar seller. - Mencari seller berdasarkan nama
atau nama toko. - Melihat detail akun dan toko. - Melihat status akun. -
Mengaktifkan atau menonaktifkan akun seller.

Seller Management berbeda dari Seller Applications. Seller Applications
menangani pengajuan yang belum memperoleh keputusan. Seller Management
menangani akun seller setelah persetujuan.

### 4.4 Categories

Menu ini digunakan untuk mengelola kategori produk.

Fungsi: - Melihat daftar kategori. - Menambahkan kategori. - Mengubah
nama atau informasi kategori. - Menonaktifkan kategori yang tidak
digunakan.

Kategori yang sudah dipakai produk sebaiknya tidak dihapus permanen.
Admin dapat menonaktifkannya agar kategori tersebut tidak tersedia untuk
listing baru.

### 4.5 Commission Management

Menu ini mengelola tarif komisi marketplace dan menampilkan rincian
komisi dari setiap produk yang terjual.

**A. Commission Settings**

-   Menampilkan tarif komisi yang sedang berlaku.
-   Mengubah persentase komisi.
-   Menentukan tanggal mulai berlakunya tarif baru.
-   Menampilkan status pengaturan komisi.

Tarif 5% dapat digunakan sebagai nilai simulasi awal. Admin dapat
mengubah tarif tersebut. Nilai 5% bukan ketentuan bisnis final.

**B. Commission Transactions**

-   Menampilkan rincian penjualan per produk dan seller.
-   Menampilkan ID pesanan, nama seller, nama produk, jumlah produk,
    nilai penjualan, tarif komisi, nilai komisi MuazaGo, pendapatan
    seller, tanggal, dan status transaksi.
-   Menyaring data berdasarkan seller, produk, tanggal, atau status jika
    diperlukan.
-   Menampilkan total penjualan yang memenuhi kriteria dan total komisi
    marketplace.

Commission Transactions merupakan laporan dari data item pesanan. Fitur
ini tidak memerlukan modul Finance, payout, withdrawal, atau transfer
uang sungguhan.

### 4.6 My Profile dan Logout

Administrator dapat mengelola informasi akun dasar dan keluar dari
sistem. Keduanya merupakan fungsi pendukung.

### 4.6 Menu Admin yang Tidak Dikembangkan

Berdasarkan screenshot menu admin yang diberikan, MuazaGo memiliki
banyak kelompok fitur. Untuk scope PKL, menu berikut tidak dikembangkan:

-   Transactions, Returns, Refunds, Disputes, dan Withdrawals.
-   KYC Documents dan Bank Verification.
-   Seller Products dan Seller Appeals sebagai modul terpisah.
-   Seller Shipping Rates dan Shipping Rates.
-   Product Groups, Sub Categories, Product Conditions, dan Listing
    Types sebagai modul lanjutan, kecuali data tersebut sudah dibutuhkan
    oleh struktur produk yang ada.
-   Fee Settings, Exchange Rates, Couriers, Bank List, Legal Documents,
    dan Shipping Zones.
-   Conversations, Help Tickets, Reviews, Promotions, Hero Banners, Hero
    Tags, dan Blog & Journal.
-   Monitoring, Queue, Activity Logs, Login History, Error Logs, Session
    Replays, API Sessions, dan Trash.

### 4.7 Referensi Visual Menu Admin

Screenshot berikut merupakan referensi struktur menu admin asli. Tidak
semua menu pada gambar menjadi fitur pengembangan.

**A. Overview, Transactions, dan Marketplace & Sellers**

![Referensi menu Admin: Overview, Transactions, dan Marketplace &
Sellers](assets/admin-menu-overview-transactions-marketplace-sellers.webp)

**B. Master Data dan Content & Support**

![Referensi menu Admin: Master Data dan Content &
Support](assets/admin-menu-master-data-content-support.webp)

**C. Monitoring & Audit**

![Referensi menu Admin: Monitoring &
Audit](assets/admin-menu-monitoring-audit.webp)

## 5. Alur Pendaftaran Seller

Pendaftaran seller dilakukan oleh pengguna melalui halaman buyer. Admin
tidak membuat akun seller secara manual.

### 5.1 Alur Utama

1.  Buyer membuka halaman marketplace.
2.  Buyer memilih tombol Sell Now.
3.  Sistem membuka halaman Seller Registration.
4.  Buyer mengisi informasi toko dan informasi kontak yang diperlukan.
5.  Buyer memeriksa kembali data pengajuan.
6.  Buyer mengirim pengajuan.
7.  Sistem menyimpan pengajuan dengan status Pending.
8.  Admin membuka Seller Applications.
9.  Admin memeriksa informasi pengajuan.
10. Admin memilih Approve atau Reject.
11. Jika admin menyetujui, sistem mengaktifkan hak akses seller pada
    akun pemohon.
12. Seller dapat masuk ke dashboard dan mengelola toko.

### 5.2 Rancangan Formulir Pendaftaran yang Disederhanakan

Screenshot asli memperlihatkan lima tahap onboarding. Untuk scope PKL,
proses tersebut disederhanakan menjadi empat tahap. Tampilan progress
step dapat tetap menggunakan gaya visual referensi, tetapi kolom yang
tidak diperlukan dihapus.

**Tahap 1. Shop Preferences**

Data: - Shop Country.

Tujuan: menentukan negara tempat toko beroperasi. Negara toko menjadi
salah satu informasi pada profil publik seller.

**Tahap 2. Shop Profile**

Data: - Shop Display Name. - Shop URL Handle. - Street Address. -
City. - State atau Province, jika diperlukan. - Postal Code, jika
diperlukan. - Shop Description.

Tujuan: mengumpulkan identitas dan informasi dasar toko.

**Tahap 3. Seller Contact**

Data minimum: - Contact Phone Number.

Informasi jenis seller seperti Individual atau Corporate dapat
ditambahkan jika memang dibutuhkan oleh proses administrasi. Formulir
tidak meminta dokumen identitas atau data rekening.

**Tahap 4. Review & Submit**

Fungsi: - Menampilkan ringkasan data yang telah diisi. - Memberi
kesempatan pemohon memeriksa data. - Menyediakan persetujuan terhadap
ketentuan dasar marketplace. - Mengirim pengajuan ke administrator.

### 5.3 Elemen Onboarding yang Tidak Digunakan

Bagian berikut terlihat pada referensi onboarding asli, tetapi tidak
dikembangkan: - Bank account details. - Bank verification. - PayPal
payout email dan Connect with PayPal. - KYC document upload. - Billing
dan identity verification yang membutuhkan dokumen. - Seller Security
PIN. - Payout method management.

Dengan keputusan ini, pengajuan seller tetap memiliki pemeriksaan admin
tanpa mengembangkan sistem verifikasi keuangan dan identitas yang luas.

### 5.4 Referensi Visual Seller Registration

Screenshot berikut menjadi acuan visual halaman pendaftaran. Formulir
akhir mengikuti empat tahap sederhana di atas, bukan menyalin semua
kolom dari sistem asli.

**A. Shop Preferences, pemilihan negara**

![Seller Registration: pilihan negara
terbuka](assets/seller-registration-step-1-country-dropdown.webp)

![Seller Registration: negara toko
terpilih](assets/seller-registration-step-1-country-selected.webp)

**B. Name Your Shop**

![Seller Registration: nama toko, URL, alamat, dan
deskripsi](assets/seller-registration-step-2-shop-profile.webp)

**C. How You'll Get Paid**

![Seller Registration: formulir bank dan
payout](assets/seller-registration-step-3-payout-form.webp)

![Seller Registration: daftar pilihan
bank](assets/seller-registration-step-3-bank-options.webp)

Dua screenshot ini hanya menjadi dokumentasi referensi. Fitur bank dan
payout tidak masuk scope.

**D. Billing & ID Info**

![Seller Registration: nomor kontak dan jenis
seller](assets/seller-registration-step-4-billing-identity.webp)

Dalam scope PKL, informasi kontak dapat digunakan secara terbatas.
Proses KYC dan pemeriksaan identitas tidak dibuat.

**E. Shop Security & Review**

![Seller Registration: ringkasan, PIN keamanan, dan
persetujuan](assets/seller-registration-step-5-security-review.webp)

Bagian PIN keamanan dan verifikasi tidak dikembangkan. Halaman review
tetap dapat digunakan dengan ringkasan data toko dan persetujuan
ketentuan.

**F. Halaman Selesai**

![Seller Registration: konfirmasi
selesai](assets/seller-registration-completion.webp)

Pada implementasi sederhana, halaman ini menampilkan konfirmasi bahwa
pengajuan berhasil dikirim dan masih menunggu pemeriksaan admin.

## 6. Rancangan Menu Seller

Seller yang telah disetujui menggunakan empat menu utama.

### 6.1 Dashboard

Dashboard memberikan ringkasan aktivitas toko.

Informasi yang digunakan: - Nama toko. - Tautan publik toko dan tombol
Copy Link. - Jumlah listing atau produk. - Jumlah pesanan baru atau
menunggu pengiriman. - Jumlah pesanan selesai. - Total Sales dari
transaksi yang memenuhi kriteria perhitungan. - Platform Fee, yaitu
komisi yang dipotong MuazaGo. - Seller Earnings, yaitu nilai penjualan
setelah dikurangi komisi platform. - Aktivitas terbaru yang berkaitan
dengan produk dan pesanan.

Ringkasan penjualan, komisi, dan pendapatan ditampilkan sebagai kartu
informasi pada Dashboard. Seller tidak memiliki menu Sales atau Finance
tersendiri. Rincian perhitungan juga dapat dilihat pada detail pesanan
milik seller.

Dashboard tidak menampilkan: - Available Balance atau saldo yang dapat
ditarik. - Sales Trend atau analitik penjualan lanjutan. - Sales Report
terpisah. - Returns. - Payout atau informasi penarikan dana.

### 6.2 Listings

Listings menjadi modul utama pengelolaan katalog produk seller.

Fungsi: - Melihat daftar produk milik seller. - Mencari produk
berdasarkan judul. - Menambahkan listing. - Melihat detail listing. -
Mengubah listing. - Menghapus listing. - Menyimpan produk sebagai draft
jika diperlukan. - Mempublikasikan produk.

Data produk minimum: - Foto produk. - Kategori. - Judul produk. -
Deskripsi. - Harga dalam USD. - Jumlah stok. - Kondisi produk jika
atribut tersebut tersedia pada sistem. - Ukuran atau warna sebagai
varian sederhana jika dibutuhkan untuk produk fashion.

Form listing dapat dibagi menjadi beberapa bagian seperti screenshot: 1.
Photo & Video. 2. Item Details. 3. Item Options. 4. Pricing & Shipping.
5. Settings.

Untuk scope PKL, bagian tersebut tidak harus menjadi lima modul
terpisah. Implementasi dapat menggunakan satu formulir dengan section
atau tab sederhana.

Fitur yang dipakai: - Unggah foto produk. - Pilih kategori. - Isi judul
dan deskripsi. - Isi harga USD. - Isi stok. - Tambahkan varian ukuran
atau warna jika diperlukan.

Fitur yang tidak dipakai: - Video produk. - Custom buyer options. - Size
chart khusus. - Accept offers. - Discount campaign. - Pengaturan return
policy per produk. - Pengaturan ongkos kirim internasional per region. -
SKU kompleks jika belum diperlukan oleh database.

### 6.3 Orders & Delivery

Menu ini digunakan untuk melihat dan memproses pesanan yang berkaitan
dengan produk seller.

Fungsi: - Melihat daftar pesanan. - Melihat detail pesanan. - Mencari
pesanan. - Melihat produk dan jumlah yang dipesan. - Melihat informasi
penerima dan alamat pengiriman yang diperlukan. - Melihat rincian nilai
produk, platform fee, dan seller earnings untuk item pesanan milik
seller. - Memperbarui status pesanan sesuai alur sistem. - Mengisi atau
memperbarui nomor tracking jika proses pengiriman menggunakan nomor
resi.

Status pesanan harus mengikuti status yang sudah digunakan pada database
dan alur checkout MuazaGo. Rekomendasi status yang dapat dipetakan
adalah: - New atau Awaiting Shipment. - Shipped atau In Transit. -
Delivered. - Completed. - Cancelled.

Jangan membuat status baru sebelum memeriksa status yang sudah digunakan
oleh modul buyer dan checkout.

Seller hanya boleh melihat item pesanan yang berasal dari produk
miliknya. Jika satu pesanan memuat produk dari beberapa seller, sistem
perlu membatasi data berdasarkan item pesanan, bukan hanya berdasarkan
pemilik pesanan.

### 6.4 Settings

Settings disederhanakan menjadi **Shop Profile**.

Data yang dikelola: - Name. - Username. - Email. - Shop Name. - Shop URL
atau URL Handle. - Shop Country. - Informasi alamat toko jika
digunakan. - Shop Description.

Email dapat ditampilkan sebagai informasi akun. Perubahan email dapat
tetap mengikuti mekanisme verifikasi akun yang sudah tersedia.

Submenu berikut tidak dikembangkan: - Shipping Rates. - Security &
2FA. - PayPal Payout Email. - Connect with PayPal. - 6-Digit Security
PIN. - Sales Channels Management.

MuazaGo menjadi satu-satunya kanal toko dalam scope ini.

### 6.5 Referensi Visual Dashboard Seller

Screenshot berikut menunjukkan dashboard seller asli. Implementasi hanya
mengambil informasi yang relevan dengan pengelolaan produk dan pesanan.

![Seller Dashboard: tampilan bagian
atas](assets/seller-dashboard-overview.png)

![Seller Dashboard: Orders, Returns, Sales Trend, dan Recent
Activity](assets/seller-dashboard-lower-sections.png)

Dari screenshot, bagian Orders dapat digunakan sebagai referensi. Bagian
Revenue, Returns, Sales Trend, dan Available Balance tidak dikembangkan.

### 6.6 Referensi Visual Listings

**A. Halaman daftar listing**

![Seller Listings: daftar produk dan tombol Add a
Listing](assets/seller-listings-page.png)

**B. Form Photo & Video**

![Seller Listing: bagian Photo &
Video](assets/seller-listing-create-photo-video.png)

Implementasi cukup menggunakan unggah foto. Video produk tidak wajib.

**C. Form Item Details**

![Seller Listing: kategori, judul, deskripsi, tag, dan
brand](assets/seller-listing-item-details.png)

Implementasi mengambil kategori, judul, dan deskripsi sebagai data
utama. Tag dan brand bersifat opsional jika dibutuhkan.

**D. Item Options**

![Seller Listing: item specifics, variations, size chart, dan custom
options](assets/seller-listing-item-options.png)

Implementasi dapat menyediakan varian ukuran atau warna sederhana. Size
chart dan custom options tidak menjadi prioritas.

**E. Pricing & Shipping**

![Seller Listing: harga, stok, dan pengaturan pengiriman
regional](assets/seller-listing-pricing-shipping.png)

Implementasi mengambil harga USD dan stok. Pengaturan ongkos kirim
internasional per wilayah tidak dibuat.

### 6.7 Referensi Visual Orders & Delivery

![Seller Orders & Delivery: daftar pesanan, status, pencarian, dan
filter](assets/seller-orders-delivery.png)

Screenshot menunjukkan daftar pesanan, tab All, New, Completed,
pencarian, pengurutan, serta filter status dan tanggal pengiriman.
Implementasi cukup menyediakan daftar, detail, pencarian sederhana,
status, dan tracking sesuai kebutuhan sistem.

### 6.8 Referensi Visual Settings / Shop Profile

![Seller Settings: My Profile dan Shop
Profile](assets/seller-settings-shop-profile.webp)

Screenshot memperlihatkan Name, Username, Email, Roles, PayPal Payout
Email, Security PIN, Sales Channels, dan Shop Name. Implementasi hanya
menggunakan informasi akun dan toko yang masuk scope. Fitur payout, PIN,
dan pengelolaan kanal penjualan tidak dikembangkan.

## 7. Ringkasan Menu Final

### 7.1 Admin

  -----------------------------------------------------------------------
  Menu                                Fungsi
  ----------------------------------- -----------------------------------
  Dashboard                           Ringkasan seller, pengajuan, dan
                                      produk

  Seller Applications                 Memeriksa, menyetujui, atau menolak
                                      pengajuan

  Seller Management                   Mengelola seller yang telah
                                      disetujui

  Categories                          Mengelola kategori produk

  Commission Management               Commission Settings dan Commission
                                      Transactions

  My Profile                          Informasi akun admin

  Logout                              Keluar dari sistem
  -----------------------------------------------------------------------

### 7.2 Seller

  -----------------------------------------------------------------------
  Menu                                Fungsi
  ----------------------------------- -----------------------------------
  Dashboard                           Ringkasan produk, pesanan, Total
                                      Sales, Platform Fee, dan Seller
                                      Earnings

  Listings                            Mengelola produk toko

  Orders & Delivery                   Melihat dan memproses pesanan serta
                                      rincian komisi

  Settings / Shop Profile             Mengelola informasi akun dan toko

  Logout                              Keluar dari sistem
  -----------------------------------------------------------------------

## 8. Mekanisme Komisi Marketplace

MuazaGo menerapkan komisi persentase dari nilai produk yang terjual.
Marketplace memperoleh komisi, sedangkan seller menerima nilai penjualan
setelah dikurangi komisi tersebut.

### 8.1 Tarif Komisi

-   Tarif komisi awal untuk simulasi: 5%.
-   Administrator dapat mengubah tarif melalui Admin \> Commission
    Management \> Commission Settings.
-   Tarif yang berlaku disimpan bersama tanggal mulai berlakunya.
-   Setiap item transaksi menyimpan snapshot tarif komisi yang
    digunakan. Perubahan tarif baru tidak boleh mengubah perhitungan
    transaksi lama.

Tarif 5% hanya nilai awal untuk pengujian. Nilai final mengikuti
keputusan pengelola MuazaGo.

### 8.2 Dasar Perhitungan

Komisi dihitung per item produk berdasarkan nilai produk setelah diskon,
jika ada, dan tidak memasukkan ongkos kirim. Dasar perhitungan harus
konsisten dengan struktur checkout dan order item MuazaGo.

`Platform Fee = Eligible Product Sales x Commission Rate`

`Seller Earnings = Eligible Product Sales - Platform Fee`

Contoh simulasi: - Nilai produk yang memenuhi kriteria: USD 100.00. -
Tarif komisi: 5%. - Komisi MuazaGo: USD 5.00. - Seller Earnings: USD
95.00.

Komisi marketplace bukan keuntungan bersih perusahaan karena belum
memperhitungkan biaya operasional MuazaGo. Seller Earnings juga bukan
laba bersih seller karena belum dikurangi harga modal dan biaya usaha
seller.

### 8.3 Kriteria Transaksi

-   Hanya transaksi dengan status selesai yang ditetapkan sistem,
    misalnya Completed, yang masuk dalam ringkasan Total Sales dan
    komisi final.
-   Pesanan Pending atau Cancelled tidak dihitung sebagai komisi final.
-   Status final harus mengikuti alur status pesanan yang benar-benar
    digunakan oleh modul checkout dan Orders MuazaGo.
-   Jika satu pesanan berisi produk dari beberapa seller, sistem
    menghitung komisi berdasarkan setiap order item dan seller pemilik
    produk tersebut.

### 8.4 Informasi untuk Admin

Admin melihat komisi per produk dan per seller melalui Commission
Transactions. Informasi yang ditampilkan: - ID pesanan dan tanggal
transaksi. - Nama seller dan nama toko. - Nama produk. - Jumlah
produk. - Nilai penjualan yang menjadi dasar perhitungan. - Tarif komisi
yang berlaku pada transaksi. - Nilai komisi MuazaGo. - Seller
Earnings. - Status pesanan.

Admin dapat melihat keseluruhan data lintas seller. Ringkasan dapat
menampilkan Total Eligible Sales dan Total Commission.

### 8.5 Informasi untuk Seller

Seller tidak memiliki menu Sales atau Finance baru. Dashboard seller
menampilkan Total Sales, Platform Fee, dan Seller Earnings. Seller hanya
melihat nilai dari transaksi dan produk miliknya. Detail komisi juga
dapat ditampilkan pada halaman detail pesanan.

### 8.6 Batasan Modul Komisi

Modul ini hanya menghitung dan menampilkan komisi. Sistem tidak
mengelola saldo yang dapat ditarik, payout, withdrawal, transfer dana,
integrasi PayPal, payment gateway, rekonsiliasi bank, atau laporan laba
bersih perusahaan.

## 9. Karakter Internasional MuazaGo

Identitas internasional tetap terlihat melalui: 1. **English
Interface:** label menu, tombol, dan formulir menggunakan bahasa
Inggris. 2. **Shop Country:** seller memilih negara tempat toko
beroperasi. 3. **USD Pricing:** seller memasukkan harga produk dalam
USD. 4. **Public Store URL:** setiap toko memiliki URL publik. 5.
**Shared Marketplace Catalog:** produk dari berbagai seller tampil pada
katalog marketplace yang sama.

Batasan: scope ini tidak membuktikan dukungan penuh untuk transaksi
lintas negara. Sistem tidak membangun payment gateway internasional,
konversi mata uang otomatis, bank settlement, PayPal payout, maupun
pengaturan ongkos kirim internasional per region.

## 10. Batasan Pengembangan

Fitur berikut tidak termasuk dalam ruang lingkup PKL:

-   KYC document upload dan verification.
-   Bank verification.
-   PayPal integration dan payout.
-   Withdrawal dan available balance.
-   Sales, Revenue, Sales Trend, dan Sales Report.
-   Finance dan fee settlement.
-   Messages atau chat seller-buyer.
-   Product Offers atau Make an Offer.
-   Returns, Refunds, dan Disputes.
-   Marketing dan promotions.
-   Community & Help.
-   Shipping Rates Management dan tarif pengiriman per wilayah.
-   Seller Security PIN dan 2FA.
-   Monitoring, Session Replay, dan API audit.
-   CMS, Blog & Journal, Hero Banners, dan Hero Tags.
-   Product video dan custom buyer options.
-   Integrasi payment gateway dan ekspedisi sungguhan.

Fitur buyer seperti katalog, detail produk, cart, dan checkout yang
sudah tersedia dapat tetap digunakan sebagai alur pembelian.
Pengembangan ini tidak perlu menduplikasi seluruh modul buyer.

## 11. Rekomendasi Entitas Data

Daftar ini merupakan rancangan awal. Nama tabel dan kolom final harus
mengikuti database MuazaGo yang sebenarnya.

  ---------------------------------------------------------------------
  Entitas                            Kegunaan
  ---------------------------------- ----------------------------------
  users                              Akun buyer, admin, dan seller
                                     serta role

  seller_applications                Data pengajuan seller dan status
                                     pemeriksaan

  stores atau seller_profiles        Informasi toko yang disetujui

  categories                         Kategori produk

  products                           Produk dan relasi ke toko pemilik

  product_images                     Foto produk jika disimpan terpisah

  product_variants                   Varian ukuran atau warna jika
                                     digunakan

  orders                             Data pesanan

  order_items                        Rincian produk pada pesanan

  order_shipments atau kolom         Informasi tracking jika diperlukan
  tracking                           dan belum tersedia
  ---------------------------------------------------------------------

Entitas dan atribut tambahan untuk komisi: - `commission_settings`:
menyimpan tarif komisi aktif dan tanggal mulai berlaku jika belum
tersedia. - `order_items`: menyimpan snapshot `commission_rate`,
`commission_amount`, dan `seller_earnings` pada setiap item transaksi.

Rincian komisi dapat dibentuk dari `order_items` yang dihubungkan dengan
`products`, `stores` atau `users`, dan `orders`. Tabel Commission
Transactions tidak harus menjadi tabel baru jika laporan dapat dibentuk
dari relasi tersebut. Tambahkan tabel terpisah hanya jika struktur
database aktual memang memerlukannya.

Relasi dasar: - Satu user dapat mengajukan satu atau lebih pengajuan
sesuai aturan bisnis yang ditetapkan. - Satu akun seller yang disetujui
memiliki satu profil toko. - Satu toko memiliki banyak produk. - Satu
kategori dapat digunakan oleh banyak produk. - Satu order memiliki satu
atau lebih order items. - Setiap order item merujuk pada produk dan
seller pemilik produk.

Sebelum membuat migration, periksa apakah tabel users, products,
categories, orders, order_items, dan stores sudah tersedia. Jangan
membuat tabel atau kolom duplikat.

## 12. Aturan Akses dan Keamanan

1.  Halaman admin hanya dapat diakses oleh akun dengan role admin.
2.  Pengajuan seller hanya dapat dibuat oleh pengguna yang memenuhi
    aturan akun buyer.
3.  Seller hanya dapat mengakses dashboard setelah pengajuan disetujui.
4.  Seller hanya dapat mengubah toko dan produk miliknya sendiri.
5.  Seller hanya dapat melihat item pesanan yang berkaitan dengan
    produknya.
6.  Keputusan persetujuan hanya dapat dilakukan admin.
7.  Harga, stok, dan status pesanan harus divalidasi di backend.
8.  Upload foto harus membatasi tipe file dan ukuran file.
9.  Password harus disimpan menggunakan mekanisme hashing.
10. Form harus menggunakan validasi server-side dan CSRF sesuai
    konfigurasi CodeIgniter 4.
11. Hanya admin yang dapat mengubah tarif komisi.
12. Tarif komisi yang telah digunakan transaksi disimpan sebagai
    snapshot agar perubahan tarif baru tidak mengubah transaksi lama.
13. Seller hanya dapat melihat komisi dan pendapatan dari item pesanan
    miliknya.
14. Admin dapat melihat rincian komisi seluruh seller.
15. Jangan meminta atau menyimpan nomor rekening, PIN, atau dokumen
    identitas karena fitur tersebut tidak termasuk scope.

## 13. Tahapan Pengerjaan

### Tahap 1. Pemeriksaan Proyek

-   Memeriksa struktur folder CodeIgniter 4.
-   Memeriksa Routes.php.
-   Memeriksa controller, model, dan view yang tersedia.
-   Memeriksa tabel dan relasi database.
-   Memeriksa role dan filter autentikasi.
-   Memeriksa alur buyer, katalog, cart, dan checkout.
-   Mengidentifikasi komponen yang dapat digunakan kembali.

### Tahap 2. Perancangan Sistem

-   Menetapkan kebutuhan fungsional admin dan seller.
-   Membuat use case diagram.
-   Membuat activity diagram pendaftaran seller.
-   Membuat activity diagram pengelolaan produk.
-   Membuat activity diagram pemrosesan pesanan.
-   Membuat ERD berdasarkan database aktual.
-   Membuat rancangan halaman dan sidebar.

### Tahap 3. Implementasi Pendaftaran Seller

-   Menambahkan tombol Sell Now pada halaman buyer.
-   Membuat halaman Seller Registration.
-   Membuat formulir Shop Preferences.
-   Membuat formulir Shop Profile.
-   Membuat formulir Seller Contact.
-   Membuat halaman Review & Submit.
-   Menyimpan pengajuan dengan status Pending.
-   Membuat halaman informasi status pengajuan.

### Tahap 4. Implementasi Admin

-   Membuat dashboard admin sederhana.
-   Membuat Seller Applications.
-   Membuat detail pengajuan.
-   Membuat fungsi Approve dan Reject.
-   Mengaktifkan role seller setelah persetujuan.
-   Membuat Seller Management.
-   Membuat fungsi aktivasi dan penonaktifan seller.
-   Membuat Categories.
-   Membuat Commission Settings.
-   Membuat Commission Transactions untuk ringkasan komisi per seller
    dan produk.

### Tahap 5. Implementasi Seller

-   Membuat dashboard seller.
-   Membuat Listings.
-   Membuat formulir tambah dan edit produk.
-   Membuat upload foto produk.
-   Membuat Orders & Delivery.
-   Membuat pembaruan status dan tracking jika diperlukan.
-   Menampilkan Total Sales, Platform Fee, dan Seller Earnings pada
    Dashboard.
-   Menampilkan rincian komisi pada detail pesanan.
-   Membuat Settings / Shop Profile.

### Tahap 6. Integrasi

-   Menghubungkan Sell Now dengan Seller Registration.
-   Menghubungkan pengajuan dengan akun buyer.
-   Menghubungkan keputusan admin dengan role seller.
-   Menghubungkan toko dengan produk.
-   Menghubungkan produk dengan kategori.
-   Menghubungkan order items dengan seller pemilik produk.
-   Menghubungkan tarif komisi dengan perhitungan per item pesanan.
-   Menyimpan snapshot tarif dan nilai komisi pada transaksi.
-   Menghitung ringkasan komisi Admin dan pendapatan Seller.
-   Memastikan seller tidak dapat mengakses data seller lain.

### Tahap 7. Pengujian

-   Menguji pengajuan seller.
-   Menguji pemeriksaan dan keputusan admin.
-   Menguji aktivasi role seller.
-   Menguji pengelolaan profil toko.
-   Menguji tambah, edit, hapus, dan publikasi listing.
-   Menguji upload foto.
-   Menguji pembatasan akses produk.
-   Menguji daftar dan detail pesanan.
-   Menguji pembaruan status dan tracking.
-   Menguji responsivitas tampilan.

## 14. Rencana Pengujian Fungsional

  -----------------------------------------------------------------------
  No.               Modul             Skenario          Hasil yang
                                                        diharapkan
  ----------------- ----------------- ----------------- -----------------
  1                 Sell Now          Buyer menekan     Halaman Seller
                                      tombol Sell Now   Registration
                                                        terbuka

  2                 Registration      Pemohon mengirim  Pengajuan
                                      data valid        tersimpan dengan
                                                        status Pending

  3                 Registration      Pemohon mengirim  Sistem
                                      data tidak        menampilkan
                                      lengkap           validasi

  4                 Seller            Admin membuka     Data pengajuan
                    Applications      daftar pengajuan  tampil

  5                 Seller            Admin menyetujui  Status menjadi
                    Applications      pengajuan         Approved dan
                                                        akses seller
                                                        aktif

  6                 Seller            Admin menolak     Status menjadi
                    Applications      pengajuan         Rejected

  7                 Seller Management Admin             Seller tidak
                                      menonaktifkan     dapat mengakses
                                      seller            fitur seller

  8                 Categories        Admin menambahkan Kategori
                                      kategori          tersimpan

  9                 Seller Dashboard  Seller yang       Dashboard seller
                                      disetujui login   tampil

  10                Listings          Seller            Produk tersimpan
                                      menambahkan       
                                      produk valid      

  11                Listings          Seller mengunggah Foto tersimpan
                                      foto              dan tampil pada
                                                        produk

  12                Listings          Seller mengubah   Data produk
                                      produk sendiri    berubah

  13                Listings          Seller mencoba    Sistem menolak
                                      mengubah produk   akses
                                      seller lain       

  14                Orders & Delivery Seller membuka    Hanya item
                                      daftar pesanan    pesanan terkait
                                                        seller yang
                                                        tampil

  15                Orders & Delivery Seller            Status tersimpan
                                      memperbarui       
                                      status sesuai     
                                      aturan            

  16                Shop Profile      Seller            Profil toko
                                      memperbarui nama  diperbarui
                                      atau deskripsi    
                                      toko              

  17                Authorization     Buyer membuka URL Sistem menolak
                                      dashboard seller  akses
                                      tanpa persetujuan 

  18                Authorization     Seller membuka    Sistem menolak
                                      URL admin         akses
  -----------------------------------------------------------------------

Hasil pengujian aktual harus diisi setelah pengujian dijalankan. Jangan
menyatakan skenario berhasil sebelum melakukan pengujian.

### Skenario Pengujian Komisi

  -----------------------------------------------------------------------
  No.               Modul             Skenario          Hasil yang
                                                        diharapkan
  ----------------- ----------------- ----------------- -----------------
  19                Commission        Admin mengubah    Tarif baru
                    Settings          tarif komisi      tersimpan dan
                                                        berlaku sesuai
                                                        tanggal mulai

  20                Commission        Item produk       Komisi USD 5 dan
                    Calculation       senilai USD 100   Seller Earnings
                                      memakai tarif 5%  USD 95

  21                Commission        Admin membuka     Data tampil per
                    Transactions      rincian komisi    seller, produk,
                                                        dan item pesanan

  22                Commission        Tarif berubah     Transaksi lama
                    Snapshot          setelah transaksi tetap menggunakan
                                      lama              tarif snapshot

  23                Seller Dashboard  Seller membuka    Hanya data milik
                                      ringkasan         seller tersebut
                                      pendapatan        yang tampil

  24                Commission        Seller mencoba    Sistem menolak
                    Authorization     melihat komisi    akses
                                      seller lain       

  25                Commission        Pesanan belum     Pesanan tidak
                    Eligibility       selesai atau      dihitung sebagai
                                      dibatalkan        komisi final
  -----------------------------------------------------------------------

## 15. Struktur Laporan PKL D3

### Judul yang direkomendasikan

**Implementasi Modul Pendaftaran dan Pengelolaan Seller serta Produk
pada Website International Fashion Marketplace MuazaGo Berbasis
CodeIgniter 4.**

### BAB I Pendahuluan

-   Latar belakang.
-   Rumusan masalah.
-   Tujuan.
-   Manfaat.
-   Batasan masalah.
-   Metode pelaksanaan PKL.

### BAB II Gambaran Umum Instansi atau Proyek

-   Profil instansi.
-   Gambaran proyek MuazaGo.
-   Tujuan dan karakteristik marketplace.
-   Pembagian peran pengguna.

### BAB III Landasan Teori

-   Website.
-   Marketplace dan e-commerce.
-   PHP.
-   CodeIgniter 4.
-   MySQL.
-   Model View Controller.
-   Pengujian Black Box.

### BAB IV Pelaksanaan dan Pembahasan

-   Analisis kebutuhan.
-   Perancangan sistem.
-   Perancangan database.
-   Implementasi Seller Registration.
-   Implementasi Seller Applications.
-   Implementasi Seller Management.
-   Implementasi Categories.
-   Implementasi Dashboard Seller.
-   Implementasi Listings.
-   Implementasi Orders & Delivery.
-   Implementasi Shop Profile.
-   Implementasi Commission Management.
-   Pengujian sistem.

### BAB V Penutup

-   Kesimpulan.
-   Saran pengembangan.

Struktur akhir harus mengikuti pedoman laporan PKL dari kampus.

## 16. Keputusan Scope Final

### Admin

1.  Dashboard.
2.  Seller Applications.
3.  Seller Management.
4.  Categories.
5.  Commission Management, terdiri atas Commission Settings dan
    Commission Transactions.

### Proses Buyer menjadi Seller

1.  Tombol Sell Now.
2.  Seller Registration.
3.  Pengajuan berstatus Pending.
4.  Pemeriksaan admin.
5.  Approve atau Reject.
6.  Aktivasi akses Seller setelah persetujuan.

### Seller

1.  Dashboard, menampilkan Total Sales, Platform Fee, dan Seller
    Earnings sebagai ringkasan.
2.  Listings.
3.  Orders & Delivery, termasuk rincian komisi pada detail pesanan.
4.  Settings / Shop Profile.

Seller tidak memiliki menu Sales atau Finance tersendiri. Admin
mengelola tarif komisi dan melihat Commission Transactions per seller
serta per produk. Seller hanya melihat ringkasan dan rincian transaksi
miliknya.

Fokus pengembangan adalah pendaftaran seller, persetujuan admin,
pengelolaan toko, produk, pesanan dasar, dan perhitungan komisi
marketplace. Sistem tidak mengelola payout atau transfer uang sungguhan.
Modul Finance lanjutan, KYC, payout, chat, offers, returns, dan fitur
lanjutan lainnya tidak menjadi target PKL.

## 17. Catatan Implementasi

Dokumen ini menjadi acuan scope, bukan bukti bahwa seluruh fitur sudah
selesai dibuat.

Sebelum coding: - Periksa database aktual. - Periksa apakah role buyer
dan seller sudah tersedia. - Periksa apakah tabel toko dan produk sudah
memiliki relasi pemilik. - Periksa struktur order dan order_items. -
Periksa status order yang sudah digunakan checkout. - Periksa cara
katalog menampilkan produk. - Gunakan ulang model, controller, route,
dan view yang sudah berjalan. - Buat migration hanya jika kebutuhan
belum didukung database yang ada.

Jangan menyalin semua fitur dari screenshot referensi. Gunakan
screenshot sebagai acuan tampilan dan alur, lalu implementasikan hanya
fitur yang tercantum dalam scope final.
