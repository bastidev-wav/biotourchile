<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class OfertaPoliticaCancelacion extends Migration
{
    public function up(): void
    {
        if (! $this->db->fieldExists('politica_cancelacion', 'oferta')) {
            $this->forge->addColumn('oferta', [
                'politica_cancelacion' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'flexible',
                    'after'      => 'disponible',
                ],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->fieldExists('politica_cancelacion', 'oferta')) {
            $this->forge->dropColumn('oferta', 'politica_cancelacion');
        }
    }
}
