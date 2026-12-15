<?php

namespace App\Util;

use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * @phpstan-require-implements \BackedEnum<string>
 * @phpstan-require-implements TranslatableEnumInterface<string>
 */
trait TranslatableEnumTrait
{
    abstract public static function getTranslationPrefix(): string;

    public function trans(TranslatorInterface $translator, ?string $locale = null): string
    {
        return $translator->trans($this->getTranslatableString(), locale: $locale);
    }

    public function getTranslatableString(): string
    {
        return $this->getTranslationPrefix().$this->value;
    }

    /**
     * @see \UnitEnum::cases
     *
     * @return array<\BackedEnum>
     */
    abstract public static function cases(): array;

    public static function getTranslatedChoices(): array
    {
        $cases = self::cases();
        $labels = array_map(fn (self $enum) => $enum->getTranslatableString(), $cases);

        return array_combine($labels, $cases);
    }
}
