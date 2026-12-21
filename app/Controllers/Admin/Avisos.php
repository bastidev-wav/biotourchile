<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ServicioPush;

class Avisos extends BaseController
{

    private const ROLES = ['pyme' => 2, 'viajero' => 1];

    public function index()
    {
        return view('admin/avisos/index', [
            'titulo'     => 'Avisos push · BioTour Gestión',
            'encabezado' => 'Avisos push',
            'seccion'    => 'avisos',
            'conteos'    => $this->conteosPorRol(),
        ]);
    }

    public function enviar()
    {
        $audiencia = (string) $this->request->getPost('audiencia');
        $titulo    = trim((string) $this->request->getPost('titulo'));
        $cuerpo    = trim((string) $this->request->getPost('cuerpo'));

        if (! in_array($audiencia, ['pyme', 'viajero', 'todos'], true)) {
            return redirect()->back()->withInput()->with('error', 'Elige a quién enviar el aviso.');
        }
        if ($titulo === '' || $cuerpo === '') {
            return redirect()->back()->withInput()->with('error', 'El título y el mensaje son obligatorios.');
        }

        if (mb_strlen($titulo) > 80) {
            return redirect()->back()->withInput()->with('error', 'El título no puede superar 80 caracteres.');
        }
        if (mb_strlen($cuerpo) > 180) {
            return redirect()->back()->withInput()->with('error', 'El mensaje no puede superar 180 caracteres.');
        }

        $roles    = $audiencia === 'todos' ? array_values(self::ROLES) : [self::ROLES[$audiencia]];
        $usuarios = $this->usuariosConDispositivo($roles);

        if ($usuarios === []) {
            return redirect()->to(site_url('admin/avisos'))
                ->with('error', 'No hay dispositivos registrados para esa audiencia todavia. El aviso no se envio.');
        }

        $push = new ServicioPush();
        foreach ($usuarios as $uid) {
            $push->enviarAUsuario($uid, $titulo, $cuerpo, ['tipo' => 'aviso']);
        }

        return redirect()->to(site_url('admin/avisos'))
            ->with('exito', 'Aviso enviado a ' . count($usuarios) . ' usuario(s) con la app instalada.');
    }

    private function conteosPorRol(): array
    {
        $db = \Config\Database::connect();
        $f  = static fn (array $roles): int => (int) $db->table('dispositivo_push dp')
            ->join('usuario u', 'u.id = dp.usuario_id')
            ->whereIn('u.rol_id', $roles)->countAllResults();

        return [
            'pyme'    => $f([self::ROLES['pyme']]),
            'viajero' => $f([self::ROLES['viajero']]),
        ];
    }

    private function usuariosConDispositivo(array $roles): array
    {
        $filas = \Config\Database::connect()->table('dispositivo_push dp')
            ->select('DISTINCT dp.usuario_id', false)
            ->join('usuario u', 'u.id = dp.usuario_id')
            ->whereIn('u.rol_id', $roles)
            ->get()->getResultArray();

        return array_map(static fn ($f) => (int) $f['usuario_id'], $filas);
    }
}
