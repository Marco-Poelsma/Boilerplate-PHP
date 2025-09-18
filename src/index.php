
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
  <title>Boilerplate-PHP</title>
</head>
<body>
    <!-- Ejercicios PHP -->
    <!-- Mostrar por pantalla la información básica del intérprete de PHP -->
    <?php
    phpinfo();
    ?>
    <!-- Muestra por pantalla la información básica sobre HTTP_USER_AGENT y HTTP_HOST -->
    <?php
    echo 'HTTP_USER_AGENT: ' . $_SERVER['HTTP_USER_AGENT'] . '<br>';
    ?>
    <!-- Crea variables de los siguientes tipos: numérica, texto, boleana, array. Aplica la función “var_dump” y muestra el resultado por pantalla. -->
    <?php
    $num = 42;
    $text = "Hello, World!";
    $bool = true;
    $array = array(1, 2, 3, 4, 5);
    var_dump($num);
    var_dump($text);
    var_dump($bool);
    var_dump($array);
    ?>
    <!-- Escribe un script que calcule y devuelva por pantalla las 10 primeras potencias de 2 (2^2, 2^3, …) utilizando bucles. -->
    <?php
    for ($i = 1; $i <= 10; $i++) {
        echo '2^' . $i . ' = ' . pow(2, $i) . '<br>';
    }
    ?>
    <!-- Crea un script que tome una variable numérica e indique si el número es positivo, negativo o cero usando If-else y también usando Switch-case. -->
    <?php
    $number = -5; // Cambia este valor para probar diferentes casos
    // Usando If-else
    if ($number > 0) {
        echo $number . ' es positivo.<br>';
    } elseif ($number < 0) {
        echo $number . ' es negativo.<br>';
    } else {
        echo 'El número es cero.<br>';
    }
    // Usando Switch-case
    switch (true) {
        case ($number > 0):
            echo $number . ' es positivo.<br>';
            break;
        case ($number < 0):
            echo $number . ' es negativo.<br>';
            break;
        default:
            echo 'El número es cero.<br>';
            break;
    }
    ?>
    <!-- Escribe un script que sume los números del 1 al 100 y muestre el resultado por pantalla. -->
    <?php
    $sum = 0;
    for ($i = 1; $i <= 100; $i++) {
        $sum += $i;
    }
    echo 'La suma de los números del 1 al 100 es: ' . $sum . '<br>';
    ?>
    <!--Escribe un script que muestre los números del 1 al 10 utilizando un bucle while.-->$_COOKIE
    <?php
    $i = 1;
    while ($i <= 10) {
        echo $i . '<br>';
        $i++;
    }
    ?>
    <!-- Escribe un script que imprima el nombre de un día de la semana en base a un número del 1 al 7 usando switch. -->
    <?php
    $dayNumber = 3;
    switch ($dayNumber) {
        case 1:
            echo 'Lunes<br>';
            break;
        case 2:
            echo 'Martes<br>';
            break;
        case 3:
            echo 'Miércoles<br>';
            break;
        case 4:
            echo 'Jueves<br>';
            break;
        case 5:
            echo 'Viernes<br>';
            break;
        case 6:
            echo 'Sábado<br>';
            break;
        case 7:
            echo 'Domingo<br>';
            break;
        default:
            echo 'Número inválido. Por favor, ingresa un número del 1 al 7.<br>';
            break;
    }
    ?>
    <!-- Tabla de multiplicar: Escribe un script que muestre por pantalla las tablas de multiplicar del 1 al 10 utilizando un doble bucle. -->
    <?php
    for ($i = 1; $i <= 10; $i++) {
        echo 'Tabla de multiplicar del ' . $i . ':<br>';
        for ($j = 1; $j <= 10; $j++) {
            echo $i . ' x ' . $j . ' = ' . ($i * $j) . '<br>';
        }
        echo '<br>';
    }
    ?>
</body>
</html>
