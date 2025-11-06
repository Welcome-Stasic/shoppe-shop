<?php
$mapRoute = [
    ['route' => 'shop', 'name' => 'Каталог'],
    ['route' => 'blog', 'name' => 'Блог'],
    ['route' => 'ourHistory', 'name' => 'Наша история'],
];
?>
<header>
    <div class="container header-container">
        <div class="header-wrapper">
            <div class="header-logo">
                <a href="/practika/"><img class="header-logo_img" src="images/SHOPPE.svg"></a>
            </div>
            <div class="header-menu">
                <div class="header-corzina mobile-show">
                    <a href="#" class=" corzina-item"><img src="images/shopping-cart 1.png"> <div class='count-shop'>1</div></a>
                </div>
                <div class="burder-btn mobile-show">
                    <span></span>
                </div>
                <ul class="header-menu-item">
                <?php foreach($mapRoute as $item): ?>
                        <li><a href="<?= $item['route'] ?>"><?= $item['name'] ?></a></li>
                <?endforeach;?>
                </ul>
                <div class="vertical-line_redelitel mobile-hide"></div>
                <div class="header-menu_img mobile-hide">
                    <a href="#"><img src="images/Icon color.png" alt=""></a>
                    <a href="#"><img src="images/shopping-cart 1.png" alt=""></a>
                    <a href="#"><img src="images/Icon-Profile.png" alt=""></a>
                </div>
            </div>
        </div>
    </div>
</header>