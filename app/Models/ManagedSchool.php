<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tBgLFw8dGgsND8rrGhoG9xkODxYd5be0t7QfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgb3GQ4PFuW3tLe0DRYLHR3K9wsYCxEPDv0NEhkZFsoPIh4PGA4dyvcZDg8Wt7Qlt7TKysrKGhwZHg8NHg8Oys4QExYWCwwWD8rnygW3tMrKysrKysrK0RgLFw/R1re0ysrKysrKysrRGBodGNHWt7TKysrKysrKytEMCx0PCR8cFtHWt7TKysrKysrKytEdDRIZGRYJFQ8j0da3tMrKysrKysrK0RgZHg8d0da3tMrKysrKysrK0RMdCQsNHhMgD9HWt7TKysrKysrKytESDwsWHhIJFgsdHgkdHgseHx3R1re0ysrKysrKysrREg8LFh4SCRYLHR4JDRIPDRUPDgkLHtHWt7TKysrKysrKytESDwsWHhIJFgsdHgkXDx0dCxEP0da3tMrKysoH5be0t7TKysrKGhwZHg8NHg8Oys4NCx0eHcrnygW3tMrKysrKysrK0RMdCQsNHhMgD9HKysrKyufoytEMGRkWDwsY0da3tMrKysrKysrK0RYLHR4JHSMYDQ8OCQse0efoytEOCx4PHhMXD9HWt7TKysrKysrKytESDwsWHhIJFgsdHgkNEg8NFQ8OCQse0efoytEOCx4PHhMXD9HWt7TKysrKB+W3tCe3tA==