<?php

declare(strict_types=1);

namespace FileUtils\UseCase;

use FileUtils\Exception\FileRemoverUnmanagedException;

interface RemoveFile
{
    /**
     * @throws FileRemoverUnmanagedException
     */
    public function removeFileFromFullUrl(string $fullPath): void;
}
