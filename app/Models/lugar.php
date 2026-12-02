<?php

namespace App\Models;

use Illuminate\Support\Facades\File;

class Lugar
{
    private static function rutaLugares(): string
    {
        return database_path('data/lugares.json');
    }

    private static function rutaContactos(): string
    {
        return database_path('data/contactos.json');
    }

    public static function todos(): array
    {
        return json_decode(File::get(self::rutaLugares()), true) ?? [];
    }

    public static function buscar(int $id): ?array
    {
        foreach (self::todos() as $lugar) {
            if ($lugar['id'] === $id) {
                return $lugar;
            }
        }

        return null;
    }

    public static function guardarContacto(array $datos): void
    {
        $contactos = json_decode(File::get(self::rutaContactos()), true) ?? [];
        $contactos[] = $datos;

        File::put(
            self::rutaContactos(),
            json_encode($contactos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
}