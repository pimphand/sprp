<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7QYCxcPHRoLDQ/K6xoaBvcZDg8WHeW3tB8dD8rzFhYfFxMYCx4PBu4LHgsMCx0PBu8WGRsfDxgeBvcZDg8W5be0t7QNFgsdHcr9DRIZGRbtCxYPGA4LHO8gDxgeyg8iHg8YDh3K9xkODxa3tCW3tMrKysoaHBkeDw0eDw7KzhEfCxwODw7K58oFB+W3tMrKysoaHBkeDw0eDw7Kzg0LHR4dyufKBbe0ysrKysrKysrRHR4LHB4JDgseD9Hn6NEOCx4P0dbK0Q8YDgkOCx4P0efo0Q4LHg/R1srREx0JDgsjCRkQENHn6NEMGRkWDwsY0be0ysrKygflt7TKysrKGh8MFhMNyhAfGA0eExkYyh0NEhkZFtLTJcocDx4fHBjKzh4SEx3X6AwPFhkYER3+GdL9DRIZGRbk5A0WCx0d0+XKJ7e0J7e0