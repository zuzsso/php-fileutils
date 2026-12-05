<?php

declare(strict_types=1);

namespace FileUtils\UseCase;

use FileUtils\Exception\UnableToGenerateTemporaryFileException;
use FileUtils\Type\FileExtension\AbstractFileExtension;

interface GenerateTemporaryFilename
{
    /**
     * @throws UnableToGenerateTemporaryFileException
     */
    public function randomNameWithExtensionAndGetFullPath(AbstractFileExtension $fileExtension): string;
}
