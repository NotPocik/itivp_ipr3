<?php

class ArrayProcessor
{
    /**
     * Находит максимальное значение в массиве
     * 
     * @param array $array Входной массив чисел
     * @return float|int Максимальное значение
     * @throws InvalidArgumentException Если массив пуст
     */
    public function findMax(array $array)
    {
        if (empty($array)) {
            throw new InvalidArgumentException("Массив не может быть пустым");
        }
        
        if (!$this->isNumericArray($array)) {
            throw new InvalidArgumentException("Массив должен содержать только числовые значения");
        }
        
        return max($array);
    }
    
    /**
     * Сортирует числовой массив по возрастанию
     * 
     * @param array $array Входной массив чисел
     * @return array Отсортированный массив
     * @throws InvalidArgumentException Если массив содержит нечисловые значения
     */
    public function sortNumeric(array $array): array
    {
        if (!$this->isNumericArray($array)) {
            throw new InvalidArgumentException("Массив должен содержать только числовые значения");
        }
        
        $sorted = $array;
        sort($sorted, SORT_NUMERIC);
        return $sorted;
    }
    
    /**
     * "Расплющивает" многомерный массив в одномерный
     * 
     * @param array $array Входной массив
     * @return array Одномерный массив
     */
    public function flatten(array $array): array
    {
        $result = [];
        array_walk_recursive($array, function($item) use (&$result) {
            $result[] = $item;
        });
        return $result;
    }
    
    /**
     * Проверяет, содержит ли массив только числовые значения
     * 
     * @param array $array Проверяемый массив
     * @return bool
     */
    private function isNumericArray(array $array): bool
    {
        foreach ($array as $value) {
            if (!is_numeric($value)) {
                return false;
            }
        }
        return true;
    }
}