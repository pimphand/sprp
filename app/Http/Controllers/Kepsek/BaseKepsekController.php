<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tBgLFw8dGgsND8rrGhoG8h4eGgbtGRgeHBkWFg8cHQb1DxodDxXlt7S3tB8dD8rrGhoG8h4eGgbtGRgeHBkWFg8cHQbtGRgeHBkWFg8c5be0Hx0PyvMWFh8XExgLHg8G/R8aGhkcHgbwCw0LDg8dBusfHhLlt7S3tAsMHR4cCw0eyg0WCx0dyuwLHQ/1DxodDxXtGRgeHBkWFg8cyg8iHg8YDh3K7RkYHhwZFhYPHLe0Jbe0ysrKyhocGR4PDR4PDsoQHxgNHhMZGMoPGB0fHA/yDwsOFwsdHg8c0tPkyiAZEw63tMrKysolt7TKysrKysrKys4fyufK6x8eEuTkHx0PHNLT5crZ1NTK6iALHMoG6xoaBvcZDg8WHQb/HQ8cys4fytTZt7TKysrKysrKytnZyvUPGh0PFcrQygsOFxMYCR0PFRkWCxLKDBkWDxLKFw8YEQsVHQ8dyh0LFhMYCxjKFQ8aHQ8Vt7TKysrKysrKygsMGRweCR8YFg8dHdLOH8rQ0MrOH9foEgsd6xgj/BkWD9IF0RUPGgsWCwkdDxUZFgsS0dbRCw4XExgJHQ8VGRYLEtHW0SMLIwsdCxjRB9PWyt7a3dbK0esVHQ8dyg4THhkWCxXY0dPlt7TKysrKJ7e0J7e0