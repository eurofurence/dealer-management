<?php

namespace App\Enum;

use App\Util\TranslatableEnumInterface;
use App\Util\TranslatableEnumTrait;

/**
 * A simple enum for a boolean choice: yes/no/any.
 */
enum YesNoAnyEnum: string implements TranslatableEnumInterface
{
    use TranslatableEnumTrait;
    case Yes = 'yes';
    case No = 'no';
    case Any = 'any';

    public static function getTranslationPrefix(): string
    {
        return 'enum.';
    }
}
