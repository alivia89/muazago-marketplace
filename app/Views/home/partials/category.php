<?php $categories = \App\Models\CategoryModel::menu(); ?>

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

                <a
                    href="<?= site_url('catalog') . '?category=' . $category['slug'] ?>"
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