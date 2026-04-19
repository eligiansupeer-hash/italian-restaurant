<?php
$nombre = $email = $mensaje = $telefono = "";
$nombreErr = $emailErr = $mensajeErr = $telefonoErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (empty($_POST["nombre"])) {
    $nombreErr = "Nombre es requerido";
  } else {
    $nombre = test_input($_POST["nombre"]);
  }

  if (empty($_POST["email"])) {
    $emailErr = "Email es requerido";
  } else {
    $email = test_input($_POST["email"]);
  }

  if (empty($_POST["mensaje"])) {
    $mensajeErr = "Mensaje es requerido";
  } else {
    $mensaje = test_input($_POST["mensaje"]);
  }

  if (empty($_POST["telefono"])) {
    $telefonoErr = "Teléfono es requerido";
  } else {
    $telefono = test_input($_POST["telefono"]);
  }

  if (!empty($nombre) && !empty($email) && !empty($mensaje) && !empty($telefono)) {
    $to = "tu_correo@example.com";
    $subject = "Formulario de contacto";
    $body = "Nombre: $nombre\nEmail: $email\nTeléfono: $telefono\nMensaje: $mensaje";
    mail($to, $subject, $body);
    header("Location: gracias.html");
    exit;
  }
}

function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
?> 

<html>
  <body>
    <h2>Formulario de contacto</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
      <label>Nombre:</label>
      <input type="text" name="nombre" value="<?php echo $nombre;?>">
      <span><?php echo $nombreErr;?></span>
      <br><br>
      <label>Email:</label>
      <input type="email" name="email" value="<?php echo $email;?>">
      <span><?php echo $emailErr;?></span>
      <br><br>
      <label>Teléfono:</label>
      <input type="tel" name="telefono" value="<?php echo $telefono;?>">
      <span><?php echo $telefonoErr;?></span>
      <br><br>
      <label>Mensaje:</label>
      <textarea name="mensaje"><?php echo $mensaje;?></textarea>
      <span><?php echo $mensajeErr;?></span>
      <br><br>
      <input type="submit" name="submit" value="Enviar">
    </form>
  </body>
</html>