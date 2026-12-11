<?php

namespace App\Util;

use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use Symfony\Contracts\Translation\TranslatableInterface;

class TranslatableEnumAdminField
{
    /**
     * @param class-string<TranslatableEnumInterface> $enumFqcn
     */
    public static function new(string $propertyName, string $enumFqcn, TranslatableInterface|bool|string|null $label = null): ChoiceField
    {
        return ChoiceField::new($propertyName, $label)
            ->setProperty($propertyName)
            ->setLabel($label)
            ->setChoices($enumFqcn::getTranslatedChoices())
            ->renderAsBadges(true)
        ;
    }
}
