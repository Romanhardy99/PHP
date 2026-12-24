<?php 
$title = "Домашнее задание";
?>

<!DOCTYPE html>

<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <title><?=$title?></title>
</head>
<body>
    <h1>Вывести двумерный массив в foreach</h1>
    <pre>
    <?php
        $arr1 = 
        [
            [0,1,1,2],
            [3,5,8,14,21],
            [34,55,89],
            [144, 233,377,600,977]
        ];
        foreach($arr1 as $row)
        {
            foreach($row as $value)
            {
                echo $value . "\t";
            }
            echo "\n";
        }
    echo '<hr>';
    ?>
    </pre>
    <h1>Вывести FillRand()</h1>
    <pre>
    <?php

    function FillRand(array &$arr2, int $min, int $max):void
    {
        for($i=0;$i<count($arr2);$i++)
        {
            $arr2[$i] = rand($min,$max);
        }
    }
    $arr2 = [0,0,0,0,0];
    FillRand($arr2,10,50);
    var_dump($arr2);
    ?>
    </pre>
</body>
</html>