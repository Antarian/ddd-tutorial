<?php
namespace Domain\Entity;

class ShoppingList
{
    public function __construct(
        private ?int $id,
        private string $title,
    ) {}
}