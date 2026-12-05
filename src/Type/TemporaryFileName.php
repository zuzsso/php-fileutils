<?php

declare(strict_types=1);

namespace FileUtils\Type;

use Cryptography\Random\Type\CharacterPool\AlphanumericCaseSensitive;
use Cryptography\Random\Type\CrypToken\AbstractFixedLengthCrypToken;
use Cryptography\Random\Type\CharacterPool\AbstractCharacterPool;

class TemporaryFileName extends AbstractFixedLengthCrypToken
{
    public function getCharacterPool(): AbstractCharacterPool
    {
        return new AlphanumericCaseSensitive();
    }

    public function getExpectedTokenLengthInOneByteChars(): int
    {
        return 24;
    }
}
