<?php

namespace App\Controller\Admin;

use App\Entity\Dealership;
use App\Enum\YesNoAnyEnum;
use App\Util\TranslatableEnumAdminField;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Filters;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ArrayField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Filter\ChoiceFilter;

/**
 * @extends AbstractCrudController<Dealership>
 */
class DealershipCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Dealership::class;
    }

    public function configureFilters(Filters $filters): Filters
    {
        return $filters
            ->add(
                ChoiceFilter::new('afterDarkPreference')
                ->setTranslatableChoices(YesNoAnyEnum::getTranslatedChoices())
            )
        ;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setSearchFields([
                'name', 'mainDealer.name', 'shareDealers.name', 'assistants.name', 'table.number',
            ])
        ;
    }

    public function configureFields(string $pageName): iterable
    {
        yield FormField::addFieldset('Dealership');
        yield IdField::new('id')
            ->hideOnForm();
        yield TextField::new('name')
            ->hideOnForm();

        yield FormField::addFieldset('Dealers and Assistants');
        yield Field::new('mainDealer');

        yield AssociationField::new('shareDealers')
            ->setFormTypeOption('by_reference', false)
            ->autocomplete()
            ->onlyOnForms();
        yield ArrayField::new('shareDealers')
            ->hideOnForm();

        yield AssociationField::new('assistants')
            ->setFormTypeOption('by_reference', false)
            ->autocomplete();

        yield FormField::addFieldset('Table and Placement');
        yield Field::new('requestedTablePackage');
        yield Field::new('assignedTablePackage');
        yield Field::new('table');
        yield TranslatableEnumAdminField::new('afterDarkPreference', YesNoAnyEnum::class);
    }
}
