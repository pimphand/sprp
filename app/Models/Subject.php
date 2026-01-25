<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##tBgLFw8dGgsND8rrGhoG9xkODxYd5bQfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgbwCw0eGRwTDx0G8gsd8AsNHhkcI+W0Hx0PyvMWFh8XExgLHg8G7gseCwwLHQ8G7xYZGx8PGB4G9xkODxbltLQNFgsdHcr9HwwUDw0eyg8iHg8YDh3K9xkODxbKJbTKysrKHx0PyvILHfALDR4ZHCPltMrKysoaHBkeDw0eDw7KzhATFhYLDBYPyufKBdEYCxcP0dbK0Q0ZDg/RB+W0ysrKyrTKysrKGh8MFhMNyhAfGA0eExkYyg0WCx0d/R8MFA8NHh3S08oltMrKysrKysrKHA8eHxwYys4eEhMd1+gSCx33Cxgj0u0WCx0d/R8MFA8NHuTkDRYLHR3T5bTKysrKJ7TKysrKGh8MFhMNyhAfGA0eExkYyh0NEhkZFv0fDBQPDR4d0tPKJbTKysrKysrKyhwPHh8cGMrOHhITHdfoEgsd9wsYI9L9DRIZGRb9HwwUDw0e5OQNFgsdHdPltMrKysontCc=