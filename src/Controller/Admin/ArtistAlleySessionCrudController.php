<?php

namespace App\Controller\Admin;

use App\Entity\ArtistAlleySession;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * @extends AbstractCrudController<ArtistAlleySession>
 */
class ArtistAlleySessionCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return ArtistAlleySession::class;
    }

    /*
    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id'),
            TextField::new('title'),
            TextEditorField::new('description'),
        ];
    }
    */
}
