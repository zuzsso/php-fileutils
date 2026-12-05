<?php

declare(strict_types=1);

namespace FileUtils\Service;

use FileUtils\UseCase\CheckDirectoryIsWriteable;

class DirectoryIsWriteableChecker implements CheckDirectoryIsWriteable
{
    public function check(string $dir): bool
    {
        return is_writable($dir);
    }
}
