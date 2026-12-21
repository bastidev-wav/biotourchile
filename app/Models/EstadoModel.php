<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class EstadoModel extends Model
{
    protected $table         = 'estado';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['entidad', 'codigo', 'nombre'];

    private array $cache = [];

    public function id(string $entidad, string $codigo): ?int
    {
        $clave = $entidad . '|' . $codigo;
        if (! isset($this->cache[$clave])) {
            $row = $this->where('entidad', $entidad)->where('codigo', $codigo)->first();

            $this->cache[$clave] = isset($row['id']) ? (int) $row['id'] : null;
        }

        return $this->cache[$clave];
    }

    public function deEntidad(string $entidad): array
    {
        return $this->where('entidad', $entidad)->findAll();
    }
}
