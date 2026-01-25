<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tNnZygsaGtn3GQ4PFh3Z+hMa/Q8eHhMYEdgaEhq3tBgLFw8dGgsND8rrGhoG9xkODxYd5be0t7QfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgb3GQ4PFuW3tLe0DRYLHR3K+hMa/Q8eHhMYEcoPIh4PGA4dyvcZDg8Wt7Qlt7TKysrKGhwZHg8NHg8Oys4RHwscDg8OyufKBQflt7TKysrKGhwZHg8NHg8Oys4NCx0eHcrnygW3tMrKysrKysrK0RwPGx8THA8XDxgeHQkdDRIPFwsJFB0ZGNHK5+jK0QscHAsj0da3tMrKysoH5be0t7TKysrKGh8MFhMNyhAfGA0eExkYyh0NEhkZFtLTysrKysrKyiXKHA8eHxwYys4eEhMd1+gMDxYZGBEd/hnS/Q0SGRkW5OQNFgsdHdPlyie3tMrKysoaHwwWEw3KEB8YDR4TGRjKCw0LDg8XEw0DDwsc0tPKJcocDx4fHBjKzh4SEx3X6AwPFhkYER3+GdLrDQsODxcTDQMPCxzk5A0WCx0d0+XKJ8rZ2coWDxELDSPWygsXCxi3tCe3tA==