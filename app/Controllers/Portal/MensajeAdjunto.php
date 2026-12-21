<?php

declare(strict_types=1);

namespace App\Controllers\Portal;

use App\Controllers\BaseController;
use App\Models\MensajeriaModel;
use App\Models\PymeModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class MensajeAdjunto extends BaseController
{
    public function ver(int $mensajeId)
    {
        $men = new MensajeriaModel();
        $msg = $men->mensaje($mensajeId);
        if (! $msg || empty($msg['adjunto_ruta'])) {
            throw PageNotFoundException::forPageNotFound();
        }

        $conv = $men->conversacion((int) $msg['conversacion_id']);
        if (! $conv || ! $this->puedeVer($conv)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $ruta = ruta_privada_absoluta($msg['adjunto_ruta']);
        if (! is_file($ruta)) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->response
            ->setHeader('Content-Type', mime_content_type($ruta) ?: 'application/octet-stream')
            ->setHeader('Cache-Control', 'private, max-age=600')
            ->setBody((string) file_get_contents($ruta));
    }

    private function puedeVer(array $conv): bool
    {
        $uid = (int) usuario_id();
        if ((int) $conv['viajero_id'] === $uid) {
            return true;
        }

        $pyme = (new PymeModel())->porUsuario($uid);

        return $pyme && (int) $pyme['id'] === (int) $conv['pyme_id'];
    }
}
