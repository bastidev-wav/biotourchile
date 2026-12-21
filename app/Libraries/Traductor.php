<?php

declare(strict_types=1);

namespace App\Libraries;

use App\Models\ContenidoTraduccionModel;

class Traductor
{

    private static array $cache = [];

    private static int $nuevas = 0;

    private static function tope(): int
    {
        return max(0, (int) (env('traduccion.tope_request') ?? 0));
    }

    private static ?ContenidoTraduccionModel $modelo = null;

    public static function locale(): string
    {
        return (string) (session('locale') ?: 'es');
    }

    private static function modelo(): ContenidoTraduccionModel
    {
        return self::$modelo ??= new ContenidoTraduccionModel();
    }

    public static function precargar(string $entidad, array $ids, string $locale = ''): void
    {
        $locale = $locale ?: self::locale();
        if ($locale === 'es') {
            return;
        }
        $ids = array_values(array_unique(array_map('intval', $ids)));
        $mapa = self::modelo()->mapaDe($entidad, $ids, $locale);
        foreach ($mapa as $id => $campos) {
            foreach ($campos as $campo => $texto) {
                self::$cache[$entidad . '|' . $id . '|' . $campo . '|' . $locale] = $texto;
            }
        }
    }

    public static function ui(?string $base): string
    {
        $base   = (string) $base;
        $locale = self::locale();
        if ($locale === 'es' || trim($base) === '') {
            return $base;
        }

        $hash  = md5($base);
        $clave = 'ui|0|' . $hash . '|' . $locale;
        if (array_key_exists($clave, self::$cache)) {
            return self::$cache[$clave];
        }

        $t = self::modelo()->obtener('ui', 0, $hash, $locale);
        if ($t !== null) {
            return self::$cache[$clave] = $t;
        }

        if (self::$nuevas >= self::tope()) {
            return self::$cache[$clave] = $base;
        }
        $trad = (new ServicioTraduccion())->traducir($base, $locale);
        if ($trad === null || trim($trad) === '') {
            return self::$cache[$clave] = $base;
        }
        self::$nuevas++;
        self::modelo()->guardar('ui', 0, $hash, $locale, $trad, 'auto');

        return self::$cache[$clave] = $trad;
    }

    public static function texto(string $entidad, int $id, string $campo, ?string $base): string
    {
        $base   = (string) $base;
        $locale = self::locale();
        if ($locale === 'es' || $id <= 0 || trim($base) === '') {
            return $base;
        }

        $clave = $entidad . '|' . $id . '|' . $campo . '|' . $locale;
        if (array_key_exists($clave, self::$cache)) {
            return self::$cache[$clave];
        }

        $t = self::modelo()->obtener($entidad, $id, $campo, $locale);
        if ($t !== null) {
            return self::$cache[$clave] = $t;
        }

        if (self::$nuevas >= self::tope()) {
            return self::$cache[$clave] = $base;
        }
        $trad = (new ServicioTraduccion())->traducir($base, $locale);
        if ($trad === null || trim($trad) === '') {
            return self::$cache[$clave] = $base;
        }
        self::$nuevas++;
        self::modelo()->guardar($entidad, $id, $campo, $locale, $trad, 'auto');

        return self::$cache[$clave] = $trad;
    }
}
