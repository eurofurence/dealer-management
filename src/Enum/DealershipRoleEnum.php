<?php

namespace App\Enum;

use App\Util\TranslatableEnumInterface;
use App\Util\TranslatableEnumTrait;

/**
 * Roles for users within a dealership.
 */
enum DealershipRoleEnum: string implements TranslatableEnumInterface
{
    use TranslatableEnumTrait;
    case MainDealer = 'main';
    case ShareDealer = 'share';
    case Assistant = 'assistant';
    case Unassigned = 'unassigned';

    public static function getTranslationPrefix(): string
    {
        return 'dealer.role.';
    }
}
