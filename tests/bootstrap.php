<?php

/** @noinspection PhpUnhandledExceptionInspection */

declare(strict_types=1);

use DI\ContainerBuilder;
use FileUtils\FileUtilsDiDefinitions;

require_once __DIR__ . '/../vendor/autoload.php';

$builder = new ContainerBuilder();

$builder->useAutowiring(true);

$builder->addDefinitions(FileUtilsDiDefinitions::getDependencies());

$GLOBALS['diContainer'] = $builder->build();
