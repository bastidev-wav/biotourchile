<?php

declare(strict_types=1);

namespace App\Libraries;

use Throwable;

class ServicioTraduccion
{

    private const GOOGLE = ['en' => 'en', 'pt' => 'pt'];

    private const DEEPL = ['en' => 'EN', 'pt' => 'PT'];

    public function disponible(): bool
    {
        return $this->proveedor() !== 'off';
    }

    public function traducir(string $texto, string $destino, string $origen = 'es'): ?string
    {
        $texto = trim($texto);
        if ($texto === '' || $destino === $origen) {
            return $texto === '' ? null : $texto;
        }

        try {
            return match ($this->proveedor()) {
                'deepl'          => $this->deepl($texto, $destino, $origen),
                'libretranslate' => $this->libreTranslate($texto, $destino, $origen),
                'google_gratis'  => $this->googleGratis($texto, $destino, $origen),
                'mymemory'       => $this->myMemory($texto, $destino, $origen),
                default          => null,
            };
        } catch (Throwable $e) {
            log_message('error', '[traduccion] fallo ({prov}): {msg}', ['prov' => $this->proveedor(), 'msg' => $e->getMessage()]);

            return null;
        }
    }

    private function proveedor(): string
    {
        return (string) (env('traduccion.proveedor') ?: 'mymemory');
    }

    private function myMemory(string $texto, string $destino, string $origen): ?string
    {

        $texto = mb_substr($texto, 0, 490);
        $tl    = self::GOOGLE[$destino] ?? $destino;
        $params = ['q' => $texto, 'langpair' => $origen . '|' . $tl];

        $correo = trim((string) env('traduccion.email'));
        if ($correo !== '') {
            $params['de'] = $correo;
        }
        $url = 'https://api.mymemory.translated.net/get?' . http_build_query($params);
        $resp = service('curlrequest')->get($url, ['http_errors' => false, 'timeout' => 8]);
        $json = json_decode((string) $resp->getBody(), true);
        if (! is_array($json) || (int) ($json['responseStatus'] ?? 0) !== 200) {
            return null;
        }
        $out = trim((string) ($json['responseData']['translatedText'] ?? ''));

        if ($out === '' || stripos($out, 'MYMEMORY WARNING') !== false || stripos($out, 'QUERY LENGTH LIMIT') !== false) {
            return null;
        }

        return $out;
    }

    private function googleGratis(string $texto, string $destino, string $origen): ?string
    {
        $tl  = self::GOOGLE[$destino] ?? $destino;
        $url = 'https://translate.googleapis.com/translate_a/single?' . http_build_query([
            'client' => 'gtx', 'sl' => $origen, 'tl' => $tl, 'dt' => 't', 'q' => $texto,
        ]);
        $resp = service('curlrequest')->get($url, ['http_errors' => false, 'timeout' => 8]);
        $json = json_decode((string) $resp->getBody(), true);
        if (! is_array($json) || ! isset($json[0]) || ! is_array($json[0])) {
            return null;
        }

        $out = '';
        foreach ($json[0] as $seg) {
            if (is_array($seg) && isset($seg[0])) {
                $out .= $seg[0];
            }
        }
        $out = trim($out);

        return $out !== '' ? $out : null;
    }

    private function deepl(string $texto, string $destino, string $origen): ?string
    {
        $clave = (string) env('traduccion.clave');
        if ($clave === '') {
            return null;
        }
        $base = str_ends_with($clave, ':fx') ? 'https://api-free.deepl.com' : 'https://api.deepl.com';
        $resp = service('curlrequest')->post($base . '/v2/translate', [
            'headers'     => ['Authorization' => 'DeepL-Auth-Key ' . $clave],
            'form_params' => [
                'text'        => $texto,
                'source_lang' => strtoupper($origen),
                'target_lang' => self::DEEPL[$destino] ?? strtoupper($destino),
            ],
            'http_errors' => false,
            'timeout'     => 8,
        ]);
        $json = json_decode((string) $resp->getBody(), true);
        $out  = $json['translations'][0]['text'] ?? null;

        return is_string($out) && trim($out) !== '' ? $out : null;
    }

    private function libreTranslate(string $texto, string $destino, string $origen): ?string
    {
        $base = rtrim((string) (env('traduccion.libreUrl') ?: 'http://localhost:5000'), '/');
        $params = [
            'q'      => $texto,
            'source' => $origen,
            'target' => $destino,
            'format' => 'text',
        ];
        $clave = trim((string) env('traduccion.libreClave'));
        if ($clave !== '') {
            $params['api_key'] = $clave;
        }

        $resp = service('curlrequest')->post($base . '/translate', [
            'json'        => $params,
            'http_errors' => false,
            'timeout'     => 8,
        ]);
        $json = json_decode((string) $resp->getBody(), true);
        $out  = $json['translatedText'] ?? null;

        return is_string($out) && trim($out) !== '' ? $out : null;
    }
}
