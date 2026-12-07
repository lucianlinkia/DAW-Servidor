<?php
require_once 'models/Cancion.php';
// en esta clase se implementa la logica de negocio, que es la que se encarga 
// de procesar los datos y devolverlos a la vista.

// Aqui se instancia el modelo Cancion y se llama a sus metodos para obtener 
// los datos y por otro lado se utiliza la funcion formatearDuracion para 
// formatear la duracion de las canciones y la duracion total.
class CancionController {
    public function index(): void {
        $modelo = new Cancion();

        // El controlador pide los datos (las canciones) al modelo
        $canciones = $modelo->obtenerTodas();

        // Preparamos la duración de cada canción ya formateada (mm:ss)
        // ($canciones as $i => $c) es un bucle foreach que recorre el array de
        // canciones hasta que $c tenga el valor de cada canción y $i el índice 
        // de la canción en el array.    
        foreach ($canciones as $i => $c) {
            $canciones[$i]['duracion'] = $modelo->formatearDuracion($c['segundos']);
        }

        $duracionTotal = $modelo->formatearDuracion($modelo->duracionTotal());

        // La vista recibe $canciones y $duracionTotal
        require 'views/canciones.php';
    }
}