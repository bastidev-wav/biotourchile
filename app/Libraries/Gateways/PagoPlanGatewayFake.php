<?php

declare(strict_types=1);

namespace App\Libraries\Gateways;

class PagoPlanGatewayFake implements PagoPlanGatewayInterface
{
    public function crearPreferencia(array $datos): array
    {
        $ref = (string) ($datos['referencia'] ?? '');

        return [
            'url'        => site_url('planes/checkout/' . rawurlencode($ref)),
            'referencia' => $ref,
        ];
    }

    public function verificarPago(string $referencia): string
    {

        return 'pagado';
    }

    public function medioPago(): string
    {
        return 'mercado_pago';
    }

    public function nombre(): string
    {
        return 'Mercado Pago';
    }

    public function esSimulado(): bool
    {
        return true;
    }
}
