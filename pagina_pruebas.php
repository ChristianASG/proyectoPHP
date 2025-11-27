<!DOCTYPE html>
<html>
<head>
    <title>Ejemplo de Comentarios</title>
</head>
<body>

    <!-- Comentario HTML: esto se ve en el código fuente pero no en la página -->
    <h1>Hola Mundo</h1>

    <?php
        // Comentario PHP: esto NO se ve en el código fuente ni en la página
        echo "<p>Este párrafo se genera desde PHP</p>";
        /*
        vamos a introducir una funcion en php
        function dameDatos () {
            echo "este es el mensaje del interior de la funcion<br>";
        }
        */
        #a continuacion vamos a incluir una funcion php externa
        include("proporciona_datos.php");

        /*
          Comentario PHP de varias líneas
          Puedes explicar varias cosas aquí
          sin que se vea en el navegador
        */
        //en php las variables se declaran con el simbolo $
        $nombre = "Juan"; # todas las instrucciones terminan en ;
        echo "<p>Hola, $nombre!</p>";
        dameDatos();
    ?>

    <!-- Otro comentario HTML -->
    <p>Este párrafo es HTML puro</p>
    

</body>
</html>
