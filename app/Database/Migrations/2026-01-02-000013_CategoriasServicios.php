<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CategoriasServicios extends Migration
{
    public function up(): void
    {

        foreach (['Piscina', 'Centro de eventos'] as $nombre) {
            $e = $this->db->table('etiqueta')->where('nombre', $nombre)->get()->getRow();
            if ($e && $this->db->table('oferta_etiqueta')->where('etiqueta_id', $e->id)->countAllResults() === 0) {
                $this->db->table('etiqueta')->where('id', $e->id)->delete();
            }
        }

        $categorias = [
            ['slug' => 'piscina', 'nombre' => 'Piscina', 'icono' => 'waves', 'orden' => 20],
            ['slug' => 'centro-de-eventos', 'nombre' => 'Centro de eventos', 'icono' => 'party-popper', 'orden' => 21],
        ];
        foreach ($categorias as $c) {
            if (! $this->db->table('categoria')->where('slug', $c['slug'])->get()->getRow()) {
                $this->db->table('categoria')->insert($c);
            }
        }
    }

    public function down(): void
    {

    }
}
