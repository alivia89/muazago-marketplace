<?php
$listUrl = static function (string $status, string $q): string {
    $query = http_build_query(array_filter(['status' => $status, 'q' => $q], static fn (string $v): bool => $v !== ''));

    return site_url('admin/applications') . ($query !== '' ? '?' . $query : '');
};
$date = static fn (?string $v): string => $v ? date('d M Y', strtotime($v)) : '-';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">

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

    <?= view('components/admin-sidebar', ['active' => 'applications']) ?>

    <div class="mz-seller-main">

        <?= view('components/seller-topbar', ['title' => $title]) ?>

        <main class="mz-seller-content">
            <div class="mz-listing-tools">
                <nav class="mz-orders-filters" aria-label="Filter applications by status">
                    <?php foreach ($tabs as $key => $label): ?>
                        <a href="<?= esc($listUrl($key, $q), 'attr') ?>"<?= $status === $key ? ' class="is-active" aria-current="page"' : '' ?>><?= $label ?> (<?= $counts[$key] ?>)</a>
                    <?php endforeach; ?>
                </nav>

                <form method="get" action="<?= site_url('admin/applications') ?>" role="search" class="mz-listing-search">
                    <?php if ($status !== ''): ?><input type="hidden" name="status" value="<?= esc($status, 'attr') ?>"><?php endif; ?>
                    <input type="search" name="q" value="<?= esc($q, 'attr') ?>" maxlength="150" placeholder="Search by shop or applicant" aria-label="Search by shop or applicant">
                    <button type="submit" aria-label="Search"><ion-icon name="search-outline"></ion-icon></button>
                </form>
            </div>

            <?php if ($applications === []): ?>

                <div class="mz-orders-empty">
                    <div class="mz-orders-empty-icon"><ion-icon name="document-text-outline"></ion-icon></div>
                    <?php if ($q !== ''): ?>
                        <h3>No matching applications</h3>
                        <p>Try another shop name, username, or email address.</p>
                        <a href="<?= site_url('admin/applications') ?>" class="mz-btn">Show all applications</a>
                    <?php elseif ($status !== ''): ?>
                        <h3>No <?= strtolower($tabs[$status]) ?> applications</h3>
                        <p>There is nothing to show here right now.</p>
                        <a href="<?= site_url('admin/applications') ?>" class="mz-btn">Show all applications</a>
                    <?php else: ?>
                        <h3>No applications yet</h3>
                        <p>New seller applications will show up here.</p>
                    <?php endif; ?>
                </div>

            <?php else: ?>

                <table class="mz-listing-table">
                    <thead>
                        <tr>
                            <th scope="col">Shop</th>
                            <th scope="col">Applicant</th>
                            <th scope="col">Country</th>
                            <th scope="col">Last updated</th>
                            <th scope="col">Status</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applications as $application): ?>
                            <tr>
                                <td class="mz-listing-product">
                                    <div>
                                        <strong><?= esc($application['store_name']) ?></strong>
                                        <small><?= esc($application['store_username']) ?></small>
                                    </div>
                                </td>
                                <td data-label="Applicant">
                                    <div class="mz-review-person">
                                        <?= esc(trim((string) $application['full_name']) ?: $application['username']) ?>
                                        <small><?= esc($application['email']) ?></small>
                                    </div>
                                </td>
                                <td data-label="Country"><?= esc($application['country'] ?? '-') ?></td>
                                <td data-label="Last updated"><?= $date($application['updated_at'] ?? $application['created_at']) ?></td>
                                <td data-label="Status"><span class="mz-status is-<?= esc(strtolower($application['approval_status']), 'attr') ?>"><?= esc($application['approval_status']) ?></span></td>
                                <td data-label="Action">
                                    <a class="mz-listing-edit" href="<?= site_url('admin/applications/' . $application['id']) ?>" aria-label="<?= $application['approval_status'] === 'Pending' ? 'Review' : 'View' ?> <?= esc($application['store_name'], 'attr') ?>"><?= $application['approval_status'] === 'Pending' ? 'Review' : 'View' ?></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            <?php endif; ?>
        </main>

        <footer class="mz-seller-foot">&copy; <?= date('Y') ?> MuazaGo</footer>
    </div>

</div>

<?= $this->include('components/page-scripts') ?>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</body>
</html>
