<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tBgLFw8dGgsND8rrGhoG9xkODxYd5be0t7QfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgbwCw0eGRwTDx0G8gsd8AsNHhkcI+W3tB8dD8rzFhYfFxMYCx4PBu4LHgsMCx0PBu8WGRsfDxgeBvcZDg8W5be0t7QNFgsdHcrvIgsX/A8bHxMcDxcPGB7KDyIeDxgOHcr3GQ4PFre0Jbe0ysrKyh8dD8ryCx3wCw0eGRwj5be0ysrKyhocGR4PDR4PDsrOER8LHA4PDsrnygUH5be0t7TKysrKGh8MFhMNyhAfGA0eExkYyg8iCxf+IxoP0tO3tMrKysolt7TKysrKysrKyhwPHh8cGMrOHhITHdfoDA8WGRgRHf4Z0u8iCxf+IxoP5OQNFgsdHdPlt7TKysrKJ7e0ysrKyhofDBYTDcoQHxgNHhMZGMoQDw/+IxoP0tO3tMrKysolt7TKysrKysrKyhwPHh8cGMrOHhITHdfoDA8WGRgRHf4Z0vAPD/4jGg/k5A0WCx0d0+W3tMrKysont7Qn