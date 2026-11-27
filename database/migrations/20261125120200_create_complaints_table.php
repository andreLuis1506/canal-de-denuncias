<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * Denúncias.
 *
 * Usamos dois identificadores:
 *  - id (INT): chave interna, usada nas FKs e JOINs (pequena e rápida de indexar);
 *  - uuid: identificador PÚBLICO entregue ao relator. Não é sequencial, então
 *    ninguém consegue "chutar" a denúncia de outra pessoa trocando 41 por 42
 *    na URL (proteção contra IDOR / enumeração).
 */
final class CreateComplaintsTable extends AbstractMigration
{
    public function change(): void
    {
        $this->table('complaints')
            // Tipo 'uuid' no MySQL vira CHAR(36).
            ->addColumn('uuid', 'uuid')
            ->addColumn('title', 'string', ['limit' => 200])
            ->addColumn('description', 'text')
            ->addColumn('category_id', 'integer', ['signed' => false])
            // Senha de acompanhamento do relator: guardamos SOMENTE o hash
            // (password_hash/password_verify), nunca o texto puro.
            ->addColumn('access_password_hash', 'string', ['limit' => 255])
            ->addColumn('status', 'enum', [
                'values' => ['new', 'in_analysis', 'waiting_reporter', 'resolved', 'dismissed'],
                'default' => 'new',
            ])
            ->addColumn('priority', 'enum', [
                'values' => ['low', 'medium', 'high', 'critical'],
                'default' => 'medium',
            ])
            // Identificação opcional do relator (anônimo quando NULL).
            ->addColumn('reporter_name', 'string', ['limit' => 120, 'null' => true])
            ->addColumn('reporter_email', 'string', ['limit' => 180, 'null' => true])
            ->addColumn('assigned_user_id', 'integer', ['signed' => false, 'null' => true])
            ->addTimestamps()

            ->addIndex(['uuid'], ['unique' => true, 'name' => 'uq_complaints_uuid'])
            // Índices compostos pensados nas consultas mais comuns da listagem:
            //   WHERE status = ? ORDER BY created_at DESC
            //   WHERE assigned_user_id = ? AND status = ? ORDER BY created_at DESC
            // A ordem das colunas importa: igualdade primeiro, ordenação/intervalo depois.
            ->addIndex(['status', 'created_at'], ['name' => 'idx_complaints_status_created'])
            ->addIndex(['assigned_user_id', 'status', 'created_at'], ['name' => 'idx_complaints_assignee_status_created'])

            // FKs com RESTRICT: não se apaga categoria/usuário que esteja em uso.
            ->addForeignKey('category_id', 'categories', 'id', [
                'delete' => 'RESTRICT',
                'update' => 'CASCADE',
                'constraint' => 'fk_complaints_category',
            ])
            ->addForeignKey('assigned_user_id', 'users', 'id', [
                'delete' => 'RESTRICT',
                'update' => 'CASCADE',
                'constraint' => 'fk_complaints_assigned_user',
            ])
            ->create();
    }
}
