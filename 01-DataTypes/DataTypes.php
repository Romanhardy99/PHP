<?php
//Code here
$title = "PHP Syntax & DataTypes";
$last_name = "Colins";
$first_name = "Phill";
$age = 50;

$concatenation = $last_name .' '. $first_name .' '. $age . " лет.";
$interpol = "{$last_name} {$first_name} {$age} лет.";
HEREDOC;

$newdoc = <<'NEWDOC';
First name: $first_name
NEWDOC;


?>
<!DOCTYPE html>

<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <title><?php echo $title?></title>
</head>
<body>
    <h1><?=$title?></h1>
    <h2>Синтаксис</h2>
    <p>
    <?php echo "Вывод на экран производится при помощи ключевого слова 'echo' "?>
    </p>
    <p>
    <?="Возвращает значение в разметку"?>
    </p>

    <h3>    <?=$concatenation?>     </h3>
    <h3>    <?=$interpol?>          </h3>

    <pre>
    <h3>int</h3>
    <?
    echo "PHP_INT_SIZE: " . PHP_INT_SIZE . '<br>';
    ?>
    </pre>

    <h3>float</h3>
    <?PHP
    echo 'float range:' . PHP_FLOAT_MIN . '...' . PHP_FLOAT_MAX;
    ?>

    <pre>
        <?php
            var_dump(12.3);
            echo is_int(12.3);
            echo (int)12.3;
        ?>
    </pre>
    <h2>Heredoc, Newdoc (RAW)</h2>
</body>
</html>