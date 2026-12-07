<?php
declare(strict_types=1);

require_once __DIR__ . '/FlyBehavior.php';

class NoFly implements FlyBehavior 
{
  public function fly(): void 
  {
    echo 'Утка не умеет летать :(' . PHP_EOL;
  }
}