<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tBgLFw8dGgsND8rrGhoG9xkODxYd5be0t7QfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgbwCw0eGRwTDx0G8gsd8AsNHhkcI+W3tB8dD8rzFhYfFxMYCx4PBu4LHgsMCx0PBu8WGRsfDxgeBvcZDg8W5be0t7QNFgsdHcoAExYWCxEPyg8iHg8YDh3K9xkODxbKJbe0ysrKyhofDBYTDcrOHhMXDx0eCxcaHcrnyhALFh0P5be0ysrKyhofDBYTDcrOExgNHA8XDxgeExgRyufKEAsWHQ/lt7TKysrKGhwZHg8NHg8Oys4VDyP+IxoPyufK0R0eHBMYEdHlt7TKysrKGhwZHg8NHg8Oys4QExYWCwwWD8rnygXREw7R1tEOEx0eHBMNHgkTDtHW0RgLFw/RB+W3tMrKysoaHBkeDw0eDw7Kzh4LDBYPyufK0SATFhYLEQ8d0eW3tCe3tA==