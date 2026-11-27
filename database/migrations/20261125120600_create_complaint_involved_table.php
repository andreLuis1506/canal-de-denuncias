<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * Pessoas envolvidas na denúncia (denunciado, testemunha, vítima...).
 */
final class CreateComplaintInvolvedTable extends AbstractMigration
{
    public function change(): void
    {
        $this->table('complaint_involved')
            ->addColumn('complaint_id', 'integer', ['signed' => false])
            ->addColumn('name', 'string', ['limit' => 120])
            ->addColumn('email', 'string', ['limit' => 180, 'null' => true])
            ->addColumn('involvement_type', 'enum', [
                'values' => ['accused', 'witness', 'victim', 'other'],
            ])
            ->addColumn('job_position', 'string', ['limit' => 120, 'null' => true])
            ->addTimestamps()

            ->addForeignKey('complaint_id', 'complaints', 'id', [
                'delete' => 'CASCADE',
                'update' => 'CASCADE',
                'constraint' => 'fk_involved_complaint',
            ])
            ->create();
    }
}
