
<?php
$rating = (int) ($rating ?? 0);
?>

<div class="showcase-rating">
    <?php for ($i = 0; $i < $rating; $i++): ?>
        <ion-icon name="star"></ion-icon>
    <?php endfor; ?>
</div>
