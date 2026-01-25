<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tBgLFw8dGgsND8rrGhoG9xkODxYdBv4cCxMeHeW3tLe0Hx0PyusaGgb3GQ4PFh0G/Q0ZGg8dBv0NEhkZFv0NGRoP5be0Hx0PyusaGgb3GQ4PFh0G/Q0SGRkW5be0Hx0PyvMWFh8XExgLHg8G/R8aGhkcHgbwCw0LDg8dBusfHhLlt7S3tB4cCxMeyuwPFhkYER3+Gf0NEhkZFre0Jbe0ysrKyhocGR4PDR4PDsodHgseEw3KEB8YDR4TGRjKDBkZHuwPFhkYER3+Gf0NEhkZFtLTt7TKysrKJbe0ysrKysrKysodHgseEw3k5AsODvEWGQwLFv0NGRoP0hgPIcr9DRIZGRb9DRkaD9Plt7S3tMrKysrKysrKHR4LHhMN5OQNHA8LHhMYEdIQHxgNHhMZGMrSzhcZDg8W08olt7TKysrKysrKysrKysoTEMrS6x8eEuTkDRIPDRXS08rQ0MrrHx4S5OQfHQ8c0tPX6BwZFg/Ky+fnytEjCyMLHQsY0dPKJbe0ysrKysrKysrKysrKysrKys4XGQ4PFtfoHQ0SGRkWCRMOyufK6x8eEuTkHx0PHNLT1+gdDRIZGRYJEw7lt7TKysrKysrKysrKysont7TKysrKysrKyifT5be0ysrKyie3tLe0ysrKyhofDBYTDcoQHxgNHhMZGModDRIZGRbS07e0ysrKyiW3tMrKysrKysrKHA8eHxwYys4eEhMd1+gMDxYZGBEd/hnS/Q0SGRkW5OQNFgsdHdPlt7TKysrKJ7e0Jw==