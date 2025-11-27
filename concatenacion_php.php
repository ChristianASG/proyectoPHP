<?php
$nombre = "Juan";
$apellido = "Pérez";
$edad = 25;

// Concatenación para generar contenido HTML dinámico
$mensaje = "<p>Hola, mi nombre es " . $nombre . " " . $apellido . ".</p>";
$mensaje .= "<p>Tengo " . $edad . " años.</p>";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ejemplo Concatenación PHP y HTML</title>
</head>
<body>

<h1>Bienvenido</h1>

<?php
// Imprimimos el contenido concatenado
echo $mensaje;

// Otra forma de imprimir directamente sin variable intermedia
echo "<p>Saludos, " . $nombre . "! Bienvenido a nuestra página.</p>";
?>

</body>
</html>
