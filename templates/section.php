<?php
/** @var string $id */
/** @var string $title */
/** @var string $content */
?>
<section id="<?= htmlspecialchars($id) ?>">
    <div class="row">
        <div class="col">
            <?= $content ?>
        </div>
    </div>
</section>
