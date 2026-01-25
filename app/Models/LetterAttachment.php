<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tBgLFw8dGgsND8rrGhoG9xkODxYd5be0t7QfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgb3GQ4PFuW3tB8dD8rzFhYfFxMYCx4PBu4LHgsMCx0PBu8WGRsfDxgeBvwPFgseExkYHQbsDxYZGBEd/hnlt7QfHQ/K6xoaBvcZDg8WHQb+HAsTHh0G7A8WGRgRHf4Z/Q0SGRkW5be0t7QNFgsdHcr2Dx4eDxzrHh4LDRIXDxgeyg8iHg8YDh3K9xkODxa3tCW3tMrKysofHQ/K7A8WGRgRHf4Z/Q0SGRkW5be0ysrKyhocGR4PDR4PDsrOEBMWFgsMFg/K58oF0RYPHh4PHAkTDtHW0RoLHhLR1tEZHBMRExgLFgkYCxcP0Qflt7S3tMrKysoaHwwWEw3KEB8YDR4TGRjKFg8eHg8c0tPkyuwPFhkYER3+Gcolt7TKysrKysrKyhwPHh8cGMrOHhITHdfoDA8WGRgRHf4Z0vYPHh4PHOTkDRYLHR3T5be0ysrKyie3tCe3tA==