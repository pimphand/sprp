<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tLe0GAsXDx0aCw0PyusaGgb3GQ4PFh3lt7S3tLe0Hx0PyvMWFh8XExgLHg8G7gseCwwLHQ8G7xYZGx8PGB4G9xkODxblt7QfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgbwCw0eGRwTDx0G8gsd8AsNHhkcI+W3tLe0t7QNFgsdHcr6ExruEx0MHxwdDxcPGB7KDyIeDxgOHcr3GQ4PFre0Jbe0Hx0PyvILHfALDR4ZHCPlt7S3tLe0GhwZHg8NHg8Oys4QExYWCwwWD8rnygW3tMrKysrRGhMaCRgZFxMYCx4TGRgJEw7R1re0ysrKytEhEx4SDhwLIQsWCQ4LHg/R1re0ysrKytELFxkfGB7R1re0ysrKytEaHBkZEAkTFwsRDwkaCx4S0da3tMrKysrRHA8UDw0eExkYCRwPCx0ZGNHWytnZyubX18r+CxcMCxIVCxjKExgTt7TKysrK0RwPFA8NHg8OCQse0dbKysrKysrZ2crm19fK/gsXDAsSFQsYyhMYE7e0B+W3tLe0Gh8MFhMNyhAfGA0eExkYyhgZFxMYCx4TGRjS07e0Jbe0ysrKyhwPHh8cGMrOHhITHdfoDA8WGRgRHf4Z0gbrGhoG9xkODxYdBvoTGvgZFxMYCx4TGRjk5A0WCx0d1srRGhMaCRgZFxMYCx4TGRgJEw7R0+W3tCe3tCc=