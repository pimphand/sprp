<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tBgLFw8dGgsND8rrGhoG9xkODxYdBv0NGRoPHeW3tLe0Hx0PyvMWFh8XExgLHg8G7gseCwwLHQ8G7xYZGx8PGB4G7B8TFg4PHOW3tB8dD8rzFhYfFxMYCx4PBu4LHgsMCx0PBu8WGRsfDxgeBvcZDg8W5be0Hx0PyvMWFh8XExgLHg8G7gseCwwLHQ8G7xYZGx8PGB4G/Q0ZGg/lt7QfHQ/K8xYWHxcTGAseDwb9HxoaGRweBvALDQsODx0G6x8eEuW3tLe0DRYLHR3K/Q0SGRkW/Q0ZGg/KExcaFg8XDxgeHcr9DRkaD7e0Jbe0ysrKyhofDBYTDcoQHxgNHhMZGMoLGhoWI9LsHxMWDg8cys4MHxMWDg8c1sr3GQ4PFsrOFxkODxbTt7TKysrKJbe0ysrKysrKysoTEMrS6x8eEuTkDRIPDRXS08rQ0MrrHx4S5OQfHQ8c0tPX6BwZFg/Ky+fnytEjCyMLHQsY0dPKJbe0ysrKysrKysrKysrKzgwfExYODxzX6CESDxwP0s4XGQ4PFtfoEQ8e/gsMFg/S08rYytHYHQ0SGRkWCRMO0dbK6x8eEuTkHx0PHNLT1+gdDRIZGRYJEw7T5be0ysrKysrKysont7TKysrKJ7e0Jw==