<?php 
session_start();
require_once("vendor/autoload.php");

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

if (!function_exists("get_magic_quotes_gpc")) {
    function get_magic_quotes_gpc() {
        return false;
    }
}

use \Slim\Slim;

$app = new Slim();

$app->config("debug", true);

require_once("functions.php");
require_once("site.php");
require_once("admin.php");
require_once("admin-users.php");
require_once("admin-categories.php");
require_once("admin-products.php");



$app->run();

 ?>