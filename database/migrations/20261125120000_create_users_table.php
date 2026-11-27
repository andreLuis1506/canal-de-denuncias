<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

/**
 * Usuários internos do sistema (admins e analistas).
 */
final class CreateUsersTable extends AbstractMigration
{
    public function change(): void
    {
        $this->table('users')
            ->addColumn('name', 'string', ['limit' => 120])
            ->addColumn('email', 'string', ['limit' => 180])
            ->addColumn('password_hash', 'string', ['limit' => 255])
            ->addColumn('role', 'enum', [
                'values' => ['admin', 'analyst'],
                'default' => 'analyst',
            ])
            ->addColumn('active', 'boolean', ['default' => true])
            ->addTimestamps()
            ->addIndex(['email'], ['unique' => true, 'name' => 'uq_users_email'])
            ->create();
    }
}
