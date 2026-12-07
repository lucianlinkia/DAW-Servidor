<?php
class Cancion {
    // Devuelve las canciones (en un array, sin base de datos)
    public function obtenerTodas(): array {
        return [
            ['id' => 1, 'titulo' => 'Bohemian Rhapsody', 'artista' => 'Queen',       'genero' => 'Rock',   'segundos' => 354],
            ['id' => 2, 'titulo' => 'Billie Jean',       'artista' => 'Michael Jackson', 'genero' => 'Pop', 'segundos' => 294],
            ['id' => 3, 'titulo' => 'Lose Yourself',     'artista' => 'Eminem',      'genero' => 'Hip hop', 'segundos' => 326],
        ];
    }

    // Regla de negocio: convierte segundos a formato minutos:segundos.
    public function formatearDuracion(int $segundos): string {
        $minutos = intdiv($segundos, 60);
        $resto = $segundos % 60;
        return $minutos . ':' . str_pad((string) $resto, 2, '0', STR_PAD_LEFT);
    }

    // Regla de negocio: duración total de todas las canciones, en segundos
    public function duracionTotal(): int {
        $total = 0;
        foreach ($this->obtenerTodas() as $cancion) {
            $total += $cancion['segundos'];
        }
        return $total;
    }
}