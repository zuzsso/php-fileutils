<?php

declare(strict_types=1);

namespace FileUtils\Tests\Service;

use FileUtils\Exception\UnableToGenerateTemporaryFileException;
use FileUtils\Service\TemporaryFilenameGenerator;
use FileUtils\Type\FileExtension\Jpg;
use FileUtils\UseCase\CheckFileExists;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class TemporaryFilenameGeneratorTest extends TestCase
{
    private MockObject | CheckFileExists $fileExistsChecker;

    private TemporaryFilenameGenerator $sut;

    public function setUp(): void
    {
        parent::setUp();

        $this->fileExistsChecker = $this->createMock(CheckFileExists::class);

        $this->sut = new TemporaryFilenameGenerator($this->fileExistsChecker);
    }

    /**
     * @throws UnableToGenerateTemporaryFileException
     */
    public function testCorrectlyGeneratesFile(): void
    {
        $this->fileExistsChecker->method('check')->willReturn(false);

        $test = $this->sut->randomNameWithExtensionAndGetFullPath(new Jpg());

        self::assertStringEndsWith('.jpg', $test);
    }

    /**
     * @throws UnableToGenerateTemporaryFileException
     */
    public function testRaisesExceptionIfUnableToGenerate(): void
    {
        $this->expectException(UnableToGenerateTemporaryFileException::class);
        $this->expectExceptionMessage('Reached max attempts');
        $this->fileExistsChecker->method('check')->willReturn(true);
        $this->sut->randomNameWithExtensionAndGetFullPath(new Jpg());
    }
}
