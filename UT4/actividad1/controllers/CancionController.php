<?php
require_once 'models/Cancion.php';

class CancionController {
    public function index(): void {
        $modelo = new Cancion();

        // El controlador pide los datos al modelo
        $canciones = $modelo->obtenerTodas();

        // Preparamos la duración de cada canción ya formateada (mm:ss)
        foreach ($canciones as $i => $c) {
            $canciones[$i]['duracion'] = $modelo->formatearDuracion($c['segundos']);
        }

        $duracionTotal = $modelo->formatearDuracion($modelo->duracionTotal());

        // La vista recibe $canciones y $duracionTotal
        require 'views/canciones.php';
    }
}