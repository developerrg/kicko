<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDrawingSheetToKicoProposal extends Migration
{
    public function up(): void
    {
        if (!$this->db->fieldExists('drawing_sheet', 'kico_proposal')) {
            $this->forge->addColumn('kico_proposal', [
                'drawing_sheet' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 500,
                    'null'       => true,
                    'after'      => 'pdf_url',
                ],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->fieldExists('drawing_sheet', 'kico_proposal')) {
            $this->forge->dropColumn('kico_proposal', 'drawing_sheet');
        }
    }
}
