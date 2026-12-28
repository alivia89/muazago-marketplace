/*
 * MuazaGo 3B.3E - uji Console nonaktif dan hapus produk.
 *
 * Login user 5 di http://localhost:8080 (BUKAN 127.0.0.1), buka Console,
 * tempel seluruh file ini, lalu jalankan satu per satu:
 *
 *   mzStatus.daftar()                      lihat semua uji dan urutannya
 *   await mzStatus("othertoggle")          jalankan satu uji
 *
 * Ubah penanda di bawah menjadi true HANYA setelah tahapnya selesai dibuat.
 */
var mzStatus = (() => {
    const SIAP = {
        seller: true,     // filter deleted_at di daftar, edit, dan foto seller
        katalog: true,    // filter katalog publik
        keranjang: true,  // tolak + tanda "No longer available" di keranjang
    };

    const ASING = 1;  // produk toko lain
    const TOGGLE = 8; // produk untuk uji nonaktif/aktif
    const HAPUS = 6;  // produk yang dihapus permanen
    const KUNCI = 'mz3b3e';

    const UJI = {
        // nama: [jenis, target, syarat, fungsi]
        othertoggle: ['negatif', '404', [], () => tolak(`${ASING}/toggle-active`, { is_active: 0 }, 404)],
        otherdelete: ['negatif', '404', [], () => tolak(`${ASING}/delete`, {}, 404)],
        badvalue: ['negatif', '422', [], () => tolak(`${TOGGLE}/toggle-active`, { is_active: 2 }, 422)],
        addinactive: ['negatif', 'tambah ke keranjang ditolak 422', ['keranjang'], addInactive],
        cartinactive: ['negatif', 'item ditandai, checkout ditolak', ['keranjang'], cartInactive],
        placeinactive: ['negatif', 'nonaktif saat di halaman checkout, Place Order ditolak', ['keranjang'], () => placeInactive(false)],
        buynowinactive: ['negatif', 'sama, tapi lewat Buy Now', ['keranjang'], () => placeInactive(true)],

        deactivate: ['positif', '200, hilang dari katalog, tetap di daftar seller (Inactive)', [], () => toggle(0)],
        activate: ['positif', '200, muncul lagi di katalog', [], () => toggle(1)],

        delete: ['positif', '200, hilang dari katalog dan daftar seller, Place Order ditolak', ['seller', 'katalog', 'keranjang'], hapus],
        deleteagain: ['negatif', '404', ['seller', 'katalog', 'keranjang'], () => sesudahHapus(() => tolak(`${HAPUS}/delete`, {}, 404))],
        editdeleted: ['negatif', '404', ['seller', 'katalog', 'keranjang'], () => sesudahHapus(editDeleted)],
        cartdeleted: ['negatif', 'baris tetap ada dan ditandai, checkout ditolak', ['seller', 'katalog', 'keranjang'], () => sesudahHapus(cartDeleted)],
        orderhistory: ['positif', 'pesanan tetap ada, nama produk tampil', ['seller', 'katalog', 'keranjang'], (id) => sesudahHapus((s) => orderHistory(s, id))],
        photos: ['positif', 'semua file foto masih 200', ['seller', 'katalog', 'keranjang'], () => sesudahHapus(photos)],
    };

    // ---------- alat bantu ----------
    const cek = (nama, target, hasil, lulus) => ({ cek: nama, target, hasil, lulus: lulus ? 'Ya' : 'TIDAK' });
    const lewati = (nama, tahap) => ({ cek: nama, target: '-', hasil: `belum dicek (tahap ${tahap} belum siap)`, lulus: '-' });

    async function json(res) {
        const teks = await res.text();
        try {
            return JSON.parse(teks);
        } catch {
            throw new Error(`Server tidak membalas JSON (status ${res.status}). Sudah login user 5 di localhost:8080?`);
        }
    }

    // Token CSRF berganti tiap POST, jadi selalu ambil yang baru.
    async function post(url, data = {}) {
        const { token, hash } = await json(await fetch('/seller/products/create-options', { cache: 'no-store' }));
        if (!hash) throw new Error('Token CSRF tidak didapat. Sudah login sebagai seller user 5?');
        return fetch(url, { method: 'POST', body: new URLSearchParams({ ...data, [token]: hash }) });
    }

    async function kirim(path, data) {
        const res = await post(`/seller/products/${path}`, data);
        return { status: res.status, ...(await json(res)) };
    }

    const halaman = async (url) => (await fetch(url, { cache: 'no-store' })).text();
    const daftar = async () => (await json(await fetch('/seller/products', { cache: 'no-store' }))).data;
    const detail = async (id) => (await json(await fetch(`/seller/products/${id}`, { cache: 'no-store' }))).data;
    const diKatalog = async (id) => (await halaman('/catalog')).includes(`data-product-id="${id}"`);
    const pesan = (r) => `${r.status} ${r.message}`;

    // ---------- keranjang ----------
    async function itemKeranjang(nama) {
        const potongan = (await halaman('/cart')).split('<article').slice(1).map((p) => p.split('</article>')[0]);
        const html = potongan.find((p) => p.includes(`data-name="${nama}"`));
        return html ? { id: html.match(/data-item-id="(\d+)"/)[1], html } : null;
    }

    async function masukKeranjang(id, nama) {
        if (await itemKeranjang(nama)) throw new Error(`"${nama}" sudah ada di keranjang. Keluarkan dulu, lalu ulangi.`);
        const res = await post('/cart/add', { product_id: id, quantity: 1 });
        if (!res.ok) throw new Error(`Persiapan gagal: produk ${id} tidak bisa masuk keranjang (${res.status}).`);
        return itemKeranjang(nama);
    }

    async function cekKeranjang(nama) {
        const item = await itemKeranjang(nama);
        if (!item) return [cek('Item masih di keranjang', 'ada', 'hilang', false)];
        const tanda = item.html.includes('No longer available');
        const akhir = new URL((await post('/cart/checkout', { 'items[]': item.id })).url).pathname;
        return [
            cek('Tanda di keranjang', 'No longer available', tanda ? 'ada' : 'tidak ada', tanda),
            cek('Lanjut checkout', 'kembali ke /cart', akhir, /\/cart$/.test(akhir)),
            await cekMasihAda(nama),
        ];
    }

    // Soft delete tidak memicu ON DELETE CASCADE, jadi baris cart_items harus tetap ada.
    async function cekMasihAda(nama) {
        const ada = !!(await itemKeranjang(nama));
        return cek('Baris di keranjang setelah ditolak', 'tetap ada', ada ? 'tetap ada' : 'hilang', ada);
    }

    // ---------- checkout ----------
    const nomorPesanan = async () => [...(await halaman('/orders')).matchAll(/orders\/(\d+)"/g)].map((m) => m[1]);

    // Tanpa alamat, Place Order ditolak karena alasan lain dan ujinya jadi tidak berarti.
    async function alamatCheckout() {
        const html = await halaman('/checkout');
        const alamat = html.match(/name="address"[^>]*value="(\d+)"/);
        if (!alamat) throw new Error('Halaman checkout tidak punya alamat. Tambahkan alamat user 5 di /addresses, lalu ulangi.');
        return alamat[1];
    }

    async function cobaPesan(alamat, pesananLama) {
        const res = await post('/checkout/place', { address: alamat });
        const akhir = new URL(res.url).pathname;
        const adaPesan = /role="alert">[^<]*no longer available/.test(await res.text());
        const baru = (await nomorPesanan()).filter((n) => !pesananLama.includes(n));
        return [
            cek('Place Order', 'kembali ke /cart', akhir, /\/cart$/.test(akhir)),
            cek('Pesan error', 'no longer available', adaPesan ? 'tampil' : 'tidak tampil', adaPesan),
            cek('Pesanan baru', 0, baru.length, baru.length === 0),
        ];
    }

    async function placeInactive(buyNow) {
        const { name } = await detail(TOGGLE);
        let item = null;
        try {
            if (buyNow) {
                await post('/cart/buy-now', { product_id: TOGGLE, quantity: 1 });
            } else {
                item = await masukKeranjang(TOGGLE, name);
                await post('/cart/checkout', { 'items[]': item.id });
            }
            const alamat = await alamatCheckout();
            const lama = await nomorPesanan();
            await kirim(`${TOGGLE}/toggle-active`, { is_active: 0 });
            const hasil = await cobaPesan(alamat, lama);
            if (!buyNow) hasil.push(await cekMasihAda(name));
            return hasil;
        } finally {
            await kirim(`${TOGGLE}/toggle-active`, { is_active: 1 });
            await keluarkan(item);
        }
    }

    const keluarkan = async (item) => item && post('/cart/remove', { item_id: item.id });

    // ---------- skenario ----------
    async function tolak(path, data, target) {
        const sebelum = JSON.stringify(await daftar());
        const r = await kirim(path, data);
        const sama = sebelum === JSON.stringify(await daftar());
        return [
            cek('Status', target, pesan(r), r.status === target),
            cek('Daftar produk toko 2', 'tidak berubah', sama ? 'tidak berubah' : 'BERUBAH', sama),
        ];
    }

    async function toggle(nilai) {
        const r = await kirim(`${TOGGLE}/toggle-active`, { is_active: nilai });
        const ada = (await daftar()).find((p) => p.id === TOGGLE);
        const hasil = [
            cek('Status', 200, pesan(r), r.status === 200),
            cek('is_active', nilai, r.data?.is_active, r.data?.is_active === nilai),
            cek('Ada di daftar seller', 'ada', ada ? 'ada' : 'tidak ada', !!ada),
        ];
        if (SIAP.seller) {
            const label = nilai ? 'Active' : 'Inactive';
            hasil.push(cek('Label di daftar seller', label, ada?.status, ada?.status === label));
        } else {
            hasil.push(lewati('Label di daftar seller', 'seller'));
        }
        if (SIAP.katalog) {
            const tampil = await diKatalog(TOGGLE);
            hasil.push(cek('Katalog publik', nilai ? 'tampil' : 'tidak tampil', tampil ? 'tampil' : 'tidak tampil', tampil === !!nilai));
        } else {
            hasil.push(lewati('Katalog publik', 'katalog'));
        }
        return hasil;
    }

    async function addInactive() {
        try {
            await kirim(`${TOGGLE}/toggle-active`, { is_active: 0 });
            const { name } = await detail(TOGGLE);
            const sudahAda = await itemKeranjang(name);
            const res = await post('/cart/add', { product_id: TOGGLE, quantity: 1 });
            const isi = await json(res);
            if (res.ok && !sudahAda) await keluarkan(await itemKeranjang(name));
            return [cek('Tambah produk nonaktif', 422, `${res.status} ${isi.message}`, res.status === 422)];
        } finally {
            await kirim(`${TOGGLE}/toggle-active`, { is_active: 1 });
        }
    }

    async function cartInactive() {
        const { name } = await detail(TOGGLE);
        const item = await masukKeranjang(TOGGLE, name);
        try {
            await kirim(`${TOGGLE}/toggle-active`, { is_active: 0 });
            return await cekKeranjang(name);
        } finally {
            await kirim(`${TOGGLE}/toggle-active`, { is_active: 1 });
            await keluarkan(item);
        }
    }

    async function hapus() {
        const p = await detail(HAPUS);
        if (!p) throw new Error(`Produk ${HAPUS} tidak ditemukan. Mungkin sudah dihapus.`);
        if (!confirm(`Hapus produk ${HAPUS} "${p.name}"?\n\nTIDAK BISA DIKEMBALIKAN. Pastikan database sudah di-backup dan pesanan berisi produk ini sudah dibuat.`)) {
            throw new Error('Dibatalkan. Tidak ada yang dihapus.');
        }
        const item = await masukKeranjang(HAPUS, p.name); // barisnya dipakai uji cartdeleted
        await post('/cart/checkout', { 'items[]': item.id });
        let alamat;
        try {
            alamat = await alamatCheckout();
        } catch (e) {
            await keluarkan(item);
            throw e;
        }
        const lama = await nomorPesanan();
        // Disimpan sekarang karena sesudah dihapus detailnya tidak bisa dibaca lagi.
        const simpan = JSON.stringify({ name: p.name, images: p.images.map((i) => i.image_url) });

        const r = await kirim(`${HAPUS}/delete`);
        if (r.status === 200) sessionStorage.setItem(KUNCI, simpan);
        const diDaftar = (await daftar()).some((x) => x.id === HAPUS);
        const tampil = await diKatalog(HAPUS);
        return [
            cek('Status', 200, pesan(r), r.status === 200),
            cek('Daftar seller', 'tidak ada', diDaftar ? 'ada' : 'tidak ada', !diDaftar),
            cek('Katalog publik', 'tidak tampil', tampil ? 'tampil' : 'tidak tampil', !tampil),
            ...(await cobaPesan(alamat, lama)),
        ];
    }

    function sesudahHapus(fungsi) {
        const simpan = sessionStorage.getItem(KUNCI);
        if (!simpan) throw new Error('Jalankan await mzStatus("delete") dulu, di tab yang sama.');
        return fungsi(JSON.parse(simpan));
    }

    async function editDeleted(s) {
        const kategori = (await json(await fetch('/seller/products/create-options'))).categories[0].id;
        return tolak(String(HAPUS), { name: s.name, description: 'uji 3B.3E', price: '1.00', category_id: kategori, stock: 1 }, 404);
    }

    async function cartDeleted(s) {
        const item = await itemKeranjang(s.name);
        const hasil = await cekKeranjang(s.name);
        await keluarkan(item);
        const sisa = await itemKeranjang(s.name);
        hasil.push(cek('Dikeluarkan pembeli', 'hilang', sisa ? 'masih ada' : 'hilang', !sisa));
        return hasil;
    }

    async function orderHistory(s, id) {
        if (!id) throw new Error('Sertakan nomor pesanan user 5 yang memuat produk 6: await mzStatus("orderhistory", 4)');
        const res = await fetch(`/orders/${id}`, { cache: 'no-store' });
        const ada = (await res.text()).includes(s.name);
        return [
            cek('Halaman pesanan', 200, res.status, res.status === 200),
            cek('Nama produk', s.name, ada ? 'tampil' : 'tidak tampil', ada),
        ];
    }

    async function photos(s) {
        if (!s.images.length) return [cek('Foto', 'minimal 1', 'tidak ada foto', false)];
        return Promise.all(s.images.map(async (path) => {
            const { status } = await fetch(`/${path}`, { cache: 'no-store' });
            return cek(path.split('/').pop(), 200, status, status === 200);
        }));
    }

    // ---------- pintu masuk ----------
    async function jalankan(nama, argumen) {
        if (!Object.hasOwn(UJI, nama)) {
            console.error(`Uji "${nama}" tidak ada. Lihat mzStatus.daftar()`);
            return 'TIDAK DIJALANKAN';
        }
        const [jenis, target, syarat, fungsi] = UJI[nama];
        const kurang = syarat.filter((s) => !SIAP[s]);
        if (kurang.length) {
            console.warn(`"${nama}" belum bisa diuji. Tahap yang belum siap: ${kurang.join(', ')}. Tidak ada yang dikirim.`);
            return 'BELUM SIAP';
        }
        console.log(`Uji ${jenis}: ${nama} | target: ${target}`);
        try {
            const hasil = await fungsi(argumen);
            console.table(hasil);
            return hasil.some((h) => h.lulus === 'TIDAK') ? 'GAGAL'
                : hasil.some((h) => h.lulus === '-') ? 'LULUS SEBAGIAN' : 'LULUS';
        } catch (e) {
            console.error(e.message);
            return 'TIDAK SELESAI';
        }
    }

    jalankan.daftar = () => console.table(Object.entries(UJI).map(([nama, [jenis, target, syarat]]) => ({
        nama, jenis, target, siap: syarat.every((s) => SIAP[s]) ? 'Ya' : 'Belum',
    })));

    return jalankan;
})();
mzStatus.daftar();
