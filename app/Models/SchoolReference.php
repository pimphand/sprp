<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##tBgLFw8dGgsND8rrGhoG9xkODxYd5bQfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgbwCw0eGRwTDx0G8gsd8AsNHhkcI+W0Hx0PyvMWFh8XExgLHg8G7gseCwwLHQ8G7xYZGx8PGB4G9xkODxbltA0WCx0dyv0NEhkZFvwPEA8cDxgND8oPIh4PGA4dyvcZDg8WyiW0ysrKyh8dD8ryCx3wCw0eGRwj5bTKysrKGhwZHg8NHg8Oys4QExYWCwwWD8rnygXRGAsXD9HW0RgaHRjR1tEWDyAPFtHW0Q4THR4cEw0e0dbRHA8RDxgNI9HW0RocGSATGA0P0dbRHRkfHA0P0QfltCc=