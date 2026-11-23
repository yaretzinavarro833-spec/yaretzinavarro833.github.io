
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>¡Gracias por tu compromiso!</title>

<style>
body {
    font-family: Arial;
    background: #e8f5e9;
    padding: 20px;
}

.contenedor {
    background: white;
    max-width: 600px;
    margin: auto;
    padding: 25px;
    border-radius: 15px;
    text-align: center;
}

h1 {
    color: #2e7d32;
}

.dato {
    text-align: left;
    background: #f1f8e9;
    padding: 10px;
    border-radius: 10px;
    margin: 8px 0;
}

a {
    display: inline-block;
    margin-top: 20px;
    background: #2e7d32;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 10px;
}
</style>
</head>

<body>
<div class="contenedor">

<?php

// Comprobar que los datos fueron enviados mediante POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    echo "<h1>¡Ups!</h1>";
    echo "<p>Parece que entraste directamente sin llenar el formulario.</p>";
    echo "<p>Por favor llena primero tu compromiso.</p>";

} else {

    // Recibir y proteger los datos
    $nombre = htmlspecialchars($_POST["nombre"] ?? "", ENT_QUOTES, "UTF-8");
    $edad = htmlspecialchars($_POST["edad"] ?? "", ENT_QUOTES, "UTF-8");
    $grupo = htmlspecialchars($_POST["grupo"] ?? "", ENT_QUOTES, "UTF-8");
    $residuo = htmlspecialchars($_POST["residuo"] ?? "", ENT_QUOTES, "UTF-8");
    $separa = htmlspecialchars($_POST["separa"] ?? "", ENT_QUOTES, "UTF-8");
    $accion = htmlspecialchars($_POST["accion"] ?? "", ENT_QUOTES, "UTF-8");
    $compromiso = htmlspecialchars($_POST["compromiso"] ?? "", ENT_QUOTES, "UTF-8");
    $comentario = htmlspecialchars($_POST["comentario"] ?? "", ENT_QUOTES, "UTF-8");

    if ($nombre == "") {

        echo "<h1>¡Ups!</h1>";
        echo "<p>No se recibió tu nombre.</p>";
        echo "<p>Por favor llena el formulario correctamente.</p>";

    } else {

        // Mensaje personalizado
        echo "<h1>¡Gracias, $nombre!</h1>";
        echo "<p>Tu compromiso ha sido registrado con éxito.</p>";

        echo "<div class='dato'><b>Nombre:</b> $nombre</div>";
        echo "<div class='dato'><b>Edad:</b> $edad años</div>";
        echo "<div class='dato'><b>Grupo:</b> $grupo</div>";
        echo "<div class='dato'><b>Residuo que más generas:</b> $residuo</div>";
        echo "<div class='dato'><b>¿Separas tus residuos?</b> $separa</div>";
        echo "<div class='dato'><b>Tu acción para cuidar el ambiente:</b> $accion</div>";
        echo "<div class='dato'><b>Tu compromiso es:</b> $compromiso</div>";
        echo "<div class='dato'><b>Tu comentario:</b> $comentario</div>";

        echo "<h3>$nombre, del grupo $grupo, tu compromiso de '$compromiso' ayuda a que nuestra escuela y nuestra comunidad sean más limpias. ¡Eres parte del cambio ECO-VENADOS!</h3>";

        if ($separa == "No") {
            echo "<p>Te invitamos a empezar separando tus residuos desde hoy. ¡Pequeños cambios hacen una gran diferencia!</p>";
        } else {
            echo "<p>¡Sigue así! Separar residuos es un gran paso para cuidar el planeta.</p>";
        }
    }
}

?>

<a href="formulario.html">Regresar al formulario</a>
<br><br>
<a href="index.html">Ir a Inicio</a>

</div>
</body>
</html>
