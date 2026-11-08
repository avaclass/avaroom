<?php
declare(strict_types=1);
use AVClass\Core\Application;
use AVClass\Core\Database;
use AVClass\Core\PluginManager;
use AVClass\Core\Router;
use AVClass\Core\Translator;
use AVClass\Core\View;
$root = dirname(__DIR__);
$config = require $root . '/config/app.php';
date_default_timezone_set($config['timezone']);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('avclass_session');
    session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax','use_strict_mode'=>true,'cookie_secure'=>(!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')]);
}
$db = new Database(require $root . '/config/database.php');
Translator::load($config['locale'], $root . '/languages/' . $config['locale'] . '/messages.php');
$view = new View($root . '/resources/views', $root . '/storage/cache/twig');
$router = new Router();
$plugins = new PluginManager($root . '/plugins', $router, $view, $db);
$app = new Application($root, $config, $db, $view, $router, $plugins);
require $root . '/routes/web.php';
$plugins->bootEnabled();
