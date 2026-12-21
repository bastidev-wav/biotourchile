<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApi;
use App\Libraries\ApiTransform;
use App\Models\PaginaContenidoModel;
use CodeIgniter\HTTP\ResponseInterface;

class Contenido extends BaseApi
{

    private const TIPOS = ['blog', 'ruta', 'evento'];

    public function lista(string $tipo): ResponseInterface
    {
        if (! in_array($tipo, self::TIPOS, true)) {
            return $this->noEncontrado('Tipo de contenido no valido.');
        }

        $items = (new PaginaContenidoModel())->publicadasDe($tipo);

        return $this->exito(ApiTransform::contenidos($items));
    }

    public function ver(string $tipo, string $slug): ResponseInterface
    {
        if (! in_array($tipo, self::TIPOS, true)) {
            return $this->noEncontrado('Tipo de contenido no valido.');
        }

        $pieza = (new PaginaContenidoModel())->publicadaPorSlug($tipo, $slug);
        if (! $pieza) {
            return $this->noEncontrado('No encontramos ese contenido.');
        }

        return $this->exito(ApiTransform::contenido($pieza, true));
    }
}
