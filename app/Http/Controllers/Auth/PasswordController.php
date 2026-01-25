<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##tLQYCxcPHRoLDQ/K6xoaBvIeHhoG7RkYHhwZFhYPHB0G6x8eEuW0tB8dD8rrGhoG8h4eGgbtGRgeHBkWFg8cHQbtGRgeHBkWFg8c5bQfHQ/K8xYWHxcTGAseDwbyHh4aBvwPDhMcDw0e/A8dGhkYHQ/ltB8dD8rzFhYfFxMYCx4PBvIeHhoG/A8bHw8dHuW0Hx0PyvMWFh8XExgLHg8G/R8aGhkcHgbwCw0LDg8dBvILHRLltB8dD8rzFhYfFxMYCx4PBgALFhMOCx4TGRgG/B8WDx0G+gsdHSEZHA7ltLQNFgsdHcr6Cx0dIRkcDu0ZGB4cGRYWDxzKDyIeDxgOHcrtGRgeHBkWFg8ctCW0ysrKytnU1LTKysrKytTK/xoOCx4Pyh4SD8ofHQ8c0R3KGgsdHSEZHA7YtMrKysrK1Nm0ysrKyhofDBYTDcoQHxgNHhMZGMofGg4LHg/S/A8bHw8dHsrOHA8bHw8dHtPkyvwPDhMcDw0e/A8dGhkYHQ+0ysrKyiW0ysrKysrKysrOIAsWEw4LHg8OyufKzhwPGx8PHR7X6CALFhMOCx4PARMeEuwLEdLRHxoOCx4P+gsdHSEZHA7R1soFtMrKysrKysrKysrKytENHxwcDxgeCRoLHR0hGRwO0crn6MoF0RwPGx8THA8O0dbK0Q0fHBwPGB4JGgsdHSEZHA7RB9a0ysrKysrKysrKysrK0RoLHR0hGRwO0crn6MoF0RwPGx8THA8O0dbK+gsdHSEZHA7k5A4PEAsfFh4d0tPWytENGRgQExwXDw7RB9a0ysrKysrKysoH0+W0tMrKysrKysrKzhwPGx8PHR7X6B8dDxzS09foHxoOCx4P0gW0ysrKysrKysrKysrK0RoLHR0hGRwO0crn6MryCx0S5OQXCxUP0s4gCxYTDgseDw4F0RoLHR0hGRwO0QfT1rTKysrKysrKygfT5bS0ysrKysrKysocDx4fHBjKDAsNFdLT1+ghEx4S0tEdHgseHx3R1srRGgsdHSEZHA7XHxoOCx4PDtHT5bTKysrKJ7QntA==