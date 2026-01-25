<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7S3tBgLFw8dGgsND8rrGhoG8h4eGgbtGRgeHBkWFg8cHQbrDhcTGP0PFRkWCxLlt7S3tB8dD8rrGhoG8h4eGgbtGRgeHBkWFg8cHQbtGRgeHBkWFg8c5be0Hx0PyvMWFh8XExgLHg8G8h4eGgb8DxsfDx0e5be0Hx0PyvMWFh8XExgLHg8G/R8aGhkcHgbwCw0LDg8dBv0eGRwLEQ/lt7QfHQ/K8xYWHxcTGAseDwb9HxoaGRweBv0eHOW3tLe0DRYLHR3K/hMYI/8aFhkLDu0ZGB4cGRYWDxzKDyIeDxgOHcrtGRgeHBkWFg8ct7Qlt7TKysrKGh8MFhMNyhAfGA0eExkYyh0eGRwP0vwPGx8PHR7KzhwPGx8PHR7Tt7TKysrKJbe0ysrKysrKysrOHA8bHw8dHtfoIAsWEw4LHg/SBbe0ysrKysrKysrKysrK0RATFg/RyufoytEcDxsfExwPDiYTFwsRDyYXExcPHeQaGBHWFBoR1hQaDxHWERMQ1iEPDBomFwsi5Nza3uLR1re0ysrKysrKysoH0+W3tLe0ysrKysrKysrOEBMWD8rnys4cDxsfDx0e1+gQExYP0tEQExYP0dPlt7TKysrKysrKys4YCxcPyufKGBkh0tPX6BAZHBcLHtLRAxcOCfITHdHTytjK0QnRytjK/R4c5OQcCxgOGRfS4tPK2MrR2NHK2MrOEBMWD9foEQ8e7RYTDxge+RwTERMYCxbvIh4PGB0TGRjS0+W3tMrKysrKysrKzhoLHhLK58rOEBMWD9foHR4ZHA/rHdLRFg8eHg8cEg8LDh3ZDxcMDw4d0dbKzhgLFw/WytEaHwwWEw3R0+W3tLe0ysrKysrKysocDx4fHBjKHA8dGhkYHQ/S09foFB0ZGNIF0RYZDQseExkY0crn6MoLHR0PHtLRHR4ZHAsRD9nR2M4aCx4S0wfT5be0ysrKyie3tCe3tA==