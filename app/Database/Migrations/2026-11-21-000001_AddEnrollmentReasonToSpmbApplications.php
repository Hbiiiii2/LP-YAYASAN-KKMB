<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEnrollmentReasonToSpmbApplications extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('spmb_applications')
            && ! $this->db->fieldExists('enrollment_reason', 'spmb_applications')
        ) {
            $this->forge->addColumn('spmb_applications', [
                'enrollment_reason' => [
                    'type'    => 'TEXT',
                    'null'    => true,
                    'default' => null,
                    'after'   => 'program_choice_2',
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('spmb_applications')
            && $this->db->fieldExists('enrollment_reason', 'spmb_applications')
        ) {
            $this->forge->dropColumn('spmb_applications', 'enrollment_reason');
        }
    }
}
