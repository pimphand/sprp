<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tBgLFw8dGgsND8rrGhoG8h4eGgb3Ew4OFg8hCxwP5be0t7QfHQ/K7RYZHR8cD+W3tB8dD8rzFhYfFxMYCx4PBvIeHhoG/A8bHw8dHuW3tB8dD8r9IxcQGRgjBu0ZFxoZGA8YHgbyHh4a8BkfGA4LHhMZGAb8Dx0aGRgdD+W3tB8dD8rrGhoG9xkODxYdBv8dDxzlt7S3tA0WCx0dyu0SDw0V8xgdHgsWFgseExkYt7Qlt7TKysrKGh8MFhMNyhAfGA0eExkYyhILGA4WD9L8DxsfDx0eys4cDxsfDx0e1srtFhkdHxwPys4YDyIe0+TK/A8dGhkYHQ+3tMrKysolt7TKysrKysrKyhMQytL/HQ8c5OQNGR8YHtLTyufn58ra08olt7TKysrKysrKysrKysoTEMrSzhwPGx8PHR7X6BwZHx4P8x3S0RwPERMdHhwLHRPY1NHT08olt7TKysrKysrKysrKysrKysrKHA8eHxwYys4YDyIe0s4cDxsfDx0e0+W3tMrKysrKysrKysrKyie3tMrKysrKysrKysrKyhwPHh8cGMocDw4THA8NHtLT1+gcGR8eD9LRHA8REx0eHAsdE9gTGA4PItHT5be0ysrKysrKysont7TKysrKysrKyre0ysrKysrKysoTEMrSzhwPGx8PHR7X6BwZHx4P8x3S0RwPERMdHhwLHRPY1NHT08olt7TKysrKysrKysrKysocDx4fHBjKHA8OExwPDR7S09foHBkfHg/S0RYZERMY0dPlt7TKysrKysrKyie3tLe0ysrKysrKysocDx4fHBjKzhgPIh7SzhwPGx8PHR7T5be0ysrKyie3tCc=