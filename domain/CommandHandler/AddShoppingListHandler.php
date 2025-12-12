<?php
namespace Domain\CommandHandler;

use Domain\Command\AddShoppingList;
use Domain\Factory\ShoppingListFactory;
use Domain\Repository\ShoppingListRepository;

final readonly class AddShoppingListHandler
{
    public function __construct(
        private ShoppingListFactory $factory,
        private ShoppingListRepository $repository,
    ) {}

    public function __invoke(AddShoppingList $command): void
    {
        // create entity (model)
        $entity = $this->factory->createShoppingList($command->title);

        // store entity
        $this->repository->store($entity);
    }
}