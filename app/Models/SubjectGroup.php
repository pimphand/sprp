<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##tBgLFw8dGgsND8rrGhoG9xkODxYd5bQfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgbwCw0eGRwTDx0G8gsd8AsNHhkcI+W0Hx0PyvMWFh8XExgLHg8G7gseCwwLHQ8G7xYZGx8PGB4G9xkODxbltLQNFgsdHcr9HwwUDw0e8RwZHxrKDyIeDxgOHcr3GQ4PFsoltMrKysofHQ/K8gsd8AsNHhkcI+W0ysrKyrTKysrKGhwZHg8NHg8Oys4QExYWCwwWD8rnygW0ysrKysrKysrRHQ0SGRkWCRMO0dbK0QsNCw4PFxMNCSMPCxwJEw7R1srRGAsXD9HWytEcDxoZHB4JGRwODxzR1srRFwsUGRwJEw7RtMrKysoH5bTKysrKtMrKysoaHwwWEw3KEB8YDR4TGRjKHQ0SGRkW0tPKJcocDx4fHBjKzh4SEx3X6AwPFhkYER3+GdL9DRIZGRbk5A0WCx0d0+XKJ7TKysrKGh8MFhMNyhAfGA0eExkYygsNCw4PFxMNAw8LHNLTyiXKHA8eHxwYys4eEhMd1+gMDxYZGBEd/hnS6w0LDg8XEw0DDwsc5OQNFgsdHdPlyie0ysrKyhofDBYTDcoQHxgNHhMZGMoXCxQZHNLTyiXKHA8eHxwYys4eEhMd1+gMDxYZGBEd/hnS9wsUGRzk5A0WCx0d0+XKJ7TKysrKtMrKysoaHwwWEw3KEB8YDR4TGRjKHQ0SGRkW/R8MFA8NHh3S08oltMrKysrKysrKHA8eHxwYys4eEhMd1+gSCx33Cxgj0v0NEhkZFv0fDBQPDR7k5A0WCx0d09foGRwODxzsI9LRHRkcHgkZHA4PHNHT1+gZHA4PHOwj0tETDtHT5eW0ysrKyie0Jw==