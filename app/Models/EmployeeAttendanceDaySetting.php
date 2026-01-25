<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##tLQYCxcPHRoLDQ/K6xoaBvcZDg8WHeW0tB8dD8rzFhYfFxMYCx4PBu4LHgsMCx0PBu8WGRsfDxgeBvcZDg8W5bS0DRYLHR3K7xcaFhkjDw/rHh4PGA4LGA0P7gsj/Q8eHhMYEcoPIh4PGA4dyvcZDg8WtCW0ysrKyhocGR4PDR4PDsrOER8LHA4PDsrnygUH5bS0ysrKyhocGR4PDR4PDsrODQsdHh3K58oFtMrKysrKysrK0Q0SDw0VCRMYCR4TFw/RyufoytEOCx4PHhMXD+Ty5BPR1rTKysrKysrKytENEg8NFQkZHx4JHhMXD9HK5+jK0Q4LHg8eExcP5PLkE9HWtMrKysoH5bS0ysrKyhofDBYTDcoQHxgNHhMZGMoPFxoWGSMPD9LTtMrKysoltMrKysrKysrKHA8eHxwYys4eEhMd1+gMDxYZGBEd/hnS7xcaFhkjDw/k5A0WCx0d0+W0ysrKyie0tMrKysoaHwwWEw3KEB8YDR4TGRjKHQ0SGRkW0tO0ysrKyiW0ysrKysrKysocDx4fHBjKzh4SEx3X6AwPFhkYER3+GdL9DRIZGRbk5A0WCx0d0+W0ysrKyie0J7Q=