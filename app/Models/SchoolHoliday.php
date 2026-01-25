<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7QYCxcPHRoLDQ/K6xoaBvcZDg8WHeW3tLe0Hx0PyvMWFh8XExgLHg8G7gseCwwLHQ8G7xYZGx8PGB4G9xkODxblt7S3tA0WCx0dyv0NEhkZFvIZFhMOCyPKDyIeDxgOHcr3GQ4PFre0Jbe0ysrKyhocGR4PDR4PDsrOER8LHA4PDsrnygUH5be0ysrKyhocGR4PDR4PDsrODQsdHh3K58oF0R0eCxweCQ4LHg/R5+jRDgseD9HW0Q8YDgkOCx4P0efo0Q4LHg/RB+W3tMrKysoaHwwWEw3KEB8YDR4TGRjKHQ0SGRkW0tMlyhwPHh8cGMrOHhITHdfoDA8WGRgRHf4Z0v0NEhkZFuTkDRYLHR3T5cont7Qnt7Q=