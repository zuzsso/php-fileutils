<?php

declare(strict_types=1);

namespace FileUtils\Service;

use FileUtils\Exception\UnableToGenerateTemporaryFileException;
use FileUtils\Type\FileExtension\AbstractFileExtension;
use FileUtils\Type\TemporaryFileName;
use FileUtils\UseCase\CheckFileExists;
use FileUtils\UseCase\GenerateTemporaryFilename;

class TemporaryFilenameGenerator implements GenerateTemporaryFilename
{
    private CheckFileExists $checkFileExists;

    public function __construct(CheckFileExists $checkFileExists)
    {
        $this->checkFileExists = $checkFileExists;
    }

    /**
     * @inheritDoc
     */
    public function randomNameWithExtensionAndGetFullPath(AbstractFileExtension $fileExtension): string
    {
        $tmpFolder = sys_get_temp_dir();

        $success = false;
        $currentAttempt = 0;
        $maxAttempts = 10;

        do {
            $tmpFileName = new TemporaryFileName();

            $fullPath =
                $tmpFolder .
                '/' .
                $tmpFileName->getCryptokenAsString() .
                '.' .
                $fileExtension::getExtensionLiteralNoDot();

            if (!$this->checkFileExists->check($fullPath, false)) {
                $success = true;
            }

            $currentAttempt++;
        } while (!(($success === true) || ($currentAttempt > $maxAttempts)));

        if ($success === false) {
            throw new UnableToGenerateTemporaryFileException("Reached max attempts");
        }

        return $fullPath;
    }
}
