<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RefreshTokenApi extends Migration
{
    public function up(): void
    {
        if ($this->db->tableExists('refresh_token')) {
            return;
        }

        $this->forge->addField([
            'id'          => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'usuario_id'  => ['type' => 'INT', 'unsigned' => true],

            'token_hash'  => ['type' => 'CHAR', 'constraint' => 64],

            'familia'     => ['type' => 'CHAR', 'constraint' => 32],
            'expira_en'   => ['type' => 'DATETIME'],
            'revocado'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'reemplazado_por' => ['type' => 'CHAR', 'constraint' => 64, 'null' => true],
            'user_agent'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'ip'          => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'creado_en'   => ['type' => 'DATETIME', 'null' => true],
            'usado_en'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('token_hash');
        $this->forge->addKey('usuario_id');
        $this->forge->addKey('familia');
        $this->forge->addForeignKey('usuario_id', 'usuario', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('refresh_token');
    }

    public function down(): void
    {
        $this->forge->dropTable('refresh_token', true);
    }
}
