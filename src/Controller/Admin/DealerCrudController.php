<?php

namespace App\Controller\Admin;

use App\Entity\Dealer;
use App\Enum\DealershipRoleEnum;
use App\Util\TranslatableEnumAdminField;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CollectionField;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use Symfony\Component\Form\Extension\Core\Type\UrlType;

class DealerCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Dealer::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            FormField::addFieldset('Dealer Application'),
            IdField::new('id')->hideOnForm(),
            Field::new('dealership')->hideOnForm(),
            TranslatableEnumAdminField::new('role', DealershipRoleEnum::class)
                ->hideOnForm()
                ->renderAsBadges([
                    DealershipRoleEnum::MainDealer->value => 'primary',
                    DealershipRoleEnum::ShareDealer->value => 'secondary',
                    DealershipRoleEnum::Assistant->value => 'info',
                    DealershipRoleEnum::Unassigned->value => 'danger',
                ]),
            Field::new('user'),
            Field::new('name'),

            FormField::addFieldset('Application Portfolio'),

            CollectionField::new('websites')->setEntryType(UrlType::class),
            Field::new('merchandise')->hideOnIndex(),
            Field::new('resale')->hideOnIndex(),
            BooleanField::new('noResale')->renderAsSwitch(false),
            Field::new('comments')->hideOnIndex(),

            Field::new('publicProfile'),
        ];
    }
}
