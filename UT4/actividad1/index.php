<?php
require_once 'controllers/CancionController.php';
// Instancia el controlador y llama al método index 
// de la clase CancionController.
$controlador = new CancionController();
$controlador->index();