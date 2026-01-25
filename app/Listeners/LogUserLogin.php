<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##tLQYCxcPHRoLDQ/K6xoaBvYTHR4PGA8cHeW0tB8dD8rrGhoG/Q8cIBMNDx0G6w0eEyATHiP2GRERDxzltB8dD8rzFhYfFxMYCx4PBusfHhIG7yAPGB4dBvYZERMY5bS0DRYLHR3K9hkR/x0PHPYZERMYtCW0ysrKyhofDBYTDcoQHxgNHhMZGMoSCxgOFg/S9hkRExjKzg8gDxge0+TKIBkTDrTKysrKJbTKysrKysrKys4fHQ8cyufKzg8gDxge1+gfHQ8c5bTKysrKysrKyusNHhMgEx4j9hkREQ8c5OQWGRHSzh8dDxzWytELHx4S2BYZERMY0dbKzh8dDxzWytH2GRETGMoMDxwSCx0TFtjR0+W0ysrKyie0J7Q=