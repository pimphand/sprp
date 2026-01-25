<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##tLQYCxcPHRoLDQ/K6xoaBvcZDg8WHeW0tB8dD8rzFhYfFxMYCx4PBu4LHgsMCx0PBu8WGRsfDxgeBvcZDg8W5bS0DRYLHR3K9g8dHRkY+hYLGPcLHg8cEwsW+BkeD8oPIh4PGA4dyvcZDg8WtCW0ysrKyhocGR4PDR4PDsrOER8LHA4PDsrnygUH5bS0ysrKyhofDBYTDcoQHxgNHhMZGMoXCx4PHBMLFtLTtMrKysoltMrKysrKysrKHA8eHxwYys4eEhMd1+gMDxYZGBEd/hnS9g8dHRkY+hYLGPcLHg8cEwsW5OQNFgsdHdbK0RYPHR0ZGAkaFgsYCRcLHg8cEwsWCRMO0dPltMrKysontLTKysrKGh8MFhMNyhAfGA0eExkYyg0cDwseGRzS07TKysrKJbTKysrKysrKyhwPHh8cGMrOHhITHdfoDA8WGRgRHf4Z0v8dDxzk5A0WCx0d1srRDRwPCx4PDgkMI9HT5bTKysrKJ7QntA==