<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ReservaCodigoConfirmacion extends Migration
{
    public function up(): void
    {
        if (! $this->db->tableExists('reserva')) {
            return;
        }
        if ($this->db->fieldExists('codigo_confirmacion', 'reserva')) {
            return;
        }
        $this->forge->addColumn('reserva', [
            'codigo_confirmacion' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
                'after'      => 'origen',
            ],
        ]);
    }

    public function down(): void
    {
        if ($this->db->tableExists('reserva') && $this->db->fieldExists('codigo_confirmacion', 'reserva')) {
            $this->forge->dropColumn('reserva', 'codigo_confirmacion');
        }
    }
}
