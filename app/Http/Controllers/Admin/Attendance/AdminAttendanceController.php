<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7QYCxcPHRoLDQ/K6xoaBvIeHhoG7RkYHhwZFhYPHB0G6w4XExgG6x4eDxgOCxgND+W3tLe0Hx0PyusaGgbyHh4aBu0ZGB4cGRYWDxwdBu0ZGB4cGRYWDxzlt7S3tA0WCx0dyusOFxMY6x4eDxgOCxgND+0ZGB4cGRYWDxzKDyIeDxgOHcrtGRgeHBkWFg8ct7Qlt7TKysrKGh8MFhMNyhAfGA0eExkYyg4LHRIMGQscDtLTt7TKysrKJbe0ysrKysrKysrZ2cr++e755MoTHRPKHA8VCxrKEgscEwsYyhwPCxYeExcPytIdEx0hC8rQyvH+9dPK1coYCxcLyhoPHh8RCx3KGhMVDx7KEgscE8oTGBO3tMrKysrKysrKHA8eHxwYyiATDyHS0QsOFxMY2AseHg8YDgsYDQ/YDgsdEgwZCxwO0dPlt7TKysrKJ7e0J7e0