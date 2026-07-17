<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// لو الموقع في وضع الصيانة...
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// تحميل الـ Composer autoloader...
require __DIR__.'/../vendor/autoload.php';

// تشغيل التطبيق والرد على الريكوست...
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
