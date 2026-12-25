<?php 
$title = "Домашнее задание";

 $arr1 = [
     [0,1,1,2],
     [3,5,8,14,21],
     [34,55,89],
     [144, 233,377,600,977]
 ];

  $arr2 = [0,0,0,0,0];

  FillRand($arr2,10,50);

  $arr3 = [ 55, 15, 22, 13, 100.33, 88];
?>

<!DOCTYPE html>

<html lang="ru" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <title><?=$title?></title>
</head>
<body>
    <h1>Двумерный массив</h1>
    <pre>
    <?php
       
        foreach($arr1 as $row)
        {
            foreach($row as $value)
            {
                echo $value . "\t";
            }
            echo "\n";
        }
    ?>
    </pre>
    <hr>

    <h1>Функция FillRand()</h1>
    <pre>
        <?php
        foreach ($arr2 as $value)
        {
            echo $value . ' ';
        }
        echo '<hr>';
        ?>
    </pre>
    
    <h1> Написать функции, которые находят:</h1>
    <p>
        <strong>Исходный массив</strong>
        <?php
        foreach($arr3 as $value)
        {
            echo $value . ' ';
        }
        ?>
    </p>

    <ul>
	    <li>сумму элементов массива: <?=sumElement($arr3)?>;</li>
	    <li>среднее-арифметическое элементов массива: <?=round(averageElement($arr3),2) ?>;</li>
	    <li>минимальное значение в массиве: <?= minElement($arr3) ?>;</li>
	    <li>максимальное значение в массиве: <?= maxElement($arr3) ?>;</li>
	    <li>сортирую массив в порядке возрастания: 
        <?php
            quickSort($arr3, 0, count($arr3) - 1);

            foreach($arr3 as $value)
            {
                echo $value . ' ';
            }
        ?>
        </li>
    </ul>
    <hr>
        <h1>Факториал</h1>

        <p>0! = <?= Factorial(0) ?></p>
        <p>1! = <?= Factorial(1) ?></p>
        <p>2! = <?= Factorial(2) ?></p>
        <p>3! = <?= Factorial(3) ?></p>
        <p>4! = <?= Factorial(4) ?></p>
        <p>5! = <?= Factorial(5) ?></p>
     <hr>
     <h1>Возведение числа в степень</h1>

     <p>2<sup>3</sup> = <?= Power(2,3) ?></p>
     <p>5<sup>4</sup> = <?= Power(5,4) ?></p>
     <p>10<sup>0</sup> = <?= Power(10,0) ?></p>
</body>
</html>

<?php

function sumElement(array $arr): int|float
    {
        $sum = 0;

        foreach($arr as $value)
        {
            $sum += $value;
        }
        return $sum;
    }

function FillRand(array &$arr, int $min, int $max): void
    {
        for($i=0;$i<count($arr);$i++)
        {
            $arr[$i] = rand($min,$max);
        }
    }

function averageElement(array $arr): float
{
    $size = count($arr);

    return $size === 0 ? 0.0 : sumElement($arr) / count($arr);
}

function minElement(array $arr): int|float|null
{
    if(count($arr) === 0)
        return null;

    $min = $arr[0];

    foreach ($arr as $value)
    {
        if($value < $min)
            $min = $value;
    }
    return $min;
}

function maxElement(array $arr): int|float|null
{
    if(count($arr) === 0)
        return null;

        $max = $arr[0];
    foreach($arr as $value)
    {
        if($value > $max)
            $max = $value;
    }
    return $max;
}

function quickSort(array &$arr, int $left, int $right):void
{
    if($left >= $right) return;

    $pivot = $arr[intdiv($left + $right, 2)];

    $i = $left;
    $j = $right;

    while($i <= $j)
    {
        while($arr[$i] < $pivot)
            $i++;

        while($arr[$j] > $pivot)
            $j--;

        if ($i <= $j)
        {
            $temp = $arr[$i];
            $arr[$i] = $arr[$j];
            $arr[$j] = $temp;

            $i++;
            $j--;
        }
    }

    quickSort($arr, $left, $j);
    quickSort($arr, $i, $right);
}

function Factorial(int $n):int
{
    return $n > 1 ? $n * Factorial($n - 1) : 1;
}

function Power(int|float $base, int $exponent): int|float
{
    return $exponent > 1 ? $base * Power($base, $exponent - 1) : 1;
}

?>