<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tBgLFw8dGgsND8rrGhoG9xkODxYd5be0t7QfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgbwCw0eGRwTDx0G8gsd8AsNHhkcI+W3tB8dD8rzFhYfFxMYCx4PBu4LHgsMCx0PBu8WGRsfDxgeBvcZDg8W5be0t7QNFgsdHcr6HBkgExgND8oPIh4PGA4dyvcZDg8WyiW3tMrKysoaHwwWEw3Kzh4TFw8dHgsXGh3K58oQCxYdD+W3tMrKysoaHwwWEw3KzhMYDRwPFw8YHhMYEcrnyhALFh0P5be0ysrKyhocGR4PDR4PDsrOFQ8j/iMaD8rnytEdHhwTGBHR5be0ysrKyhocGR4PDR4PDsrOEBMWFgsMFg/K58oF0RMO0dbRGAsXD9EH5be0ysrKyhocGR4PDR4PDsrOHgsMFg/K58rRGhwZIBMYDQ8d0eW3tCc=