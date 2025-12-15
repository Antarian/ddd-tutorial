<?php
declare(strict_types=1);
namespace Antarian\Ddd\Repository;

use Domain\Entity\ShoppingList;
use Domain\Repository\ShoppingListRepository;

class ShoppingListMemoryRepository implements ShoppingListRepository
{
    public array $shoppingLists = [];

    public function store(ShoppingList $entity): void
    {
        $this->shoppingLists[] = serialize($entity);
    }
}