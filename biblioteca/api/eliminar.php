<?php
include 'conexion.php';

// 2. Recibir el ID
// nota: Como en tu Vue.js estás enviando JSON.stringify({ id: id }),
// PHP necesita leer el flujo de entrada (php://input), no $_POST directo.
$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'] ?? 0;

//  Obtener nombre de la imagen antes de borrar el registro esto es necesario para poder borrar el archivo fisico despues
$sqlbuscar = "SELECT imagen FROM peliculas WHERE id = $id";
$resultado = $con->query($sqlbuscar);
$imagenaborrar = '';

if ($resultado && $resultado->num_rows > 0) {
    $fila = $resultado->fetch_assoc();
    $imagenaborrar = $fila['imagen'];
}

$sqlborrar = "DELETE FROM peliculas WHERE id = $id";

if ($con->query($sqlborrar)) {
    
    // solo si existe y NO es un link de internet (no empieza con http) para poder eliminar el archivo
    if (!empty($imagenaborrar) && !str_starts_with($imagenaborrar, 'http')) {
        $rutaarchivo = 'posters/' . $imagenaborrar;
        if (file_exists($rutaarchivo)) {
            // borrar archivo
            unlink($rutaarchivo); 
        }
    }
    echo json_encode(['success' => true, 'message' => 'Película eliminada correctamente.']);

} else {
    echo json_encode(['success' => false, 'message' => 'Error al eliminar en BD: ' . $con->error]);
}

$con->close();
?>