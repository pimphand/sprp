<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7QYCxcPHRoLDQ/K6xoaBu8iGhkcHh3lt7S3tB8dD8r3CwseIQ8MHRMeDwbvIg0PFgbtGRgNDxwYHQbwHBkX7RkWFg8NHhMZGOW3tB8dD8r3CwseIQ8MHRMeDwbvIg0PFgbtGRgNDxwYHQYBEx4S/hMeFg/lt7QfHQ/K9wsLHiEPDB0THg8G7yINDxYG7RkYDQ8cGB0GARMeEvIPCw4TGBEd5be0t7QNFgsdHcr9Ghr8DxoZHB79Eg8PHsoTFxoWDxcPGB4dyvAcGRftGRYWDw0eExkY1soBEx4S/hMeFg/WygETHhLyDwsOExgRHbe0Jbe0ysrKyhocGR4PDR4PDsrODgseC+W3tMrKysoaHwwWEw3KEB8YDR4TGRjKCQkNGRgdHhwfDR7SCxwcCyPKzg4LHgvTyiXKzh4SEx3X6A4LHgvK58rODgseC+XKJ7e0ysrKyhofDBYTDcoQHxgNHhMZGMoNGRYWDw0eExkY0tPKJcocDx4fHBjKDRkWFg8NHtLOHhITHdfoDgseC9Plyie3tMrKysoaHwwWEw3KEB8YDR4TGRjKHhMeFg/S0+TKHR4cExgRyiXKHA8eHxwYytH2CxoZHAsYyv36+tHlyie3tMrKysoaHwwWEw3KEB8YDR4TGRjKEg8LDhMYER3S0+TKCxwcCyPKJbe0ysrKysrKysocDx4fHBjKBdHsHxYLGNHWytHuEx4LERMS0dbK0f4PHAwLIwsc0dbK0f0THQvR1srR/RMdIQvK9h8YCx3R1srR/RMdIQvK7A8WHxfK9h8YCx3RB+W3tMrKysont7Qn