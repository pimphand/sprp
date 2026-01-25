<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##tLQYCxcPHRoLDQ/K6xoaBvIeHhoG9xMODhYPIQscD+W0tB8dD8rtFhkdHxwP5bQfHQ/K8xYWHxcTGAseDwbyHh4aBvwPGx8PHR7ltB8dD8rzFhYfFxMYCx4PBv0fGhoZHB4G8AsNCw4PHQbrHx4S5bS0DRYLHR3K7RIPDRX8GRYPtCW0ysrKyhofDBYTDcoQHxgNHhMZGMoSCxgOFg/S/A8bHw8dHsrOHA8bHw8dHtbK7RYZHR8cD8rOGA8iHtbK2NjYzhwZFg8d07TKysrKJbTKysrKysrKytnU1MrqIAscygbrGhoG9xkODxYdBv8dDxwmGB8WFsrOHx0PHMrU2bTKysrKysrKys4fHQ8cyufKBvMWFh8XExgLHg8G/R8aGhkcHgbwCw0LDg8dBusfHhLk5B8dDxzS0+W0tMrKysrKysrKExDK0svOHx0PHMomJsrLzh8dDxzX6BILHesYI/wZFg/SzhwZFg8d09PKJcrZ2cqMRi/K/RoLHhMPtMrKysrKysrKysrKygsMGRwe0t7a3dbK0ev1/e/9yu7z/vn26/XR0+W0ysrKysrKysontMrKysrKysrKHA8eHxwYys4YDyIe0s4cDxsfDx0e0+W0ysrKyie0J7Q=