<?php

namespace FileUtils\UseCase;

interface CheckDirectoryIsWriteable
{
    public function check(string $dir): bool;
}
