<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7QYCxcPHRoLDQ/K6xoaBvcZDg8WHeW3tB8dD8rzFhYfFxMYCx4PBu4LHgsMCx0PBu8WGRsfDxgeBvcZDg8W5be0DRYLHR3K7RYLHR39HwwUDw0e/g8LDRIPHMoPIh4PGA4dyvcZDg8Wt7Qlt7TKysrKGhwZHg8NHg8Oys4QExYWCwwWD8rnygXRDRYLHR0JHR8MFA8NHgkTDtHWytEeDwsNEg8cCRMO0dbK0RIZHxwd0Qflt7TKysrKGh8MFhMNys4eExcPHR4LFxodyufKEAsWHQ/lt7TKysrKGh8MFhMNyhAfGA0eExkYyh4PCw0SDxzS08olt7TKysrKysrKyhwPHh8cGMrOHhITHdfoDA8WGRgRHf4Z0u8XGhYZIw8P5OQNFgsdHdbK0R4PCw0SDxwJEw7R0+W3tMrKysont7Qn