<?php
$MainCatalog = [
    ['img' => 'images/Item1.png', 'name' => 'Lira Earrings', 'price' => '$ 20,00'],
    ['img' => 'images/Item2.png', 'name' => 'Hal Earrings', 'price' => '$ 25,00'],
    ['img' => 'images/Item3.png', 'name' => 'Kaede Hair Pin Set Of 3 ', 'price' => '$ 30,00'],
    ['img' => 'images/Item4.png', 'name' => 'Hair Pin Set of 3', 'price' => '$ 30,00'],
    ['img' => 'images/Item5.png', 'name' => 'Plaine Necklace', 'price' => '$ 19,00'],
    ['img' => 'images/Item6.png', 'name' => 'Yuki Hair Pin Set of 3', 'price' => '$ 29,00'],
]

?>
<section class="main-catalog">
    <div class="container">
        <div class="main-catalog-title">
            Shop The Latest
            <a href="shop" class="main-catalog_link-more">
                View All
            </a>
        </div>
        <div class="main-catalog">
            <div class="row main-catalog_row">
                <? foreach ($MainCatalog as $item): ?>
                <div class="col-6 col-md-4">
                    <div class="item-image mb-2">
                        <img src="<?= $item['img'] ?>">
                    </div>
                    <div class="item-priceandtitle">
                        <?= $item['name'] ?>
                        <div class="item-price">
                            <?= $item['price'] ?>
                        </div>
                    </div>
                </div>
                <? endforeach; ?>
            </div>
        </div>
    </div>
</section>