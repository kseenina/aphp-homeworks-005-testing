<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
require_once __DIR__ . '/../src/UserTableWrapper.php';

final class UserTableWrapperTest extends TestCase 
{
  /**
  * @covers UserTableWrapper::insert
  * @covers UserTableWrapper::get
  * @dataProvider insertProvider
  */
  public function testInsert(array $values): void 
  {
    $table = new UserTableWrapper();
    $table->insert($values);
    $this->assertEquals([$values], $table->get());
  }

  public static function insertProvider(): array 
  {
    return [
      [['name' => 'Ksenia', 'age' => 24]],
      [['name' => 'Anastasia', 'age' => 26]],
      [['name' => 'Roman', 'age' => 23]],
    ];
  }
  
  /**
  * @covers UserTableWrapper::update
  * @covers UserTableWrapper::insert
  * @covers UserTableWrapper::get
  * @dataProvider updateProvider
  */
  public function testUpdate(int $id, array $values, array $expected): void 
  {
    $table = new UserTableWrapper();
    $table->insert(['name' => 'Ksenia', 'age' => 24]);
    $table->update($id, $values);
    $this->assertEquals($expected, $table->get());
  }

  public static function updateProvider(): array 
  {
    return [
      [0, ['age' => 25], [['name' => 'Ksenia', 'age' => 25]]],
      [0, ['name' => 'Nadya'], [['name' => 'Nadya', 'age' => 24]]],
    ];
  }
  
  /**
  * @covers UserTableWrapper::delete
  * @covers UserTableWrapper::insert
  * @covers UserTableWrapper::get
  * @dataProvider deleteProvider
  */
  public function testDelete(int $id): void 
  {
    $table = new UserTableWrapper();
    $table->insert(['name' => 'Ksenia', 'age' => 24]);
    $table->insert(['name' => 'Ivan', 'age' => 30]);
    $table->insert(['name' => 'Anna', 'age' => 55]);
    $table->delete($id);
    $newTable = $table->get();
    $this->assertCount(2, $newTable);
    $this->assertArrayNotHasKey($id, $newTable);
  }

  public static function deleteProvider(): array 
  {
    return [
      [0],
      [1],
      [2],
    ];
  }
  
  /**
  * @covers UserTableWrapper::get
  * @covers UserTableWrapper::insert
  * @dataProvider getProvider
  */
  public function testGet(array $expected): void 
  {
    $table = new UserTableWrapper();
    foreach ($expected as $row) {
      $table->insert($row);
    }
    $this->assertEquals($expected, $table->get());
  }

  public static function getProvider(): array 
  {
    return [
      [[]],
      [[['name' => 'Ksenia', 'age' => 24]]],
      [[['name' => 'Ksenia', 'age' => 24],['name' => 'Anastasia', 'age' => 26]]]
    ];
  }
}