<?php

namespace App\Form;

use App\Entity\Dealer;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Dealer application form
 *
 * @extends AbstractType<Dealer>
 */
class DealerType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name')
            ->add('websites', AppCollectionType::class, [
                'entry_type' => UrlType::class,
                'entry_options' => [
                    'label' => false,
                    'constraints' => [
                        new Assert\Url(),
                    ],
                ],
                'constraints' => [
                    // new Assert\Count(min: 1, max: 3)
                ],
            ])
            ->add('merchandise', TextareaType::class, [
                'help' => 'dealer.merchandise.help',
            ])
            ->add('resale', TextareaType::class, [
                'help' => 'dealer.resale.help',
                'required' => false,
            ])
            ->add('noResale', CheckboxType::class, [
                'label' => 'dealer.no_resale.label',
                'required' => false,
            ])
            ->add('comments')
            ->add('tosAgreed', CheckboxType::class, [
                'mapped' => false,
                'constraints' => [
                    new Assert\IsTrue(message: 'dealer.tos_agreed.required'),
                ],
                'label' => 'dealer.tos_agreed.label',
                'help' => 'dealer.tos_agreed.help',
                'required' => false,
                'data' => $options['data']?->getTosAgreedAt() !== null,
            ])
            ->addEventListener(FormEvents::POST_SUBMIT, function (FormEvent $event): void {
                $checked = $event->getForm()->get('tosAgreed')->getData();
                /** @var ?Dealer $entity */
                $entity = $event->getData();
                if (!$entity) {
                    return;
                }
                if ($checked) {
                    // Add date if checked and was not set before
                    if ($entity->getTosAgreedAt() === null) {
                        $entity->setTosAgreedAt(new \DateTimeImmutable());
                    }
                } else {
                    // Clear date if unchecked
                    $entity->setTosAgreedAt(null);
                }
            })
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Dealer::class,
        ]);
    }
}
