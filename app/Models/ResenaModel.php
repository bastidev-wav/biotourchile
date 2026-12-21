<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ResenaModel extends Model
{
    protected $table         = 'resena';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['reserva_id', 'autor_id', 'tipo', 'estado_id', 'estrellas', 'comentario', 'respuesta', 'respuesta_en', 'revisada_por', 'revisada_en', 'creada_en'];

    public function paraModerar(?string $estadoCodigo = null): array
    {
        $b = $this->db->table('resena r')
            ->select('r.*, e.codigo AS estado, u.nombre AS autor, o.nombre AS oferta')
            ->join('estado e', 'e.id = r.estado_id')
            ->join('usuario u', 'u.id = r.autor_id')
            ->join('reserva rv', 'rv.id = r.reserva_id')
            ->join('oferta o', 'o.id = rv.oferta_id')
            ->orderBy('r.creada_en', 'DESC');
        if ($estadoCodigo) {
            $b->where('e.codigo', $estadoCodigo);
        }
        $items = $b->get()->getResultArray();

        foreach ($items as &$it) {
            $it['evidencias'] = (int) $this->db->table('resena_evidencia')->where('resena_id', $it['id'])->countAllResults();
        }

        return $items;
    }

    public function detalle(int $id): ?array
    {
        $row = $this->db->table('resena r')
            ->select('r.*, e.codigo AS estado, e.nombre AS estado_nombre, u.nombre AS autor, u.apellidos AS autor_apellidos, o.nombre AS oferta, o.slug AS oferta_slug, rv.oferta_id')
            ->join('estado e', 'e.id = r.estado_id')
            ->join('usuario u', 'u.id = r.autor_id')
            ->join('reserva rv', 'rv.id = r.reserva_id')
            ->join('oferta o', 'o.id = rv.oferta_id')
            ->where('r.id', $id)
            ->get()->getRowArray();

        return $row ?: null;
    }

    public function evidencias(int $id): array
    {
        return $this->db->table('resena_evidencia')
            ->where('resena_id', $id)
            ->get()->getResultArray();
    }

    public function evidenciasDe(array $ids): array
    {
        if ($ids === []) {
            return [];
        }
        $filas = $this->db->table('resena_evidencia')
            ->select('resena_id, ruta')
            ->whereIn('resena_id', $ids)
            ->get()->getResultArray();
        $mapa = [];
        foreach ($filas as $f) {
            $mapa[(int) $f['resena_id']][] = $f['ruta'];
        }

        return $mapa;
    }

    public function totalDeOferta(int $ofertaId): int
    {
        return $this->db->table('resena r')
            ->join('estado e', 'e.id = r.estado_id')
            ->join('reserva rv', 'rv.id = r.reserva_id')
            ->where('rv.oferta_id', $ofertaId)
            ->where('r.tipo', 'viajero_a_oferta')
            ->where('e.codigo', 'publicada')
            ->where('rv.estado_id !=', 14)
            ->countAllResults();
    }

    public function publicadasDeOferta(int $ofertaId, int $limite = 10): array
    {
        return $this->db->table('resena r')
            ->select('r.id, r.estrellas, r.comentario, r.respuesta, r.respuesta_en, r.creada_en, u.nombre AS autor')
            ->join('estado e', 'e.id = r.estado_id')
            ->join('usuario u', 'u.id = r.autor_id')
            ->join('reserva rv', 'rv.id = r.reserva_id')
            ->where('rv.oferta_id', $ofertaId)
            ->where('r.tipo', 'viajero_a_oferta')
            ->where('e.codigo', 'publicada')
            ->where('rv.estado_id !=', 14)
            ->orderBy('r.creada_en', 'DESC')
            ->limit($limite)
            ->get()->getResultArray();
    }
}
