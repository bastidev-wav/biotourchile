<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PymePlan extends Migration
{
    public function up(): void
    {
        if ($this->db->fieldExists('plan_id', 'pyme')) {
            return;
        }

        $this->forge->addColumn('pyme', [
            'plan_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'after' => 'comuna_id'],
        ]);
    }

    public function down(): void
    {
        if ($this->db->fieldExists('plan_id', 'pyme')) {
            $this->forge->dropColumn('pyme', 'plan_id');
        }
    }
}
