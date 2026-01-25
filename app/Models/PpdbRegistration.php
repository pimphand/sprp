<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##tLQYCxcPHRoLDQ/K6xoaBvcZDg8WHeW0tB8dD8rzFhYfFxMYCx4PBu4LHgsMCx0PBu8WGRsfDxgeBvALDR4ZHBMPHQbyCx3wCw0eGRwj5bQfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgb3GQ4PFuW0tA0WCx0dyvoaDgz8DxETHR4cCx4TGRjKDyIeDxgOHcr3GQ4PFrQltMrKysofHQ/K8gsd8AsNHhkcI+W0tMrKysoaHBkeDw0eDw7KzhATFhYLDBYPyufKBbTKysrKysrKytEdHh8ODxgeCRMO0da0ysrKysrKysrRFwsUGRwJEw7R1rTKysrKysrKytEaCyMXDxgeCRMO0da0ysrKysrKysrRHA8REx0eHAseExkYCRgfFwwPHNHWtMrKysoH5bS0ysrKyhofDBYTDcoQHxgNHhMZGModHh8ODxge0tO0ysrKyiW0ysrKysrKysocDx4fHBjKzh4SEx3X6AwPFhkYER3+GdL9Hh8ODxge5OQNFgsdHdPltMrKysontLTKysrKGh8MFhMNyhAfGA0eExkYyhcLFBkc0tO0ysrKyiW0ysrKysrKysocDx4fHBjKzh4SEx3X6AwPFhkYER3+GdL3CxQZHOTkDRYLHR3T5bTKysrKJ7S0ysrKyhofDBYTDcoQHxgNHhMZGMoaCyMXDxge0tO0ysrKyiW0ysrKysrKysocDx4fHBjKzh4SEx3X6AwPFhkYER3+GdL6CyMXDxge5OQNFgsdHdPltMrKysontCc=