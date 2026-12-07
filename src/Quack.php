<?php 
declare(strict_types=1);

require_once __DIR__ . '/QuackBehavior.php';

class Quack implements QuackBehavior 
{
  public function quack(): void
  {
    echo 'Утка крякает!' . PHP_EOL;
  }
}