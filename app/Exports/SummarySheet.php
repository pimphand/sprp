<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7QYCxcPHRoLDQ/K6xoaBu8iGhkcHh3lt7S3tB8dD8r3CwseIQ8MHRMeDwbvIg0PFgbtGRgNDxwYHQbwHBkX7RkWFg8NHhMZGOW3tB8dD8r3CwseIQ8MHRMeDwbvIg0PFgbtGRgNDxwYHQYBEx4S/hMeFg/lt7QfHQ/K9wsLHiEPDB0THg8G7yINDxYG7RkYDQ8cGB0GARMeEvIPCw4TGBEd5be0t7QNFgsdHcr9HxcXCxwj/RIPDx7KExcaFg8XDxgeHcrwHBkX7RkWFg8NHhMZGNbKARMeEv4THhYP1soBEx4S8g8LDhMYER23tCW3tMrKysoaHBkeDw0eDw7Kzg4LHgvlt7TKysrKGh8MFhMNyhAfGA0eExkYygkJDRkYHR4cHw0e0gscHAsjys4OCx4L08olys4eEhMd1+gOCx4LyufKzg4LHgvlyie3tMrKysoaHwwWEw3KEB8YDR4TGRjKDRkWFg8NHhMZGNLTyiXKHA8eHxwYyg0ZFhYPDR7Szh4SEx3X6A4LHgvT5cont7TKysrKGh8MFhMNyhAfGA0eExkYyh4THhYP0tPkyh0eHBMYEcolyhwPHh8cGMrR/BMYERULHQsYyv4ZHgsW0eXKJ7e0ysrKyhofDBYTDcoQHxgNHhMZGMoSDwsOExgRHdLT5MoLHBwLI8olt7TKysrKysrKyhwPHh8cGMoF0fULHg8RGRwT0dbK0f4ZHgsWyu4THgsRExLR1srR/hkeCxbK/g8cDAsjCxzR1srR/RMdC8rS/h8YERELFQsY09EH5be0ysrKyie3tCc=