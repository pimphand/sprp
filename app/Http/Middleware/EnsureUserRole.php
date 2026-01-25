<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7QYCxcPHRoLDQ/K6xoaBvIeHhoG9xMODhYPIQscD+W3tLe0Hx0Pyu0WGR0fHA/lt7QfHQ/K8xYWHxcTGAseDwbyHh4aBvwPGx8PHR7lt7S3tA0WCx0dyu8YHR8cD/8dDxz8GRYPt7Qlt7TKysrKGh8MFhMNyhAfGA0eExkYyhILGA4WD9L8DxsfDx0eys4cDxsfDx0e1srtFhkdHxwPys4YDyIe1sodHhwTGBHKzhwZFg/Tt7TKysrKJbe0ysrKysrKysoTEMrSy84cDxsfDx0e1+gfHQ8c0tPKJibKzhwPGx8PHR7X6B8dDxzS09foHBkWD8rL5+fKzhwZFg/TyiW3tMrKysrKysrKysrKygsMGRwe0t7a3dPlytnZygseCx/KHA8OExwPDR7S09foHBkfHg/S0Q4LHRIMGQscDtHT5be0ysrKysrKysont7TKysrKysrKyhwPHh8cGMrOGA8iHtLOHA8bHw8dHtPlt7TKysrKJ7e0Jw==