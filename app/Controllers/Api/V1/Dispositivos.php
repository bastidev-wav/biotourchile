<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApi;
use App\Models\DispositivoPushModel;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

class Dispositivos extends BaseApi
{

    public function registrar(): ResponseInterface
    {
        $token = trim((string) $this->dato('token', ''));
        if ($token === '') {
            return $this->validacion(['token' => 'Falta el token del dispositivo.']);
        }

        $plataforma = (string) $this->dato('plataforma', '');
        $plataforma = $plataforma !== '' ? mb_substr($plataforma, 0, 20) : null;

        try {
            (new DispositivoPushModel())->registrar((int) $this->usuarioId(), $token, $plataforma);
        } catch (Throwable $e) {
            log_message('error', '[push] no se pudo registrar el dispositivo: ' . $e->getMessage());
        }

        return $this->exito(['mensaje' => 'Dispositivo registrado.']);
    }

    public function eliminar(): ResponseInterface
    {
        $token = trim((string) $this->dato('token', ''));
        if ($token !== '') {
            try {
                (new DispositivoPushModel())->eliminarPorToken($token);
            } catch (Throwable $e) {
                log_message('error', '[push] no se pudo eliminar el dispositivo: ' . $e->getMessage());
            }
        }

        return $this->exito(['mensaje' => 'Dispositivo eliminado.']);
    }
}
