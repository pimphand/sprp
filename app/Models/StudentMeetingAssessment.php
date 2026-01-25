<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##tLQYCxcPHRoLDQ/K6xoaBvcZDg8WHeW0tB8dD8rzFhYfFxMYCx4PBu4LHgsMCx0PBu8WGRsfDxgeBvcZDg8W5bS0DRYLHR3K/R4fDg8YHvcPDx4TGBHrHR0PHR0XDxgeyg8iHg8YDh3K9xkODxa0JbTKysrKGhwZHg8NHg8Oys4RHwscDg8OyufKBQfltLTKysrKGh8MFhMNyhAfGA0eExkYyhcLHg8cEwsW0tO0ysrKyiW0ysrKysrKysocDx4fHBjKzh4SEx3X6AwPFhkYER3+GdL2Dx0dGRj6FgsY9wseDxwTCxbk5A0WCx0d1srRFg8dHRkYCRoWCxgJFwseDxwTCxYJEw7R0+W0ysrKyie0tMrKysoaHwwWEw3KEB8YDR4TGRjKFw8PHhMYEdLTtMrKysoltMrKysrKysrKHA8eHxwYys4eEhMd1+gMDxYZGBEd/hnS9g8dHRkY+hYLGPcPDx4TGBHk5A0WCx0d1srRFg8dHRkYCRoWCxgJFw8PHhMYEQkTDtHT5bTKysrKJ7S0ysrKyhofDBYTDcoQHxgNHhMZGModHh8ODxge0tO0ysrKyiW0ysrKysrKysocDx4fHBjKzh4SEx3X6AwPFhkYER3+GdL9Hh8ODxge5OQNFgsdHdPltMrKysontCe0