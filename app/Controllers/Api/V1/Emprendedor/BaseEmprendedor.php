<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1\Emprendedor;

use App\Controllers\Api\BaseApi;
use App\Models\PymeModel;
use CodeIgniter\HTTP\ResponseInterface;

abstract class BaseEmprendedor extends BaseApi
{
    private ?array $pymeCache = null;

    protected function pyme()
    {
        if ($this->pymeCache !== null) {
            return $this->pymeCache;
        }

        $pyme = (new PymeModel())->porUsuario((int) $this->usuarioId());
        if (! $pyme) {
            return $this->error('sin_pyme', 'Tu cuenta no tiene un emprendimiento asociado.', 403);
        }

        return $this->pymeCache = $pyme;
    }
}
