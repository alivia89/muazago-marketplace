
<section class="mz-page-header">
    <div class="mz-container">
        <div class="mz-page-header-content">

            <h1><?= esc($title ?? 'Shop & Catalog') ?></h1>

            <p>
                <?= esc($description ?? '') ?>
            </p>

            <nav aria-label="Breadcrumb">
                <ol class="mz-breadcrumb-list">
                    <?php foreach (($breadcrumbs ?? []) as $i => $crumb): ?>
                        <?php $last = $i === count($breadcrumbs) - 1; ?>

                        <li>
                            <?php if (!$last && !empty($crumb['href'])): ?>
                                <a href="<?= esc($crumb['href']) ?>">
                                    <?= esc($crumb['label']) ?>
                                </a>
                            <?php else: ?>
                                <span aria-current="page">
                                    <?= esc($crumb['label']) ?>
                                </span>
                            <?php endif; ?>
                        </li>

                        <?php if (!$last): ?>
                            <li class="mz-breadcrumb-separator">
                                <ion-icon name="chevron-forward-outline"></ion-icon>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ol>
            </nav>

        </div>
    </div>
</section>
