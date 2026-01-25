<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7QYCxcPHRoLDQ/K6xoaBvoZFhMNEw8d5be0Hx0PyusaGgb3GQ4PFh0G7RYLHR39HwwUDw0e5be0Hx0PyusaGgb3GQ4PFh0G/x0PHOW3tLe0DRYLHR3K7RYLHR39HwwUDw0e+hkWEw0jt7Qlt7TKysrKGh8MFhMNyhAfGA0eExkYyh8aDgseD9L/HQ8cys4fHQ8c1srtFgsdHf0fDBQPDR7Kzg0WCx0d/R8MFA8NHtPkygwZGRbKJbe0ysrKysrKysocDx4fHBjKzh8dDxzX6B0NEhkZFgkTDsrn5+fKzg0WCx0d/R8MFA8NHtfoHR4fDg8YHu0WCx0d1+gdDRIZGRYJEw7lt7TKysrKJ7e0ysrKyhofDBYTDcoQHxgNHhMZGMoODxYPHg/S/x0PHMrOHx0PHNbK7RYLHR39HwwUDw0eys4NFgsdHf0fDBQPDR7T5MoMGRkWyiW3tMrKysrKysrKHA8eHxwYys4fHQ8c1+gdDRIZGRYJEw7K5+fnys4NFgsdHf0fDBQPDR7X6B0eHw4PGB7tFgsdHdfoHQ0SGRkWCRMO5be0ysrKyie3tCc=