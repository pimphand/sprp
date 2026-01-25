<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##tLQYCxcPHRoLDQ/K6xoaBvcZDg8WHeW0tB8dD8rzFhYfFxMYCx4PBu4LHgsMCx0PBu8WGRsfDxgeBvcZDg8W5bS0DRYLHR3K9g8dHRkY+hYLGPIPCw4XCx0eDxz4GR4Pyg8iHg8YDh3K9xkODxa0JbTKysrKGhwZHg8NHg8Oys4RHwscDg8OyufKBQfltLTKysrKGh8MFhMNyhAfGA0eExkYyhoWCxjS07TKysrKJbTKysrKysrKyhwPHh8cGMrOHhITHdfoDA8WGRgRHf4Z0vYPHR0ZGPoWCxjk5A0WCx0d1srRFg8dHRkYCRoWCxgJEw7R0+W0ysrKyie0tMrKysoaHwwWEw3KEB8YDR4TGRjKDRwPCx4ZHNLTtMrKysoltMrKysrKysrKHA8eHxwYys4eEhMd1+gMDxYZGBEd/hnS/x0PHOTkDRYLHR3WytENHA8LHg8OCQwj0dPltMrKysontCe0