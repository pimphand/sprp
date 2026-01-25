<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7QYCxcPHRoLDQ/K6xoaBvcZDg8WHeW3tB8dD8rzFhYfFxMYCx4PBu4LHgsMCx0PBu8WGRsfDxgeBvALDR4ZHBMPHQbyCx3wCw0eGRwj5be0Hx0PyvMWFh8XExgLHg8G7gseCwwLHQ8G7xYZGx8PGB4G9xkODxblt7QNFgsdHcr+Dx0e6x4eDxcaHsoPIh4PGA4dyvcZDg8Wt7Qlt7TKysrKHx0PyvILHfALDR4ZHCPlt7TKysrKGhwZHg8NHg8Oys4QExYWCwwWD8rnygXRHR4fDg8YHgkTDtHWytEdHgscHgkeExcP0dbK0Q8YDgkeExcP0dbK0R0NGRwP0dbK0RsfDx0eExkYHQkZHA4PHNHWytELGB0hDxwd0Qflt7TKysrKGhwZHg8NHg8Oys4NCx0eHcrnygW3tMrKysrKysrK0RsfDx0eExkYHQkZHA4PHNHK5+jK0QscHAsj0da3tMrKysrKysrK0QsYHSEPHB3RyufoytELHBwLI9HWt7TKysrKysrKytEdHgscHgkeExcP0crn6MrRDgseDx4TFw/R1re0ysrKysrKysrRDxgOCR4TFw/RyufoytEOCx4PHhMXD9HWt7TKysrKB+W3tMrKysoaHwwWEw3KEB8YDR4TGRjKHR4fDg8YHtLTyiXKHA8eHxwYys4eEhMd1+gMDxYZGBEd/hnS/R4fDg8YHuTkDRYLHR3T5cont7Qn