<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Libraries\ContextoApi;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseApi extends Controller
{
    protected $helpers = ['formato'];

    protected array $cuerpo = [];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        if (str_contains($request->getHeaderLine('Content-Type'), 'application/json')) {
            $json = json_decode((string) $request->getBody(), true);
            $this->cuerpo = is_array($json) ? $json : [];
        }
    }

    protected function usuarioId(): ?int
    {
        return ContextoApi::id();
    }

    protected function rol(): ?string
    {
        return ContextoApi::rol();
    }

    protected function dato(string $clave, $defecto = null)
    {
        if (array_key_exists($clave, $this->cuerpo)) {
            return $this->cuerpo[$clave];
        }

        return $this->request->getPost($clave) ?? $defecto;
    }

    protected function exito($data = null, int $http = 200, array $extra = []): ResponseInterface
    {
        return $this->response
            ->setStatusCode($http)
            ->setJSON(array_merge(['ok' => true, 'data' => $data], $extra));
    }

    protected function error(string $codigo, string $mensaje, int $http = 400, ?array $detalles = null): ResponseInterface
    {
        $cuerpo = ['ok' => false, 'error' => ['codigo' => $codigo, 'mensaje' => $mensaje]];
        if ($detalles !== null) {
            $cuerpo['error']['detalles'] = $detalles;
        }

        return $this->response->setStatusCode($http)->setJSON($cuerpo);
    }

    protected function noEncontrado(string $mensaje = 'Recurso no encontrado.'): ResponseInterface
    {
        return $this->error('no_encontrado', $mensaje, 404);
    }

    protected function validacion(array $errores): ResponseInterface
    {
        return $this->error('validacion', 'Hay datos invalidos.', 422, $errores);
    }

    protected function paginado(array $items, int $total, int $pagina, int $porPagina): ResponseInterface
    {
        return $this->exito($items, 200, [
            'meta' => [
                'pagina'      => $pagina,
                'por_pagina'  => $porPagina,
                'total'       => $total,
                'total_paginas' => (int) ceil($total / max(1, $porPagina)),
            ],
        ]);
    }
}
