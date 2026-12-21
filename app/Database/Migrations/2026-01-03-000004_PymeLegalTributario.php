<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PymeLegalTributario extends Migration
{
    public function up(): void
    {
        $tributarios = [

            'tipo_contribuyente' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'inicio_actividades' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'giro'               => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'comprobante_ruta'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ];

        $this->forge->addColumn('solicitud_pyme', $tributarios);

        $this->forge->addColumn('pyme', $tributarios + [
            'trial_fin' => ['type' => 'DATE', 'null' => true],
        ]);
    }

    public function down(): void
    {
        foreach (['tipo_contribuyente', 'inicio_actividades', 'giro', 'comprobante_ruta'] as $c) {
            $this->forge->dropColumn('solicitud_pyme', $c);
            $this->forge->dropColumn('pyme', $c);
        }
        $this->forge->dropColumn('pyme', 'trial_fin');
    }
}
