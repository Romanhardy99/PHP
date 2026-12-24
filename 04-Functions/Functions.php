<?php
if(true)
{
    $variable = 123;
}
for($i=0;$i<7;$i++);
function sum(...$numbers):int | float
{
    $sum = 0;
    for($i=0;$i < count($numbers);$i++)
    {
        $sum+=$numbers[$i];
    }
    return $sum;
}
function add(int $a,int $b):int | float
{
    $a *= 10;
    $b *=10;
    $sum = $a+$b;
    return $sum;
}
function cat(String $left, String $right, String $delimiter = '') : String
{
    static $last_delimiter = '';

    if($delimiter != '')
        $last_delimiter = $delimiter;

    return $left .  $last_delimiter . $right;
}
function print_value($value):void
{
    echo $value . '<br>';
}
function Factorial(int $n):int
{
   // if($n < 0)return 0;
    return $n < 0 ? 0 : $n == 0 ? 1 : $n * Factorial($n-1);
   // if($n = 0=0)return 1;
   // else return $n * Factorial($n - 1);
}
?>
<!DOCTYPE html>

<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <title></title>
</head>
<body>
    <h2>
    <?php
        echo Factorial(5);
      // print_value($a);
       $a = 2.77;
       $b = 3.14156;
       print_value($variable);
       echo 'Cire-';
       print_value($i);
       print_value(add(2,3));
       print_value(add((int)$a,(int)$b));
       print_value($a);
       print_value($b);

       echo cat('Hello', 'World', '+') . '<br>';
       echo cat('Привет', 'Мир') . '<br>';
       echo cat('Hello', 'World', '-') . '<br>';
       echo cat('Привет', 'Мир') . '<br>';
       echo '<hr>';
       $str = "String:\t:";
       $str .= cat('Hello', 'World');
       $str .= add($a,$b);
       echo $str . '<br>';
       $number = 5;
       $number .= cat('Hello','World');
       echo $number . '<br>';
       echo '<br>';
       echo sum(3,5,8,13,21). '<br>';
    ?>
    </h2>
</body>
</html>