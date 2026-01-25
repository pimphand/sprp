<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tBgLFw8dGgsND8rrGhoG9xkODxYd5be0t7QfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgbwCw0eGRwTDx0G8gsd8AsNHhkcI+W3tB8dD8rzFhYfFxMYCx4PBu4LHgsMCx0PBu8WGRsfDxgeBvcZDg8W5be0t7QNFgsdHcrvIgsX7hMdDRMaFhMYD+0SDw0Vyg8iHg8YDh3K9xkODxa3tCW3tMrKysofHQ/K8gsd8AsNHhkcI+W3tMrKysoaHBkeDw0eDw7KzhEfCxwODw7K58oFB+W3tLe0ysrKyhocGR4PDR4PDsrODQsdHh3K58oFt7TKysrKysrKytETHQkLGhocGSAPDtHK5+jK0QwZGRYPCxjR1re0ysrKysrKysrRDRIPDRUPDgkLHtHK5+jK0Q4LHg8eExcP0da3tMrKysoH5be0t7TKysrKGh8MFhMNyhAfGA0eExkYyg8iCxf+IxoP0tO3tMrKysolt7TKysrKysrKyhwPHh8cGMrOHhITHdfoDA8WGRgRHf4Z0u8iCxf+IxoP5OQNFgsdHdPlt7TKysrKJ7e0t7TKysrKGh8MFhMNyhAfGA0eExkYyh0eHw4PGB7S07e0ysrKyiW3tMrKysrKysrKHA8eHxwYys4eEhMd1+gMDxYZGBEd/hnS/R4fDg8YHuTkDRYLHR3T5be0ysrKyie3tLe0ysrKyhofDBYTDcoQHxgNHhMZGMoNEg8NFQ8c0tO3tMrKysolt7TKysrKysrKyhwPHh8cGMrOHhITHdfoDA8WGRgRHf4Z0v8dDxzk5A0WCx0d1srRDRIPDRUPDgkMIwkfHQ8cCRMO0dPlt7TKysrKJ7e0Jw==