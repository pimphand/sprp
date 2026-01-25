<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7TZ2coLGhrZ9xkODxYd2f0eHw4PGB7uCxMWI+seHg8YDgsYDQ/YGhIat7QYCxcPHRoLDQ/K6xoaBvcZDg8WHeW3tLe0Hx0PyvMWFh8XExgLHg8G7gseCwwLHQ8G7xYZGx8PGB4G9xkODxblt7QfHQ/K8xYWHxcTGAseDwbuCx4LDAsdDwbvFhkbHw8YHgbsHxMWDg8c5be0t7QNFgsdHcr9Hh8ODxge7gsTFiPrHh4PGA4LGA0Pyg8iHg8YDh3K9xkODxa3tCW3tMrKysoaHBkeDw0eDw7Kzh4LDBYPyufK0R0eHw4PGB4JDgsTFiMJCx4eDxgOCxgNDx3R5be0ysrKyhocGR4PDR4PDsrOER8LHA4PDsrnygUH5be0ysrKyhocGR4PDR4PDsrODQsdHh3K58oF0Q4LHg/R5+jRDgseD9EH5be0t7TKysrKGh8MFhMNyhAfGA0eExkYyh0NGRoP8Bkc/R4fDg8YHtLsHxMWDg8cys4b1srOEw7TJcocDx4fHBjKzhvX6CESDxwP0tEdHh8ODxgeCRMO0dbOEw7T5cont7TKysrKGh8MFhMNyhAfGA0eExkYyh0eHw4PGB7S0yXKHA8eHxwYys4eEhMd1+gMDxYZGBEd/hnS/R4fDg8YHuTkDRYLHR3T5cont7TKysrKGh8MFhMNyhAfGA0eExkYyh0NEhkZFtLTJcocDx4fHBjKzh4SEx3X6AwPFhkYER3+GdL9DRIZGRbk5A0WCx0d0+XKJ7e0J7e0