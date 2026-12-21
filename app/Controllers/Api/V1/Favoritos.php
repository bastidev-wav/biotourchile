<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApi;
use App\Libraries\ApiTransform;
use App\Models\FavoritoModel;
use App\Models\OfertaModel;
use CodeIgniter\HTTP\ResponseInterface;

class Favoritos extends BaseApi
{

    public function index(): ResponseInterface
    {
        $ids = (new FavoritoModel())->idsDe((int) $this->usuarioId());
        if ($ids === []) {
            return $this->exito([]);
        }

        [$datos] = (new OfertaModel())->buscar(['ids' => $ids], 1, 100);

        $porId = [];
        foreach ($datos as $o) {
            $porId[(int) $o['id']] = $o;
        }
        $ordenadas = [];
        foreach ($ids as $id) {
            if (isset($porId[$id])) {
                $ordenadas[] = $porId[$id];
            }
        }

        return $this->exito(ApiTransform::ofertas($ordenadas));
    }

    public function agregar(int $ofertaId): ResponseInterface
    {
        if (! (new OfertaModel())->porId($ofertaId)) {
            return $this->noEncontrado('La oferta no existe o no esta disponible.');
        }

        (new FavoritoModel())->agregar((int) $this->usuarioId(), $ofertaId);

        return $this->exito(['oferta_id' => $ofertaId, 'favorito' => true], 201);
    }

    public function quitar(int $ofertaId): ResponseInterface
    {
        (new FavoritoModel())->quitar((int) $this->usuarioId(), $ofertaId);

        return $this->exito(['oferta_id' => $ofertaId, 'favorito' => false]);
    }
}
