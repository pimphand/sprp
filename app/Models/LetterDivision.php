<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tBgLFw8dGgsND8rrGhoG9xkODxYd5be0t7QfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgb3GQ4PFuW3tB8dD8rzFhYfFxMYCx4PBu4LHgsMCx0PBu8WGRsfDxgeBvwPFgseExkYHQbsDxYZGBEd/hn3Cxgj5be0Hx0PyusaGgb3GQ4PFh0G/hwLEx4dBuwPFhkYER3+Gf0NEhkZFuW3tLe0DRYLHR3K9g8eHg8c7hMgEx0TGRjKDyIeDxgOHcr3GQ4PFre0Jbe0ysrKyh8dD8rsDxYZGBEd/hn9DRIZGRblt7TKysrKGhwZHg8NHg8Oys4QExYWCwwWD8rnygXRGAsXD9HW0Q0ZDg/RB+W3tLe0ysrKyhofDBYTDcoQHxgNHhMZGMofHQ8cHdLT5MrsDxYZGBEd/hn3CxgjyiW3tMrKysrKysrKHA8eHxwYys4eEhMd1+gMDxYZGBEd/hn3Cxgj0v8dDxzk5A0WCx0d1srRDhMgEx0TGRgJHx0PHNHWytEWDx4eDxwJDhMgEx0TGRgJEw7R1srRHx0PHAkTDtHT5be0ysrKyie3tCe3tA==