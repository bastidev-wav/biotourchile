<?php

declare(strict_types=1);

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Biotour extends BaseConfig
{

    public bool $imagenesSoloRegistrados = false;

    public bool $pwaPublica = false;

    public string $reservaGateway = 'fake';

    public string $pagoPlanGateway = 'fake';

    public string $mercadoPagoPublicKey   = '';
    public string $mercadoPagoAccessToken = '';

    public string $mercadoPagoAmbiente = 'sandbox';

    public bool $getnetHabilitado = false;
    public string $getnetMerchantId = '';
    public string $getnetApiKey     = '';

    public string $getnetAmbiente = 'sandbox';

    public string $whatsapp = '56993055993';

    public string $googleClientId = '';
    public string $googleClientSecret = '';
    public string $googleRedirectUri = 'http://localhost:8080/auth/google/callback';

    public string $googleAppClientIds = '';

    public string $facebookClientId = '';
    public string $facebookClientSecret = '';
    public string $facebookRedirectUri = 'http://localhost:8080/auth/facebook/callback';

    public string $ga4MedicionId = '';

    public string $googleMapsApiKey = '';

    public int $resenaUmbralEvidencia = 2;

    public int $maxBytesFoto = 5242880;

    public bool $cuentasBancariasVisibles = false;

    public bool $bannersActivos = true;

    public int $bannerMaxActivos = 5;

    public string $planMaximoSlug = 'socio-biotour';

    public int $reservaPlazoPagoHoras = 2;

    public int $reservaCooldownPymeHoras = 5;

    public array $palabrasConfirmacion = [
        'arbol', 'rio', 'bosque', 'sendero', 'montana', 'laguna', 'cascada',
        'raices', 'nativo', 'brote', 'cumbre', 'vertiente',
    ];

    public array $idiomas = [
        'es'  => 'Español',
        'en'  => 'English',
        'pt'  => 'Português',
    ];

    public function idiomaValido(string $codigo): bool
    {
        return isset($this->idiomas[$codigo]);
    }

    public array $monedas = [
        'CLP' => ['nombre' => 'Peso chileno', 'simbolo' => '$',   'clp_por_unidad' => 1,    'decimales' => 0],
        'USD' => ['nombre' => 'Dólar (USD)',  'simbolo' => 'US$', 'clp_por_unidad' => 950,  'decimales' => 2],
        'EUR' => ['nombre' => 'Euro (EUR)',   'simbolo' => '€',   'clp_por_unidad' => 1030, 'decimales' => 2],
        'BRL' => ['nombre' => 'Real (BRL)',   'simbolo' => 'R$',  'clp_por_unidad' => 175,  'decimales' => 2],
    ];

    public function monedaValida(string $codigo): bool
    {
        return isset($this->monedas[strtoupper($codigo)]);
    }

    public function googleConfigurado(): bool
    {
        return $this->googleClientId !== '' && $this->googleClientSecret !== '';
    }

    public function facebookConfigurado(): bool
    {
        return $this->facebookClientId !== '' && $this->facebookClientSecret !== '';
    }

    public function ga4Configurado(): bool
    {
        return trim($this->ga4MedicionId) !== '';
    }

    public function mapsConfigurado(): bool
    {
        return trim($this->googleMapsApiKey) !== '';
    }
}
