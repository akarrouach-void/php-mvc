<?php

define('DS', DIRECTORY_SEPARATOR);
define('ROOT', dirname(dirname(__FILE__)));

// Parse the URL from REQUEST_URI instead of relying on $_GET['url']
$url = isset($_GET['url']) ? $_GET['url'] : '';

if (empty($url)) {
    $url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $url = trim($url, '/');
}

require_once (ROOT . DS . 'library' . DS . 'bootstrap.php');