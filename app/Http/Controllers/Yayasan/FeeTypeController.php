<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tBgLFw8dGgsND8rrGhoG8h4eGgbtGRgeHBkWFg8cHQYDCyMLHQsY5be0t7QfHQ/K6xoaBvIeHhoG7RkYHhwZFhYPHB0G7RkYHhwZFhYPHOW3tB8dD8rrGhoG9xkODxYdBv0NEhkZFuW3tLe0DRYLHR3K8A8P/iMaD+0ZGB4cGRYWDxzKDyIeDxgOHcrtGRgeHBkWFg8ct7Qlt7TKysrKGh8MFhMNyhAfGA0eExkYyhMYDg8i0tO3tMrKysolt7TKysrKysrKys4dDRIZGRYdyufK/Q0SGRkW5OQhEx4S0gW3tMrKysrKysrKysrKytnZyusXDBMWygwTCyMLyhcLHR0LFsrVyh4LERMSCxgYIwu3tMrKysrKysrKysrKytEXCx0d8A8P/iMaDx3YDBMWFh3R1re0t7TKysrKysrKysrKysrZ2crrFwwTFsoMEwsjC8oTGA4TIBMOHwsWytXKHgsRExILGMrVyhAPD/4jGg/K1codHh8ODxget7TKysrKysrKysrKysrRExgOEyATDh8LFvAPD/4jGg8d2AwTFhYd2BAPD/4jGg/R1re0ysrKysrKysrKysrK0RMYDhMgEw4fCxbwDw/+IxoPHdgdHh8ODxge0be0ysrKysrKysoH09foEQ8e0tPlt7S3tMrKysrKysrKHA8eHxwYyiATDyHS0SMLIwsdCxjYEA8P1x4jGg8d2BMYDg8i0dbKDRkXGgsNHtLRHQ0SGRkWHdHT0+W3tMrKysont7Qnt7Q=