<?php
include 'conexion.php';

// Recibir datos directos
$id = $_POST['id'];
$titulo = $_POST['titulo'];
$genero = $_POST['genero'];
$año = $_POST['año'];
$descripcion = $_POST['descripcion'];
$imagen_actual = $_POST['imagen_actual'];

$imagen = $imagen_actual; 

//  si suben archivo nuevo para la imagen 
if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
    $nombreOriginal = $_FILES['poster']['name'];
    $nombreNuevo = md5(time() . $nombreOriginal) . '.' . pathinfo($nombreOriginal, PATHINFO_EXTENSION);
    $carpetaSubida = 'posters/';
    
    if (move_uploaded_file($_FILES['poster']['tmp_name'], $carpetaSubida . $nombreNuevo)) {
        $imagen = $nombreNuevo;
        if ($imagen_actual && !str_starts_with($imagen_actual, 'http')) {
            if (file_exists($carpetaSubida . $imagen_actual)) {
                unlink($carpetaSubida . $imagen_actual);
            }
        }
    } else {
        die(json_encode(['success' => false, 'message' => 'Error al subir la nueva imagen.']));
    }
}
// si cambian el link de texto
elseif (isset($_POST['imagen_texto']) && $_POST['imagen_texto'] !== $imagen_actual) {
    $imagen = $_POST['imagen_texto'];
}
$sql = "UPDATE peliculas SET titulo='$titulo', genero='$genero', año='$año', descripcion='$descripcion', imagen='$imagen' WHERE id='$id'";

if ($con->query($sql)) {
    echo json_encode(['success' => true, 'message' => 'Actualizado correctamente']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error BD: ' . $con->error]);
}
$con->close();
?>