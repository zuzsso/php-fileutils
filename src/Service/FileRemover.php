<?php

declare(strict_types=1);

namespace FileUtils\Service;

use FileUtils\Exception\FileRemoverUnmanagedException;
use FileUtils\UseCase\CheckFileExists;
use FileUtils\UseCase\RemoveFile;

class FileRemover implements RemoveFile
{
    private const int MAX_DELETE_ATTEMPTS = 5;

    private CheckFileExists $checkFileExists;

    public function __construct(CheckFileExists $checkFileExists)
    {
        $this->checkFileExists = $checkFileExists;
    }

    /**
     * @inheritDoc
     */
    public function removeFileFromFullUrl(string $fullPath): void
    {
        $exists = $this->checkFileExists->check($fullPath, true);

        if (!$exists) {
            return;
        }

        for ($i = 0; $i < self::MAX_DELETE_ATTEMPTS; $i++) {
            unlink($fullPath);

            if ($this->checkFileExists->check($fullPath, true)) {
                usleep(300000); // 0.3 secs
            } else {
                return;
            }
        }

        throw new FileRemoverUnmanagedException(
            "Could not remove '$fullPath' after " . self::MAX_DELETE_ATTEMPTS . " attempts"
        );
    }
}
