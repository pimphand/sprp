<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##tLQYCxcPHRoLDQ/K6xoaBvYTHR4PGA8cHeW0tB8dD8rrGhoG/Q8cIBMNDx0G6w0eEyATHiP2GRERDxzltB8dD8rzFhYfFxMYCx4PBusfHhIG7yAPGB4dBvYZERkfHuW0tA0WCx0dyvYZEf8dDxz2GREZHx60JbTKysrKGh8MFhMNyhAfGA0eExkYyhILGA4WD9L2GREZHx7Kzg8gDxge0+TKIBkTDrTKysrKJbTKysrKysrKys4fHQ8cyufKzg8gDxge1+gfHQ8c5bTKysrKysrKyhMQytLLzh8dDxzTyiW0ysrKysrKysrKysrKHA8eHxwY5bTKysrKysrKyie0ysrKysrKysrrDR4TIBMeI/YZEREPHOTkFhkR0s4fHQ8c1srRCx8eEtgWGREZHx7R1srOHx0PHNbK0fYZERkfHtjR0+W0ysrKyie0J7Q=