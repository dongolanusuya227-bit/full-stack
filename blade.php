<?php
require_once __DIR__ . '/vendor/autoload.php';

use eftec\bladeone\BladeOne;

$views = __DIR__ . '/views';
$cache = __DIR__ . '/cache';

$blade = new BladeOne($views, $cache, BladeOne::MODE_DEBUG);

// Share what the header needs on every page
$blade->share('username', $_SESSION['username'] ?? null);
$blade->share('userId', $_SESSION['user_id'] ?? null);
