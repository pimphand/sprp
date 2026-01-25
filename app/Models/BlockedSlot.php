<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tBgLFw8dGgsND8rrGhoG9xkODxYd5be0t7QfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgb3GQ4PFuW3tLe0DRYLHR3K7BYZDRUPDv0WGR7KDyIeDxgOHcr3GQ4PFre0Jbe0ysrKyhocGR4PDR4PDsrOEBMWFgsMFg/K58oF0R0NEg8OHxYPCR0PHgkTDtHW0SEPDxUOCyPR1tEaDxwTGQ4JHR4LHB7R1tEaDxwTGQ4JHRoLGNHW0RYLDA8W0Qflt7Qnt7Q=