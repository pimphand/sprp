<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tBgLFw8dGgsND8rrGhoG9xkODxYd5be0t7QfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgbwCw0eGRwTDx0G8gsd8AsNHhkcI+W3tB8dD8rzFhYfFxMYCx4PBu4LHgsMCx0PBu8WGRsfDxgeBvcZDg8W5be0t7QNFgsdHcrvIgsX/Q8LHusdHRMRGBcPGB7KDyIeDxgOHcr3GQ4PFre0Jbe0ysrKyh8dD8ryCx3wCw0eGRwj5be0t7TKysrK2dTUt7TKysrKytTK/hIPygseHhwTDB8eDx3KHhILHsoLHA/KFwsdHcoLHR0TERgLDBYP2Le0ysrKysrUt7TKysrKytTK6iALHMoLHBwLI+YTGB7Wyh0eHBMYEei3tMrKysrK1Nm3tMrKysoaHBkeDw0eDw7KzhEfCxwODw7K58oFB+W3tLe0ysrKytnU1Le0ysrKysrUyvcPGA4PEBMYEx0TFQsYyhwPFgsdE8rMFxMWExXMyhUPyh4LDA8WygsNCxwLyh8UEwsY2Le0ysrKysrU2be0ysrKyhofDBYTDcoQHxgNHhMZGMoPIgsX/iMaD9LTt7TKysrKJbe0ysrKysrKysocDx4fHBjKzh4SEx3X6AwPFhkYER3+GdLvIgsX/iMaD+TkDRYLHR3T5be0ysrKyie3tLe0ysrKytnU1Le0ysrKysrUyvcPGA4PEBMYEx0TFQsYyhwPFgsdE8rMFxMWExXMyhUPyh4LDA8Wyh0THSEL2Le0ysrKysrU2be0ysrKyhofDBYTDcoQHxgNHhMZGModHh8ODxge0tO3tMrKysolt7TKysrKysrKyhwPHh8cGMrOHhITHdfoDA8WGRgRHf4Z0v0eHw4PGB7k5A0WCx0d0+W3tMrKysont7Qn