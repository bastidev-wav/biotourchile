<?php

declare(strict_types=1);

namespace App\Controllers\Portal;

use App\Controllers\BaseController;

class Idioma extends BaseController
{

    public function set(string $codigo)
    {
        if (config('Biotour')->idiomaValido($codigo)) {
            session()->set('locale', $codigo);
        }
        $volver = previous_url() ?: site_url('/');

        if (! str_starts_with((string) $volver, site_url('/'))) {
            $volver = site_url('/');
        }

        return redirect()->to($volver);
    }
}
