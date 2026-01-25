<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tB8dD8rzFhYfFxMYCx4PBv0fGhoZHB4G8AsNCw4PHQbrHx4S5be0t7QTEMrSy8oQHxgNHhMZGAkPIhMdHh3S0REPHusNHhMgD+sNCw4PFxMNAw8LHPMO0dPTyiW3tMrKysoQHxgNHhMZGMoRDx7rDR4TIA/rDQsODxcTDQMPCxzzDtLTt7TKysrKJbe0ysrKysrKysocDx4fHBjKHQ8dHRMZGNLRCw0eEyAPCQsNCw4PFxMNCSMPCxwJEw7R08rp6coG6xoaBvcZDg8WHQbrDQsODxcTDQMPCxzk5CESDxwP0tETHQkLDR4TIA/R1soeHB8P09foIAsWHw/S0RMO0dPlt7TKysrKJ7e0J7e0t7QTEMrSy8oQHxgNHhMZGAkPIhMdHh3S0REPHv8dDxz9DRIZGRbzDtHT08olt7TKysrKEB8YDR4TGRjKEQ8e/x0PHP0NEhkZFvMO0tO3tMrKysolt7TKysrKysrKyhwPHh8cGMrrHx4S5OQfHQ8c0tPX6B0NEhkZFgkTDuW3tMrKysont7Qnt7Q=