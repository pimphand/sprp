<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##tLQYCxcPHRoLDQ/K6xoaBvcZDg8WHeW0tB8dD8rzFhYfFxMYCx4PBu4LHgsMCx0PBu8WGRsfDxgeBvcZDg8W5bQfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgbwCw0eGRwTDx0G8gsd8AsNHhkcI+W0tA0WCx0dygMLIwsdCxjKDyIeDxgOHcr3GQ4PFrQltMrKysofHQ/K8gsd8AsNHhkcI+W0tMrKysoaHBkeDw0eDw7KzhATFhYLDBYPyufKBbTKysrKysrKytEYCxcP0da0ysrKysrKysrRGBojGtHWtMrKysrKysrK0Q8XCxMW0da0ysrKysrKysrRGhIZGA/R1rTKysrKysrKytELDg4cDx0d0da0ysrKygfltLTKysrKGh8MFhMNyhAfGA0eExkYyh8dDxwd0tO0ysrKyiW0ysrKysrKysocDx4fHBjKzh4SEx3X6BILHfcLGCPS/x0PHOTkDRYLHR3T5bTKysrKJ7S0ysrKytnZyvgLGB4TyhULFgsfyh0fDgsSygsOC8ocDxYLHRPKFQ/KHQ8VGRYLEtbKDBMdC8oOEx4LFwwLEsoOE8odExgT5LTKysrK2dnKGh8MFhMNyhAfGA0eExkYyh0NEhkZFh3S08olytjY2MontCe0