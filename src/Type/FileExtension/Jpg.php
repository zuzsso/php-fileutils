<?php

declare(strict_types=1);

namespace FileUtils\Type\FileExtension;

class Jpg extends AbstractFileExtension
{
    public static function getExtensionLiteralNoDot(): string
    {
        return 'jpg';
    }
}
