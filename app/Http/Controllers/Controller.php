<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##tLQYCxcPHRoLDQ/K6xoaBvIeHhoG7RkYHhwZFhYPHB3ltLQfHQ/K8xYWHxcTGAseDwbwGR8YDgseExkYBusfHhIG6w0NDx0dBusfHhIZHBMkDx38DxsfDx0eHeW0Hx0PyvMWFh8XExgLHg8G8BkfGA4LHhMZGAYACxYTDgseExkYBgALFhMOCx4PHfwPGx8PHR4d5bQfHQ/K8xYWHxcTGAseDwb8GR8eExgRBu0ZGB4cGRYWDxzKCx3K7AsdD+0ZGB4cGRYWDxzltLQNFgsdHcrtGRgeHBkWFg8cyg8iHg8YDh3K7AsdD+0ZGB4cGRYWDxy0JbTKysrKHx0PyusfHhIZHBMkDx38DxsfDx0eHdbKAAsWEw4LHg8d/A8bHw8dHh3ltCc=