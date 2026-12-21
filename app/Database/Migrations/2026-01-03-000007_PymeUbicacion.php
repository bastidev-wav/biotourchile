<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PymeUbicacion extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('pyme', [
            'latitud'  => ['type' => 'DECIMAL', 'constraint' => '9,6', 'null' => true, 'after' => 'direccion'],
            'longitud' => ['type' => 'DECIMAL', 'constraint' => '9,6', 'null' => true, 'after' => 'latitud'],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('pyme', 'latitud');
        $this->forge->dropColumn('pyme', 'longitud');
    }
}
