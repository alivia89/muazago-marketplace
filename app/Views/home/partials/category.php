<?php
$categories = [
    [
        'name' => 'T-Shirts & Tops',
        'image' => 'tshirts-tops.png',
        'filter' => 'clothes'
    ],
    [
        'name' => 'Shirts',
        'image' => 'shirts.png',
        'filter' => 'mens-fashion'
    ],
    [
        'name' => 'Hoodies & Sweaters',
        'image' => 'hoodies-sweaters.png',
        'filter' => 'clothes'
    ],
    [
        'name' => 'Jackets & Outerwear',
        'image' => 'jackets-outerwear.png',
        'filter' => 'jacket'
    ],
    [
        'name' => 'Pants & Trousers',
        'image' => 'pants-trousers.png',
        'filter' => 'clothes'
    ],
    [
        'name' => 'Jeans & Denim',
        'image' => 'jeans-denim.png',
        'filter' => 'clothes'
    ],
    [
        'name' => 'Shorts',
        'image' => 'shorts.png',
        'filter' => 'clothes'
    ],
    [
        'name' => 'Dresses & Skirts',
        'image' => 'dresses-skirts.png',
        'filter' => 'clothes'
    ],
    [
        'name' => 'Activewear & Sport',
        'image' => 'activewear-sport.png',
        'filter' => 'sports'
    ],
    [
        'name' => 'Other Apparel',
        'image' => 'other-apparel.png',
        'filter' => ''
    ],
];
?>

<section class="mz-section mz-category-section" id="categories">
    <div class="mz-container">

        <div class="mz-section-heading">
            <div>
                <h2>Shop by Category</h2>
                <p>Browse curated apparel collections</p>
            </div>

            <a
                href="<?= site_url('catalog') ?>"
                class="mz-section-link"
            >
                View all categories
                <ion-icon name="arrow-forward-outline"></ion-icon>
            </a>
        </div>

        <div class="mz-category-grid">

            <?php foreach ($categories as $category): ?>

                <?php
                $url = site_url('catalog');

                if ($category['filter'] !== '') {
                    $url .= '?category=' . rawurlencode($category['filter']);
                }
                ?>

                <a
                    href="<?= esc($url) ?>"
                    class="mz-category-card"
                >
                    <span class="mz-category-image">
                        <img
                            src="<?= base_url('assets/images/categories/' . $category['image']) ?>"
                            alt="<?= esc($category['name']) ?>"
                            loading="lazy"
                        >
                    </span>

                    <span class="mz-category-name">
                        <?= esc($category['name']) ?>
                    </span>
                </a>

            <?php endforeach; ?>

        </div>

    </div>
</section>