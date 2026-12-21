<?php

declare(strict_types=1);

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

class Errores extends BaseController
{
    public function noEncontrado(): ResponseInterface
    {
        $uri = ltrim($this->request->getUri()->getPath(), '/');

        if (str_starts_with($uri, 'api/')) {
            return $this->response->setStatusCode(404)->setJSON([
                'ok'    => false,
                'error' => ['codigo' => 'no_encontrado', 'mensaje' => 'Recurso no encontrado.'],
            ]);
        }

        return $this->response->setStatusCode(404)->setBody(view('errors/html/error_404'));
    }
}
