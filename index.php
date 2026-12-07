<?php
declare(strict_types=1);

require_once __DIR__ . '/src/MallardDuck.php';
require_once __DIR__ . '/src/RedheadDuck.php';
require_once __DIR__ . '/src/RubberDuck.php';
require_once __DIR__ . '/src/DecoyDuck.php';

$ducks = [
  $mallardDuck = new MallardDuck(),
  $redheadDuck = new RedheadDuck(),
  $rubberDuck = new RubberDuck(),
  $decoyDuck = new DecoyDuck(),
];

foreach($ducks as $duck) {
  $duck->display();
  $duck->fly();
  $duck->quack();
  $duck->swim();
  echo PHP_EOL;
}