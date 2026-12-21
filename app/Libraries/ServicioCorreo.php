<?php

declare(strict_types=1);

namespace App\Libraries;

class ServicioCorreo
{

    public function habilitado(): bool
    {
        $cfg = config('Email');

        return trim($cfg->fromEmail) !== ''
            && (trim($cfg->SMTPHost) !== '' || $cfg->protocol === 'sendmail');
    }

    public function enviar(string $para, string $asunto, string $plantilla, array $datos = []): bool
    {
        $cuerpo = view('emails/' . $plantilla, $datos + ['asunto' => $asunto]);

        if (! $this->habilitado()) {
            log_message('info', "[correo no enviado · SMTP sin configurar] Para: {$para} · Asunto: {$asunto}");

            return false;
        }

        try {
            $email = service('email');
            $cfg   = config('Email');
            $email->setFrom($cfg->fromEmail, $cfg->fromName ?: 'BioTour');
            $email->setTo($para);
            $email->setSubject($asunto);
            $email->setMailType('html');
            $email->setMessage($cuerpo);

            if (! $email->send(false)) {
                log_message('error', 'Fallo envio de correo a ' . $para . ': ' . $email->printDebugger(['headers']));

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            log_message('error', 'Excepcion al enviar correo: ' . $e->getMessage());

            return false;
        }
    }
}
