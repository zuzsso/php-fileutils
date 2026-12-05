<?php

declare(strict_types=1);

namespace FileUtils;

use DiManifest\AbstractDependencyInjection;

use FileUtils\Service\DirectoryIsReadableChecker;
use FileUtils\Service\DirectoryIsWriteableChecker;
use FileUtils\Service\FileExistsChecker;
use FileUtils\Service\FileRemover;
use FileUtils\Service\FolderExistsEnsurer;
use FileUtils\Service\SessionFilesCleaner;
use FileUtils\Service\TemporaryFilenameGenerator;
use FileUtils\UseCase\CheckDirectoryIsReadable;
use FileUtils\UseCase\CheckDirectoryIsWriteable;
use FileUtils\UseCase\CheckFileExists;
use FileUtils\UseCase\CleanSessionFiles;
use FileUtils\UseCase\EnsureFolderExists;
use FileUtils\UseCase\GenerateTemporaryFilename;
use FileUtils\UseCase\RemoveFile;

use function DI\autowire;

class FileUtilsDiDefinitions extends AbstractDependencyInjection
{
    public static function getDependencies(): array
    {
        return [
            RemoveFile::class => autowire(FileRemover::class),
            CleanSessionFiles::class => autowire(SessionFilesCleaner::class),
            CheckDirectoryIsReadable::class => autowire(DirectoryIsReadableChecker::class),
            CheckDirectoryIsWriteable::class => autowire(DirectoryIsWriteableChecker::class),
            CheckFileExists::class => autowire(FileExistsChecker::class),
            EnsureFolderExists::class => autowire(FolderExistsEnsurer::class),
            GenerateTemporaryFilename::class => autowire(TemporaryFilenameGenerator::class)
        ];
    }
}
