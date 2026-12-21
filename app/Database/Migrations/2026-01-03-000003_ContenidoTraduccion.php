<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ContenidoTraduccion extends Migration
{
    public function up(): void
    {
        if ($this->db->tableExists('contenido_traduccion')) {
            return;
        }

        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'entidad'    => ['type' => 'VARCHAR', 'constraint' => 40],
            'entidad_id' => ['type' => 'INT', 'unsigned' => true],
            'campo'      => ['type' => 'VARCHAR', 'constraint' => 40],
            'locale'     => ['type' => 'VARCHAR', 'constraint' => 5],
            'texto'      => ['type' => 'TEXT'],

            'origen'     => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'auto'],
            'creado_en'  => ['type' => 'DATETIME', 'null' => true],
            'actualizado_en' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);

        $this->forge->addUniqueKey(['entidad', 'entidad_id', 'campo', 'locale']);
        $this->forge->createTable('contenido_traduccion');
    }

    public function down(): void
    {
        $this->forge->dropTable('contenido_traduccion', true);
    }
}
