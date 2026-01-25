<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7QYCxcPHRoLDQ/K6xoaBvcZDg8WHeW3tLe0Hx0PyvMWFh8XExgLHg8G7gseCwwLHQ8G7xYZGx8PGB4G9xkODxblt7S3tA0WCx0dyuseHg8YDgsYDQ/8DxsfDx0eyg8iHg8YDh3K9xkODxa3tCW3tMrKysoaHBkeDw0eDw7KzhEfCxwODw7K58oFB+W3tMrKysoaHBkeDw0eDw7Kzg0LHR4dyufKBbe0ysrKysrKysrRHR4LHB4JDgseD9Hn6NEOCx4P0dbRDxgOCQ4LHg/R5+jRDgseD9HWt7TKysrKysrKytESCxgOFg8OCQse0efo0Q4LHg8eExcP0da3tMrKysoH5be0ysrKyhofDBYTDcoQHxgNHhMZGModHh8ODxge0tMlyhwPHh8cGMrOHhITHdfoDA8WGRgRHf4Z0v0eHw4PGB7k5A0WCx0d0+XKJ7e0ysrKyhofDBYTDcoQHxgNHhMZGModDRIZGRbS0yXKHA8eHxwYys4eEhMd1+gMDxYZGBEd/hnS/Q0SGRkW5OQNFgsdHdPlyie3tLe0ysrKyhofDBYTDcoQHxgNHhMZGModDRkaD+saGhwZIA8O0s4b0yXKHA8eHxwYys4b1+ghEg8cD9LRHR4LHh8d0dbRCxoaHBkgDw7R0+XKJ7e0ysrKyhofDBYTDcoQHxgNHhMZGMoNGSAPHB3uCx4P0gbtCxwMGRgG7QscDBkYJh0eHBMYEcrODgseD9PkygwZGRbKJbe0ysrKysrKysrODsrnygbtCxwMGRgG7QscDBkY5OQaCxwdD9LODgseD9PX6B4Z7gseD/0eHBMYEdLT5be0ysrKysrKysrOC8rnys4eEhMd1+gdHgscHgkOCx4P1+geGe4LHg/9HhwTGBHS0+W3tMrKysrKysrKzgzK58rSzh4SEx3X6A8YDgkOCx4P6dfoHhnuCx4P/R4cExgR0tPTyunpys4L5be0ysrKysrKysocDx4fHBjKzg7K6OfKzgvK0NDKzg7K5ufKzgzlt7TKysrKJ7e0J7e0