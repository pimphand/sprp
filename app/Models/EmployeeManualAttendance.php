<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##tLQYCxcPHRoLDQ/K6xoaBvcZDg8WHeW0tB8dD8rzFhYfFxMYCx4PBu4LHgsMCx0PBu8WGRsfDxgeBvcZDg8W5bS0DRYLHR3K7xcaFhkjDw/3CxgfCxbrHh4PGA4LGA0Pyg8iHg8YDh3K9xkODxa0JbTKysrKGhwZHg8NHg8Oys4RHwscDg8OyufKBQfltLTKysrKGhwZHg8NHg8Oys4NCx0eHcrnygW0ysrKysrKysrRDgseD9HK5+jK0Q4LHg/R1rTKysrKB+W0tMrKysoaHwwWEw3KEB8YDR4TGRjKDxcaFhkjDw/S07TKysrKJbTKysrKysrKyhwPHh8cGMrOHhITHdfoDA8WGRgRHf4Z0u8XGhYZIw8P5OQNFgsdHdPltMrKysontLTKysrKGh8MFhMNyhAfGA0eExkYyh0NEhkZFtLTtMrKysoltMrKysrKysrKHA8eHxwYys4eEhMd1+gMDxYZGBEd/hnS/Q0SGRkW5OQNFgsdHdPltMrKysontLTKysrKGh8MFhMNyhAfGA0eExkYyhwPDRkcDg8c0tO0ysrKyiW0ysrKysrKysocDx4fHBjKzh4SEx3X6AwPFhkYER3+GdL/HQ8c5OQNFgsdHdbK0RwPDRkcDg8OCQwj0dPltMrKysontCe0