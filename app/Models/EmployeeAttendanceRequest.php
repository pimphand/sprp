<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##tLQYCxcPHRoLDQ/K6xoaBvcZDg8WHeW0tB8dD8rtCxwMGRgG7QscDBkY5bQfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgb3GQ4PFuW0tA0WCx0dyu8XGhYZIw8P6x4eDxgOCxgND/wPGx8PHR7KDyIeDxgOHcr3GQ4PFrQltMrKysoaHBkeDw0eDw7KzhEfCxwODw7K58oFB+W0tMrKysoaHBkeDw0eDw7Kzg0LHR4dyufKBbTKysrKysrKytEdHgscHgkOCx4P0crn6MrRDgseD9HWtMrKysrKysrK0Q8YDgkOCx4P0crn6MrRDgseD9HWtMrKysrKysrK0RILGA4WDw4JCx7RyufoytEOCx4PHhMXD9HWtMrKysoH5bS0ysrKyhofDBYTDcoQHxgNHhMZGMoPFxoWGSMPD9LTtMrKysoltMrKysrKysrKHA8eHxwYys4eEhMd1+gMDxYZGBEd/hnS7xcaFhkjDw/k5A0WCx0d0+W0ysrKyie0tMrKysoaHwwWEw3KEB8YDR4TGRjKHQ0SGRkW0tO0ysrKyiW0ysrKysrKysocDx4fHBjKzh4SEx3X6AwPFhkYER3+GdL9DRIZGRbk5A0WCx0d0+W0ysrKyie0tMrKysoaHwwWEw3KEB8YDR4TGRjKEgsYDhYPHNLTtMrKysoltMrKysrKysrKHA8eHxwYys4eEhMd1+gMDxYZGBEd/hnS/x0PHOTkDRYLHR3WytESCxgOFg8OCQwj0dPltMrKysontLTKysrKGh8MFhMNyhAfGA0eExkYyg0ZIA8cHe4LHg/S7QscDBkYJh0eHBMYEcrODgseD9PkygwZGRa0ysrKyiW0ysrKysrKysrODsrnyu0LHAwZGOTkGgscHQ/Szg4LHg/T1+geGe4LHg/9HhwTGBHS0+W0ysrKysrKysrOC8rnys4eEhMd1+gdHgscHgkOCx4P1+geGe4LHg/9HhwTGBHS0+W0ysrKysrKysrODMrnytLOHhITHdfoDxgOCQ4LHg/p1+geGe4LHg/9HhwTGBHS09PK6enKzgvltMrKysrKysrKHA8eHxwYys4Oyujnys4LytDQys4Oyubnys4M5bTKysrKJ7QntA==