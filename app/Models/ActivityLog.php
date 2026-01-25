<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##tLQYCxcPHRoLDQ/K6xoaBvcZDg8WHeW0tB8dD8rzFhYfFxMYCx4PBu4LHgsMCx0PBu8WGRsfDxgeBvcZDg8W5bQfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgb8DxYLHhMZGB0G7A8WGRgRHf4Z5bQfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgb8DxYLHhMZGB0G9xkcGhL+GeW0tA0WCx0dyusNHhMgEx4j9hkRyg8iHg8YDh3K9xkODxa0JbTKysrKGhwZHg8NHg8Oys4QExYWCwwWD8rnygW0ysrKysrKysrRHQ0SGRkWCRMO0da0ysrKysrKysrRHx0PHAkTDtHWtMrKysrKysrK0QsNHhMZGNHWtMrKysrKysrK0R0fDBQPDR4JHiMaD9HWtMrKysrKysrK0R0fDBQPDR4JEw7R1rTKysrKysrKytEODx0NHBMaHhMZGNHWtMrKysrKysrK0RcPHgvR1rTKysrKysrKytETGgkLDg4cDx0d0da0ysrKysrKysrRHx0PHAkLEQ8YHtHWtMrKysoH5bS0ysrKyhocGR4PDR4PDsrODQsdHh3K58oFtMrKysrKysrK0RcPHgvRyufoytELHBwLI9HWtMrKysoH5bS0ysrKyhofDBYTDcoQHxgNHhMZGMofHQ8c0tPkyuwPFhkYER3+GbTKysrKJbTKysrKysrKyhwPHh8cGMrOHhITHdfoDA8WGRgRHf4Z0v8dDxzk5A0WCx0d0+W0ysrKyie0tMrKysoaHwwWEw3KEB8YDR4TGRjKHR8MFA8NHtLT5Mr3GRwaEv4ZtMrKysoltMrKysrKysrKHA8eHxwYys4eEhMd1+gXGRwaEv4Z0tPltMrKysontCe0