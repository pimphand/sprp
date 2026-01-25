<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7QYCxcPHRoLDQ/K6xoaBvcZDg8WHeW3tLe0Hx0PyvMWFh8XExgLHg8G7gseCwwLHQ8G7xYZGx8PGB4G9xkODxblt7S3tA0WCx0dyv0eHw4PGB72DwsgD8oPIh4PGA4dyvcZDg8Wt7Qlt7TKysrKGhwZHg8NHg8Oys4RHwscDg8OyufKBQflt7TKysrKGhwZHg8NHg8Oys4NCx0eHcrnygW3tMrKysrKysrK0R0eCxweCQ4LHg/RyufoytEOCx4P0da3tMrKysrKysrK0Q8YDgkOCx4P0crKyufoytEOCx4P0da3tMrKysoH5be0t7TKysrKGh8MFhMNyhAfGA0eExkYyh0eHw4PGB7S0yXKHA8eHxwYys4eEhMd1+gMDxYZGBEd/hnS/R4fDg8YHuTkDRYLHR3T5cont7TKysrKGh8MFhMNyhAfGA0eExkYyh0NEhkZFtLTJcocDx4fHBjKzh4SEx3X6AwPFhkYER3+GdL9DRIZGRbk5A0WCx0d0+XKJ7e0Jw==