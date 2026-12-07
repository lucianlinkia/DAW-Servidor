<?php
/**
 * Variables que llegan desde CancionController::index()
 * @var array  $canciones      Lista de canciones (con la clave 'duracion' ya formateada)
 * @var string $duracionTotal  Duración total en formato mm:ss
 */
?>
<h1>Mis canciones</h1>

<table border="1" cellpadding="5">
    <tr>
        <th>Título</th>
        <th>Artista</th>
        <th>Género</th>
        <th>Duración</th>
    </tr>
    <?php foreach ($canciones as $c): ?>
        // con el foreach recorremos el array de canciones y por cada canción $c, 
        // mostramos sus datos en una fila de la tabla.
    <tr>
        <td><?= htmlspecialchars($c['titulo']) ?></td>
        <td><?= htmlspecialchars($c['artista']) ?></td>
        <td><?= htmlspecialchars($c['genero']) ?></td>
        <td><?= $c['duracion'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<p>Duración total: <?= $duracionTotal ?></p>