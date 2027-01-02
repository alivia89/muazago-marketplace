<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

    <meta name="csrf-header" content="<?= csrf_header() ?>">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">

    <title><?= esc($title) ?> - Admin Panel - MuazaGo</title>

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

    <?= view('components/admin-sidebar', ['active' => 'categories']) ?>

    <div class="mz-seller-main">

        <?= view('components/seller-topbar', ['title' => $title]) ?>

        <main class="mz-seller-content">
            <?php if (session('success')): ?>
                <div class="mz-flash" role="status"><ion-icon name="checkmark-circle-outline"></ion-icon> <?= esc(session('success')) ?></div>
            <?php endif; ?>
            <?php if (session('error')): ?>
                <div class="mz-flash is-error" role="alert"><ion-icon name="alert-circle-outline"></ion-icon> <?= esc(session('error')) ?></div>
            <?php endif; ?>

            <div class="mz-flash is-error" id="mzFormMessage" role="alert" tabindex="-1" hidden></div>

            <div id="mzCategories">
                <form class="mz-category-add" method="post" action="<?= site_url('admin/categories') ?>" novalidate>
                    <?= csrf_field() ?>
                    <div class="mz-field">
                        <label for="newCategory">New category</label>
                        <input type="text" id="newCategory" name="name" maxlength="<?= $maxName ?>" autocomplete="off" required aria-describedby="newCategoryError">
                        <small class="mz-field-error" id="newCategoryError" hidden></small>
                    </div>
                    <button type="submit" class="mz-btn">Add category</button>
                </form>

                <?php if ($categories === []): ?>

                    <div class="mz-orders-empty">
                        <div class="mz-orders-empty-icon"><ion-icon name="albums-outline"></ion-icon></div>
                        <h3>No categories yet</h3>
                        <p>Sellers need at least one category before they can add a listing.</p>
                    </div>

                <?php else: ?>

                    <p class="mz-category-note">Only empty categories can be deleted. Products deleted by sellers still count, because past orders need them.</p>

                    <table class="mz-listing-table">
                        <thead>
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Products</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $category): ?>
                                <?php $id = (int) $category['id']; $total = (int) $category['total']; $name = esc($category['name'], 'attr'); ?>
                                <tr>
                                    <td class="mz-listing-product">
                                        <strong data-view><?= esc($category['name']) ?></strong>
                                        <form class="mz-category-rename" data-rename method="post" action="<?= site_url('admin/categories/' . $id) ?>" novalidate hidden>
                                            <?= csrf_field() ?>
                                            <div class="mz-field">
                                                <input type="text" name="name" value="<?= $name ?>" maxlength="<?= $maxName ?>" autocomplete="off" required aria-label="New name for <?= $name ?>" aria-describedby="renameError<?= $id ?>">
                                                <small class="mz-field-error" id="renameError<?= $id ?>" hidden></small>
                                            </div>
                                            <button type="submit" class="mz-btn">Save</button>
                                            <button type="button" class="mz-back-btn" data-cancel>Cancel</button>
                                        </form>
                                    </td>
                                    <td data-label="Products">
                                        <div>
                                            <?= $total ?>
                                            <?php if ((int) $category['deleted'] > 0): ?><small>Includes <?= (int) $category['deleted'] ?> deleted</small><?php endif; ?>
                                        </div>
                                    </td>
                                    <td data-label="Action">
                                        <div class="mz-listing-actions">
                                            <button type="button" class="mz-link-btn" data-edit aria-label="Rename <?= $name ?>">Rename</button>
                                            <?php if ($total === 0): ?>
                                                <button type="button" class="mz-link-btn is-danger" data-url="<?= site_url('admin/categories/' . $id . '/delete') ?>" data-delete="<?= $name ?>" aria-label="Delete <?= $name ?>">Delete</button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                <?php endif; ?>
            </div>
        </main>

        <footer class="mz-seller-foot">&copy; <?= date('Y') ?> MuazaGo</footer>
    </div>

</div>

<?= $this->include('components/page-scripts') ?>
<script src="<?= base_url('assets/js/seller-listings.js') ?>"></script>
<script src="<?= base_url('assets/js/admin-categories.js') ?>"></script>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>
</html>
