<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tBgLFw8dGgsND8rrGhoG9xkODxYd5be0t7QfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgb3GQ4PFuW3tB8dD8rzFhYfFxMYCx4PBu4LHgsMCx0PBu8WGRsfDxgeBvwPFgseExkYHQbsDxYZGBEd/hnlt7S3tA0WCx0dyvMYDRkXExgR9g8eHg8cyg8iHg8YDh3K9xkODxa3tCW3tMrKysoaHBkeDw0eDw7KzhATFhYLDBYPyufKBbe0ysrKysrKysrRHQ0SGRkWCRMO0dbK0QsNCw4PFxMNCSMPCxwJEw7R1srZ2crm19fK/gsXDAsSFQsYyhMYE7e0ysrKysrKysrRFg8eHg8cCQ4TIBMdExkYCRMO0dbREBwZFwkYCxcP0dbRDyIeDxwYCxYJGB8XDA8c0dbRHA8NDxMgDw4JDgseD9HWt7TKysrKysrKytEdHwwUDw0e0dbRHQ0LGAkaCx4S0dbRDRwPCx4PDgkMI9G3tMrKysoH5be0t7TKysrKGhwZHg8NHg8Oys4NCx0eHcrnygW3tMrKysrKysrK0RwPDQ8TIA8OCQ4LHg/RyufoytEOCx4P0da3tMrKysoH5be0t7TKysrKGh8MFhMNyhAfGA0eExkYyg4TIBMdExkY0tPkyuwPFhkYER3+Gcolt7TKysrKysrKyhwPHh8cGMrOHhITHdfoDA8WGRgRHf4Z0vYPHh4PHO4TIBMdExkY5OQNFgsdHdbK0RYPHh4PHAkOEyATHRMZGAkTDtHT5be0ysrKyie3tCe3tA==