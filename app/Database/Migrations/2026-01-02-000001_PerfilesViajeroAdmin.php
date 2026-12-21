<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PerfilesViajeroAdmin extends Migration
{
    public function up(): void
    {

        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'usuario_id'       => ['type' => 'INT', 'unsigned' => true],
            'documento'        => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'fecha_nacimiento' => ['type' => 'DATE', 'null' => true],
            'pais'             => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => 'Chile'],
            'ciudad'           => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],

            'intereses'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'avatar_ruta'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'creado_en'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('usuario_id');
        $this->forge->addForeignKey('usuario_id', 'usuario', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('viajero');

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'usuario_id' => ['type' => 'INT', 'unsigned' => true],
            'cargo'      => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => 'Administradora'],
            'creado_en'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('usuario_id');
        $this->forge->addForeignKey('usuario_id', 'usuario', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('administrador');
    }

    public function down(): void
    {
        $this->forge->dropTable('administrador', true);
        $this->forge->dropTable('viajero', true);
    }
}
