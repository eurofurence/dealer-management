<?php

namespace App\Controller\Admin;

use App\Controller\Admin\Filter\DealerDealershipRoleFilter;
use App\Entity\Dealer;
use App\Enum\DealershipRoleEnum;
use App\Util\TranslatableEnumAdminField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CollectionField;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use Symfony\Component\Form\Extension\Core\Type\UrlType;

/**
 * @extends AbstractCrudController<Dealer>
 */
class DealerCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Dealer::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setSearchFields([
                'name', 'user.email',
                // This could be used to still find the full dealership name by query...
                'mainOfDealership.shareDealers.name', 'shareOfDealership.mainDealer.name',
            ])
        ;
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add(DealerDealershipRoleFilter::new())

        ;
    }

    public function configureFields(string $pageName): iterable
    {
        yield FormField::addFieldset('Dealer Application');

        yield IdField::new('id')->hideOnForm();
        yield Field::new('dealership')->hideOnForm();
        yield TranslatableEnumAdminField::new('role', DealershipRoleEnum::class)
                 ->hideOnForm()
                 ->renderAsBadges([
                     DealershipRoleEnum::MainDealer->value => 'primary',
                     DealershipRoleEnum::ShareDealer->value => 'secondary',
                     DealershipRoleEnum::Assistant->value => 'info',
                     DealershipRoleEnum::Unassigned->value => 'danger',
                 ]);
        yield Field::new('user');
        yield Field::new('name');

        yield FormField::addFieldset('Application Portfolio');

        yield CollectionField::new('websites')->setEntryType(UrlType::class);
        yield Field::new('merchandise')->hideOnIndex();
        yield Field::new('resale')->hideOnIndex();
        yield BooleanField::new('noResale')->renderAsSwitch(false);
        yield Field::new('comments')->hideOnIndex();

        yield Field::new('publicProfile');
    }
}
