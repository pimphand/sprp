<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7QYCxcPHRoLDQ/K6xoaBvcZDg8WHeW3tB8dD8rzFhYfFxMYCx4PBu4LHgsMCx0PBu8WGRsfDxgeBvcZDg8W5be0t7QNFgsdHcr2Dx0dGRj9DRIPDh8WD8oPIh4PGA4dyvcZDg8Wt7Qlt7TKysrKGhwZHg8NHg8Oys4RHwscDg8OyufKBQflt7TKysrKGh8MFhMNys4eExcPHR4LFxodyufKHhwfD+W3tLe0ysrKyhofDBYTDcoQHxgNHhMZGModDRIZGRbS0yXKHA8eHxwYys4eEhMd1+gMDxYZGBEd/hnS/Q0SGRkW5OQNFgsdHdPlyie3tMrKysoaHwwWEw3KEB8YDR4TGRjKHR4fDg8YHu0WCx0d0tMlyhwPHh8cGMrOHhITHdfoDA8WGRgRHf4Z0v0eHw4PGB7tFgsdHeTkDRYLHR3WytEdHh8ODxgeCQ0WCx0dCRMO0dPlyie3tCe3tA==