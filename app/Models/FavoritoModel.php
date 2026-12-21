<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class FavoritoModel extends Model
{
    protected $table      = 'favorito';
    protected $primaryKey = 'usuario_id';
    protected $returnType = 'array';

    public function existe(int $usuarioId, int $ofertaId): bool
    {
        return $this->db->table('favorito')
            ->where('usuario_id', $usuarioId)
            ->where('oferta_id', $ofertaId)
            ->countAllResults() > 0;
    }

    public function agregar(int $usuarioId, int $ofertaId): bool
    {
        if ($this->existe($usuarioId, $ofertaId)) {
            return true;
        }

        return $this->db->table('favorito')->insert([
            'usuario_id' => $usuarioId,
            'oferta_id'  => $ofertaId,
            'creado_en'  => date('Y-m-d H:i:s'),
        ]);
    }

    public function quitar(int $usuarioId, int $ofertaId): void
    {
        $this->db->table('favorito')
            ->where('usuario_id', $usuarioId)
            ->where('oferta_id', $ofertaId)
            ->delete();
    }

    public function idsDe(int $usuarioId): array
    {
        $rows = $this->db->table('favorito')
            ->select('oferta_id')
            ->where('usuario_id', $usuarioId)
            ->orderBy('creado_en', 'DESC')
            ->get()->getResultArray();

        return array_map(static fn ($r) => (int) $r['oferta_id'], $rows);
    }
}
