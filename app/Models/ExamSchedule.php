<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tBgLFw8dGgsND8rrGhoG9xkODxYd5be0t7QfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgbwCw0eGRwTDx0G8gsd8AsNHhkcI+W3tB8dD8rzFhYfFxMYCx4PBu4LHgsMCx0PBu8WGRsfDxgeBvcZDg8W5be0t7QNFgsdHcrvIgsX/Q0SDw4fFg/KDyIeDxgOHcr3GQ4PFre0Jbe0ysrKyh8dD8ryCx3wCw0eGRwj5be0t7TKysrK2dTUt7TKysrKytTK/hIPygseHhwTDB8eDx3KHhILHsoLHA/KFwsdHcoLHR0TERgLDBYP2Le0ysrKysrUt7TKysrKytTK6iALHMoLHBwLI+YTGB7Wyh0eHBMYEei3tMrKysrK1Nm3tMrKysoaHBkeDw0eDw7KzhEfCxwODw7K58oFB+W3tLe0ysrKytnU1Le0ysrKysrUyv4SD8oLHh4cEwwfHg8dyh4SCx7KHRIZHxYOygwPyg0LHR7Yt7TKysrKytS3tMrKysrK1MrqIAscygscHAsj5h0eHBMYEdbKHR4cExgR6Le0ysrKysrU2be0ysrKyhocGR4PDR4PDsrODQsdHh3K58oFt7TKysrKysrKytEOCx4P0crn6MrRDgseD9HWt7TKysrKB+W3tLe0ysrKytnU1Le0ysrKysrUyvwPFgsdE8oVD8oLDQscC8ofFBMLGMrS7yILF/4jGg/TyiMLGBHKFw8XExYTFRPKFAsOIQsWyhMYE9i3tMrKysrK1Nm3tMrKysoaHwwWEw3KEB8YDR4TGRjKDyILF/4jGg/S07e0ysrKyiW3tMrKysrKysrKHA8eHxwYys4eEhMd1+gMDxYZGBEd/hnS7yILF/4jGg/k5A0WCx0d0+W3tMrKysont7TKysrKGh8MFhMNyhAfGA0eExkYyh0eHw4PGB7tFgsdHdLTt7TKysrKJbe0ysrKysrKysocDx4fHBjKzh4SEx3X6AwPFhkYER3+GdL9Hh8ODxge7RYLHR3k5A0WCx0d0+W3tMrKysont7Qn