<?php

declare(strict_types=1);

if (! function_exists('clp')) {

    function clp(int|float|null $monto): string
    {
        return '$' . number_format((float) ($monto ?? 0), 0, ',', '.');
    }
}

if (! function_exists('csv_fila_segura')) {

    function csv_fila_segura(array $campos): array
    {
        return array_map(static function ($v) {
            if (! is_string($v) || $v === '') {
                return $v;
            }

            return preg_match('/^[=+\-@\t\r]/', $v) === 1 ? "'" . $v : $v;
        }, $campos);
    }
}

if (! function_exists('rut_valido')) {

    function rut_valido(?string $rut): bool
    {
        $rut = strtoupper(preg_replace('/[^0-9kK]/', '', (string) $rut));
        if (strlen($rut) < 2) {
            return false;
        }
        $dv     = substr($rut, -1);
        $cuerpo = substr($rut, 0, -1);
        if (! ctype_digit($cuerpo)) {
            return false;
        }

        $suma   = 0;
        $factor = 2;
        for ($i = strlen($cuerpo) - 1; $i >= 0; $i--) {
            $suma += (int) $cuerpo[$i] * $factor;
            $factor = $factor === 7 ? 2 : $factor + 1;
        }
        $resto    = 11 - ($suma % 11);
        $dvCalc   = $resto === 11 ? '0' : ($resto === 10 ? 'K' : (string) $resto);

        return $dv === $dvCalc;
    }
}

if (! function_exists('rut_formatear')) {

    function rut_formatear(?string $rut): string
    {
        $rut = strtoupper(preg_replace('/[^0-9kK]/', '', (string) $rut));
        if (strlen($rut) < 2) {
            return '';
        }
        $dv     = substr($rut, -1);
        $cuerpo = substr($rut, 0, -1);

        return number_format((float) $cuerpo, 0, '', '.') . '-' . $dv;
    }
}

if (! function_exists('moneda_actual')) {

    function moneda_actual(): string
    {
        $cod = strtoupper((string) (session('moneda') ?: 'CLP'));

        return config('Biotour')->monedaValida($cod) ? $cod : 'CLP';
    }
}

if (! function_exists('precio')) {

    function precio(int|float|null $montoClp): string
    {
        $cod = moneda_actual();
        if ($cod === 'CLP') {
            return clp($montoClp);
        }

        $m = config('Biotour')->monedas[$cod];

        $tasa = (float) (ajuste('moneda_' . $cod . '_clp', (string) $m['clp_por_unidad']) ?: $m['clp_por_unidad']);
        $tasa = $tasa > 0 ? $tasa : (float) $m['clp_por_unidad'];

        $valor = (float) ($montoClp ?? 0) / $tasa;

        return '≈ ' . $m['simbolo'] . ' ' . number_format($valor, (int) $m['decimales'], ',', '.');
    }
}

if (! function_exists('precio_desde')) {

    function precio_desde(int $monto, string $unidad): string
    {
        return 'Desde ' . precio($monto) . ' / ' . esc($unidad);
    }
}

if (! function_exists('ajuste')) {

    function ajuste(string $clave, string $defecto = ''): string
    {
        static $cache = null;
        if ($cache === null) {
            $cache = [];
            try {
                foreach (db_connect()->table('parametro')->get()->getResultArray() as $p) {
                    $cache[$p['clave']] = $p['valor'];
                }
            } catch (\Throwable $e) {
                $cache = [];
            }
        }
        $v = $cache[$clave] ?? null;

        return ($v === null || $v === '') ? $defecto : $v;
    }
}

if (! function_exists('redes_sociales')) {

    function redes_sociales(): array
    {
        $defs = [
            ['instagram', 'Instagram', 'fa-instagram'],
            ['tiktok', 'TikTok', 'fa-tiktok'],
            ['facebook', 'Facebook', 'fa-facebook'],
            ['youtube', 'YouTube', 'fa-youtube'],
            ['x', 'X', 'fa-x-twitter'],
        ];
        $out = [];
        foreach ($defs as [$clave, $nombre, $icono]) {
            $url = trim(ajuste('red_' . $clave, ''));
            if ($url !== '') {
                $out[] = ['nombre' => $nombre, 'icono' => $icono, 'url' => $url];
            }
        }

        return $out;
    }
}

if (! function_exists('wa_link')) {

    function wa_link(?string $mensaje = null, ?string $telefono = null): string
    {
        $numero = $telefono ?? ajuste('contacto_whatsapp', config('Biotour')->whatsapp);
        $tel = preg_replace('/\D+/', '', $numero);
        $url = 'https://wa.me/' . $tel;
        if ($mensaje) {
            $url .= '?text=' . rawurlencode($mensaje);
        }

        return $url;
    }
}

if (! function_exists('clase_activa')) {

    function clase_activa(string $patron, string $clase = 'activo'): string
    {
        $uri = service('uri')->getPath();

        return str_starts_with('/' . ltrim($uri, '/'), '/' . ltrim($patron, '/')) ? $clase : '';
    }
}

if (! function_exists('slugify')) {

    function slugify(string $texto): string
    {
        $texto = strtr($texto, [
            'á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ñ'=>'n','ü'=>'u',
            'Á'=>'a','É'=>'e','Í'=>'i','Ó'=>'o','Ú'=>'u','Ñ'=>'n','Ü'=>'u',
        ]);
        $texto = strtolower(trim($texto));
        $texto = preg_replace('/[^a-z0-9]+/', '-', $texto);

        return trim((string) $texto, '-');
    }
}

if (! function_exists('asset_ver')) {

    function asset_ver(string $rel): string
    {
        $rel = ltrim($rel, '/');
        $abs = FCPATH . $rel;
        $v   = is_file($abs) ? filemtime($abs) : date('Ymd');

        return base_url($rel) . '?v=' . $v;
    }
}

if (! function_exists('ruta_privada_absoluta')) {

    function ruta_privada_absoluta(string $rutaRelativa): string
    {
        return WRITEPATH . 'privado' . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $rutaRelativa);
    }
}

if (! function_exists('subir_imagen')) {

    function subir_imagen(?\CodeIgniter\HTTP\Files\UploadedFile $archivo, string $subdir, int $maxBytes = 3145728, bool $privado = false): ?string
    {
        if (! $archivo || ! $archivo->isValid() || $archivo->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (! in_array($archivo->getMimeType(), ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return null;
        }
        if ($archivo->getSize() > $maxBytes) {
            return null;
        }
        $subdir = trim($subdir, '/');
        $base = $privado ? (WRITEPATH . 'privado' . DIRECTORY_SEPARATOR . 'img') : (FCPATH . 'assets/img');
        $dir  = rtrim($base, '/\\') . DIRECTORY_SEPARATOR . $subdir;
        if (! is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        $nombre = bin2hex(random_bytes(8)) . '.' . $archivo->guessExtension();
        $archivo->move($dir, $nombre);

        return 'img/' . $subdir . '/' . $nombre;
    }
}

if (! function_exists('avatar_url')) {

    function avatar_url(?string $ruta): ?string
    {
        $ruta = trim((string) $ruta);
        if ($ruta === '') {
            return null;
        }

        return str_starts_with($ruta, 'http') ? $ruta : base_url('assets/' . ltrim($ruta, '/'));
    }
}

if (! function_exists('nombre_completo')) {

    function nombre_completo(array $usuario): string
    {
        return trim(($usuario['nombre'] ?? '') . ' ' . ($usuario['apellidos'] ?? ''));
    }
}

if (! function_exists('rango_calificacion')) {

    function rango_calificacion(?float $prom): array
    {
        if ($prom === null) {
            return ['label' => 'Nuevo en BioTour', 'clase' => 'nuevo'];
        }
        return match (true) {
            $prom >= 4.5 => ['label' => 'Excelente', 'clase' => 'excelente'],
            $prom >= 4.0 => ['label' => 'Muy bueno', 'clase' => 'muy-bueno'],
            $prom >= 3.0 => ['label' => 'Bueno', 'clase' => 'bueno'],
            $prom >= 2.0 => ['label' => 'Regular', 'clase' => 'regular'],
            default      => ['label' => 'Deficiente', 'clase' => 'deficiente'],
        };
    }
}

if (! function_exists('politica_cancelacion')) {

    function politica_cancelacion(?string $slug): array
    {
        $defs = [
            'flexible' => [
                'nombre'  => 'Flexible',
                'resumen' => 'Devolución del 100% cancelando con 1 día o más de anticipación.',
                'tramos'  => [['1 día o más', '100%'], ['Menos de 24 horas', '0%']],
            ],
            'moderada' => [
                'nombre'  => 'Moderada',
                'resumen' => 'Devolución del 100% con 5 días o más; 50% entre 1 y 5 días.',
                'tramos'  => [['5 días o más', '100%'], ['Entre 1 y menos de 5 días', '50%'], ['Menos de 24 horas', '0%']],
            ],
            'estricta' => [
                'nombre'  => 'Estricta',
                'resumen' => 'Devolución del 100% con 14 días o más; 50% entre 7 y 14 días.',
                'tramos'  => [['14 días o más', '100%'], ['Entre 7 y menos de 14 días', '50%'], ['Menos de 7 días', '0%']],
            ],
        ];

        return $defs[$slug] ?? $defs['flexible'];
    }
}

if (! function_exists('google_calendar_link')) {

    function google_calendar_link(string $titulo, string $fechaInicio, string $fechaFin, string $detalle = '', string $lugar = ''): string
    {
        $ini = date('Ymd', strtotime($fechaInicio) ?: time());
        $fin = date('Ymd', strtotime($fechaFin) ?: time());
        $params = [
            'action' => 'TEMPLATE',
            'text'   => $titulo,
            'dates'  => $ini . '/' . $fin,
            'details'=> $detalle,
            'location' => $lugar,
        ];

        return 'https://calendar.google.com/calendar/render?' . http_build_query($params);
    }
}

if (! function_exists('recorta')) {
    function recorta(?string $texto, int $largo = 120): string
    {
        $texto = trim((string) $texto);

        return mb_strlen($texto) > $largo ? mb_substr($texto, 0, $largo - 1) . '…' : $texto;
    }
}

if (! function_exists('t_contenido')) {

    function t_contenido(string $entidad, int $id, string $campo, ?string $base): string
    {
        return \App\Libraries\Traductor::texto($entidad, $id, $campo, $base);
    }
}

if (! function_exists('t_precargar')) {

    function t_precargar(string $entidad, array $ids): void
    {
        \App\Libraries\Traductor::precargar($entidad, $ids);
    }
}

if (! function_exists('tt')) {

    function tt(?string $texto): string
    {
        return \App\Libraries\Traductor::ui($texto);
    }
}
