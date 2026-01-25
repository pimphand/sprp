<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7QYCxcPHRoLDQ/K6xoaBvcZDg8WHeW3tLe0Hx0PyvMWFh8XExgLHg8G7gseCwwLHQ8G7xYZGx8PGB4G8AsNHhkcEw8dBvILHfALDR4ZHCPlt7QfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgb3GQ4PFuW3tLe0DRYLHR3K+x8PHR4TGRj5Gh4TGRjKDyIeDxgOHcr3GQ4PFre0Jbe0ysrKyh8dD8ryCx3wCw0eGRwj5be0t7TKysrKGhwZHg8NHg8Oys4QExYWCwwWD8rnygW3tMrKysrKysrK0RsfDx0eExkYCRMO0da3tMrKysrKysrK0Q0ZGB4PGB4JEh4XFtHWt7TKysrKysrKytETHQkNGRwcDw0e0da3tMrKysoH5be0t7TKysrK2dnK/A8WCx0T5Mr5Gh0TyhMYE8oXExYTFcodCx4fyv0ZCxa3tMrKysoaHwwWEw3KEB8YDR4TGRjKGx8PHR4TGRjS07e0ysrKyiW3tMrKysrKysrKHA8eHxwYys4eEhMd1+gMDxYZGBEd/hnS+x8PHR4TGRjk5A0WCx0d0+W3tMrKysont7Qnt7Q=