<?php

/** @noinspection PhpUnhandledExceptionInspection */

declare(strict_types=1);

use DI\ContainerBuilder;
use YourProject\YourProjectDiDefinitions;

require_once __DIR__ . '/../vendor/autoload.php';

$builder = new ContainerBuilder();

$builder->useAutowiring(true);

$builder->addDefinitions(YourProjectDiDefinitions::getDependencies());

$GLOBALS['diContainer'] = $builder->build();
