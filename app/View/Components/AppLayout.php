<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##tLQYCxcPHRoLDQ/K6xoaBgATDyEG7RkXGhkYDxgeHeW0tB8dD8rzFhYfFxMYCx4PBgATDyEG7RkXGhkYDxge5bQfHQ/K8xYWHxcTGAseDwYAEw8hBgATDyHltLQNFgsdHcrrGhr2CyMZHx7KDyIeDxgOHcrtGRcaGRgPGB60JbTKysrK2dTUtMrKysrK1MrxDx7KHhIPyiATDyHK2coNGRgeDxgeHcoeEgseyhwPGhwPHQ8YHh3KHhIPyg0ZFxoZGA8YHti0ysrKysrU2bTKysrKGh8MFhMNyhAfGA0eExkYyhwPGA4PHNLT5MoAEw8htMrKysoltMrKysrKysrKHA8eHxwYyiATDyHS0RYLIxkfHh3YCxoa0dPltMrKysontCe0