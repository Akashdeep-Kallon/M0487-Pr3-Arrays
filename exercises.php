<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php
    echo "<h1>Ejercicio 1</h1>";
    $datos = array("nombre" => "Sara", "apellido" => "Martinez", "edad" => "23", "ciudad" => "Barcelona");
    $counter = 1;

    foreach ($datos as $value) {
        echo "dato " . $counter++ . "º: " . $value . "<br>";
    }
    ?>
    <?php
    echo "<h1>Ejercicio 2</h1>";
    foreach ($datos as $key => $value) {
        echo " $key: $value <br>";
    }
    ?>
    <?php
    echo "<h1>Ejercicio 3</h1>";

    $datos["edad"] = "24";
    $counter = 1;

    foreach ($datos as $value) {
        echo "dato " . $counter++ . "º: " . $value . "<br>";
    }
    ?>
    <?php
    echo "<h1>Ejercicio 4</h1>";

    unset($datos["ciudad"]);

    var_dump($datos);
    ?>
    <?php
    echo "<h1>Ejercicio 5</h1>";
    $letters = "a,b,c,d,e,f";
    $lettersExplode = explode(",", $letters);

    for ($i = sizeof($lettersExplode) - 1; $i >= 0; $i--) {
        $valueLetters = $lettersExplode[$i];
        $counter = $i + 1;
        echo "letter " . $counter . "º: " . $valueLetters . "<br>";
    }
    ?>
    <?php
    echo "<h1>Ejercicio 6</h1>";
    $notas = array("Miguel" => 5, "Luís" => 7, "Marta" => 10, "Isabel" => 8, "Aitor" => 4, "Pepe" => 1);
    $notasName = "";
    arsort($notas);

    foreach ($notas as $keyValue => $notasValue) {
        $notasName = $notasName . "$keyValue: $notasValue ";
    }
    echo "Notas de los estudiantes: " . "$notasName";
    ?>
    <?php
    echo "<h1>Ejercicio 7</h1>";
    $media = 0;
    foreach ($notas as $keyValue => $notasValue) {
        $media += $notasValue / sizeof($notas);
    }
    echo "Media de las notas: " . number_format($media, 2) . "<br>";
    echo "Alumnos con la nota por encima de la media:" . "<br>";
    foreach ($notas as $keyValue => $notasValue) {
        if ($notasValue > $media) {
            echo "$keyValue" . "<br>";
        }
    }
    ?>
    <?php
    echo "<h1>Ejercicio 8</h1>";
    $notaMax = max($notas);
    $alumnoNotaMax = array_search($notaMax, $notas);

    echo "La nota más alta es " . $notaMax . " y el mejor alumno es " . $alumnoNotaMax;
    ?>

</body>

</html>