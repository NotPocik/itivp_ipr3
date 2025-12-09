<?php

use PHPUnit\Framework\TestCase;

class ArrayProcessorTest extends TestCase
{
    private ArrayProcessor $processor;
    
    protected function setUp(): void
    {
        parent::setUp();
        $this->processor = new ArrayProcessor();
    }
    
    protected function tearDown(): void
    {
        unset($this->processor);
        parent::tearDown();
    }
    
    // Тесты для findMax()
    
    public function testFindMaxWithValidArray(): void
    {
        $array = [1, 5, 3, 9, 2];
        $result = $this->processor->findMax($array);
        $this->assertEquals(9, $result);
    }
    
    public function testFindMaxWithNegativeNumbers(): void
    {
        $array = [-5, -1, -10, -3];
        $result = $this->processor->findMax($array);
        $this->assertEquals(-1, $result);
    }
    
    public function testFindMaxWithFloatNumbers(): void
    {
        $array = [1.5, 2.7, 0.5, 3.2];
        $result = $this->processor->findMax($array);
        $this->assertEquals(3.2, $result);
    }
    
    public function testFindMaxWithSingleElement(): void
    {
        $array = [42];
        $result = $this->processor->findMax($array);
        $this->assertEquals(42, $result);
    }
    
    public function testFindMaxThrowsExceptionOnEmptyArray(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Массив не может быть пустым");
        
        $this->processor->findMax([]);
    }
    
    public function testFindMaxThrowsExceptionOnNonNumericArray(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Массив должен содержать только числовые значения");
        
        $this->processor->findMax([1, 2, 'abc', 4]);
    }
    
    // Тесты для sortNumeric()
    
    public function testSortNumericWithValidArray(): void
    {
        $array = [5, 1, 9, 3, 7];
        $result = $this->processor->sortNumeric($array);
        $this->assertEquals([1, 3, 5, 7, 9], $result);
    }
    
    public function testSortNumericWithNegativeNumbers(): void
    {
        $array = [0, -5, 3, -2, 10];
        $result = $this->processor->sortNumeric($array);
        $this->assertEquals([-5, -2, 0, 3, 10], $result);
    }
    
    public function testSortNumericWithFloatNumbers(): void
    {
        $array = [3.14, 1.41, 2.71, 0.5];
        $result = $this->processor->sortNumeric($array);
        $this->assertEquals([0.5, 1.41, 2.71, 3.14], $result);
    }
    
    public function testSortNumericWithEmptyArray(): void
    {
        $array = [];
        $result = $this->processor->sortNumeric($array);
        $this->assertEquals([], $result);
        $this->assertCount(0, $result);
    }
    
    public function testSortNumericThrowsExceptionOnNonNumericArray(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Массив должен содержать только числовые значения");
        
        $this->processor->sortNumeric([1, 'two', 3]);
    }
    
    // Тесты для flatten()
    
    public function testFlattenWithMultidimensionalArray(): void
    {
        $array = [1, [2, 3], [4, [5, 6]]];
        $result = $this->processor->flatten($array);
        $this->assertEquals([1, 2, 3, 4, 5, 6], $result);
    }
    
    public function testFlattenWithAssociativeArray(): void
    {
        $array = ['a' => 1, 'b' => ['c' => 2, 'd' => 3]];
        $result = $this->processor->flatten($array);
        $this->assertEquals([1, 2, 3], $result);
    }
    
    public function testFlattenWithEmptyArray(): void
    {
        $array = [];
        $result = $this->processor->flatten($array);
        $this->assertEquals([], $result);
        $this->assertCount(0, $result);
    }
    
    public function testFlattenWithNestedEmptyArrays(): void
    {
        $array = [[], [[]], 1, [2]];
        $result = $this->processor->flatten($array);
        $this->assertEquals([1, 2], $result);
    }
    
    public function testFlattenWithMixedTypes(): void
    {
        $array = [1, ['a', 'b'], true, [false, null]];
        $result = $this->processor->flatten($array);
        $this->assertEquals([1, 'a', 'b', true, false, null], $result);
    }
}