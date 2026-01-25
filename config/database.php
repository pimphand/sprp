<?php

$encPath = __DIR__.'/database.enc.php';

if (!function_exists('bolt_decrypt')) {
    throw new RuntimeException('phpBolt loader missing');
}
if (!defined('PHP_BOLT_KEY')) {
    $key = getenv('PHP_BOLT_KEY');
    if ($key === false || $key === '') {
        throw new RuntimeException('PHP_BOLT_KEY missing');
    }
    define('PHP_BOLT_KEY', $key);
}

$cfgKey = '__bolt_cfg_database';
$GLOBALS[$cfgKey] = null;

$ret = require $encPath;

// kalau bolt_decrypt tidak return, ambil dari global
$cfg = is_array($ret) ? $ret : ($GLOBALS[$cfgKey] ?? null);
unset($GLOBALS[$cfgKey]);

if (!is_array($cfg)) {
    throw new RuntimeException('database.enc.php returned invalid config');
}

return $cfg;
