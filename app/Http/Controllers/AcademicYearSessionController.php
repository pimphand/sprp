<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##tBgLFw8dGgsND8rrGhoG8h4eGgbtGRgeHBkWFg8cHeW0tB8dD8rzFhYfFxMYCx4PBvIeHhoG/A8bHw8dHuW0tA0WCx0dyusNCw4PFxMNAw8LHP0PHR0TGRjtGRgeHBkWFg8cyg8iHg8YDh3K7RkYHhwZFhYPHLQltMrKysoaHwwWEw3KEB8YDR4TGRjKHQ8e0vwPGx8PHR7KzhwPGx8PHR7TtMrKysoltMrKysrKysrKzhwPGx8PHR7X6CALFhMOCx4P0gXRCw0LDg8XEw0JIw8LHAkTDtHK5+jK0RwPGx8THA8OJg8iEx0eHeQLDQsODxcTDQkjDwscHdYTDtEH0+W0ysrKysrKysodDx0dExkY0gXRHQ8WDw0eDw4JCw0LDg8XEw0JIw8LHAkTDtHK5+jKzhwPGx8PHR7X6AsNCw4PFxMNCSMPCxwJEw4H0+W0ysrKysrKysocDx4fHBjKHA8OExwPDR7S09foDAsNFdLT5bTKysrKJ7Qn