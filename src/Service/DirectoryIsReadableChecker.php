<?php

declare(strict_types=1);

namespace FileUtils\Service;

use FileUtils\UseCase\CheckDirectoryIsReadable;

class DirectoryIsReadableChecker implements CheckDirectoryIsReadable
{
    public function check(string $dir): bool
    {
        return is_readable($dir);
    }
}
