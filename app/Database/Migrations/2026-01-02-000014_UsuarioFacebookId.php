<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UsuarioFacebookId extends Migration
{
    public function up(): void
    {
        if (! $this->db->fieldExists('facebook_id', 'usuario')) {
            $this->forge->addColumn('usuario', [
                'facebook_id' => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true, 'after' => 'google_id'],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->fieldExists('facebook_id', 'usuario')) {
            $this->forge->dropColumn('usuario', 'facebook_id');
        }
    }
}
