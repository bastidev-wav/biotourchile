<?php

declare(strict_types=1);

namespace App\Libraries;

use stdClass;

class ContextoApi
{
    private static ?stdClass $usuario = null;

    public static function set(stdClass $payload): void
    {
        self::$usuario = $payload;
    }

    public static function limpiar(): void
    {
        self::$usuario = null;
    }

    public static function usuario(): ?stdClass
    {
        return self::$usuario;
    }

    public static function id(): ?int
    {
        return isset(self::$usuario->sub) ? (int) self::$usuario->sub : null;
    }

    public static function rol(): ?string
    {
        return self::$usuario->rol ?? null;
    }
}
