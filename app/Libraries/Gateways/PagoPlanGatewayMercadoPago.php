<?php

declare(strict_types=1);

namespace App\Libraries\Gateways;

use Config\Services;

class PagoPlanGatewayMercadoPago implements PagoPlanGatewayInterface
{
    private const API = 'https://api.mercadopago.com';

    private string $accessToken;
    private string $ambiente;

    public function __construct()
    {
        $cfg               = config('Biotour');
        $this->accessToken = trim($cfg->mercadoPagoAccessToken);
        $this->ambiente    = $cfg->mercadoPagoAmbiente === 'produccion' ? 'produccion' : 'sandbox';
    }

    public function crearPreferencia(array $datos): array
    {
        $ref         = (string) ($datos['referencia'] ?? '');
        $monto       = (int) ($datos['monto'] ?? 0);
        $titulo      = (string) ($datos['titulo'] ?? 'Plan BioTour');
        $urlRetorno  = (string) ($datos['urlRetorno'] ?? site_url('planes'));
        $urlCancelar = (string) ($datos['urlCancelar'] ?? site_url('planes'));

        if ($this->accessToken === '') {

            log_message('error', '[mercadopago] Falta biotour.mercadoPagoAccessToken: no se puede crear la preferencia.');

            return ['url' => site_url('planes/checkout/' . rawurlencode($ref)), 'referencia' => $ref];
        }

        $cuerpo = [
            'items' => [[
                'title'       => $titulo,
                'quantity'    => 1,
                'currency_id' => 'CLP',
                'unit_price'  => $monto,
            ]],
            'external_reference' => $ref,
            'back_urls'          => [
                'success' => $urlRetorno,
                'pending' => $urlRetorno,
                'failure' => $urlCancelar,
            ],
            'auto_return'      => 'approved',
            'notification_url' => site_url('planes/pago/webhook'),
        ];

        try {
            $resp = $this->cliente()->post(self::API . '/checkout/preferences', [
                'headers' => ['Content-Type' => 'application/json'],
                'body'    => json_encode($cuerpo),
                'http_errors' => false,
            ]);
            $data = json_decode((string) $resp->getBody(), true) ?: [];

            $url = $this->ambiente === 'produccion'
                ? ($data['init_point'] ?? '')
                : ($data['sandbox_init_point'] ?? $data['init_point'] ?? '');

            if ($url === '') {
                log_message('error', '[mercadopago] Respuesta sin init_point: {r}', ['r' => (string) $resp->getBody()]);

                return ['url' => site_url('planes/checkout/' . rawurlencode($ref)), 'referencia' => $ref];
            }

            return ['url' => $url, 'referencia' => $ref];
        } catch (\Throwable $e) {
            log_message('error', '[mercadopago] crearPreferencia fallo: {m}', ['m' => $e->getMessage()]);

            return ['url' => site_url('planes/checkout/' . rawurlencode($ref)), 'referencia' => $ref];
        }
    }

    public function verificarPago(string $referencia): string
    {
        if ($this->accessToken === '') {
            return 'pendiente';
        }

        try {
            $resp = $this->cliente()->get(self::API . '/v1/payments/search', [
                'query'       => ['external_reference' => $referencia, 'sort' => 'date_created', 'criteria' => 'desc'],
                'http_errors' => false,
            ]);
            $data    = json_decode((string) $resp->getBody(), true) ?: [];
            $estado  = $data['results'][0]['status'] ?? '';

            return match ($estado) {
                'approved'                          => 'pagado',
                'pending', 'in_process', 'authorized' => 'pendiente',
                default                             => $estado === '' ? 'pendiente' : 'rechazado',
            };
        } catch (\Throwable $e) {
            log_message('error', '[mercadopago] verificarPago fallo: {m}', ['m' => $e->getMessage()]);

            return 'pendiente';
        }
    }

    public function pagoPorId(string $pagoId): array
    {
        if ($this->accessToken === '' || $pagoId === '') {
            return ['referencia' => '', 'estado' => 'pendiente'];
        }

        try {
            $resp = $this->cliente()->get(self::API . '/v1/payments/' . rawurlencode($pagoId), ['http_errors' => false]);
            $data = json_decode((string) $resp->getBody(), true) ?: [];
            $st   = $data['status'] ?? '';

            return [
                'referencia' => (string) ($data['external_reference'] ?? ''),
                'estado'     => $st === 'approved' ? 'pagado' : ($st === '' ? 'pendiente' : $st),
            ];
        } catch (\Throwable $e) {
            log_message('error', '[mercadopago] pagoPorId fallo: {m}', ['m' => $e->getMessage()]);

            return ['referencia' => '', 'estado' => 'pendiente'];
        }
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
        return false;
    }

    private function cliente()
    {
        return Services::curlrequest([
            'timeout'     => 15,
            'headers'     => ['Authorization' => 'Bearer ' . $this->accessToken],
        ], null, null, false);
    }
}
