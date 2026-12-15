<?php

namespace App\Controller\Admin;

use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function index(): Response
    {
        // return parent::index();

        // Option 1. You can make your dashboard redirect to some common page of your backend
        //
        // return $this->redirectToRoute('admin_user_index');

        // Option 2. You can make your dashboard redirect to different pages depending on the user
        //
        // if ('jane' === $this->getUser()->getUsername()) {
        //     return $this->redirectToRoute('...');
        // }

        // Option 3. You can render some custom template to display a proper dashboard with widgets, etc.
        // (tip: it's easier if your template extends from @EasyAdmin/page/content.html.twig)
        //
        return $this->render('admin/dashboard.html.twig');
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('DD Admin');
    }

    public function configureActions(): Actions
    {
        return parent::configureActions()
            ->add(Crud::PAGE_INDEX, Action::DETAIL)
        ;
    }

    public function configureCrud(): Crud
    {
        return Crud::new()
            // Reverse order, by default we want to read, not edit
            ->setDefaultRowAction([Action::DETAIL, Action::EDIT])
        ;
    }

    public function configureMenuItems(): iterable
    {
        // Find icons at: https://fontawesome.com/v5/search
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-chart-line');

        yield MenuItem::section('Curation');

        yield MenuItem::linkTo(DealerCrudController::class, 'Dealers', 'fas fa-person-walking-luggage');
        yield MenuItem::linkTo(DealershipCrudController::class, 'Dealerships', 'fas fa-store');
        yield MenuItem::linkTo(PublicProfileCrudController::class, 'Profiles', 'fas fa-address-card');
        yield MenuItem::linkTo(KeywordCrudController::class, 'Keywords', 'fas fa-key');
        yield MenuItem::linkTo(TableCrudController::class, 'Tables', 'fas fa-table');

        yield MenuItem::section('Setup');
        yield MenuItem::linkTo(TablePackageCrudController::class, 'Table Packages', 'fas fa-table');

        yield MenuItem::section('Administration');
        yield MenuItem::linkTo(UserCrudController::class, 'Users', 'fas fa-users');

        yield MenuItem::section('Back to ...');
        yield MenuItem::linkToRoute('Homepage', 'fa fa-home', 'app_homepage');
    }
}
