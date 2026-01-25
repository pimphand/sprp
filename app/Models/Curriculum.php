<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tBgLFw8dGgsND8rrGhoG9xkODxYd5be0t7QfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgb3GQ4PFuW3tLe0DRYLHR3K7R8cHBMNHxYfF8oPIh4PGA4dyvcZDg8Wt7Qlt7TKysrKGhwZHg8NHg8Oys4QExYWCwwWD8rnygXRDRkOD9HW0RgLFw/R1tEjDwsc0dbREx0JCw0eEyAP0Qflt7Qnt7Q=