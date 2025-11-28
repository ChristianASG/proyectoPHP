<!DOCTYPE html>
<html>
<head>
    <title>Ejemplo de Comentarios</title>
    <style>
        .resaltar{
            color: #f00;
            font-weight: bold;
        }
    </style>
        
</head>
<body>

    <!-- Comentario HTML: esto se ve en el código fuente pero no en la página -->
    <h1>Hola Mundo</h1>

    <?php
        // Comentario PHP: esto NO se ve en el código fuente ni en la página
        echo "<p class='resaltar'>Este párrafo se genera desde PHP</p>";
        /*
        vamos a introducir una funcion en php
        function dameDatos () {
            echo "este es el mensaje del interior de la funcion<br>";
        }
        */
        #a continuacion vamos a incluir una funcion php externa
        include("proporciona_datos.php");
        dameDatos();

        /*
          Comentario PHP de varias líneas
          Puedes explicar varias cosas aquí
          sin que se vea en el navegador
        */
        //en php las variables se declaran con el simbolo $
        /*vamos a declarar una constante PROPIA
        EL NOMBRE DE LA CONSTANTE SIEMPRE VA EN MAYUSCULAS
        */
        define("NOMBRE","Christian");
        /*por convencion a dia de hoy para declarar constantes
        es mejor crear una clase con la constante,
        y lo haremos de la siguiente manera:
        */
        class Usuario{

            const USUARIO="Esther";
            const USUARIO2="Mia";
        }
        $nombre = "Juan"; # todas las instrucciones terminan en ;
        echo "<p>Hola, " . NOMBRE . "!</p>";
        //vamos a ver una constante predefinida
        echo "estamos trabajando con este fichero: " . __FILE__ . "<br>";
        echo "Mi esposa es: " . Usuario::USUARIO . " y mi nieta es: " . Usuario::USUARIO2;
    ?>

    <!-- Otro comentario HTML -->
    <p>Este párrafo es HTML puro</p>
    

</body>
</html>
