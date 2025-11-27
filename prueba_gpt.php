<!DOCTYPE html>
<html>
<head>
    <title>Ejemplo de Comentarios y Funciones</title>
</head>
<body>

    <!-- Comentario HTML: esto se ve en el código fuente pero no en la página -->
    <h1>Hola Mundo</h1>

    <?php
        // Comentario PHP: esto NO se ve en el código fuente ni en la página
        echo "<p>Este párrafo se genera desde PHP</p>";

        # Vamos a declarar una función en PHP
        function dameDatos() {
            echo "<p>Este es el mensaje de la función <strong>dameDatos()</strong></p>";
        }

        /*
          Comentario PHP de varias líneas
          Puedes explicar varias cosas aquí
          sin que se vea en el navegador
        */

        // En PHP las variables se declaran con el símbolo $
        $nombre = "Juan"; # todas las instrucciones terminan en ;
        echo "<p>Hola, $nombre!</p>";

        // Llamamos a la función para que se ejecute
        dameDatos();
    ?>

    <!-- Otro comentario HTML -->
    <p>Este párrafo es HTML puro</p>

</body>
</html>
