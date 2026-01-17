<?php
require __DIR__ . '/templates/head.php';
require __DIR__ . '/templates/navbar.php';
require __DIR__ . '/templates/header.php';
require_once __DIR__ . '/lib/DokuWikiRenderer.php';

$contentMap = require __DIR__ . '/config/content-map.php';
$doku = new DokuWikiRenderer(__DIR__ . '/admin');
function renderBlock(array $block, array $contentMap, DokuWikiRenderer $doku): void
{
    switch ($block['type']) {
        case 'part':
            $id = $block['id'];
            $img = $block['img'];
            $name = $block['name'];
            require __DIR__ . '/templates/part.php';
            break;
        case 'section':
            $id = $block['id'];
            $content = $doku->renderPage(
                __DIR__ . '/admin/data/pages/' . $contentMap[$block['content']]
            );
            require __DIR__ . '/templates/section.php';
            break;
        case 'paticka':
            $id = $block['id'];
            $content = $doku->renderPage(
                __DIR__ . '/admin/data/pages/' . $contentMap[$block['content']]
            );
            require __DIR__ . '/templates/paticka.php';
            break;
        case 'autorstvo':
            ?>
            <section>
                <div class="row justify-content-center">
                    <?php foreach ($block['columns'] as $col): ?>
                        <div class="col-lg-4 col-md-6 col-12">
                            <?php
                            $content = $doku->renderPage(
                                __DIR__ . '/admin/data/pages/' . $contentMap[$col['content']]
                            );
                            require __DIR__ . '/templates/author.php';
                            ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php
            break;
    }
}
$layout = [
    ['type' => 'part', 'id' => 'uvod', 'img' => '/img/kolaz1.png', 'name' => ''],
    ['type' => 'section', 'id' => 'uvod-content', 'content' => 'uvod'],
    ['type' => 'part', 'id' => 'o-hre', 'img' => '/img/kolaz2.png', 'name' => 'O hře'],
    ['type' => 'section', 'id' => 'o-hre-content', 'content' => 'o-hre'],
    ['type' => 'part', 'id' => 'prakticke', 'img' => '/img/kolaz3.png', 'name' => 'Praktické'],
    ['type' => 'section', 'id' => 'prakticke-content', 'content' => 'prakticke'],
    ['type' => 'part', 'id' => 'autorsky-tym', 'img' => '/img/kolaz4.png', 'name' => 'Autorský tým'],
    ['type' => 'section', 'id' => 'autorsky-tym-content', 'content' => 'autorsky-tym'], 
    [
        'type' => 'autorstvo',
        'columns' => [
            ['content' => 'vendula'],
            ['content' => 'zuzana1'],
            ['content' => 'zuzana2']
        ]
    ],
    ['type' => 'paticka', 'id' => 'footer', 'content' => 'footer'],
];

?>
<div class="container">
<?php
foreach ($layout as $block) {
    renderBlock($block, $contentMap, $doku);
}
require __DIR__ . '/templates/footer.php';
?>
</div>
