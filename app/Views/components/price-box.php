
<?php
$price = $price ?? '';
$oldPrice = $oldPrice ?? '';
?>

<div class="price-box">
    <p class="price"><?= esc($price) ?></p>

    <?php if (!empty($oldPrice)): ?>
        <del><?= esc($oldPrice) ?></del>
    <?php endif; ?>
</div>
