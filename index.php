<? include 'header.php' ?>

<?php
$url = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$url = preg_replace('#^practika/#', '', $url);
switch ($url) {
    case 'practika':
        include 'pages/home/index.php';
        break;
    case 'blog':
        include 'pages/blog/index.php';
        break;
    case 'shop':
        include 'pages/catalog/index.php';
        break;
    case 'home':
        include 'pages/home/index.php';
        break;
    case 'ourHistory':
        include 'pages/ourHistory/index.php';
        break;
    default:
        echo '<h1>Страница не найдена (404)</h1>';
        break;
}
?>
<? include 'footer.php' ?>
<?php
/*
$url = isset($_GET['url']) ? trim($_GET['url'], '/') : 'home';

$pagePath = "pages/$url";

if (file_exists($pagePath)) {
    include $pagePath;
} else {
    http_response_code(404);
        include "pages/404.php";
}
        */
?>