<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tBgLFw8dGgsND8rrGhoG9xkODxYd5be0t7QfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgb3GQ4PFuW3tLe0DRYLHR3K/g8LDRIPHOsgCxMWCwwTFhMeI8oPIh4PGA4dyvcZDg8Wt7Qlt7TKysrKGhwZHg8NHg8Oys4QExYWCwwWD8rnygXRDxcaFhkjDw8JEw7R1tEhDw8VDgsj0dbRCxYWGSEPDgkaDxwTGQ4d0Qflt7TKysrKGhwZHg8NHg8Oys4NCx0eHcrnygXRCxYWGSEPDgkaDxwTGQ4d0crn6MrRCxwcCyPRB+W3tMrKysoaHwwWEw3KEB8YDR4TGRjKHg8LDRIPHNLTJcocDx4fHBjKzh4SEx3X6AwPFhkYER3+GdIG6xoaBvcZDg8WHQbvFxoWGSMPD+TkDRYLHR3WytEPFxoWGSMPDwkTDtHT5cont7Qnt7Q=