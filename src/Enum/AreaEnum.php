<?php

namespace App\Enum;

use App\Util\TranslatableEnumInterface;
use App\Util\TranslatableEnumTrait;

enum AreaEnum: string implements TranslatableEnumInterface
{
    use TranslatableEnumTrait;

    case DealersDen = 'dealers-den';
    case ArtistAlley = 'artist-alley';

    public static function getTranslationPrefix(): string
    {
        return 'area.';
    }
}
