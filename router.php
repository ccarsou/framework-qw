<?php
// router.php - Ponto de entrada com reescrita manual
if (file_exists(__DIR__ . $_SERVER['REQUEST_URI'])) {
    return false; // Serve arquivos estáticos (CSS, JS, etc)
}

require_once 'app/core/Router.php';

$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$query = parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY);

if ($query) {
    parse_str($query, $get);
    $_GET = array_merge($_GET, $get);
}

(new Router())->route(ltrim($url, '/'));
