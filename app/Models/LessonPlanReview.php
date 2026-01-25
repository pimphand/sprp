<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##tLQYCxcPHRoLDQ/K6xoaBvcZDg8WHeW0tB8dD8rzFhYfFxMYCx4PBu4LHgsMCx0PBu8WGRsfDxgeBvcZDg8W5bS0DRYLHR3K9g8dHRkY+hYLGPwPIBMPIcoPIh4PGA4dyvcZDg8WtCW0ysrKyhocGR4PDR4PDsrOER8LHA4PDsrnygUH5bS0ysrKyhofDBYTDcoQHxgNHhMZGMoWDx0dGRj6FgsY0tO0ysrKyiW0ysrKysrKysocDx4fHBjKzh4SEx3X6AwPFhkYER3+GdL2Dx0dGRj6FgsY5OQNFgsdHdPltMrKysontLTKysrKGh8MFhMNyhAfGA0eExkYyhwPIBMPIQ8c0tO0ysrKyiW0ysrKysrKysocDx4fHBjKzh4SEx3X6AwPFhkYER3+GdLvFxoWGSMPD+TkDRYLHR3WytEcDyATDyEPHAkPFxoWGSMPDwkTDtHT5bTKysrKJ7S0ysrKyhofDBYTDcoQHxgNHhMZGMoNHA8LHhkc0tO0ysrKyiW0ysrKysrKysocDx4fHBjKzh4SEx3X6AwPFhkYER3+GdL/HQ8c5OQNFgsdHdbK0Q0cDwseDw4JDCPR0+W0ysrKyie0J7Q=