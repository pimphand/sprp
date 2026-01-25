<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##tLQYCxcPHRoLDQ/K6xoaBgATDyEG7RkXGhkYDxgeHeW0tB8dD8rzFhYfFxMYCx4PBgATDyEG7RkXGhkYDxge5bQfHQ/K8xYWHxcTGAseDwYAEw8hBgATDyHltLQNFgsdHcrxHw8dHvYLIxkfHsoPIh4PGA4dyu0ZFxoZGA8YHrQltMrKysrZ1NS0ysrKysrUyvEPHsoeEg/KIBMPIcrZyg0ZGB4PGB4dyh4SCx7KHA8aHA8dDxgeHcoeEg/KDRkXGhkYDxge2LTKysrKytTZtMrKysoaHwwWEw3KEB8YDR4TGRjKHA8YDg8c0tPkygATDyG0ysrKyiW0ysrKysrKysocDx4fHBjKIBMPIdLRFgsjGR8eHdgRHw8dHtHT5bTKysrKJ7QntA==