<?php
declare(strict_types=1);

use App\Controllers\FrontController;
use App\Factories\ProductFactory;
use App\Interfaces\ProductFactoryInterface;
use App\Interfaces\ProductRepositoryInterface;
use App\Repositories\FileProductRepository;
use App\Repositories\JsonProductRepository;
use App\Services\FileHandler;
use App\Views\FrontView;
use League\Route\Router;
use League\Route\Strategy\ApplicationStrategy;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;



$container = new League\Container\Container();

// Twig Environment
$container->add(Environment::class, function () {
    $loader = new FilesystemLoader(TEMPLATES_PATH);
    return new Environment($loader);
});

$container->add(FrontView::class)
    ->addArguments([Environment::class]);
/*
$container->add(AuthView::class)
    ->addArguments([Environment::class]);

$container->add(AdminView::class)
    ->addArguments([Environment::class]);*/
// PostFactory
$container->add(ProductFactoryInterface::class, ProductFactory::class);

// Выбираем репозиторий в зависимости от переменной STORAGE_TYPE
$storageType = $_ENV['STORAGE_TYPE'] ?? 'json'; // По умолчанию 'json'


if ($storageType === 'file') {
    $container->add(ProductRepositoryInterface::class, FileProductRepository::class)
        ->addArguments([ProductFactoryInterface::class, FileHandler::class]);
} else {
    // По умолчанию используем JSON
    $container->add(ProductRepositoryInterface::class, JsonProductRepository::class)
        ->addArguments([ProductFactoryInterface::class]);
}

//$container->add(PostRepositoryInterface::class, JsonPostRepository::class)
//    ->addArguments([PostFactoryInterface::class]);
/*
$container->add(AdminController::class)
    ->addArgument($container->get(PostRepositoryInterface::class))
    ->addArgument($container->get(AdminView::class));

$container->add(\App\Controllers\AuthController::class)
    ->addArgument($container->get(AuthView::class));
*/
$container->add(FrontController::class)
    ->addArgument($container->get(ProductRepositoryInterface::class))
    ->addArgument($container->get(FrontView::class));

$strategy = (new ApplicationStrategy)->setContainer($container);
$router = (new Router)->setStrategy($strategy);

//$router->middleware(new AuthMiddleware);

return $router;