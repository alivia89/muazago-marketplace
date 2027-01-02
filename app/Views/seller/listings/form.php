<?php
/* Form tambah dan edit produk. $product null = tambah, berisi = edit (kondisi, tipe, dan nama ukuran lama terkunci). */
$editing = $product !== null;
$condition = $product['product_condition'] ?? '';
$type = $product['product_type'] ?? 'single';
$imageSrc = static fn (string $path): string => preg_match('#^https?://#i', $path) ? $path : base_url(ltrim($path, '/'));
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <meta name="csrf-header" content="<?= csrf_header() ?>">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">

    <title><?= esc($title) ?> - Shop Manager - MuazaGo</title>

    <link rel="stylesheet" href="<?= base_url('assets/css/components.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/homepage.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/addresses.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/profile.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/orders.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/seller.css') ?>">
</head>

<body class="muazago-home">

<div class="mz-seller-app">

    <?= view('components/seller-sidebar', ['store' => $store, 'active' => 'listings']) ?>

    <div class="mz-seller-main">

        <?= view('components/seller-topbar', ['title' => $title]) ?>

        <main class="mz-seller-content">
            <form class="mz-listing-form" id="mzListingForm" method="post" enctype="multipart/form-data" novalidate
                action="<?= site_url('seller/products' . ($editing ? '/' . $product['id'] : '')) ?>"
                <?php if ($editing): /* data-base-url: alamat dasar foto. off: browser tidak mengisi ulang nilai lama saat halaman dibuka lewat Back */ ?>data-editing data-base-url="<?= base_url('/') ?>" autocomplete="off"<?php endif; ?>

                data-done-url="<?= site_url('seller/listings') ?>">

                <div class="mz-flash is-error" id="mzFormMessage" role="alert" tabindex="-1" hidden></div>

                <!-- PHOTOS -->
                <section class="mz-profile-card">
                    <div class="mz-section-head">
                        <span class="mz-section-icon"><ion-icon name="images-outline"></ion-icon></span>
                        <div>
                            <h3>Photos</h3>
                            <p><?= $editing ? 'Keep' : 'Add' ?> 1 to 5 photos. The first one is your main photo.<?= $editing ? ' Photo changes are saved right away.' : '' ?></p>
                        </div>
                    </div>

                    <div class="mz-photo-grid" id="mzPhotoGrid">
                        <?php /* digambar ulang oleh seller-listings.js, lengkap dengan tombol hapus */ ?>
                        <?php foreach ($product['images'] ?? [] as $index => $image): ?>
                            <div class="mz-photo-item" data-image-id="<?= (int) $image['id'] ?>">
                                <img src="<?= esc($imageSrc($image['image_url']), 'attr') ?>" alt="Photo <?= $index + 1 ?>">
                                <?php if ($index === 0): ?><span>Main</span><?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                        <label class="mz-photo-add" id="mzPhotoAdd">
                            <ion-icon name="image-outline"></ion-icon>
                            <span id="mzPhotoLabel">Add photos</span>
                            <small id="mzPhotoLeft">5 remaining</small>
                            <input type="file" id="photos" accept="image/jpeg,image/png" multiple aria-describedby="photosHint photosError">
                        </label>
                    </div>
                    <div class="mz-field">
                        <small id="photosHint">JPEG or PNG, up to 2 MB and 3000 x 3000 pixels each.</small>
                        <small id="photosStatus" role="status"></small>
                        <small class="mz-field-error" id="photosError" role="alert" hidden></small>
                    </div>
                </section>

                <!-- ITEM DETAILS -->
                <section class="mz-profile-card">
                    <div class="mz-section-head">
                        <span class="mz-section-icon"><ion-icon name="shirt-outline"></ion-icon></span>
                        <div>
                            <h3>Item Details</h3>
                            <p>Condition and stock type cannot be changed after you publish.</p>
                        </div>
                    </div>

                    <fieldset class="mz-choice"<?= $editing ? ' disabled' : '' ?>>
                        <legend>Condition <b>*</b></legend>
                        <label class="mz-default-box">
                            <input type="radio" name="product_condition" value="preloved"<?= $condition === 'preloved' ? ' checked' : '' ?> aria-describedby="product_conditionError">
                            <span><strong>Preloved</strong><small>Used before. Shown with the Vintage label.</small></span>
                        </label>
                        <label class="mz-default-box">
                            <input type="radio" name="product_condition" value="ready_stock"<?= $condition === 'ready_stock' ? ' checked' : '' ?> aria-describedby="product_conditionError">
                            <span><strong>Ready stock</strong><small>New and ready to ship.</small></span>
                        </label>
                        <small class="mz-field-error" id="product_conditionError" hidden></small>
                    </fieldset>

                    <div class="mz-field">
                        <label for="category_id">Category <b>*</b></label>
                        <select id="category_id" name="category_id" aria-describedby="category_idError">
                            <option value="">Choose a category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= (int) $category['id'] ?>"<?= $editing && (int) $category['id'] === (int) $product['category_id'] ? ' selected' : '' ?>><?= esc($category['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="mz-field-error" id="category_idError" hidden></small>
                    </div>

                    <div class="mz-field">
                        <label for="name">Title <b>*</b></label>
                        <input type="text" id="name" name="name" value="<?= esc($product['name'] ?? '', 'attr') ?>" maxlength="150" autocomplete="off" aria-describedby="nameHint nameError">
                        <small id="nameHint">Up to 150 characters. Use words buyers would search for.</small>
                        <small class="mz-field-error" id="nameError" hidden></small>
                    </div>

                    <div class="mz-field">
                        <label for="description">Description <em>(optional)</em></label>
                        <textarea id="description" name="description" rows="6" aria-describedby="descriptionHint">
<?= esc($product['description'] ?? '') ?></textarea>
                        <small id="descriptionHint">Material, measurements, and any flaws buyers should know about.</small>
                    </div>
                </section>

                <!-- PRICE & STOCK -->
                <section class="mz-profile-card">
                    <div class="mz-section-head">
                        <span class="mz-section-icon"><ion-icon name="pricetag-outline"></ion-icon></span>
                        <div>
                            <h3>Price &amp; Stock</h3>
                            <p>Shipping is set per order when you approve it.</p>
                        </div>
                    </div>

                    <div class="mz-field mz-field-short">
                        <label for="price">Price in USD <b>*</b></label>
                        <input type="text" id="price" name="price" value="<?= esc($product['price'] ?? '', 'attr') ?>" inputmode="decimal" placeholder="0.00" autocomplete="off" aria-describedby="priceError">
                        <small class="mz-field-error" id="priceError" hidden></small>
                    </div>

                    <fieldset class="mz-choice"<?= $editing ? ' disabled' : '' ?>>
                        <legend>Stock type <b>*</b></legend>
                        <label class="mz-default-box">
                            <input type="radio" name="product_type" value="single"<?= $type === 'single' ? ' checked' : '' ?>>
                            <span><strong>Single</strong><small>One stock number, no sizes to choose.</small></span>
                        </label>
                        <label class="mz-default-box">
                            <input type="radio" name="product_type" value="variant"<?= $type === 'variant' ? ' checked' : '' ?> aria-describedby="variantHint">
                            <span><strong>With sizes</strong><small id="variantHint">Stock per size. Ready stock only.</small></span>
                        </label>
                    </fieldset>

                    <div class="mz-field mz-field-short" id="mzStockField">
                        <label for="stock">Stock <b>*</b></label>
                        <input type="text" id="stock" name="stock" value="<?= esc($product['stock'] ?? '', 'attr') ?>" inputmode="numeric" autocomplete="off" aria-describedby="stockError">
                        <small class="mz-field-error" id="stockError" hidden></small>
                    </div>

                    <div id="mzSizeField" hidden>
                        <?php if ($editing): ?><div class="mz-field"><small id="sizeLockedHint">Published sizes cannot be renamed or removed. Set the quantity to 0 when a size is sold out.</small></div><?php endif; ?>
                        <div id="mzSizeRows">
                            <?php foreach ($product['variants'] ?? [] as $variant): ?>
                                <div class="mz-size-row" data-variant-id="<?= (int) $variant['id'] ?>">
                                    <div class="mz-field"><label>Size <input type="text" data-size value="<?= esc($variant['size'], 'attr') ?>" readonly aria-describedby="sizeLockedHint"></label></div>
                                    <div class="mz-field"><label>Quantity <input type="text" data-quantity value="<?= esc($variant['quantity'], 'attr') ?>" inputmode="numeric"></label></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" class="mz-link-btn" id="mzAddSize">+ Add size</button>
                        <div class="mz-field"><small class="mz-field-error" id="sizesError" hidden></small></div>
                    </div>
                </section>

                <template id="mzSizeRow">
                    <div class="mz-size-row">
                        <div class="mz-field"><label>Size <input type="text" data-size maxlength="50" placeholder="S, M, 38..." autocomplete="off"></label></div>
                        <div class="mz-field"><label>Quantity <input type="text" data-quantity inputmode="numeric" autocomplete="off"></label></div>
                        <button type="button" class="mz-link-btn is-danger" data-remove-size>Remove</button>
                    </div>
                </template>

                <div class="mz-listing-bar">
                    <?php if (! $editing): ?>
                        <p>Your listing goes live as soon as you publish it.</p>
                    <?php elseif ($product['is_active'] === 1): ?>
                        <p>Buyers see your changes as soon as you save them.</p>
                    <?php else: ?>
                        <p>This listing is inactive, so buyers cannot see it.</p>
                    <?php endif; ?>
                    <a href="<?= site_url('seller/listings') ?>" class="mz-btn mz-btn-outline">Cancel</a>
                    <button type="submit" class="mz-btn" id="mzPublish" data-busy="<?= $editing ? 'Saving...' : 'Publishing...' ?>"><?= $editing ? 'Save changes' : 'Publish' ?></button>
                </div>
            </form>
        </main>

        <footer class="mz-seller-foot">&copy; <?= date('Y') ?> MuazaGo</footer>
    </div>

</div>

<?= $this->include('components/page-scripts') ?>
<script src="<?= base_url('assets/js/seller-listings.js') ?>"></script>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>
</html>
