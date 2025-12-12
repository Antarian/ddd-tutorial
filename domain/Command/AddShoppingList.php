<?php
namespace Domain\Command;

final readonly class AddShoppingList
{
    public function __construct(
        public string $title,
    ) {}
}