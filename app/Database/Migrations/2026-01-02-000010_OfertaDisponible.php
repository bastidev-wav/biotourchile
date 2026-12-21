<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class OfertaDisponible extends Migration
{
    public function up(): void
    {
        if (! $this->db->fieldExists('disponible', 'oferta')) {
            $this->forge->addColumn('oferta', [
                'disponible' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1, 'after' => 'direccion_exacta'],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->fieldExists('disponible', 'oferta')) {
            $this->forge->dropColumn('oferta', 'disponible');
        }
    }
}
