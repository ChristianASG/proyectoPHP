<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Validacion de usuario</title>
<style>
	h1{
		text-align:center;
	}

	table{
		background-color:#FFC;
		padding:5px;
		border:#666 5px solid;
	}
	
	.no_validado{
		font-size:18px;
		color:#F00;
		font-weight:bold;
	}
	
	.validado{
		font-size:18px;
		color:#0C3;
		font-weight:bold;
	}


</style>
</head>

<body>
<h1>USANDO OPERADORES COMPARACIÓN</h1>

<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" name="datos_usuario" id="datos_usuario">
  <table width="15%" align="center">
    <tr>
      <td>Nombre:</td>
      <td><label for="nombre_usuario"></label>
      <input type="text" name="nombre_usuario" id="nombre_usuario" value="<?php echo isset($_POST['nombre_usuario']) ? htmlspecialchars($_POST['nombre_usuario']) : ''; ?>"></td>
    </tr>
    <tr>
      <td>Edad:</td>
      <td><label for="edad_usuario"></label>
      <input type="text" name="edad_usuario" id="edad_usuario" value="<?php echo isset($_POST['edad_usuario']) ? htmlspecialchars($_POST['edad_usuario']) : ''; ?>"></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="enviando" id="enviando" value="Enviar"></td>
    </tr>
  </table>
</form>

<?php
    // Inicializar variables de error
    $usuarioErr = $edadErr = "";
    $usuarioValido = $edadValido = false;
    
    if (isset($_POST["enviando"])) {
        $usuario = $_POST["nombre_usuario"];
        $edad = $_POST["edad_usuario"];

        // Validar nombre
        if (empty($usuario)) {
            $usuarioErr = "El nombre es obligatorio";
        } else {
            // Si el nombre es válido
            $usuarioValido = true;
        }

        // Validar edad
        if (empty($edad)) {
            $edadErr = "La edad es obligatoria";
        } elseif (!is_numeric($edad) || $edad <= 0 || $edad >= 18) {
            $edadErr = "Puedes entrar";
            $edadValido = true;
            //$edadErr = "Por favor, ingresa una edad válida (1-120 años)";
        } else {
            // Si la edad es válida
            //$edadValido = true;
            $edadErr = "Por favor, ingresa una edad válida (mayor 18 años)";
        }

        // Si los datos son válidos
        if ($usuarioValido && $edadValido) {
            if ($usuario == "Christian") {
                echo "<p class='validado'>Puedes entrar</p>";
            } else {
                echo "<p class='no_validado'>No puedes entrar</p>";
            }
        } else {
            // Si hay errores en los campos
            if (!$usuarioValido) {
                echo "<p class='no_validado'>$usuarioErr</p>";
            }
            if (!$edadValido) {
                echo "<p class='no_validado'>$edadErr</p>";
            }
        }
    }
?>

</body>
</html>
