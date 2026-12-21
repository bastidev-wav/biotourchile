<?php

namespace Config;

use CodeIgniter\Config\BaseService;

class Services extends BaseService
{

    public static function reservaGateway($getShared = true): \App\Libraries\Gateways\ReservaGatewayInterface
    {
        if ($getShared) {
            return static::getSharedInstance('reservaGateway');
        }

        $cfg = config('Biotour');
        if ($cfg->reservaGateway === 'real' && class_exists('\App\Libraries\Gateways\ReservaGatewayReal')) {
            return new \App\Libraries\Gateways\ReservaGatewayReal();
        }

        return new \App\Libraries\Gateways\ReservaGatewayFake();
    }

    public static function pagoPlanGateway($getShared = true): \App\Libraries\Gateways\PagoPlanGatewayInterface
    {
        if ($getShared) {
            return static::getSharedInstance('pagoPlanGateway');
        }

        $cfg = config('Biotour');
        if ($cfg->pagoPlanGateway === 'mercadopago' && class_exists('\App\Libraries\Gateways\PagoPlanGatewayMercadoPago')) {
            return new \App\Libraries\Gateways\PagoPlanGatewayMercadoPago();
        }

        return new \App\Libraries\Gateways\PagoPlanGatewayFake();
    }
}
