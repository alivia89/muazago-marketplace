
<?php
$text = $text ?? '';
?>

<?php if (!empty($text)): ?>
    <p class="showcase-badge">
        <?= esc($text) ?>
    </p>
<?php endif; ?>
