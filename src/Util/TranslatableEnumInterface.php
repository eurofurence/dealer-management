<?php

namespace App\Util;

use Symfony\Contracts\Translation\TranslatableInterface;

interface TranslatableEnumInterface extends TranslatableInterface
{
    /**
     * @return string The prefix used with the enum value to build the translation key, e.g. 'my.enum.'.
     */
    public static function getTranslationPrefix(): string;

    /**
     * @return string The full key for the enum value which can be translated directly.
     */
    public function getTranslatableString(): string;

    /**
     * Get the translatable list of choices for this enum, e.g. for setChoices in EasyAdmin Fields.
     *
     * @return array<string, self> An associative array of the translation keys mapping to enum objects.
     */
    public static function getTranslatedChoices(): array;
}
