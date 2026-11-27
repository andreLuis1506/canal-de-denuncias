<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateCategoriesTable extends AbstractMigration
{
    public function change(): void
    {
        $this->table('categories')
            ->addColumn('description', 'string', ['limit' => 120])
            // Categoria em uso não pode ser apagada (FK RESTRICT em complaints),
            // então "desligamos" com active = false.
            ->addColumn('active', 'boolean', ['default' => true])
            ->addTimestamps()
            ->addIndex(['description'], ['unique' => true, 'name' => 'uq_categories_description'])
            ->create();
    }
}
