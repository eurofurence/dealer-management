<?php

namespace App\Form;

use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Use this instead of CollectionType to use our frontend code for adding and removing items.
 * For now this only supports flat arrays without special keys!
 */
class AppCollectionType extends CollectionType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        parent::configureOptions($resolver);
        $resolver->setDefaults([
            // By default, we allow list modifications in this case. Can be disabled by setting this option to false.
            'allow_add' => true,
            'allow_delete' => true,
            // To allow adding, we need a prototype
            'prototype' => true,
            // Show errors local to the collection form row
            'error_bubbling' => false,
            // Force reordering of the collection items to a flat array
            'keep_as_list' => true,
            // Numeric labels on simple ordered arrays without special keys is not useful
            'entry_options' => [
                'label' => false,
            ],
        ]);
    }

    public function getBlockPrefix(): string
    {
        return 'app_collection';
    }
}
