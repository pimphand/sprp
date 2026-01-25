<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7QYCxcPHRoLDQ/K6xoaBvoZFhMNEw8d5be0Hx0PyusaGgb3GQ4PFh0G/R8MFA8NHvEcGR8a5be0Hx0PyusaGgb3GQ4PFh0G/x0PHOW3tLe0DRYLHR3K/R8MFA8NHvEcGR8a+hkWEw0jt7Qlt7TKysrKGh8MFhMNyhAfGA0eExkYyh8aDgseD9L/HQ8cys4fHQ8c1sr9HwwUDw0e8RwZHxrKzh0fDBQPDR7xHBkfGtPkygwZGRbKJbe0ysrKysrKysocDx4fHBjKzh8dDxzX6B0NEhkZFgkTDsrn5+fKzh0fDBQPDR7xHBkfGtfoHQ0SGRkWCRMO5be0ysrKyie3tMrKysoaHwwWEw3KEB8YDR4TGRjKDg8WDx4P0v8dDxzKzh8dDxzWyv0fDBQPDR7xHBkfGsrOHR8MFA8NHvEcGR8a0+TKDBkZFsolt7TKysrKysrKyhwPHh8cGMrOHx0PHNfoHQ0SGRkWCRMOyufn58rOHR8MFA8NHvEcGR8a1+gdDRIZGRYJEw7lt7TKysrKJ7e0Jw==