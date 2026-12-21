<?php

declare(strict_types=1);

namespace App\Libraries\Gateways;

interface PagoPlanGatewayInterface
{

    public function crearPreferencia(array $datos): array;

    public function verificarPago(string $referencia): string;

    public function medioPago(): string;

    public function nombre(): string;

    public function esSimulado(): bool;
}
