<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ViajeroModel extends Model
{
    protected $table         = 'viajero';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'usuario_id', 'documento', 'fecha_nacimiento', 'pais', 'ciudad',
        'intereses', 'avatar_ruta', 'recibir_novedades', 'creado_en',
    ];

    public function porUsuario(int $usuarioId): ?array
    {
        return $this->where('usuario_id', $usuarioId)->first();
    }

    public function asegurar(int $usuarioId): array
    {
        $perfil = $this->porUsuario($usuarioId);
        if ($perfil) {
            return $perfil;
        }
        $this->insert(['usuario_id' => $usuarioId, 'creado_en' => date('Y-m-d H:i:s')]);

        return $this->porUsuario($usuarioId) ?? [];
    }

    public function intereses(int $usuarioId): array
    {
        $perfil = $this->porUsuario($usuarioId);
        $txt = trim((string) ($perfil['intereses'] ?? ''));

        return $txt === '' ? [] : array_values(array_filter(array_map('trim', explode(',', $txt))));
    }
}
