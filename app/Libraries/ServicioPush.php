<?php

declare(strict_types=1);

namespace App\Libraries;

use App\Models\DispositivoPushModel;
use Throwable;

class ServicioPush
{
    private const URL   = 'https://exp.host/--/api/v2/push/send';
    private const LOTE  = 100;

    public function enviarAUsuario(int $usuarioId, string $titulo, string $cuerpo, array $data = []): void
    {
        try {
            $modelo = new DispositivoPushModel();
            $tokens = $modelo->tokensDeUsuario($usuarioId);
            if ($tokens === []) {
                return;
            }

            foreach (array_chunk($tokens, self::LOTE) as $grupo) {
                $this->enviarLote($grupo, $titulo, $cuerpo, $data, $modelo);
            }
        } catch (Throwable $e) {
            log_message('error', '[push] fallo al enviar a usuario ' . $usuarioId . ': ' . $e->getMessage());
        }
    }

    private function enviarLote(array $tokens, string $titulo, string $cuerpo, array $data, DispositivoPushModel $modelo): void
    {
        $mensajes = array_map(static fn (string $token) => [
            'to'       => $token,
            'title'    => $titulo,
            'body'     => $cuerpo,
            'data'     => $data,
            'sound'    => 'default',
            'priority' => 'high',
            'channelId' => 'default',
        ], $tokens);

        $resp = service('curlrequest')->post(self::URL, [
            'headers'     => ['Accept' => 'application/json', 'Content-Type' => 'application/json'],
            'json'        => $mensajes,
            'http_errors' => false,
            'timeout'     => 10,
        ]);

        $cuerpoResp = json_decode((string) $resp->getBody(), true);
        $tickets    = is_array($cuerpoResp) && isset($cuerpoResp['data']) && is_array($cuerpoResp['data'])
            ? $cuerpoResp['data']
            : [];

        foreach ($tickets as $i => $ticket) {
            $estado = $ticket['status'] ?? null;
            $errCod = $ticket['details']['error'] ?? null;
            if ($estado === 'error' && $errCod === 'DeviceNotRegistered' && isset($tokens[$i])) {
                $modelo->eliminarPorToken($tokens[$i]);
            }
        }
    }
}
