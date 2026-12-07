<?php 
declare(strict_types=1);

require_once __DIR__ . '/QuackBehavior.php';

class NoQuack implements QuackBehavior 
{
  public function quack(): void
  {
    echo 'Утка молчит...' . PHP_EOL;
  }
}