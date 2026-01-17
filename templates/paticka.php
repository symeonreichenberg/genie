<?php
/** @var string $id */
/** @var string $title */
/** @var string $content */
?>
<section id="<?= htmlspecialchars($id) ?>" class="paticka mt-5">
    <div class="row">
        <div class="col">
            <?= $content ?>
        </div>
    </div>
</section>
