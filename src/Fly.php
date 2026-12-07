<?php
declare(strict_types=1);

require_once __DIR__ . '/FlyBehavior.php';

class Fly implements FlyBehavior 
{
  public function fly(): void 
  {
    echo 'Утка умеет летать!' . PHP_EOL;
  }
}