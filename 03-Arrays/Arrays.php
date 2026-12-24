
<?php 
$title = "Массивы";
?>
<!DOCTYPE html>

<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <title><?=$title?></title>
</head>
<body>
    <h1><?=$title?></h1>
    <pre>
    <?php
        $arr1 = array(3, 5, 8, 13,12);
        //$arr1 = array[3, 5, 8, 13,12]; равнозначное объявление
        var_dump($arr1);

        $arr1[] = 34;
        $arr1[] = 55;
        $arr1[] = 89;

        for($i=0; $i<count($arr1);$i++) //count() - функция возвращает количество элементов массива
        {
            echo $arr1[$i] . "\t";
        }
        echo '<br>';

        $arr2 = 
        [
            true,
            5,
            3.14,
            "Винни-пух"
        ];
        var_dump($arr2);

        unset($arr2[count($arr2)-1]);

        foreach($arr2 as $element)
        {
            echo "{$element}\t";
        }
        echo '<br>';
        echo '<hr>';
        $map1 = array
        (
            "Январь"      => 1,
            "Февраль"     => 2,
            "Март"        => 3,
            "Апрель"      => 4,
            "Май"         => 5,
            "Июнь"        => 6,
            "Июль"        => 7,
            "Август"      => 8,
            "Сентябрь"    => 9,
            "Октябрь"     => 10,
            "Ноябрь"      => 11,
            "Декабрь"     => 12,
        );
        var_dump($map1);
        echo $map1["Май"];
        echo '<br>';
        $i_arr_2 = 
        [
            [0,1,1,2],
            [3,5,8,14,21],
            [34,55,89],
            [144, 233,377,600,977]
        ];
        for($i = 0; $i< count($i_arr_2); $i++)
        {
            for($j = 0; $j < count($i_arr_2[$i]);$j++)
            {
                echo $i_arr_2[$i][$j] . "\t";
            }
             echo "\n";
        }
        var_dump($i_arr_2);
    ?>
    </pre>
</body>
</html>