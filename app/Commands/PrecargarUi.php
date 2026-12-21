<?php

declare(strict_types=1);

namespace App\Commands;

use App\Libraries\ServicioTraduccion;
use App\Models\ContenidoTraduccionModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class PrecargarUi extends BaseCommand
{
    protected $group       = 'BioTour';
    protected $name        = 'traducir:ui';
    protected $description = 'Cachea las traducciones de los textos fijos de la interfaz (literales tt() de las vistas).';
    protected $usage       = 'traducir:ui [locale]';

    public function run(array $params): void
    {
        $servicio = new ServicioTraduccion();
        if (! $servicio->disponible()) {
            CLI::error('No hay proveedor de traduccion configurado (traduccion.proveedor=off). Nada que hacer.');

            return;
        }

        $textos = array_values(array_unique(array_merge(
            $this->escanear(APPPATH . 'Views'),
            $this->seedDinamico(),
        )));
        CLI::write('Textos de UI a traducir: ' . count($textos) . ' (literales tt() + vocabulario dinamico)', 'yellow');
        if ($textos === []) {
            return;
        }

        $idiomas = isset($params[0]) ? [$params[0]] : ['en', 'pt'];
        $modelo  = new ContenidoTraduccionModel();
        $total   = 0;

        foreach ($idiomas as $locale) {
            CLI::write("Idioma: {$locale}", 'yellow');
            foreach ($textos as $base) {
                $hash = md5($base);
                if ($modelo->obtener('ui', 0, $hash, $locale) !== null) {
                    continue;
                }
                $trad = $servicio->traducir($base, $locale);
                if ($trad !== null && trim($trad) !== '') {
                    $modelo->guardar('ui', 0, $hash, $locale, $trad, 'auto');
                    $total++;
                    CLI::print('.', 'green');
                    usleep(120000);
                } else {
                    CLI::print('x', 'red');
                }
            }
            CLI::newLine();
        }

        CLI::write("Listo. {$total} textos de UI cacheados.", 'green');
    }

    private function seedDinamico(): array
    {
        helper('formato');
        $db  = \Config\Database::connect();
        $out = [];

        foreach ($db->table('oferta')->distinct()->select('unidad_precio')->get()->getResultArray() as $r) {
            if (trim((string) $r['unidad_precio']) !== '') {
                $out[] = $r['unidad_precio'];
            }
        }
        foreach ($db->table('etiqueta')->select('nombre')->get()->getResultArray() as $r) {
            $out[] = $r['nombre'];
        }
        foreach ($db->table('categoria')->select('nombre')->get()->getResultArray() as $r) {
            $nombre = trim((string) $r['nombre']);
            if ($nombre !== '') {
                $out[] = $nombre;
                $out[] = 'Experiencias de la categoria ' . $nombre;
            }
        }
        foreach ($db->table('comuna')->select('nombre')->get()->getResultArray() as $r) {
            $nombre = trim((string) $r['nombre']);
            if ($nombre !== '') {
                $out[] = $nombre;
                $out[] = 'Experiencias en la comuna de ' . $nombre;
            }
        }
        foreach ($db->table('plan_beneficio')->distinct()->select('texto')->get()->getResultArray() as $r) {
            $texto = trim((string) $r['texto']);
            if ($texto === '') {
                continue;
            }

            $partes = explode(':', $texto, 2);
            $out[]  = trim($partes[0]);
            if (isset($partes[1]) && trim($partes[1]) !== '') {
                $out[] = trim($partes[1]);
            }
        }
        if (function_exists('politica_cancelacion')) {
            foreach (['flexible', 'moderada', 'estricta'] as $slug) {
                $p     = politica_cancelacion($slug);
                $out[] = $p['nombre'];
                $out[] = $p['resumen'];
            }
        }
        if (function_exists('rango_calificacion')) {
            foreach ([5.0, 4.2, 3.5, 2.5, 1.5, 0.0] as $score) {
                $out[] = rango_calificacion($score)['label'];
            }
        }

        $out = array_merge($out, [
            'Panel', 'Salir',
            'Panel del Viajero', 'Mis reservas', 'Favoritos', 'Mensajes', 'Mi perfil', 'Explorar',
            'Panel del Emprendedor', 'Reservas', 'Mis publicaciones', 'Estadísticas', 'Reseñas', 'Publicar', 'Mi cuenta',
        ]);

        return array_values(array_filter(array_map('strval', $out), static fn ($t) => trim($t) !== ''));
    }

    private function escanear(string $dir): array
    {
        $out  = [];
        $iter = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS));
        foreach ($iter as $archivo) {
            if ($archivo->getExtension() !== 'php') {
                continue;
            }
            $src = (string) file_get_contents($archivo->getPathname());

            if (preg_match_all("/\\btt\\(\\s*'((?:[^'\\\\]|\\\\.)*)'/", $src, $m)) {
                foreach ($m[1] as $t) {
                    $out[stripcslashes($t)] = true;
                }
            }

            if (preg_match_all('/\\btt\\(\\s*"((?:[^"\\\\]|\\\\.)*)"/', $src, $m)) {
                foreach ($m[1] as $t) {
                    $out[stripcslashes($t)] = true;
                }
            }
        }

        return array_keys($out);
    }
}
