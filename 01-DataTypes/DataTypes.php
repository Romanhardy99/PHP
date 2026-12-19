<?php
//Code here

$title = "PHP Syntax & DataTypes";
$last_name  = "Colins";
$first_name = "Phill";
$age = 50;

$concatenation = $last_name .' '. $first_name .' '. $age . " лет.";
$interpol = "{$last_name} {$first_name} {$age} лет.";
$heredoc = <<<HEREDOC
\nFirst name: $first_name;
Last name:  $last_name;
Age:		$age;\n
HEREDOC;

$newdoc = <<<'NEWDOC'

First name: $first_name;
Last name:  $last_name;
Age:		$age;
NEWDOC;

?>
<!DOCTYPE html>

<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <title> <?php echo $title?> </title>
</head>
<body>
	<h1> <?= $title ?> </h1>
	<details>
		<summary>Синтаксис</summary>
		<h2>Синтаксис</h2>
		<p>
			<?php echo "Вывод на экран производится при помощи ключевого слова 'echo'"?>
		</p>
		<p>
			<?="Возвращает значение в разметкую"?>
		</p>
	</details>
	
	<details>
		<summary>
			Строки
		</summary>
		<h3>	<?=$concatenation?>	</h3>
		<h3>	<?=$interpol?>	</h3>
		<pre>
				<?=$heredoc?>
				<?=$newdoc?>
		</pre>
	</details>

	<details>
		<summary>
			Типы данных
		</summary>
		<h3>
			<?PHP
				if('0')	echo "true";
				else	echo "false";
			?>
		</h3>
		<pre>
		<h3>int</h3>
		<?php
		echo "PHP_INT_SIZE:	" . PHP_INT_SIZE . '<br>';
		echo "int range:	" . PHP_INT_MIN . '...' . PHP_INT_MAX;
		?>
		</pre>
		<h3>float</h3>
		<?PHP
		echo "float range:\t" . PHP_FLOAT_MIN . '...' . PHP_FLOAT_MAX;
		?>
		<h3></h3>
		<pre>
			<?php
				var_dump(12.3);	
				var_dump(is_int(12.3));
				echo (int)12.4;
			?>
		</pre>
	</details>

	<details open>
		<summary>Константы</summary>

		<pre>
		<?php
		if(true)
		{
			//const PI=3.14;	//
			//echo PI;
			echo '<br>';

			/*
			define('EPSILON', 2.7);
			echo EPSILON;
			echo '<br>';
			*/
			$size = 1024;
			define('BUFFER_SIZE', 10*1024);
			//const BUFFER_SIZE = 10*1024;
			echo BUFFER_SIZE;
			echo '<br>';
		}
		echo $size;
		echo '<br>';
		
		const PREFIX = 'OPTION';
		define(PREFIX . '_1', 1);
		define(PREFIX . '_2', 2);
		define(PREFIX . '_3', 3);
		echo OPTION_3;
		echo '<br>';
		?>
		</pre>
	</details>
</body>
</html>