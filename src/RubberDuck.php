<?php
declare(strict_types=1);

require_once __DIR__ . '/Duck.php';
require_once __DIR__ . '/NoFly.php';
require_once __DIR__ . '/Quack.php';

class RubberDuck extends Duck 
{
  public function __construct()
  {
    parent::__construct(new NoFly(), new Quack());
  }
}