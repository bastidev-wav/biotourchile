<?php

declare(strict_types=1);

namespace App\Libraries\Gateways;

use Config\Database;

class ReservaGatewayFake implements ReservaGatewayInterface
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function ofertasDisponibles(string $fechaInicio, string $fechaFin, int $personas): array
    {

        $pub = $this->db->table('estado')->select('id')->where('entidad', 'oferta')->where('codigo', 'publicada')->get()->getRow();
        if (! $pub) {
            return [];
        }
        $rows = $this->db->table('oferta')->select('id')
            ->where('estado_id', $pub->id)
            ->where('capacidad >=', max(1, $personas))
            ->get()->getResultArray();

        return array_map(static fn ($r) => (int) $r['id'], $rows);
    }

    public function resumenReservas(array $filtros = []): array
    {
        $porEstado = $this->reservasPorEstado();

        return [
            'total'            => array_sum($porEstado),
            'por_estado'       => $porEstado,
            'comision_pendiente' => $this->comisionPendiente(),
            'simulado'         => true,
        ];
    }

    public function reservasPorEstado(): array
    {
        if (! $this->db->tableExists('reserva')) {
            return [];
        }
        $rows = $this->db->table('reserva r')
            ->select('e.codigo AS codigo, COUNT(*) AS n')
            ->join('estado e', 'e.id = r.estado_id')
            ->groupBy('e.codigo')
            ->get()->getResultArray();
        $out = [];
        foreach ($rows as $r) {
            $out[$r['codigo']] = (int) $r['n'];
        }

        return $out;
    }

    public function comisionPendiente(): int
    {
        if (! $this->db->tableExists('comision')) {
            return 0;
        }
        $row = $this->db->table('comision c')
            ->selectSum('c.monto_comision', 'total')
            ->join('estado e', 'e.id = c.estado_id')
            ->where('e.codigo', 'por_cobrar')
            ->get()->getRow();

        return (int) ($row->total ?? 0);
    }

    public function urlReservar(int $ofertaId): string
    {
        return site_url('reservar/' . $ofertaId);
    }

    public function contactoVisible(int $ofertaId, ?int $usuarioId): bool
    {

        return false;
    }
}
