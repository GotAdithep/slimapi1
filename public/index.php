<?php

declare(strict_types=1);

use Slim\Factory\AppFactory;
use DI\ContainerBuilder;
use Slim\Handlers\Strategies\RequestResponseArgs;
use App\Middleware\AddJsonResponseHeader;
use App\Controllers\ProductIndex;
use App\Controllers\Products;
use App\Middleware\GetProduct;


define('APP_ROOT', dirname(__DIR__));

require APP_ROOT . '/vendor/autoload.php';

$dotenv = parse_ini_file(APP_ROOT . '/.env');
foreach ($dotenv as $key => $value) {
    $_ENV[$key] = $value;
}

$builder = new ContainerBuilder;

$container = $builder->addDefinitions(APP_ROOT . '/config/definitions.php')
                    ->build();

AppFactory::setContainer($container);

$app = AppFactory::create();

$collector = $app->getRouteCollector();

$collector->setDefaultInvocationStrategy(new RequestResponseArgs);

$app->addBodyParsingMiddleware();

$error_middleware = $app->addErrorMiddleware(true,true,true);

$error_handler = $error_middleware->getDefaultErrorHandler();

$error_handler ->forceContentType('application/json');

$app->add(new AddJsonResponseHeader);

$app->get('/api/products', ProductIndex::class);

$app->get('/api/products/{id:[0-9]+}', Products::class . ':show') -> add(GetProduct::class);

$app->post('/api/products', [Products::class, 'create']);

$app->patch('/api/products/{id:[0-9]+}', Products::class . ':update') ->add(GetProduct::class);

$app->delete('/api/products/{id:[0-9]+}', Products::class . ':delete') ->add(GetProduct::class);

$app->run();