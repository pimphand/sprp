<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7QYCxcPHRoLDQ/K6xoaBvcZDg8WHeW3tB8dD8rzFhYfFxMYCx4PBu4LHgsMCx0PBu8WGRsfDxgeBvcZDg8W5be0t7QNFgsdHcrrHh4PGA4LGA0P+hkWEw0jyg8iHg8YDh3K9xkODxa3tCW3tMrKysoaHBkeDw0eDw7KzhEfCxwODw7K58oFB+W3tMrKysoaHBkeDw0eDw7Kzg0LHR4dyufKBbe0ysrKysrKysrRHQseHxwOCyMJEx0JHQ0SGRkWDgsj0crn6MrRDBkZFg8LGNHWt7TKysrKB+W3tMrKysoaHwwWEw3KEB8YDR4TGRjKHQ0SGRkW0tMlyhwPHh8cGMrOHhITHdfoDA8WGRgRHf4Z0v0NEhkZFuTkDRYLHR3T5cont7Qnt7Q=