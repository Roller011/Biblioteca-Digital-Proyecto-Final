<?php
include 'conexion.php';

// Recibimos el termino de busqueda si existe
$busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : '';

if ($busqueda) {
    // Si hay busqueda, filtramos por titulo usando like 
    // lo que hace esta consulta es que buscamos coincidencias en cualquier parte del titulo o nombre es decir en caso de 
// que una pelicula sea de una saga solo con poner Star Wars nos dara todas las peliculas de Star Wars

    $sql = "SELECT * FROM peliculas WHERE titulo LIKE '%$busqueda%' ORDER BY id DESC";
} else {
    // Si no hay busqueda, traemos TODAS las películas
    $sql = "SELECT * FROM peliculas ORDER BY id DESC";
}

$resultado = $con->query($sql);
$peliculas = [];

if ($resultado && $resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        // Aseguramos que los números sean tipos numéricos en el JSON
        $fila['id'] = (int)$fila['id'];
        $fila['año'] = (int)$fila['año'];
        $peliculas[] = $fila;
    }
}

// Devolvemos el array de películas en formato JSON
echo json_encode($peliculas);

$con->close();
?>