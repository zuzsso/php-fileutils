<?php

declare(strict_types=1);

namespace FileUtils\Type\FileExtension;

use FileUtils\Exception\UnrecognizedImageExtensionException;

abstract class AbstractFileExtension
{
    abstract public static function getExtensionLiteralNoDot(): string;

    /**
     * @throws UnrecognizedImageExtensionException
     */
    public static function constructFromExtensionLiteralNoDot(string $extensionLiteral): self
    {
        $lowered = strtolower(trim($extensionLiteral));

        return match ($lowered) {
            Png::getExtensionLiteralNoDot() => new Png(),
            Jpg::getExtensionLiteralNoDot() => new Jpg(),
            Txt::getExtensionLiteralNoDot() => new Txt(),
            default => throw new UnrecognizedImageExtensionException("Unrecognized file type: $extensionLiteral"),
        };
    }
}
