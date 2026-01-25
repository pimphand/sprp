<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tBgLFw8dGgsND8rrGhoG9xkODxYd5be0t7QfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgb3GQ4PFuW3tLe0DRYLHR3K/A8Q/RUTFhbwEw8WDsoPIh4PGA4dyvcZDg8Wt7Qlt7TKysrKGhwZHg8NHg8Oys4eCwwWD8rnytEcDxAJHRUTFhYJEBMPFg4d0eW3tLe0ysrKyhocGR4PDR4PDsrOEBMWFgsMFg/K58oF0Q0ZDg/R1srRGAsXD9HWytEWDyAPFtHWytETHQkLDR4TIA/RB+W3tLe0ysrKyhocGR4PDR4PDsrODQsdHh3K58oFt7TKysrKysrKytETHQkLDR4TIA/RyufoytEMGRkWDwsY0da3tMrKysoH5be0t7TKysrKGh8MFhMNyhAfGA0eExkYyhocGREcCxcd0tO3tMrKysolt7TKysrKysrKyhwPHh8cGMrOHhITHdfoEgsd9wsYI9L8DxD9FRMWFvocGREcCxfk5A0WCx0d1srRHRUTFhYJEBMPFg4JEw7R0+W3tMrKysont7Qnt7Q=