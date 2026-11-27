<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * Atualizações/mensagens de uma denúncia.
 *
 * - visibility = 'internal': só a equipe vê (anotações do analista);
 * - visibility = 'public'  : o relator também vê ao acompanhar pelo uuid.
 * - author_user_id NULL    : mensagem enviada pelo próprio relator (anônimo).
 */
final class CreateComplaintUpdatesTable extends AbstractMigration
{
    public function change(): void
    {
        $this->table('complaint_updates')
            ->addColumn('complaint_id', 'integer', ['signed' => false])
            ->addColumn('author_user_id', 'integer', ['signed' => false, 'null' => true])
            ->addColumn('visibility', 'enum', [
                'values' => ['internal', 'public'],
                'default' => 'internal',
            ])
            ->addColumn('summary', 'string', ['limit' => 255])
            ->addColumn('body', 'text')
            ->addTimestamps()

            // "Timeline" da denúncia: WHERE complaint_id = ? ORDER BY created_at.
            // Esse índice também serve de índice para a FK complaint_id.
            ->addIndex(['complaint_id', 'created_at'], ['name' => 'idx_updates_complaint_created'])

            // As atualizações "pertencem" à denúncia (composição), por isso CASCADE.
            ->addForeignKey('complaint_id', 'complaints', 'id', [
                'delete' => 'CASCADE',
                'update' => 'CASCADE',
                'constraint' => 'fk_updates_complaint',
            ])
            ->addForeignKey('author_user_id', 'users', 'id', [
                'delete' => 'RESTRICT',
                'update' => 'CASCADE',
                'constraint' => 'fk_updates_author',
            ])
            ->create();
    }
}
