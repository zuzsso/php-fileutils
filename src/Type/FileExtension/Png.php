<?php

declare(strict_types=1);

namespace FileUtils\Type\FileExtension;

class Png extends AbstractFileExtension
{
    public static function getExtensionLiteralNoDot(): string
    {
        return 'png';
    }
}
