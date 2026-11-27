<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * Relacionamento N:N de uma denúncia com outras (auto-relacionamento).
 *
 * Tabela pivô sem "id" próprio: a chave primária composta
 * (complaint_id, related_complaint_id) já impede pares duplicados.
 *
 * Convenção sugerida para a aplicação: gravar sempre com
 * complaint_id < related_complaint_id, evitando o par invertido (A,B) e (B,A).
 */
final class CreateComplaintRelationsTable extends AbstractMigration
{
    public function change(): void
    {
        $this->table('complaint_relations', [
            'id' => false,
            'primary_key' => ['complaint_id', 'related_complaint_id'],
        ])
            ->addColumn('complaint_id', 'integer', ['signed' => false])
            ->addColumn('related_complaint_id', 'integer', ['signed' => false])
            ->addTimestamps('created_at', false)

            // A PK cobre buscas por complaint_id (coluna mais à esquerda).
            // Para buscar pelo lado inverso precisamos de outro índice.
            ->addIndex(['related_complaint_id'], ['name' => 'idx_relations_related'])

            ->addForeignKey('complaint_id', 'complaints', 'id', [
                'delete' => 'CASCADE',
                'update' => 'CASCADE',
                'constraint' => 'fk_relations_complaint',
            ])
            ->addForeignKey('related_complaint_id', 'complaints', 'id', [
                'delete' => 'CASCADE',
                'update' => 'CASCADE',
                'constraint' => 'fk_relations_related_complaint',
            ])
            ->create();
    }
}
