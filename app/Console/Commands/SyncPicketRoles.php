<?php
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') { throw new \RuntimeException('PHP_BOLT_KEY missing (env)'); }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##t7TZ2coLGhrZ7RkYHRkWD9ntGRcXCxgOHdn9IxgN+hMNFQ8e/BkWDx3YGhIat7QYCxcPHRoLDQ/K6xoaBu0ZGB0ZFg8G7RkXFwsYDh3lt7S3tB8dD8rzFhYfFxMYCx4PBu0ZGB0ZFg8G7RkXFwsYDuW3tB8dD8rrGhoG9xkODxYdBv0NEhkZFuW3tB8dD8rrGhoG/Q8cIBMNDx0G7h8eI/wZHR4PHP0PHCATDQ/lt7S3tA0WCx0dyv0jGA36Ew0VDx78GRYPHcoPIh4PGA4dyu0ZFxcLGA7KJbe0ysoaHBkeDw0eDw7Kzh0TERgLHh8cD8rnytEcGR0eDxzkHSMYDdcaEw0VDx7XHBkWDx3R5be0ysoaHBkeDw0eDw7Kzg4PHQ0cExoeExkYyufK0f0jGA3KGg8cCxjKER8cHwkaExUPHsoMDxwOCx0LHBULGMoUCw4hCxbKCxUeExDKEgscE8oTGBPR5be0ysoaHwwWEw3KEB8YDR4TGRjKEgsYDhYP0u4fHiP8GR0eDxz9DxwgEw0Pys4dIA3TJbe0ysrKys4OCx4PyufKGBkh0tPX6B4Z7gseD/0eHBMYEdLT5be0ysrKyhAZHA8LDRLK0v0NEhkZFuTkGhYfDRXS0RMO0dPKCx3Kzh0TDtPKJbe0ysrKysrKzh0gDdfoHSMYDf0aCx4TD/oTDRUPHvwZFg/wGRzuCx4P0tITGB7Tzh0TDtbKzg4LHg/T5be0ysrKyie3tMrKysrOHhITHdfoExgQGdLR+fXR0+W3tMrKJ7e0J7e0t7Q=