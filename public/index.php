<?php
use Antarian\Ddd\Repository\ShoppingListMemoryRepository;
use Domain\Command\AddShoppingList;
use Domain\CommandHandler\AddShoppingListHandler;
use Domain\Factory\ShoppingListFactory;

require __DIR__ . '/../vendor/autoload.php';

$command = new AddShoppingList('My Shopping List');
$factory = new ShoppingListFactory();

$repository = new ShoppingListMemoryRepository();

$commandHandler = new AddShoppingListHandler(
    $factory,
    $repository,
);

$commandHandler($command);

var_dump($repository->shoppingLists);