<?php
namespace Domain\Factory;

use Domain\Entity\ShoppingList;

class ShoppingListFactory
{
    public function createShoppingList(string $title): ShoppingList
    {
        return new ShoppingList(null, $title);
    }
}