<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tBgLFw8dGgsND8rrGhoG9xkODxYd5be0t7QfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgb3GQ4PFuW3tLe0DRYLHR3K/Q0SGRkW8w4PGB4THiP2ExgPyg8iHg8YDh3K9xkODxa3tCW3tMrKysoaHBkeDw0eDw7Kzh4LDBYPysrK58rRHQ0SGRkWCRMODxgeEx4jCRYTGA8d0eW3tMrKysoaHBkeDw0eDw7KzhEfCxwODw7K58oFB+W3tMrKysoaHBkeDw0eDw7Kzg0LHR4dysrK58oFt7TKysrKysrKytETHQkMGRYO0crn6MrRDBkZFg8LGNHWt7TKysrKysrKytEQGRgeCR0TJA/RyufoytETGB4PEQ8c0da3tMrKysrKysrK0R0ZHB4JGRwODxzRyufoytETGB4PEQ8c0da3tMrKysoH5be0t7TKysrKGh8MFhMNyhAfGA0eExkYyh0NEhkZFtLTt7TKysrKJbe0ysrKysrKysocDx4fHBjKzh4SEx3X6AwPFhkYER3+GdL9DRIZGRbk5A0WCx0d0+W3tMrKysont7Qnt7Q=