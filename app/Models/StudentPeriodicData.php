<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7QYCxcPHRoLDQ/K6xoaBvcZDg8WHeW3tLe0Hx0PyvMWFh8XExgLHg8G7gseCwwLHQ8G7xYZGx8PGB4G9xkODxblt7S3tA0WCx0dyv0eHw4PGB76DxwTGQ4TDe4LHgvKDyIeDxgOHcr3GQ4PFre0Jbe0ysrKyhocGR4PDR4PDsrOHgsMFg/K58rRHR4fDg8YHgkaDxwTGQ4TDQkOCx4L0eW3tMrKysoaHBkeDw0eDw7KzhATFhYLDBYPyufKBbe0ysrKysrKysrRHR4fDg8YHgkTDtHW0QsNCw4PFxMNCSMPCxwJEw7R1tEdDxcPHR4PHNHW0RATFhYJDgseD9HWt7TKysrKysrKytESDxMREh7R1tEhDxMREh7R1tESDwsOCQ0THA0fFxAPHA8YDQ/R1tEdEwwWExgRHQkNGR8YHtHWt7TKysrKysrKytEOEx0eCxgNDwkeGQkdDRIZGRbR1tESGQwMI9HW0QsXDBMeExkY0da3tMrKysoH5be0t7TKysrKGh8MFhMNyhAfGA0eExkYyh0eHw4PGB7S0yXKHA8eHxwYys4eEhMd1+gMDxYZGBEd/hnS/R4fDg8YHuTkDRYLHR3T5cont7TKysrKGh8MFhMNyhAfGA0eExkYygsNCw4PFxMNAw8LHNLTJcocDx4fHBjKzh4SEx3X6AwPFhkYER3+GdLrDQsODxcTDQMPCxzk5A0WCx0d0+XKJ7e0Jw==