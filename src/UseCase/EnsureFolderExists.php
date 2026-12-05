<?php

declare(strict_types=1);

namespace FileUtils\UseCase;

use FileUtils\Exception\UnableToCreateFolderException;

interface EnsureFolderExists
{
    /**
     * Will check whether the folder passed as parameter exists.
     *
     * If it exists, it won't make any changes. If it does not, then it will try to create
     * it (recursively), with the permissions passed as parameter
     *
     * @throws UnableToCreateFolderException
     */
    public function ensureFolderExists(string $folderPath, int $createWithPermissions = 0770): void;

    /**
     * Creates the necessary directory structure to store the file represented by $filePath.
     * Returns the created directory. Usually, the parent folder of the file path passed as parameter
     *
     * @throws UnableToCreateFolderException
     */
    public function ensureFolderExistsForFile(string $filePath, int $createWithPermissions = 0770): string;
}
