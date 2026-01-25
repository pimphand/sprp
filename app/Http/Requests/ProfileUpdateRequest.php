<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##tLQYCxcPHRoLDQ/K6xoaBvIeHhoG/A8bHw8dHh3ltLQfHQ/K6xoaBvcZDg8WHQb/HQ8c5bQfHQ/K8xYWHxcTGAseDwbwGR8YDgseExkYBvIeHhoG8BkcF/wPGx8PHR7ltB8dD8rzFhYfFxMYCx4PBgALFhMOCx4TGRgG/B8WD+W0tA0WCx0dyvocGRATFg//Gg4LHg/8DxsfDx0eyg8iHg8YDh3K8BkcF/wPGx8PHR60JbTKysrK2dTUtMrKysrK1MrxDx7KHhIPyiALFhMOCx4TGRjKHB8WDx3KHhILHsoLGhoWI8oeGcoeEg/KHA8bHw8dHti0ysrKysrUtMrKysrK1MrqHA8eHxwYygscHAsj5h0eHBMYEdbKBvMWFh8XExgLHg8G7RkYHhwLDR4dBgALFhMOCx4TGRgGAAsWEw4LHhMZGPwfFg8mCxwcCyPmFxMiDw7oJh0eHBMYEei0ysrKysrU2bTKysrKGh8MFhMNyhAfGA0eExkYyhwfFg8d0tPkygscHAsjtMrKysoltMrKysrKysrKHA8eHxwYygW0ysrKysrKysrKysrK0RgLFw/RyufoygXRHA8bHxMcDw7R1srRHR4cExgR0dbK0RcLIuTc39/RB9a0ysrKysrKysrKysrK0Q8XCxMW0crn6MoFtMrKysrKysrKysrKysrKysrRHA8bHxMcDw7R1rTKysrKysrKysrKysrKysrK0R0eHBMYEdHWtMrKysrKysrKysrKysrKysrRFhkhDxwNCx0P0da0ysrKysrKysrKysrKysrKytEPFwsTFtHWtMrKysrKysrKysrKysrKysrRFwsi5Nzf39HWtMrKysrKysrKysrKysrKysr8HxYP5OQfGBMbHw/S/x0PHOTkDRYLHR3T1+gTERgZHA/Szh4SEx3X6B8dDxzS09foEw7T1rTKysrKysrKysrKysoH1rTKysrKysrKygfltMrKysontCe0