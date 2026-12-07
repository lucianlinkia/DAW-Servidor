<?php
class Cancion {
    // Creamos una clase Cancion.
    // funcion que devuelve las canciones (en un array, sin base de datos)
    public function obtenerTodas(): array {
        return [
            ['id' => 1, 'titulo' => 'Bohemian Rhapsody', 'artista' => 'Queen',       'genero' => 'Rock',   'segundos' => 354],
            ['id' => 2, 'titulo' => 'Billie Jean',       'artista' => 'Michael Jackson', 'genero' => 'Pop', 'segundos' => 294],
            ['id' => 3, 'titulo' => 'Lose Yourself',     'artista' => 'Eminem',      'genero' => 'Hip hop', 'segundos' => 326],
        ];
    }

    // Regla de negocio: funcion que convierte segundos a formato minutos:segundos.
    public function formatearDuracion(int $segundos): string {
        $minutos = intdiv($segundos, 60);
        $resto = $segundos % 60;
        return $minutos . ':' . str_pad((string) $resto, 2, '0', STR_PAD_LEFT);
    }
    // Entra un int y devuelve un string.
    // para conseguir los minutos usamos intdiv que divide $segundos entre 60 
    // y devuelve la parte entera de la división, y para conseguir los segundos 
    // restantes usamos % que devuelve el resto de la división de $segundos entre 60.
    // str_pad se usa para rellenar el string con ceros a la izquierda si es necesario,
    // para que siempre tenga dos dígitos.

    // Regla de negocio: duración total de todas las canciones, en segundos
    // usamos un bucle foreach para recorrer todas las canciones y sumar 
    // sus duraciones en segundos.
    public function duracionTotal(): int {
        $total = 0;
        foreach ($this->obtenerTodas() as $cancion) {
            $total += $cancion['segundos'];
        }
        return $total;
    }
}