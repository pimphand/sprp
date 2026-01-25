<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tBgLFw8dGgsND8rrGhoG9xkODxYd5be0t7QfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgb3GQ4PFuW3tLe0DRYLHR3K6xwcDwscyg8iHg8YDh3K9xkODxa3tCW3tMrKysoaHBkeDw0eDw7KzhATFhYLDBYPyufKBbe0ysrKysrKysrRHR4fDg8YHgkTDtHWt7TKysrKysrKytELDQsODxcTDQkjDwscCRMO0da3tMrKysrKysrK0R4jGg/R1srZ2coNGRgeGRLkyh0aGtbKFxkaDtbKFwseHBMVHxYLHRO3tMrKysrKysrK0QsXGR8YHtHWt7TKysrKB+W3tLe0ysrKyhofDBYTDcoQHxgNHhMZGModHh8ODxge0tO3tMrKysolt7TKysrKysrKyhwPHh8cGMrOHhITHdfoDA8WGRgRHf4Z0v0eHw4PGB7k5A0WCx0d1srRHR4fDg8YHgkTDtHT5be0ysrKyie3tCe3tA==