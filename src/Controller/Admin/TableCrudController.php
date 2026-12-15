<?php

namespace App\Controller\Admin;

use App\Entity\Table;
use App\Enum\AreaEnum;
use App\Util\TranslatableEnumAdminField;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Field\FormField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * @extends AbstractCrudController<Table>
 */
class TableCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Table::class;
    }

    public function configureFields(string $pageName): iterable
    {
        yield FormField::addFieldset('Table');

        yield IdField::new('id')->hideOnForm();

        yield TextField::new('number');
        yield TranslatableEnumAdminField::new('area', AreaEnum::class)
            ->renderAsBadges([
                AreaEnum::DealersDen->value => 'primary',
                AreaEnum::ArtistAlley->value => 'info',
            ]);
        yield BooleanField::new('afterDark')->renderAsSwitch(false);

        yield FormField::addFieldset('Assignment');

        yield Field::new('dealership');
    }
}
