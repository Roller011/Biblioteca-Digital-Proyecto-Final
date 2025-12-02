<?php
include 'conexion.php';

$titulo = $_POST['titulo'];
$genero = $_POST['genero'];
$año = $_POST['año'];
$descripcion = $_POST['descripcion'];
$imagen = ''; 

// si se intentp subir un archivo
if (isset($_FILES['poster']) && $_FILES['poster']['error'] === UPLOAD_ERR_OK) {
    $nombreOriginal = $_FILES['poster']['name'];
    //para el nombre nuevo
    $nombreNuevo = md5(time() . $nombreOriginal) . '.' . pathinfo($nombreOriginal, PATHINFO_EXTENSION);
    $carpetaDestino = 'posters/';
    
    if (move_uploaded_file($_FILES['poster']['tmp_name'], $carpetaDestino . $nombreNuevo)) {
        $imagen = $nombreNuevo;
    } else {
        die(json_encode(['success' => false, 'message' => 'Error: No se pudo guardar la imagen.']));
    }
}

//  si no se subio un archivo se usa el link de texto que seria una imagen de internet
if (empty($imagen)) {
    $imagen = $_POST['imagen_texto'] ?? '';
}
$sql = "INSERT INTO peliculas (titulo, genero, año, descripcion, imagen) VALUES ('$titulo', '$genero', '$año', '$descripcion', '$imagen')";

if ($con->query($sql)) {
    echo json_encode(['success' => true, 'message' => 'Se guardado correctamente']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error BD: ' . $con->error]);
}
$con->close();
?>