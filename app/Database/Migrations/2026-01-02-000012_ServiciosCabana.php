<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ServiciosCabana extends Migration
{
    public function up(): void
    {
        $servicios = ['Piscina', 'Centro de eventos', 'Quincho', 'Traslado', 'Aire acondicionado'];
        foreach ($servicios as $nombre) {
            if (! $this->db->table('etiqueta')->where('nombre', $nombre)->get()->getRow()) {
                $this->db->table('etiqueta')->insert(['nombre' => $nombre]);
            }
        }
    }

    public function down(): void
    {

    }
}
