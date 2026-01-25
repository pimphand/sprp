<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tBgLFw8dGgsND8rrGhoG9xkODxYd5be0t7QfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgb3GQ4PFuW3tLe0DRYLHR3K7xcaFhkjDw/8GRYP6x0dExEYFw8YHsoPIh4PGA4dyvcZDg8Wt7Qlt7TKysrKGhwZHg8NHg8Oys4QExYWCwwWD8rnygW3tMrKysrKysrK0Q8XGhYZIw8PCRMO0dbRHQ0SGRkWCRMO0dbRCw0LDg8XEw0JIw8LHAkTDtHWt7TKysrKysrKytEcGRYPCRgLFw/R1tEdHgscHgkOCx4P0dbRDxgOCQ4LHg/R1tELHR0TERgPDgkMI9HW0Q8YDg8OCQwj0da3tMrKysoH5be0t7TKysrKGhwZHg8NHg8Oys4NCx0eHcrnygW3tMrKysrKysrK0R0eCxweCQ4LHg/RyufoytEOCx4P0da3tMrKysrKysrK0Q8YDgkOCx4P0crKyufoytEOCx4P0da3tMrKysoH5be0t7TKysrKGh8MFhMNyhAfGA0eExkYyg8XGhYZIw8P0tPKJcocDx4fHBjKzh4SEx3X6AwPFhkYER3+GdLvFxoWGSMPD+TkDRYLHR3T5cont7TKysrKGh8MFhMNyhAfGA0eExkYyh0NEhkZFtLTysrKJcocDx4fHBjKzh4SEx3X6AwPFhkYER3+GdL9DRIZGRbk5A0WCx0d0+XKJ7e0ysrKyhofDBYTDcoQHxgNHhMZGMoLHR0TERgPHNLTyiXKHA8eHxwYys4eEhMd1+gMDxYZGBEd/hnS/x0PHOTkDRYLHR3WytELHR0TERgPDgkMI9HT5cont7TKysrKGh8MFhMNyhAfGA0eExkYyg8YDg8c0tPKysrKJcocDx4fHBjKzh4SEx3X6AwPFhkYER3+GdL/HQ8c5OQNFgsdHdbK0Q8YDg8OCQwj0dPlyie3tCe3tA==