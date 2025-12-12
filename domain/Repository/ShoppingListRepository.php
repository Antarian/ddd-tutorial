<?php
namespace Domain\Repository;

use Domain\Entity\ShoppingList;

interface ShoppingListRepository
{
    public function store(ShoppingList $entity): void;
}