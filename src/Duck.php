<?php
declare(strict_types=1);

require_once __DIR__ . '/FlyBehavior.php';
require_once __DIR__ . '/QuackBehavior.php';

class Duck 
{
  private FlyBehavior $flyBehavior;
  private QuackBehavior $quackBehavior;
  public function __construct(FlyBehavior $flyBehavior, QuackBehavior $quackBehavior) 
  {
    $this->flyBehavior = $flyBehavior;
    $this->quackBehavior = $quackBehavior;
  }
  public function fly(): void 
  {
    $this->flyBehavior->fly();
  }
  public function quack(): void
  {
    $this->quackBehavior->quack();
  }
  public function display(): void 
  {
    echo 'Это утка. Она существует.' . PHP_EOL;
  }
  public function swim(): void 
  {
    echo 'Все утки умеют плавать. И эта тоже.' . PHP_EOL;
  }
}