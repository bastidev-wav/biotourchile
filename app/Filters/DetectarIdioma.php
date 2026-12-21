<?php

declare(strict_types=1);

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class DetectarIdioma implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if ($session->get('locale')) {
            return;
        }

        $ruta = ltrim($request->getUri()->getPath(), '/');
        if (str_starts_with($ruta, 'api') || str_starts_with($ruta, 'admin')) {
            return;
        }

        $soportados = array_keys(config('Biotour')->idiomas);
        $defecto    = config('App')->defaultLocale;
        $accept     = (string) ($request->getServer('HTTP_ACCEPT_LANGUAGE') ?? '');

        $session->set('locale', $this->mejorIdioma($accept, $soportados, $defecto));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {

    }

    private function mejorIdioma(string $accept, array $soportados, string $defecto): string
    {
        if (trim($accept) === '') {
            return $defecto;
        }

        $candidatos = [];
        foreach (explode(',', $accept) as $parte) {
            $parte = trim($parte);
            if ($parte === '') {
                continue;
            }
            $q   = 1.0;
            $cod = $parte;
            if (str_contains($parte, ';')) {
                [$cod, $resto] = array_pad(explode(';', $parte, 2), 2, '');
                if (preg_match('/q=([0-9.]+)/', $resto, $m)) {
                    $q = (float) $m[1];
                }
            }

            $base = strtolower(trim(explode('-', trim($cod))[0]));
            if ($base !== '' && (! isset($candidatos[$base]) || $candidatos[$base] < $q)) {
                $candidatos[$base] = $q;
            }
        }

        arsort($candidatos);
        foreach (array_keys($candidatos) as $base) {
            if (in_array($base, $soportados, true)) {
                return $base;
            }
        }

        return $defecto;
    }
}
