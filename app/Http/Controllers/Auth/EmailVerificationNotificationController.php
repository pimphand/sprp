<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##tLQYCxcPHRoLDQ/K6xoaBvIeHhoG7RkYHhwZFhYPHB0G6x8eEuW0tB8dD8rrGhoG8h4eGgbtGRgeHBkWFg8cHQbtGRgeHBkWFg8c5bQfHQ/K8xYWHxcTGAseDwbyHh4aBvwPDhMcDw0e/A8dGhkYHQ/ltB8dD8rzFhYfFxMYCx4PBvIeHhoG/A8bHw8dHuW0tA0WCx0dyu8XCxMWAA8cExATDQseExkY+BkeExATDQseExkY7RkYHhwZFhYPHMoPIh4PGA4dyu0ZGB4cGRYWDxy0JbTKysrK2dTUtMrKysrK1Mr9DxgOygvKGA8hyg8XCxMWyiAPHBMQEw0LHhMZGMoYGR4TEBMNCx4TGRjYtMrKysrK1Nm0ysrKyhofDBYTDcoQHxgNHhMZGModHhkcD9L8DxsfDx0eys4cDxsfDx0e0+TK/A8OExwPDR78Dx0aGRgdD7TKysrKJbTKysrKysrKyhMQytLOHA8bHw8dHtfoHx0PHNLT1+gSCx0ADxwTEBMPDu8XCxMW0tPTyiW0ysrKysrKysrKysrKHA8eHxwYyhwPDhMcDw0e0tPX6BMYHg8YDg8O0hwZHx4P0tEOCx0SDBkLHA7R1soLDB0ZFh8eD+TKEAsWHQ/T0+W0ysrKysrKysontLTKysrKysrKys4cDxsfDx0e1+gfHQ8c0tPX6B0PGA7vFwsTFgAPHBMQEw0LHhMZGPgZHhMQEw0LHhMZGNLT5bS0ysrKysrKysocDx4fHBjKDAsNFdLT1+ghEx4S0tEdHgseHx3R1srRIA8cExATDQseExkY1xYTGBXXHQ8YHtHT5bTKysrKJ7QntA==