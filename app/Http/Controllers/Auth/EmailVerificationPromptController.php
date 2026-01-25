<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##tLQYCxcPHRoLDQ/K6xoaBvIeHhoG7RkYHhwZFhYPHB0G6x8eEuW0tB8dD8rrGhoG8h4eGgbtGRgeHBkWFg8cHQbtGRgeHBkWFg8c5bQfHQ/K8xYWHxcTGAseDwbyHh4aBvwPDhMcDw0e/A8dGhkYHQ/ltB8dD8rzFhYfFxMYCx4PBvIeHhoG/A8bHw8dHuW0Hx0PyvMWFh8XExgLHg8GABMPIQYAEw8h5bS0DRYLHR3K7xcLExYADxwTEBMNCx4TGRj6HBkXGh7tGRgeHBkWFg8cyg8iHg8YDh3K7RkYHhwZFhYPHLQltMrKysrZ1NS0ysrKysrUyu4THRoWCyPKHhIPyg8XCxMWyiAPHBMQEw0LHhMZGMoaHBkXGh7YtMrKysrK1Nm0ysrKyhofDBYTDcoQHxgNHhMZGMoJCRMYIBkVD9L8DxsfDx0eys4cDxsfDx0e0+TK/A8OExwPDR78Dx0aGRgdDyYAEw8htMrKysoltMrKysrKysrKHA8eHxwYys4cDxsfDx0e1+gfHQ8c0tPX6BILHQAPHBMQEw8O7xcLExbS07TKysrKysrKysrKysrKysrKysrKyunKHA8OExwPDR7S09foExgeDxgODw7SHBkfHg/S0Q4LHRIMGQscDtHWygsMHRkWHx4P5MoQCxYdD9PTtMrKysrKysrKysrKysrKysrKysrK5MogEw8h0tELHx4S2CAPHBMQI9cPFwsTFtHT5bTKysrKJ7QntA==