<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * Histórico de mudanças de status (trilha de auditoria).
 * É "append-only": só INSERT, nunca UPDATE/DELETE — por isso não tem updated_at.
 */
final class CreateComplaintStatusHistoryTable extends AbstractMigration
{
    private const STATUSES = ['new', 'in_analysis', 'waiting_reporter', 'resolved', 'dismissed'];

    public function change(): void
    {
        $this->table('complaint_status_history')
            ->addColumn('complaint_id', 'integer', ['signed' => false])
            // NULL = mudança feita pelo sistema (ex.: criação da denúncia).
            ->addColumn('user_id', 'integer', ['signed' => false, 'null' => true])
            // NULL no primeiro registro (denúncia acabou de ser criada).
            ->addColumn('previous_status', 'enum', ['values' => self::STATUSES, 'null' => true])
            ->addColumn('new_status', 'enum', ['values' => self::STATUSES])
            ->addColumn('reason', 'string', ['limit' => 500, 'null' => true])
            ->addTimestamps('created_at', false)

            ->addIndex(['complaint_id', 'created_at'], ['name' => 'idx_status_history_complaint_created'])

            ->addForeignKey('complaint_id', 'complaints', 'id', [
                'delete' => 'CASCADE',
                'update' => 'CASCADE',
                'constraint' => 'fk_status_history_complaint',
            ])
            ->addForeignKey('user_id', 'users', 'id', [
                'delete' => 'RESTRICT',
                'update' => 'CASCADE',
                'constraint' => 'fk_status_history_user',
            ])
            ->create();
    }
}
