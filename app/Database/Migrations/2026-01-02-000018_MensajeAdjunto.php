<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MensajeAdjunto extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('mensaje', [
            'adjunto_ruta' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'cuerpo',
            ],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('mensaje', 'adjunto_ruta');
    }
}
