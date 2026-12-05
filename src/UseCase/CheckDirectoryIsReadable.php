<?php

declare(strict_types=1);

namespace FileUtils\UseCase;

interface CheckDirectoryIsReadable
{
    public function check(string $dir): bool;
}
