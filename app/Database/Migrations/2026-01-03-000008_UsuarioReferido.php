<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UsuarioReferido extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('usuario', [
            'codigo_referido' => ['type' => 'VARCHAR', 'constraint' => 12, 'null' => true, 'after' => 'email'],
            'referido_por'    => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true, 'after' => 'codigo_referido'],
        ]);
        $this->forge->addKey('codigo_referido');

        $this->db->query('ALTER TABLE `usuario` ADD UNIQUE `uq_codigo_referido` (`codigo_referido`)');
    }

    public function down(): void
    {
        $this->db->query('ALTER TABLE `usuario` DROP INDEX `uq_codigo_referido`');
        $this->forge->dropColumn('usuario', 'codigo_referido');
        $this->forge->dropColumn('usuario', 'referido_por');
    }
}
