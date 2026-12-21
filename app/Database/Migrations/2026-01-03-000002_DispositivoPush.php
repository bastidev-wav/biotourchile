<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DispositivoPush extends Migration
{
    public function up(): void
    {
        if ($this->db->tableExists('dispositivo_push')) {
            return;
        }

        $this->forge->addField([
            'id'             => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'usuario_id'     => ['type' => 'INT', 'unsigned' => true],

            'token'          => ['type' => 'VARCHAR', 'constraint' => 255],
            'plataforma'     => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'creado_en'      => ['type' => 'DATETIME', 'null' => true],
            'actualizado_en' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('token');
        $this->forge->addKey('usuario_id');
        $this->forge->addForeignKey('usuario_id', 'usuario', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('dispositivo_push');
    }

    public function down(): void
    {
        $this->forge->dropTable('dispositivo_push', true);
    }
}
