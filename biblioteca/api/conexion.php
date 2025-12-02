    <?php
$servidor = "localhost";
$usuario = "root";
$clave = "";
$base = "crudpelis";
$usuarioData=null;
$con = mysqli_connect($servidor, $usuario, $clave, $base);


if (!$con) { die("Error en la conexión: " . mysqli_connect_error()); }
?>