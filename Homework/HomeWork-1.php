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
    
    <ul>
	    <li>сумму элементов массива: <?=sumElement($arr3)?>;</li>
	    <li>среднее-арифметическое элементов массива: <?=round(averageElement($arr3),2) ?></li>
	    <li>минимальное и максимальное значение в массиве;</li>
	    <li>сортирую массив в порядке возрастания;</li>
    </ul>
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

function minElement(array $arr): int|float
{
    $min = $arr[0];
    foreach ($arr as $value)
    {
        if($value < $min)
            $min = $value;
    }
    return $min;
}

function maxElement(array $arr): int|float
{
    $max = $arr[0];
    foreach($arr as $value)
    {
        if($value > max)
            $max = $value;
    }
    return $max;
}
?>